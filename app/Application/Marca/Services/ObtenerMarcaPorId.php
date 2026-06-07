<?php

namespace App\Application\Marca\Services;

use App\Application\Marca\Repositories\MarcaRepository;

class ObtenerMarcaPorId
{


    public function __construct(private MarcaRepository $marcaRepository) {}

    public function obtenerMarca(int $id)
    {
        return $this->marcaRepository->obtenerMarca($id);
    }
}
