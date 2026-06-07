<?php

namespace App\Application\Marca\UseCases\RegistrarMarca;


enum ResultadoRegistrarMarca
{
    case MARCA_REGISTRADA;
    case NOMBRE_REQUERIDO;
    case NOMBRE_DEMASIADO_LARGO;
    case MARCA_YA_EXISTE;
    case ERROR_AL_REGISTRAR;
}
