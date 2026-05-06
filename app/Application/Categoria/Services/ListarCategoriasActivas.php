<?php

namespace App\Application\Categoria\Services;

use App\Application\Categoria\Repositories\CategoriaRepository;
use Illuminate\Support\Collection;

class ListarCategoriasActivas
{

    public function __construct(private CategoriaRepository $repository) {}

    public function listarActivas(): Collection
    {
        return $this->repository->listarCategoriasActivas();
    }
}
