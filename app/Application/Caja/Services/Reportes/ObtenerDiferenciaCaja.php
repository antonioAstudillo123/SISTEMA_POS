<?php

namespace App\Application\Caja\Services\Reportes;

use App\Application\Caja\Repositories\CajaRepository;

class ObtenerDiferenciaCaja
{

    public function __construct(private CajaRepository $cajaRepository) {}


    public function ejecutar()
    {
        return $this->cajaRepository->obtenerDiferenciaCajasCerradas();
    }
}
