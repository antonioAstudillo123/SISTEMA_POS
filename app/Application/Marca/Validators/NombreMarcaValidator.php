<?php


namespace App\Application\Marca\Validators;

use App\Application\Marca\Validators\ResultadoValidacionNombreMarca;




final class NombreMarcaValidator
{

    public function validar(string $nombre): ?ResultadoValidacionNombreMarca
    {
        $nombre = trim($nombre);

        if ($nombre === '') {
            return ResultadoValidacionNombreMarca::NOMBRE_REQUERIDO;
        }

        if (mb_strlen($nombre) > 100) {
            return ResultadoValidacionNombreMarca::NOMBRE_DEMASIADO_LARGO;
        }

        return null;
    }
}
