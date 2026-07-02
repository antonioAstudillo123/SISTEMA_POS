<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Almacen\Services\ObtenerMetricaHistorialMovimientos;
use App\Application\Almacen\Services\ObtenerMovimientoPorIdService;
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



    public bool $vistaDetalleModal = false;
    public string $tipoMovimientoM = '';
    public string $cantidadM = '';
    public  $fechaM = null;
    public string $productoNombreM = '';
    public string $skuM = '';
    public string $stockAnteriorM = '';
    public string $stockPosteriorM = '';
    public string $movimientoM = '';
    public string $motivoM = '';
    public string $usuarioM = '';
    public ?string $referenciaM = null;
    public ?string $observacionesM = null;
    public ?string $movimientoIdM = null;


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


    public function verDetalle(int $id)
    {
        $this->vistaDetalleModal = true;


        $movimiento = app(ObtenerMovimientoPorIdService::class)->ejecutar($id);

        $this->tipoMovimientoM = $movimiento->tipo;
        $this->cantidadM = $movimiento->cantidad;
        $this->fechaM = $movimiento->created_at;
        $this->productoNombreM = $movimiento->producto->nombre;
        $this->skuM = $movimiento->producto->sku;
        $this->stockAnteriorM = $movimiento->stock_anterior;
        $this->stockPosteriorM = $movimiento->stock_nuevo;
        $this->movimientoM = $movimiento->cantidad;
        $this->motivoM = $movimiento->motivo;
        $this->usuarioM = $movimiento->usuario->name;
        $this->referenciaM = $movimiento->venta->folio ?? 'N/D';
        $this->observacionesM = $movimiento->observacion;
        $this->movimientoIdM = $movimiento->id;
    }


    public function cerrarVerDetalle()
    {
        $this->vistaDetalleModal = false;
    }
}
