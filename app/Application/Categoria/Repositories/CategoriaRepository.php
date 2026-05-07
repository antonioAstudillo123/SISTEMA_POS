<?php

namespace App\Application\Categoria\Repositories;

use App\Models\Categoria;
use Illuminate\Support\Collection;

class CategoriaRepository
{

    public function __construct(private Categoria $modelo) {}


    public function listarCategoriasActivas(): Collection
    {
        return $this->modelo->activos()->orderBy('categoria')->get();
    }

    public function existeCampo(string $nombreCampo,   string $valor): bool
    {
        return $this->modelo->where($nombreCampo, $valor)->exists();
    }
}
