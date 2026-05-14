<?php

namespace App\Application\Producto\Services\DesactivarProducto;

use App\Models\Producto;

class PersistirCambioActivoProductoIn
{
    public function __construct(
        public readonly Producto $producto,
        public readonly int $usuarioId,
        public readonly string $tipoEvento,
        public readonly string $descripcion,
        public readonly string $estadoAnterior,
        public readonly string $estadoNuevo,
        public readonly bool $nuevoActivo,

    ) {}
}
