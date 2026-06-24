<?php

namespace App\Application\Almacen\Repositories;

use App\Models\MovimientoInventario;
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
        return $this->modelo->query()->latest()->take(10)->where('tipo', Str::upper($tipo))->with('producto')->get();
    }
}


/**
 * 
 * Producto::latest()->take(10)->get();
 */
