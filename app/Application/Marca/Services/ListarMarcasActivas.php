<?php

namespace App\Application\Marca\Services;

use App\Application\Marca\Repositories\MarcaRepository;


class ListarMarcasActivas
{

    public function __construct(private MarcaRepository $repository) {}

    public function listarActivas()
    {
        return $this->repository->listarActivas();
    }
}
