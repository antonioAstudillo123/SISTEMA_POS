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

use App\Application\Producto\Services\BuscarProductosPorCriterio\ServicioCargaLoteProductos;
use Illuminate\Support\Collection;


class RegistrarVenta
{

    public function execute(RegistrarVentaIn $in)
    {

        if (!$this->tieneProductos($in->items)) {
            return new RegistrarVentaOut(RegistrarVentaOut::SIN_PRODUCTOS, config('ventas.venta_en_curso.no_hay_productos_agregados'), []);
        }

        $productoIdsSolicitados = collect($in->items)->pluck('producto_id');

        //obtenemos los productos que se encuentren activos y esten dentro del conjunto de productos que el cliente nos manda.
        $productosEncontrados = app(ServicioCargaLoteProductos::class)->execute($productoIdsSolicitados->all())->activos()->get();

        $productosFaltantes = $this->obtenerProductosFaltantes($productoIdsSolicitados, $productosEncontrados);


        if (!empty($productosFaltantes)) {
            return new RegistrarVentaOut(RegistrarVentaOut::PRODUCTOS_FALTANTES, config('ventas.venta_en_curso.productos_faltantes'), ['productos' => $productosFaltantes]);
        }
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
}
