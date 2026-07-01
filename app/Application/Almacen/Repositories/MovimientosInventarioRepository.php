<?php

namespace App\Application\Almacen\Repositories;

use App\Models\MovimientoInventario;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class MovimientosInventarioRepository
{
    public function __construct(private MovimientoInventario $modelo) {}


    public function registrarMovimiento(array $data): ?MovimientoInventario
    {
        return $this->modelo->create($data);
    }


    public function obtenerUltimosMovimientosPorTipo(string $tipo, int $cantidad = 5): Collection
    {
        return $this->queryBase()->latest()->take($cantidad)->where('tipo', Str::upper($tipo))->with('producto')->get();
    }


    public function queryBase(): Builder
    {
        return $this->modelo->query();
    }
}
