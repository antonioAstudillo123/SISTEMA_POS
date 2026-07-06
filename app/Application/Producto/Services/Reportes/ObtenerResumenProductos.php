<?php

namespace App\Application\Producto\Services\Reportes;


use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Venta\Repositories\VentaDetalleRepository;

class ObtenerResumenProductos
{
    public function __construct(private VentaDetalleRepository $ventaDetalleRepository) {}


    public function ejecutar(?string $fechaInicio, ?string $fechaFin)
    {

        $query = $this->ventaDetalleRepository->queryBase();


        $fechas = $fechaInicio && $fechaFin;


        if ($fechas) {
            $query->whereDate('created_at', '>=', $fechaInicio)
                ->whereDate('created_at', '<=', $fechaFin);
        }

        return $this->ventaDetalleRepository->obtenerProductosMasVendidos($query);
    }



    public function productosConStockBajo(?int $stockBajo = 10, ?int $paginador = 10)
    {
        return app(ProductoRepository::class)->obtenerProductosConStockBajo($stockBajo,  $paginador);
    }
}
