<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Almacen\Services\ObtenerMetricaHistorialMovimientos;
use App\Application\Almacen\Services\ObtenerMovimientosService;
use App\Exports\MovimientosInventarioExport;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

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
        return app(ObtenerMovimientosService::class)->ejecutar($this->fechaInicio, $this->fechaFin, $this->tipoMovimiento, 4)->paginate(10);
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


    public function exportarHistorial()
    {
        return Excel::download(
            new MovimientosInventarioExport(
                $this->fechaInicio,
                $this->fechaFin,
                $this->tipoMovimiento
            ),
            'historial-movimientos.xlsx'
        );
    }
}
