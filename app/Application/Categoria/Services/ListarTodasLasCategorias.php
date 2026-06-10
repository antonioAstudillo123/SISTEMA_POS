<?php

namespace App\Application\Categoria\Services;

use App\Application\Categoria\Repositories\CategoriaRepository;

class ListarTodasLasCategorias
{

    public function __construct(private CategoriaRepository $categoriaRepository) {}



    public function obtenerCategorias(string $buscador = '', int $paginador = 10)
    {
        return $this->categoriaRepository->listarTodasLasCategoriasPaginadas($buscador, $paginador);
    }
}
