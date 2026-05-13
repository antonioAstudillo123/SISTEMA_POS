<?php

namespace App\Application\Producto\UseCases\DesactivarProducto;


class DesactivarProductoOut
{


    public const PRODUCTO_DESACTIVADO_CORRECTAMENTE = 1;
    public const PRODUCTO_NO_ENCONTRADO = 2;
    public const PRODUCTO_YA_ESTA_DESACTIVADO = 3;
    public const PRODUCTO_PERSISTIR_EXCEPTION = 4;


    public function __construct(public int $tipoSalida, public ?int $productoId, public ?string $nombreProducto) {}
}
