<?php


namespace App\Application\Marca\Validators;

use App\Application\Marca\UseCases\RegistrarMarca\ResultadoRegistrarMarca;


final class NombreMarcaValidator
{

    public function validar(string $nombre): ?ResultadoRegistrarMarca
    {
        $nombre = trim($nombre);

        if ($nombre === '') {
            return ResultadoRegistrarMarca::NOMBRE_REQUERIDO;
        }

        if (mb_strlen($nombre) > 100) {
            return ResultadoRegistrarMarca::NOMBRE_DEMASIADO_LARGO;
        }

        return null;
    }
}
