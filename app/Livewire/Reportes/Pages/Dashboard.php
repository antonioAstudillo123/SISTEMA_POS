<?php

namespace App\Livewire\Reportes\Pages;

use App\Application\Venta\Services\Reportes\CalcularProductosVendidos;
use App\Application\Venta\Services\Reportes\CalcularTicketPromedio;
use App\Application\Venta\Services\Reportes\CalcularTotalVendido;
use App\Application\Venta\Services\Reportes\CalcularVentasRealizadas;
use Livewire\Attributes\Computed;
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



    public function limpiar()
    {
        return $this->reset(['fechaInicio', 'fechaFin']);
    }
}
