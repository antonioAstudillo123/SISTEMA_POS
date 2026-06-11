<?php

namespace App\Application\Categoria\UseCases\CambiarEstadoCategoria;


class CambiarEstadoCategoriaOut
{

    public const CATEGORIA_NO_ENCONTRADA = 1;
    public const ERROR_ACTUALIZAR_CATEGORIA = 2;
    public const CATEGORIA_ACTUALIZADA = 3;

    public function __construct(public int $tipoSalida, public ?int $categoriaId) {}
}
