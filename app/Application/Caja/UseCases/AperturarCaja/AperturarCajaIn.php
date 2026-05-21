<?php

namespace App\Application\Caja\UseCases\AperturarCaja;

class AperturarCajaIn
{


    public function __construct(public float $montoInicial, public string $observacionesApertura) {}
}
