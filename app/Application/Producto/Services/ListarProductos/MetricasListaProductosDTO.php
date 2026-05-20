<?php

namespace App\Application\Producto\Services\ListarProductos;

class MetricasListaProductosDTO
{


    public function __construct(
        public int $totalProductos,
        public int $productosActivos,
        public int $productosInactivos,
        public int $productosStockBajo
    ) {}
}
