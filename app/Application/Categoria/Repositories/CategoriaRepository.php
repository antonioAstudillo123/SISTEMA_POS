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


    public function existeCategoriaConNombre(string $marca): bool
    {
        return $this->modelo->query()->whereRaw('LOWER(categoria) = ?', [$marca])
            ->exists();
    }


    public function crear(array $data): Categoria
    {
        return $this->modelo->create($data);
    }


    public function listarTodasLasCategoriasPaginadas(string $buscador, int $paginador)
    {
        $query = $this->modelo->query();


        $query->when($buscador, function ($query) use ($buscador) {
            $query->where('categoria', 'LIKE', '%' . $buscador . '%');
        });

        $query->orderBy('categoria', 'asc');


        return $query->paginate($paginador);
    }
}
