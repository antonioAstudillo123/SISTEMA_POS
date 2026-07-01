<?php

namespace App\Application\Almacen\Services;

use App\Application\Almacen\Repositories\MovimientosInventarioRepository;


class ObtenerMovimientosPaginadosService
{


    public function __construct(private MovimientosInventarioRepository $movimientoRepository) {}


    public function ejecutar(?string $fechaInicio, ?string $fechaFin,  string $tipoMovimiento = 'todos', int $paginador = 10)
    {
        $query = $this->movimientoRepository->queryBase();

        $query->when($tipoMovimiento !== 'todos', function ($query) use ($tipoMovimiento) {
            $query->where('tipo', $tipoMovimiento);
        });

        $fechas = ($fechaInicio && $fechaFin);

        $query->when($fechas, function ($query) use ($fechaFin, $fechaInicio) {
            $query->whereDate('created_at', '>=', $fechaInicio)
                ->whereDate('created_at', '<=', $fechaFin);
        });

        return $query->with(['producto', 'venta', 'usuario'])->latest()->paginate($paginador);
    }
}
