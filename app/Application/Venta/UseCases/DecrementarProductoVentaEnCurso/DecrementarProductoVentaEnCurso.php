<?php

namespace App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso;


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

        $indiceItem = $this->buscarProductoItem($in->producto_id, $in->items);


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


    /**
     * El metodo array find key, busca un elemento basado en una condicion dentro de un conjunto de datos (arrays)
     * si lo encuentra, retorna el indice del elemento encontrado, en caso de que no lo encuentre, retorna null. 
     */

    private function buscarProductoItem(int $producto_id, array $items)
    {

        return array_find_key($items, fn($elemento) => $elemento['producto_id'] === $producto_id);
    }
}
