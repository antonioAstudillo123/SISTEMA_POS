<?php

namespace App\Livewire\Reportes\Pages;


use App\Application\Almacen\Services\Reportes\ResumenMovimientosInventario;
use App\Application\Caja\Services\Reportes\ObtenerResumenCajas;
use App\Application\Producto\Services\Reportes\ObtenerResumenProductos;
use App\Application\Venta\Services\Reportes\ObtenerResumenVentas;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public ?string $fechaInicio = null;
    public ?string $fechaFin = null;


    public function render()
    {
        return view('livewire.reportes.pages.dashboard');
    }


    #[Computed]
    public function totalVendido()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->calcularTotalVendido();
    }


    #[Computed]
    public function ultimasVentas()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->obtenerUltimasVentas();
    }


    #[Computed]
    public function ventasRealizadas()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->obtenerVentasRealizadas();
    }

    #[Computed]
    public function ticketPromedio()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->calcularTicketPromedio();
    }


    #[Computed]
    public function productosStockBajo()
    {
        return app(ObtenerResumenProductos::class)->productosConStockBajo(5, 3);
    }


    #[Computed]
    public function productosVendidos()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->calcularProductosVendidos();
    }


    #[Computed]
    public function ventaCajaActual()
    {
        return app(ObtenerResumenCajas::class)->obtenerVentasCajaActual();
    }



    #[Computed]
    public function diferenciaCajas()
    {
        return app(ObtenerResumenCajas::class)->obtenerDiferenciaCaja();
    }



    public function limpiar()
    {
        $this->reset(['fechaInicio', 'fechaFin']);
        $this->dispatch('actualizarVentasPorDia', ventas: $this->ventasPorDia());
        $this->dispatch('actualizarProductoMasVendido', productos: $this->productosMasVendidos());
        $this->dispatch('actualizarMetodosDePagoChart', metodos: $this->resumenMetodosDePago());
        $this->dispatch('actualizarMovimientosInventarioChart', movimientos: $this->obtenerResumenMovimientosInventario());

        return;
    }


    public function ventasPorDia()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->ventasPorDia();
    }

    public function aplicarFiltros(): void
    {

        $this->dispatch('actualizarVentasPorDia', ventas: $this->ventasPorDia());
        $this->dispatch('actualizarProductoMasVendido', productos: $this->productosMasVendidos());
        $this->dispatch('actualizarMetodosDePagoChart', metodos: $this->resumenMetodosDePago());
        $this->dispatch('actualizarMovimientosInventarioChart', movimientos: $this->obtenerResumenMovimientosInventario());
    }


    public function productosMasVendidos()
    {
        return app(ObtenerResumenProductos::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }


    public function resumenMetodosDePago()
    {
        return app()->make(
            ObtenerResumenVentas::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->resumenMetodosDePago();
    }


    public function obtenerResumenMovimientosInventario()
    {
        return app()->make(
            ResumenMovimientosInventario::class,
            [
                'fechaInicio' => $this->fechaInicio,
                'fechaFin' => $this->fechaFin,
            ]
        )->movimientosInventario();
    }
}
