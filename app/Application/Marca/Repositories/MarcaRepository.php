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

    public function existeCampo(string $nombreCampo,   string $valor): bool
    {
        return $this->modelo->where($nombreCampo, $valor)->exists();
    }


    public function existeMarcaConNombre(string $marca): bool
    {
        return $this->modelo->query()->whereRaw('LOWER(marca) = ?', [$marca])
            ->exists();
    }

    public function crearMarca(array $data): ?Marca
    {
        return $this->modelo->create($data);
    }


    public function listarMarcas(int $paginador = 10)
    {
        return $this->modelo->query()->orderBy('marca')->paginate($paginador);
    }
}
