<?php

namespace App\Application\Caja\UseCases\CerrarCaja;


class CerrarCajaIn
{


    public function __construct(public float $conteoFisico, public string $observacionesCierre, public string $usuario__cierre_id) {}
}
