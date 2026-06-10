<?php

namespace App\Application\Categoria\Validators;

enum ResultadoValidacionNombreCategoria
{
    case NOMBRE_REQUERIDO;
    case NOMBRE_DEMASIADO_LARGO;
    case NOMBRE_CORRECTO;
}
