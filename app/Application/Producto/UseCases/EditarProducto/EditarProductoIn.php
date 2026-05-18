<?php

namespace App\Application\Producto\UseCases\EditarProducto;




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
            'nombre' => ucfirst(trim($this->nombre)),
            'sku' =>  strtoupper(trim($this->sku)),
            'descripcion' => ucfirst(trim($this->descripcion)),
            'precio' => number_format((float) $this->precio, 2, '.', ''),
            'presentacion' => ucfirst(trim($this->presentacion)),
            'marca_id' => $this->marcaId,
            'categoria_id' => $this->categoriaId,
        ];
    }
}
