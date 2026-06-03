<?php

namespace App\Application\Caja\Queries\HistorialCortes;

use App\Application\Caja\Repositories\CajaRepository;

class ConsultarInformeCortes
{



    public function __construct(private CajaRepository $cajaRepository) {}




    public function ejecutar(?string $fechaInicio, ?string $fechaFin)
    {
        return $this->cajaRepository->obtenerResumenHistorialCortes($fechaInicio, $fechaFin);
    }
}
