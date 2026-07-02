<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Almacen\Services\ObtenerMetricaHistorialMovimientos;
use App\Application\Almacen\Services\ObtenerMovimientosPaginadosService;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class HistorialMovimientos extends Component
{
    use WithPagination;

    public ?string $fechaInicio = null;
    public ?string $fechaFin = null;
    public ?string $tipoMovimiento = 'todos';

    public function render()
    {
        return view('livewire.almacen.pages.historial-movimientos');
    }


    #[Computed]
    public function movimientos()
    {
        return app(ObtenerMovimientosPaginadosService::class)->ejecutar($this->fechaInicio, $this->fechaFin, $this->tipoMovimiento, 4);
    }


    #[Computed]
    public function metricas()
    {
        return app(ObtenerMetricaHistorialMovimientos::class)->ejecutar($this->fechaInicio, $this->fechaFin, $this->tipoMovimiento);
    }



    public function limpiarFiltros()
    {
        return $this->reset(['fechaInicio', 'fechaFin', 'tipoMovimiento']);
    }


    public function updatedTipoMovimiento()
    {
        $this->resetPage();
    }


    public function updatedFechaInicio()
    {
        $this->resetPage();
    }


    public function updatedFechaFin()
    {
        $this->resetPage();
    }
}
