<?php

namespace App\Application\Venta\Repositories;

use App\Application\Venta\Services\FiltroHistorialVentas;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Builder;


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


        if ($in->folio) {

            $query->where('folio', 'like', '%' . $in->folio . '%');
        } else {
            $filtroFechas = $in->fechaInicio && $in->fechaFin;

            $query->when($filtroFechas, function ($query) use ($in) {
                $query->whereBetween('created_at', [$in->fechaInicio, $in->fechaFin]);
            });
        }



        return $query->paginate($in->paginador);
    }



    public function obtenerResumenVentas(string $fechaInicio, string $fechaFin, string $folio)
    {
        $query =  $this->modelo::selectRaw('
            COUNT(*) as ventas_registradas,
            SUM(total) as total_vendido,
            SUM(total) / COUNT(*) as ticket_promedio,
            SUM(descuento) as total_descuentos
        ');

        if ($folio) {

            $query->where('folio', 'like', '%' . $folio . '%');
        } else {
            $filtroFechas = $fechaInicio && $fechaFin;


            $query->when($filtroFechas, function ($query) use ($fechaInicio, $fechaFin) {
                return  $query->whereBetween('created_at', [$fechaInicio, $fechaFin]);
            });
        }


        return $query->first();
    }



    public function obtenerDetalleVentaPorId(int $ventaId)
    {
        return $this->modelo->with(['detallesVenta', 'usuario', 'caja'])->find($ventaId);
    }



    public function queryBase(): Builder
    {
        return $this->modelo->query();
    }


    public function obtenerTotalVendido(Builder $query)
    {
        return $query->sum('total');
    }


    public function obtenerVentasRealizadas(Builder $query)
    {
        return $query->count();
    }


    public function obtenerTicketPromedio(Builder $query)
    {
        return $query->avg('total');
    }



    public function ventasPorDia(Builder $query)
    {
        return $query
            ->selectRaw('DATE(created_at) as fecha')
            ->selectRaw('SUM(total) as total_vendido')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();
    }


    public function resumenMetodosDePago(Builder $query)
    {
        return $query
            ->selectRaw('metodo_pago')
            ->selectRaw('COUNT(*) as cantidad')
            ->groupBy('metodo_pago')
            ->get();
    }



    public function obtenerUltimasVentas(?int $cantidad = 5)
    {
        return $this->queryBase()->latest()
            ->limit($cantidad)
            ->get();
    }
}
