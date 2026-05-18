<?php

namespace App\Application\Producto\UseCases\RegistrarProducto;

class RegistrarProductoIn
{

    public function __construct(
        public readonly string $nombre,
        public readonly string $sku,
        public readonly string $descripcion,
        public readonly int $stockInicial,
        public readonly float $precio,
        public readonly string $presentacion,
        public readonly int $marcaId,
        public readonly int $categoriaId,
        public readonly bool $productoActivo,
    ) {}


    public function getNombre(): string
    {
        return ucfirst(trim($this->nombre));
    }

    public function getSku(): string
    {
        return strtoupper(trim($this->sku));
    }


    public function getDescripcion(): string
    {
        return ucfirst(trim($this->descripcion));
    }


    public function getPresentacion(): string
    {
        return strtoupper(trim($this->presentacion));
    }


    public function toArray(): array
    {
        return [
            'nombre' => $this->getNombre(),
            'sku' => $this->getSku(),
            'descripcion' => $this->getDescripcion(),
            'stock' => $this->stockInicial,
            'precio' => $this->precio,
            'presentacion' => $this->getPresentacion(),
            'marca_id' => $this->marcaId,
            'categoria_id' => $this->categoriaId,
            'activo' => $this->productoActivo,
        ];
    }
}
