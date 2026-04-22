<?php


namespace App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso;


class DecrementarProductoVentaEnCursoIn
{


    public function __construct(public int $producto_id, public array $items = []) {}
}
