<?php

namespace App\Application\Marca\UseCases\CambiarEstadoMarca;

class CambiarEstadoMarcaOut
{

    public const MARCA_NO_ENCONTRADA = 1;
    public const ERROR_ACTUALIZAR_MARCA = 2;
    public const MARCA_ACTUALIZADA = 3;


    public function __construct(public int $tipoSalida, public ?int $idMarca) {}
}
