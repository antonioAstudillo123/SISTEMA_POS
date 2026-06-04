<?php

namespace App\Livewire\Cajas\Pages;

use App\Application\Caja\Queries\HistorialCortes\ConsultarCortePorId;
use App\Application\Caja\Queries\HistorialCortes\ConsultarHistorialCortes;
use App\Application\Caja\Queries\HistorialCortes\ConsultarInformeCortes;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class HistorialCortes extends Component
{
    use WithPagination;

    public string $fechaInicio = '';
    public string $fechaFin = '';



    public function render()
    {
        return view('livewire.cajas.pages.historial-cortes');
    }


    #[Computed]
    public function cajasCerradas()
    {
        return app(ConsultarHistorialCortes::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }


    #[Computed]
    public function informeCajasCerras()
    {
        return app(ConsultarInformeCortes::class)->ejecutar($this->fechaInicio, $this->fechaFin);
    }

    public function limpiarFiltros()
    {
        $this->fechaFin = '';
        $this->fechaInicio = '';
    }

    public function establecerDataCajaDetalle(int $idCaja)
    {
        return app(ConsultarCortePorId::class)->ejecutar($idCaja);
    }
}
