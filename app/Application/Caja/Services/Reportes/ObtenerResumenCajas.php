<?php

namespace App\Application\Caja\Services\Reportes;

use App\Application\Caja\Repositories\CajaRepository;


class ObtenerResumenCajas
{
    public function __construct(private CajaRepository $cajaRepository) {}


    public function obtenerDiferenciaCaja()
    {
        return $this->cajaRepository->obtenerDiferenciaCajasCerradas();
    }


    public function obtenerVentasCajaActual()
    {
        $query = $this->cajaRepository->queryBase();

        $query->join('ventas as v', 'v.caja_id', '=', 'cajas.id')
            ->where('cajas.estatus', 'ABIERTA');


        return $this->cajaRepository->calcularTotalVentaCajaActual($query);
    }
}
