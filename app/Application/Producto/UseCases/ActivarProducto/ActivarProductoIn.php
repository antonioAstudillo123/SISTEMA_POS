<?php

namespace App\Application\Producto\UseCases\ActivarProducto;


class ActivarProductoIn
{

    public function __construct(public readonly int $productoId, public readonly int $usuarioId) {}
}
