<?php

namespace App\Application\Almacen\Services;

use App\Application\Almacen\Repositories\MovimientosInventarioRepository;

class ObtenerUltimosMovimientosAlmacen
{
    public function __construct(private MovimientosInventarioRepository $movimientosRepository) {}


    public function ejecutar(string $tipoMovimiento, int $registros = 10)
    {
        return $this->movimientosRepository->obtenerUltimosMovimientosPorTipo($tipoMovimiento, $registros);
    }
}
