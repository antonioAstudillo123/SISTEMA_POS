<?php

namespace App\Application\Venta\Services;

use App\Application\Venta\Repositories\VentaRepository;

class MetricaVenta
{

    public function __construct(private VentaRepository $ventaRepository) {}

    public function obtener(string $fechaInicio, string $fechaFin, string $folio)
    {
        return $this->ventaRepository->obtenerResumenVentas($fechaInicio, $fechaFin, $folio);
    }
}
