<?php

namespace App\Application\Venta\Services;

use App\Application\Venta\Repositories\VentaRepository;
use App\Application\Venta\Services\FiltroHistorialVentas;

class ConsultaVenta
{

    public function __construct(private VentaRepository $ventaRepository) {}

    public function consultar(FiltroHistorialVentas $in)
    {
        return $this->ventaRepository->obtenerHistorialVentas($in);
    }
}
