<?php


namespace App\Application\Categoria\Validators;


class NombreCategoriaValidator
{


    public function validar(string $nombre): ResultadoValidacionNombreCategoria
    {

        $nombre = trim($nombre);


        if (strlen($nombre) > 100) {
            return ResultadoValidacionNombreCategoria::NOMBRE_DEMASIADO_LARGO;
        }


        if (empty($nombre)) {
            return ResultadoValidacionNombreCategoria::NOMBRE_REQUERIDO;
        }


        return ResultadoValidacionNombreCategoria::NOMBRE_CORRECTO;
    }
}
