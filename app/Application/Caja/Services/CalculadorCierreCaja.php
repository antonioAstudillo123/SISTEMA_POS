<?php

namespace App\Application\Caja\Services;


class CalculadorCierreCaja
{



    public function calcularMontoEsperado(float $montoInicial, float $totalVentas): float
    {
        return $montoInicial + $totalVentas;
    }


    public function calcularDiferencia(float $totalVentas, float $montoFisico): float
    {
        return $montoFisico -  $totalVentas;
    }
}
