<?php

namespace App\Application\Marca\Validators;

enum ResultadoValidacionNombreMarca
{
    case NOMBRE_REQUERIDO;
    case NOMBRE_DEMASIADO_LARGO;
}
