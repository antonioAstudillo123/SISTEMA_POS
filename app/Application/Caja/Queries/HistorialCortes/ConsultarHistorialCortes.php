<?php


namespace App\Application\Caja\Queries\HistorialCortes;

use App\Application\Caja\Repositories\CajaRepository;

class ConsultarHistorialCortes
{
    public function __construct(private CajaRepository $cajaRepository) {}





    public function ejecutar(?string $fechaInicio, ?string $fechaFin, int $porPagina = 10)
    {

        return $this->cajaRepository->obtenerCortesCerradosPaginados($fechaInicio, $fechaFin, $porPagina);
    }
}
