<?php

namespace App\Livewire\Ventas\Pages;

use App\Application\Venta\Services\ConsultaVenta;
use App\Application\Venta\Services\FiltroHistorialVentas;
use App\Application\Venta\Services\MetricaVenta;
use App\Application\Venta\Services\ObtenerDetalleVenta;
use App\Livewire\Forms\Ventas\DetalleVentaForm;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class HistorialVentas extends Component
{
    use WithPagination;
    public string $folio = '';
    public string $fechaInicio = '';
    public string $fechaFin = '';
    public bool $mostrarVistaDetalle = false;
    public DetalleVentaForm $form;


    public function render()
    {
        return view('livewire.ventas.pages.historial-ventas');
    }


    #[Computed]
    public function ventas()
    {
        $in = new FiltroHistorialVentas($this->fechaInicio, $this->fechaFin, trim($this->folio), 10);

        return app(ConsultaVenta::class)->consultar($in);
    }


    #[Computed]
    public function metricas()
    {
        return app(MetricaVenta::class)->obtener($this->fechaInicio, $this->fechaFin, trim($this->folio))->toArray();
    }



    public function limpiarFiltros()
    {
        $this->reset(['folio', 'fechaInicio', 'fechaFin']);
    }


    public function buscarVentas()
    {
        $this->resetPage();
    }


    public function verDetalle(int $id)
    {
        $this->mostrarVistaDetalle = true;

        $detalle = app(ObtenerDetalleVenta::class)->ejecutar($id);

        $this->form->folio = $detalle->folio;
        $this->form->fecha = $detalle->created_at;
        $this->form->metodoPago = $detalle->metodo_pago;
        $this->form->caja = $detalle->caja->id;
        $this->form->cajero = $detalle->usuario->name;
        $this->form->productos = $detalle->detallesVenta->toArray();
        $this->form->subtotal = $detalle->subtotal;
        $this->form->descuento = $detalle->descuento;
        $this->form->total = $detalle->total;
        $this->form->montoRecibido = $detalle->monto_recibido;
        $this->form->cambio = $detalle->cambio;
    }


    public function cerrarVerDetalle()
    {
        $this->mostrarVistaDetalle = false;
    }
}
