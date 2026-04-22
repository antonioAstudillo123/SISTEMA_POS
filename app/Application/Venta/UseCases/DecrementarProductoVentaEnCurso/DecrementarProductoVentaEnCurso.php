<?php

namespace App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso;

use App\Application\Venta\Services\BuscarProductoEnItems;
use App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso\DecrementarProductoVentaEnCursoIn;


class DecrementarProductoVentaEnCurso
{

    /**
     * El caso de uso busca que el id del producto exista dentro del array de items
     * si no existe, devuelve un OUT de tipo producto no encontrado, 
     * 
     * si existe el producto, el caso de uso obtiene la cantidad de ese item y valida si es mayor a 1
     * en caso de que sea mayor, la decrementa en 1, si no es mayor, no hace ninguna accion, simplemente
     * retorna una instancia de tipo OUT 
     */




    public function execute(DecrementarProductoVentaEnCursoIn $in)
    {


        $indiceItem = app(BuscarProductoEnItems::class)->buscarIndiceItemPorProductoId($in->producto_id, $in->items);

        if (is_null($indiceItem)) {
            return new DecrementarProductoVentaEnCursoOut(tipoSalida: DecrementarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO);
        }

        if ($in->items[$indiceItem]['cantidad'] <= 1) {

            return new DecrementarProductoVentaEnCursoOut(tipoSalida: DecrementarProductoVentaEnCursoOut::PRODUCTO_EN_CANTIDAD_MINIMA);
        }

        $items = $in->items;
        $items[$indiceItem]['cantidad']--;

        return new DecrementarProductoVentaEnCursoOut(tipoSalida: DecrementarProductoVentaEnCursoOut::PRODUCTO_DECREMENTADO, items: $items);
    }
}
