<?php

namespace App\Application\Venta\Services\Reportes;

use App\Application\Venta\Repositories\VentaDetalleRepository;


class CalcularProductosVendidos
{

    public function __construct(private VentaDetalleRepository $detalleVentaRepository) {}



    public function ejecutar(?string $fechaInicio, ?string $fechaFin)
    {

        $query = $this->detalleVentaRepository->queryBase();

        $fechas = $fechaInicio && $fechaFin;



        if ($fechas) {
            $query->whereDate('created_at', '>=', $fechaInicio)
                ->whereDate('created_at', '<=', $fechaFin);
        }

        return $this->detalleVentaRepository->calcularProductosVendidos($query);
    }
}
