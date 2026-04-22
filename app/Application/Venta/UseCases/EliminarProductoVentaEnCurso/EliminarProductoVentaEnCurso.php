<?php

namespace App\Application\Venta\UseCases\EliminarProductoVentaEnCurso;

use App\Application\Venta\Services\BuscarProductoEnItems;
use App\Application\Venta\UseCases\EliminarProductoVentaEnCurso\EliminarProductoVentaEnCursoIn;

class EliminarProductoVentaEnCurso
{


    public function execute(EliminarProductoVentaEnCursoIn $in)
    {
        $indiceItem = app(BuscarProductoEnItems::class)->buscarIndiceItemPorProductoId($in->producto_id, $in->items);

        if (is_null($indiceItem)) {
            return new EliminarProductoVentaEnCursoOut(EliminarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO);
        }


        $items = $this->eliminarItem($indiceItem, $in->items);


        return new EliminarProductoVentaEnCursoOut(EliminarProductoVentaEnCursoOut::PRODUCTO_ELIMINADO, $items);
    }


    private function eliminarItem(int $indiceItem, array $items): array
    {
        array_splice($items, $indiceItem, 1);
        return $items;
    }
}
