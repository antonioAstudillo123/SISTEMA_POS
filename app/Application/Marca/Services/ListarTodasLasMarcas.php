<?php

namespace App\Application\Marca\Services;

use App\Application\Marca\Repositories\MarcaRepository;





class ListarTodasLasMarcas
{


    public function __construct(private MarcaRepository $repository) {}



    public function listarMarcas(string $buscador = '', int $paginador = 10)
    {
        return $this->repository->listarMarcas($buscador, $paginador);
    }
}
