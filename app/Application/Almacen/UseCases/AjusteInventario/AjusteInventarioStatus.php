<?php

namespace App\Application\Almacen\UseCases\AjusteInventario;

enum AjusteInventarioStatus
{
    case SUCCESS;
    case PRODUCTO_NO_ENCONTRADO;
    case MOTIVO_AJUSTE_INVALIDO;
    case STOCK_FISICO_INVALIDO;
    case AJUSTE_SIN_DIFERENCIAS;
    case ERROR_AL_REGISTRAR_AJUSTE;
}
