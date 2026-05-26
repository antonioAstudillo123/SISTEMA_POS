<?php


namespace App\Application\Caja\UseCases\CerrarCaja;

use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaResultado;


class CerrarCajaOut
{


    public function __construct(public CerrarCajaResultado $tipoSalida, public string $mensaje, public ?array $data) {}
}
