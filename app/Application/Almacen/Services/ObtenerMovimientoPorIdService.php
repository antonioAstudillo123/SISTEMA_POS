<?php

namespace App\Application\Almacen\Services;

use App\Application\Almacen\Repositories\MovimientosInventarioRepository;

class ObtenerMovimientoPorIdService
{


    public function __construct(private MovimientosInventarioRepository $movimientoRepository) {}



    public function ejecutar(int $movimientoId)
    {
        return $this->movimientoRepository->obtenerMovimientoPorId($movimientoId);
    }
}
