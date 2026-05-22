<?php

namespace App\Application\Caja\UseCases\AperturarCaja;

enum AperturarCajaResultado: int
{
    case CAJA_APERTURADA = 1;
    case YA_EXISTE_CAJA_ABIERTA = 2;
    case MONTO_INVALIDO = 3;
    case ERROR_INESPERADO = 4;
}
