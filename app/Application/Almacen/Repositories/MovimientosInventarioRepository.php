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


    public function obtenerUltimosMovimientosPorTipo(string $tipo, int $cantidad): Collection
    {
        return $this->queryBase()->latest()->take($cantidad)->where('tipo', Str::upper($tipo))->with('producto')->get();
    }


    public function queryBase(): Builder
    {
        return $this->modelo->query();
    }


    public function obtenerResumenMovimientos(Builder $query)
    {
        return $query
            ->selectRaw("
        COUNT(*) AS movimientos_totales,
        SUM(CASE WHEN tipo = 'AJUSTE' THEN 1 ELSE 0 END) AS total_ajustes,
        SUM(CASE WHEN tipo = 'ENTRADA' THEN 1 ELSE 0 END) AS total_entradas,
        SUM(CASE WHEN tipo = 'SALIDA' THEN 1 ELSE 0 END) AS total_salidas
    ")
            ->first();
    }



    public function obtenerMovimientoPorId(int $id): MovimientoInventario
    {
        return $this->queryBase()->where('id', $id)->with(['producto', 'venta', 'usuario'])->first();
    }
}
