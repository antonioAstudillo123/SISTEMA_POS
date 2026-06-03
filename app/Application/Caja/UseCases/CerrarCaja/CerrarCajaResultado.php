<?php

namespace App\Application\Caja\UseCases\CerrarCaja;


enum CerrarCajaResultado: int
{
    case CAJA_CERRADA_EXITOSAMENTE = 1;
    case NO_HAY_CAJA_ABIERTA = 2;
    case CONTEO_FISICO_INVALIDO = 3;
    case ERROR = 4;
    case MONTO_FISICO_EN_CERO_PERO_HABIA_VENTAS = 5;
}
