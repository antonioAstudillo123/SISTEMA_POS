<?php

namespace App\Application\Almacen\Services\Reportes;

use App\Application\Almacen\Repositories\MovimientosInventarioRepository;
use Illuminate\Database\Eloquent\Builder;

class ResumenMovimientosInventario
{

    private $query;

    public function __construct(private MovimientosInventarioRepository $movimientosRepository, private ?string $fechaInicio, private ?string $fechaFin)
    {
        $this->query = $this->obtenerQueryBase();
        $this->query = $this->aplicarFiltroFechas($this->query);
    }


    public function movimientosInventario()
    {
        return $this->movimientosRepository->obtenerResumenMovimientos($this->query);
    }



    private function obtenerQueryBase()
    {
        return  $this->movimientosRepository->queryBase();
    }


    private function aplicarFiltroFechas(Builder $query)
    {
        $fechas = $this->fechaInicio && $this->fechaFin;

        if ($fechas) {
            $query->whereDate('created_at', '>=', $this->fechaInicio)
                ->whereDate('created_at', '<=', $this->fechaFin);
        }


        return $query;
    }
}
