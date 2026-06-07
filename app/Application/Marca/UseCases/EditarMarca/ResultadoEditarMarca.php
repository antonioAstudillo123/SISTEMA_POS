<?php

namespace App\Application\Marca\UseCases\EditarMarca;


enum ResultadoEditarMarca
{
    case MARCA_ACTUALIZADA;
    case NOMBRE_REQUERIDO;
    case NOMBRE_DEMASIADO_LARGO;
    case MARCA_YA_EXISTE;
    case ERROR_AL_REGISTRAR;
}
