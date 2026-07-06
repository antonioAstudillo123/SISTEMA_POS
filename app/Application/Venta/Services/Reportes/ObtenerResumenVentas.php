<?php

namespace App\Application\Venta\Services\Reportes;

use App\Application\Venta\Repositories\VentaDetalleRepository;
use App\Application\Venta\Repositories\VentaRepository;
use Illuminate\Database\Eloquent\Builder;


class ObtenerResumenVentas
{
    private Builder $query;

    public function __construct(private VentaRepository $ventaRepository, private ?string $fechaInicio, private ?string $fechaFin)
    {
        $this->query = $this->obtenerQueryBase();
        $this->query = $this->aplicarFiltroFechas($this->query);
    }



    public function calcularTicketPromedio()
    {
        return $this->ventaRepository->obtenerTicketPromedio($this->query);
    }


    public function ventasPorDia()
    {

        return $this->ventaRepository->ventasPorDia($this->query);
    }


    public function calcularTotalVendido()
    {

        return $this->ventaRepository->obtenerTotalVendido($this->query);
    }


    public function obtenerVentasRealizadas()
    {
        return $this->ventaRepository->obtenerVentasRealizadas($this->query);
    }


    public function calcularProductosVendidos()
    {

        $query = app(VentaDetalleRepository::class)->queryBase();

        $query = $this->aplicarFiltroFechas($query);

        return app(VentaDetalleRepository::class)->calcularProductosVendidos($query);
    }



    public function resumenMetodosDePago()
    {
        return $this->ventaRepository->resumenMetodosDePago($this->query);
    }


    public function obtenerUltimasVentas(?int $cantidad = 3)
    {
        return $this->ventaRepository->obtenerUltimasVentas($cantidad);
    }



    private function obtenerQueryBase()
    {
        return  $this->ventaRepository->queryBase();
    }


    private function aplicarFiltroFechas(Builder $query)
    {
        $fechas = $this->fechaInicio && $this->fechaFin;

        if ($fechas) {
            $query->whereDate('created_at', '>=', $this->fechaInicio)
                ->whereDate('created_at', '<=', $this->fechaFin);
        }


        return $query;
    }
}
