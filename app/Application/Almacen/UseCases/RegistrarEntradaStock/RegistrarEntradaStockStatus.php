<?php

namespace App\Application\Almacen\UseCases\RegistrarEntradaStock;


enum RegistrarEntradaStockStatus: string
{
    case ENTRADA_REGISTRADA = 'entrada_registrada';

    case PRODUCTO_NO_ENCONTRADO = 'producto_no_encontrado';

    case MOTIVO_ENTRADA_INVALIDO = 'motivo_entrada_invalido';

    case CANTIDAD_INVALIDA = 'cantidad_invalida';

    case ERROR_REGISTRAR_ENTRADA = 'error_registrar_entrada';
}
