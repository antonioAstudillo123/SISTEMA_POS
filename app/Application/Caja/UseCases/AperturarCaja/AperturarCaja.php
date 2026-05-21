<?php

namespace App\Application\Caja\UseCases\AperturarCaja;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaIn;

class AperturarCaja
{


    public function __construct(private CajaRepository $cajaRepository) {}




    public function ejecutar(AperturarCajaIn $in) {}
}
