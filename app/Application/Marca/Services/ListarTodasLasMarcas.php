<?php

namespace App\Application\Marca\Services;

use App\Application\Marca\Repositories\MarcaRepository;
use App\Models\Marca;




class ListarTodasLasMarcas
{


    public function __construct(private MarcaRepository $repository) {}



    public function listarMarcas()
    {
        return $this->repository->listarMarcas();
    }
}
