<?php

namespace App\Application\Producto\Services\ListarProductos;

use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\ListarProductos\MetricasListaProductosDTO;


class ObtenerMetricasListaProductosService
{


    public function __construct(private ProductoRepository $productoRepository) {}


    public function ejecutar(): MetricasListaProductosDTO
    {
        $producto =  $this->productoRepository->obtenerMetricasListaProductos();
        return new MetricasListaProductosDTO($producto->total_productos, $producto->productos_activos, $producto->productos_inactivos, $producto->productos_stock_bajo);
    }
}
