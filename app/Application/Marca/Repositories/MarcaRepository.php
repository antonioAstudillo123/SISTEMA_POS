<?php

namespace App\Application\Marca\Repositories;

use App\Models\Marca;
use Illuminate\Support\Collection;

class MarcaRepository
{



    public function __construct(private Marca $modelo) {}


    public function listarActivas(): Collection
    {
        return $this->modelo->activos()->orderBy('marca')->get();
    }
}
