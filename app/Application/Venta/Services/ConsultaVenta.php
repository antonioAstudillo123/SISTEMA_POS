<?php

namespace App\Application\Venta\Services;

use App\Application\Venta\Repositories\VentaRepository;
use App\Application\Venta\Services\FiltroHistorialVentas;
use Carbon\Carbon;

class ConsultaVenta
{

    public function __construct(private VentaRepository $ventaRepository) {}

    public function consultar(FiltroHistorialVentas $in)
    {
        if ($in->fechaInicio && $in->fechaFin) {
            if (!$this->fechaInicioMenorAFechaFin($in->fechaInicio, $in->fechaFin)) {
                return null;
            }
        }

        return $this->ventaRepository->obtenerHistorialVentas($in);
    }


    private function fechaInicioMenorAFechaFin(string $fechaInicio, string $fechaFin)
    {

        $inicio = Carbon::parse($fechaInicio);
        $fin = Carbon::parse($fechaFin);

        if ($fin->gt($inicio)) {
            return  false;
        }

        return true;
    }
}
