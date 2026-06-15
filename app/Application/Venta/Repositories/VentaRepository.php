<?php

namespace App\Application\Venta\Repositories;

use App\Application\Venta\Services\FiltroHistorialVentas;
use App\Models\Venta;

class VentaRepository
{

    public function __construct(private Venta $modelo) {}

    public function guardar(Venta $venta): Venta
    {
        $venta->save();
        return $venta;
    }


    public function obtenerTotalVentasEfectivoPorCajaId(int $cajaId): float
    {
        return $this->modelo->query()->where('caja_id', $cajaId)->sum('total');
    }




    public function obtenerHistorialVentas(FiltroHistorialVentas $in)
    {
        $query = $this->modelo->query();


        $query->when($in->folio, function ($query) use ($in) {
            return  $query->where('folio', 'like', '%' . $in->folio . '%');
        });

        $filtroFechas = $in->fechaInicio && $in->fechaFin;


        $query->when($filtroFechas, function ($query) use ($in) {
            return  $query->whereBetween('created_at', [$in->fechaInicio, $in->fechaFin]);
        });


        return $query->paginate($in->paginador);
    }
}
