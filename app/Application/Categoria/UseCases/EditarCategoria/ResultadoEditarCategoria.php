<?php

namespace App\Application\Categoria\UseCases\EditarCategoria;


enum ResultadoEditarCategoria
{
    case CATEGORIA_ACTUALIZADA;
    case NOMBRE_REQUERIDO;
    case NOMBRE_DEMASIADO_LARGO;
    case CATEGORIA_YA_EXISTE;
    case ERROR_AL_REGISTRAR;
}
