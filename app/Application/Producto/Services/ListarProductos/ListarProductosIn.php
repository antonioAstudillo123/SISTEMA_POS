<?php

namespace App\Application\Producto\Services\ListarProductos;

class ListarProductosIn
{

    public function __construct(
        public ?string $criterioBusqueda,
        public int|string|null $categoria_id,
        public int|string|null $marca_id,
        public string $estado,
        public int $paginador = 10

    ) {}
}
