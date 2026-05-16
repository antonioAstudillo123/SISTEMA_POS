<?php

namespace App\Application\Producto\UseCases\EditarProducto;

use App\Application\Producto\UseCases\EditarProducto\EditarProductoResultado;

class EditarProductoOut
{
    public function __construct(
        public EditarProductoResultado $resultado,
        public string $mensaje,
        public mixed $data = null,
    ) {}
}
