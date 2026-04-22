<?php

namespace App\Application\Venta\Services;


class BuscarProductoEnItems
{


    public function buscarIndiceItemPorProductoId(int $producto_id, array $items)
    {

        return array_find_key($items, fn($elemento) => $elemento['producto_id'] === $producto_id);
    }
}
