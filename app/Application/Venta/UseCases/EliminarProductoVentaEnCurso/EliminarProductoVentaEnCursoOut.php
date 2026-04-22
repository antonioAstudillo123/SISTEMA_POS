<?php

namespace App\Application\Venta\UseCases\EliminarProductoVentaEnCurso;


class EliminarProductoVentaEnCursoOut
{
    public const PRODUCTO_ELIMINADO = 1;
    public const PRODUCTO_NO_ENCONTRADO = 2;


    public function __construct(public int $tipoSalida, public array $items = []) {}
}
