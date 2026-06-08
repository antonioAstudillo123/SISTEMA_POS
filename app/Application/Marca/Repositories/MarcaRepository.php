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


    public function listarMarcas(string $buscador = '', int $paginador = 10)
    {

        $query = $this->modelo->query();


        $query->when($buscador, function ($query) use ($buscador) {
            $query->where('marca', 'like', '%' . $buscador . '%');
        });

        return $query->orderBy('marca')->paginate($paginador);
    }


    public function existeMarcaConNombreDistintoId(string $nombre, int $marcaId): bool
    {

        return  $this->modelo->query()->where('marca', $nombre)->where('id', '<>', $marcaId)->exists();
    }

    public function obtenerMarca(int $id): ?Marca
    {
        return $this->modelo->find($id);
    }


    public function actualizarMarca(array $data, int $id): ?Marca
    {
        $marca = $this->obtenerMarca($id);

        if (is_null($marca)) {
            return null;
        }


        $result = $marca->update($data);


        if (!$result) {
            return null;
        }

        return $marca;
    }
}
