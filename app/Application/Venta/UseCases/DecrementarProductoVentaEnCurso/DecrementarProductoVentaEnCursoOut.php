<?php

namespace App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso;


class DecrementarProductoVentaEnCursoOut
{
    public const PRODUCTO_DECREMENTADO = 1;
    public const PRODUCTO_NO_ENCONTRADO = 2;
    public const PRODUCTO_EN_CANTIDAD_MINIMA = 3;


    public function __construct(
        public int $tipoSalida,
        public array $items = [],
    ) {}
}
