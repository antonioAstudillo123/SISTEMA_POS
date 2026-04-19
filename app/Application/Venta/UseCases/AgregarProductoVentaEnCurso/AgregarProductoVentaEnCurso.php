<?php


namespace App\Application\Venta\UseCases\AgregarProductoVentaEnCurso;

use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Models\Producto;

class AgregarProductoVentaEnCurso
{

    private BuscarProductosPorCriterio $buscadorDeProductos;

    public function __construct(BuscarProductosPorCriterio $buscadorDeProductos)
    {
        $this->buscadorDeProductos = $buscadorDeProductos;
    }

    public function execute(AgregarProductoVentaEnCursoIn $objeto): AgregarProductoVentaEnCursoOut
    {

        //Buscamos el producto a partir del criterio de busqueda enviado por el cliente mediante nuestro servicio 
        $producto = $this->obtenerProducto($objeto->termino);


        //Si el producto no existe retornamos salida en un escenario de producto no encontrado 
        if (is_null($producto)) {
            return (new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO, 'Producto no encontrado', null));
        }


        //Si el producto existe, entonces buscamos dentro del array de items, si el modelo obtenido ya se encuentra almacenado en items 
        $indiceItem = $this->buscarItem($objeto->items, $producto->id);


        $cantidad = is_null($indiceItem) ? $objeto->cantidad : $objeto->cantidad + (int) $objeto->items[$indiceItem]['cantidad'];


        if (!$producto->tieneStockSuficiente($cantidad)) {
            return (new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK, 'Producto sin stock suficiente', null));
        }

        $item = array_merge($this->mapearProductoAItem($producto), ['cantidad' => $cantidad]);


        $items = $this->agregarItem($item, $objeto->items, $indiceItem);

        return new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO, 'Producto agregado con exito', $items);
    }



    private function mapearProductoAItem(Producto $producto): array
    {
        return [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'sku' => $producto->sku,
            'categoria' => $producto->categoria->nombre,
            'precio' => $producto->precio,
        ];
    }



    private function obtenerProducto(string $termino): ?Producto
    {

        return $this->buscadorDeProductos->execute($termino)->with(['categoria' => function ($query) {
            $query->select('id', 'nombre');
        }])->select('id', 'nombre', 'sku', 'precio', 'stock', 'categoria_id')->activos()->first();
    }


    private function agregarItem(array $item, array $items, int|null $indiceItem): array
    {
        if (is_null($indiceItem)) {
            $items[] = $item;
            return $items;
        }

        $items[$indiceItem]['cantidad'] = $item['cantidad'];
        return $items;
    }



    private function buscarItem(array $items, int $id)
    {
        return array_find_key($items, fn($elemento) => $elemento['producto_id'] === $id);
    }
}
