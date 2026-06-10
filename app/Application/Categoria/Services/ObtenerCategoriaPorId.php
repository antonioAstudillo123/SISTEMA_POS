<?php

namespace App\Application\Categoria\Services;

use App\Application\Categoria\Repositories\CategoriaRepository;

class ObtenerCategoriaPorId
{

    public function __construct(public CategoriaRepository $categoriaRepository) {}

    public function ejecutar(int $id)
    {

        return $this->categoriaRepository->obtenerCategoriaPorId($id);
    }
}
