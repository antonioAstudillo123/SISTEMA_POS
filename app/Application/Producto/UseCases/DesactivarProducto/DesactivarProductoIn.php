<?php

namespace App\Application\Producto\UseCases\DesactivarProducto;


class DesactivarProductoIn
{


    public function __construct(public readonly int $productoId, public readonly int $usuarioId) {}
}
