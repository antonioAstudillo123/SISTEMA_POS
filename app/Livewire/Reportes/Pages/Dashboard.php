<?php

namespace App\Livewire\Reportes\Pages;

use App\Application\Caja\Services\Reportes\ObtenerDiferenciaCaja;
use App\Application\Caja\Services\Reportes\ObtenerVentasCajaActual;
use App\Application\Venta\Services\Reportes\CalcularProductosVendidos;
use App\Application\Venta\Services\Reportes\CalcularTicketPromedio;
use App\Application\Venta\Services\Reportes\CalcularTotalVendido;
use App\Application\Venta\Services\Reportes\CalcularVentasRealizadas;
use App\Application\Venta\Services\Reportes\VentasPorDia;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Dashboard extends Component
{

    public ?string $fechaInicio = null;
    public ?string $fechaFin = null;


    public function render()
    {
        return view('livewire.reportes.pages.dashboard');
    }


    #[Computed]
    public function totalVendido()
    {
        return app(CalcularTotalVendido::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }


    #[Computed]
    public function ventasRealizadas()
    {
        return app(CalcularVentasRealizadas::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }

    #[Computed]
    public function ticketPromedio()
    {
        return app(CalcularTicketPromedio::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }


    #[Computed]
    public function productosVendidos()
    {
        return app(CalcularProductosVendidos::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }


    #[Computed]
    public function ventaCajaActual()
    {
        return app(ObtenerVentasCajaActual::class)->ejecutar();
    }



    #[Computed]
    public function diferenciaCajas()
    {
        return app(ObtenerDiferenciaCaja::class)->ejecutar();
    }



    public function limpiar()
    {
        $this->reset(['fechaInicio', 'fechaFin']);
        $this->dispatch('actualizarVentasPorDia', ventas: $this->ventasPorDia());

        return;
    }


    public function ventasPorDia()
    {
        return app(VentasPorDia::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }

    public function aplicarFiltros(): void
    {
        $this->dispatch('actualizarVentasPorDia', ventas: $this->ventasPorDia());
    }
}
