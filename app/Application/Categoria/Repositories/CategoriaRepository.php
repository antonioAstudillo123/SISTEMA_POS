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


    public function obtenerCategoriaPorId(int $categoriaId): ?Categoria
    {
        return $this->modelo->find($categoriaId);
    }


    public function existeCategoriaConNombreDistintoId(string $nombre, int $id): bool
    {
        return  $this->modelo->query()->where('categoria', $nombre)->where('id', '<>', $id)->exists();
    }



    public function actualizarCategoria(array $data, int $id): ?Categoria
    {
        $categoria = $this->modelo->find($id);

        if (is_null($categoria)) {
            return null;
        }


        $result = $categoria->update($data);


        if (!$result) {
            return null;
        }

        return $categoria;
    }
}
