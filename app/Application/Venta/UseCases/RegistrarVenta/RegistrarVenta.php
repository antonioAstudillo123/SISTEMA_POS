<?php


/***
 * Paso que debemos realizar para este caso de uso
 * 
 * 1- Obtener todos los productos de la base de datos que vengan en el array de items de la venta temporal 
 * 2- Verificar si tantos los productos obtenidos como los productos enviados son lo mismos y no hay faltantes
 * 3- Si hay faltantes, entonces buscamos cuales faltan e informamos al cliente de los productos que no estan y que no pueden venderse. 
 * 4- Ya teniendo los productos cargados, empezamos a comprobar si el stock de cada uno de ellos, es suficiente. 
 * 
 */

namespace App\Application\Venta\UseCases\RegistrarVenta;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Producto\Services\BuscarProductosPorCriterio\ServicioCargaLoteProductos;
use App\Application\Venta\Exceptions\NoSePudoPersistirVentaException;
use App\Application\Venta\Exceptions\PagoInsuficienteException;
use App\Application\Venta\Services\ArmadorVenta;
use App\Application\Venta\Services\PersistirVentaCompleta;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;


class RegistrarVenta
{



    public function __construct(private ArmadorVenta $armadorVenta, private PersistirVentaCompleta $persistidorVenta, private CajaRepository $cajaRepository) {}

    public function execute(RegistrarVentaIn $in): RegistrarVentaOut
    {


        $cajaAbierta  = $this->cajaRepository->obtenerCajaAbierta();


        if (is_null($cajaAbierta)) {
            return new RegistrarVentaOut(RegistrarVentaOut::NO_HAY_CAJAS_ABIERTAS, config('ventas.venta_en_curso.no_hay_cajas_abiertas'), []);
        }



        if (!$this->tieneProductos($in->items)) {
            return new RegistrarVentaOut(RegistrarVentaOut::SIN_PRODUCTOS, config('ventas.venta_en_curso.no_hay_productos_agregados'), []);
        }


        if (!$this->validarEstructuraItems($in->items)) {

            return new RegistrarVentaOut(RegistrarVentaOut::ESTRUCTURA_ITEMS_INVALIDA, config('ventas.venta_en_curso.productos_carrito_invalidos'), []);
        }

        //Unificamos por si nos llegan repetidos
        $items = $this->unificarItems($in->items);


        //Generamos un arreglo de ids de los productos que no envia el cliente, para obtener sus correspondientes productos y trabajar con ellos
        $productoIdsSolicitados = collect($items)->pluck('producto_id');

        //obtenemos los productos que se encuentren activos y esten dentro del conjunto de ids de productos que generamos a partir de los productos que el cliente envia.
        $productosEncontrados = app(ServicioCargaLoteProductos::class)->execute($productoIdsSolicitados->all())->activos()->get();

        //Validamos si no hay algun producto faltante que haya sido borrado del sistema para que la venta tenga un estado consistente.
        $productosFaltantes = $this->obtenerProductosFaltantes($productoIdsSolicitados, $productosEncontrados);

        if (!empty($productosFaltantes)) {
            return new RegistrarVentaOut(RegistrarVentaOut::PRODUCTOS_FALTANTES, config('ventas.venta_en_curso.productos_faltantes'), ['productos' => $productosFaltantes]);
        }


        //Comprobamos si un producto no tiene stock 
        $productoSinStock = $this->obtenerProductosSinStockSuficiente($in->items, $productosEncontrados);

        if (count($productoSinStock) > 0) {
            return new RegistrarVentaOut(RegistrarVentaOut::PRODUCTOS_SIN_STOCK_SUFICIENTE, config('ventas.venta_en_curso.productos_sin_stock_suficiente'), ['productos' => $productoSinStock]);
        }

        /** Armamos ya un conjunto de items validos, para que el armador de la venta pueda procesar con mayor facilidad */
        $itemsPreparados = $this->prepararItemsParaVenta(collect($items), $productosEncontrados);

        try {

            $venta = $this->armadorVenta->preparar($itemsPreparados, $in->montoRecibido, Auth::id(), $in->tipoDePago, $cajaAbierta->id);
            $this->persistidorVenta->persistir($itemsPreparados, $venta);
        } catch (PagoInsuficienteException $e) {
            return new RegistrarVentaOut(RegistrarVentaOut::PAGO_INSUFICIENTE, config('ventas.venta_en_curso.pago_insuficiente'), ['productos' => null]);
        } catch (NoSePudoPersistirVentaException $e) {
            return new RegistrarVentaOut(RegistrarVentaOut::NO_SE_PUDO_PERSISTIR_VENTA, config('ventas.venta_en_curso.venta_no_persistida'), ['productos' => null]);
        }

        return new RegistrarVentaOut(
            RegistrarVentaOut::VENTA_REGISTRA_CON_EXITO,
            config('ventas.venta_en_curso.venta_registrada_con_exito'),
            ['productos' => $itemsPreparados]
        );
    }


    private function obtenerProductosFaltantes(Collection $productoIdsSolicitados, Collection $productosEncontrados): array
    {

        //Comprobamos si el lote esta completo entre lo que se encuentra y lo que manda el cliente 
        if (!$this->estaElLoteCompleto($productoIdsSolicitados->count(), $productosEncontrados->count())) {
            return $this->identificarFaltantes($productosEncontrados->pluck('id'), $productoIdsSolicitados);
        }

        return [];
    }



    private function estaElLoteCompleto(int $productoIdsSolicitados, int $productosEncontrados): bool
    {
        return ($productosEncontrados === $productoIdsSolicitados);
    }


    private function identificarFaltantes(Collection  $productosEncontrados, Collection   $productoIdsSolicitados): array
    {
        return  $productoIdsSolicitados->diff($productosEncontrados)->values()->toArray();
    }


    private function tieneProductos(array $productos)
    {
        return count($productos) > 0;
    }


    private function validarEstructuraItems(array $items): bool
    {
        foreach ($items as $item) {


            $tieneProducto = isset($item['producto_id']);
            $tieneCantidad = isset($item['cantidad']);
            $cantidadValida = $tieneCantidad && $item['cantidad'] > 0;

            if (!$tieneProducto || !$cantidadValida) {
                return false;
            }
        }

        return true;
    }


    private function obtenerProductosSinStockSuficiente(array $items, Collection $productos): array
    {
        $productosSinStock = [];

        foreach ($items as $item) {
            $producto = $productos->find($item['producto_id']);

            if (!$producto->tieneStockSuficiente($item['cantidad'])) {
                $productosSinStock[] = $item;
            }
        }

        return $productosSinStock;
    }


    private function unificarItems(array $items)
    {
        return collect($items)
            ->groupBy('producto_id')
            ->map(function ($itemsDelProducto, $productoId) {
                return [
                    'producto_id' => (int) $productoId,
                    'cantidad' => $itemsDelProducto->sum('cantidad'),
                ];
            })
            ->values()
            ->toArray();
    }


    private function prepararItemsParaVenta(Collection $items, Collection $productosEncontrados): array
    {

        return $productosEncontrados->map(function ($producto) use ($items) {

            $itemEncontrado = $items->firstWhere('producto_id', $producto->id);

            return [
                'producto_id' => $producto->id,
                'cantidad' => $itemEncontrado['cantidad'],
                'precio' => $producto->precio,
                'importe' => $producto->precio * (int) $itemEncontrado['cantidad'],
                'nombre_producto' => $producto->nombre,
                'sku' => $producto->sku
            ];
        })->toArray();
    }
}
