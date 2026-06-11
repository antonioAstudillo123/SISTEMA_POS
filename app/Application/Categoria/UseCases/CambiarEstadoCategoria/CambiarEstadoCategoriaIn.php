<?php


namespace App\Application\Categoria\UseCases\CambiarEstadoCategoria;


class CambiarEstadoCategoriaIn
{


    public function __construct(public int $categoriaId, public bool $estado) {}
}
