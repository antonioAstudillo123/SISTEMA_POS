<?php

namespace App\Application\Producto\UseCases\EditarProducto;

use Illuminate\Support\Str;


class EditarProductoIn
{

    public function __construct(
        public readonly string $nombre,
        public readonly string $sku,
        public readonly string $descripcion,
        public readonly float $precio,
        public readonly string $presentacion,
        public readonly int $marcaId,
        public readonly int $categoriaId,
        public readonly int $productoId,
        public readonly int $usuarioId,
    ) {}



    public function toArray(): array
    {
        return [
            'nombre' => Str::title($this->nombre),
            'sku' => Str::upper($this->sku),
            'descripcion' => Str::ucfirst($this->descripcion),
            'precio' => number_format((float) $this->precio, 2, '.', ''),
            'presentacion' => Str::upper($this->presentacion),
            'marca_id' => $this->marcaId,
            'categoria_id' => $this->categoriaId,
        ];
    }
}
