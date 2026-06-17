<?php

namespace App\Application\Venta\Services;

use App\Application\Venta\Repositories\VentaRepository;

class ObtenerDetalleVenta
{

    public function __construct(private VentaRepository $ventaRepository) {}

    public function ejecutar(int $idVenta)
    {
        return $this->ventaRepository->obtenerDetalleVentaPorId($idVenta);
    }
}
