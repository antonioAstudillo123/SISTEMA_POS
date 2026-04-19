<?php


namespace App\Application\Venta\UseCases\AgregarProductoVentaEnCurso;

use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Models\Producto;

class AgregarProductoVentaEnCurso
{


    public function execute(AgregarProductoVentaEnCursoIn $objeto): AgregarProductoVentaEnCursoOut
    {


        //Si el producto no existe retornamos salida en un escenario de producto no encontrado 
        if (is_null($objeto->producto)) {
            return (new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO, 'Producto no encontrado', null));
        }


        //Si el producto existe, entonces buscamos dentro del array de items, si el modelo obtenido ya se encuentra almacenado en items 
        $indiceItem = $this->buscarItem($objeto->items, $objeto->producto->id);


        $cantidad = is_null($indiceItem) ? $objeto->cantidad : $objeto->cantidad + (int) $objeto->items[$indiceItem]['cantidad'];


        if (!$objeto->producto->tieneStockSuficiente($cantidad)) {
            return (new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK, 'Producto sin stock suficiente', null));
        }

        $item = array_merge($this->mapearProductoAItem($objeto->producto), ['cantidad' => $cantidad]);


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
