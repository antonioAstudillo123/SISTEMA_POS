<?php

namespace App\Livewire\Ventas\Pages;

use App\Application\Venta\Services\ConsultaVenta;
use App\Application\Venta\Services\FiltroHistorialVentas;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class HistorialVentas extends Component
{
    use WithPagination;
    public string $folio = '';
    public string $fechaInicio = '';
    public string $fechaFin = '';



    public function render()
    {
        return view('livewire.ventas.pages.historial-ventas');
    }


    #[Computed]
    public function ventas()
    {
        $in = new FiltroHistorialVentas($this->fechaInicio, $this->fechaFin, $this->folio, 10);
        return app(ConsultaVenta::class)->consultar($in);
    }


    public function limpiarFiltros()
    {
        $this->reset(['folio', 'fechaInicio', 'fechaFin']);
    }


    public function buscarVentas()
    {
        $this->resetPage();
    }
}
