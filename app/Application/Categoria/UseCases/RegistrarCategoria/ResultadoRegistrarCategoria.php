<?php

namespace App\Application\Categoria\UseCases\RegistrarCategoria;


enum ResultadoRegistrarCategoria
{
    case CATEGORIA_REGISTRADA;
    case NOMBRE_REQUERIDO;
    case NOMBRE_DEMASIADO_LARGO;
    case CATEGORIA_YA_EXISTE;
    case ERROR_AL_REGISTRAR;
}
