<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Almacen\Services\ObtenerUltimosMovimientosAlmacen;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventario as AjusteInventarioUseCase;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventarioIn;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventarioOut;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventarioStatus;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductoPorId;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use App\Support\Traits\AlertasGlobales;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AjusteInventario extends Component
{
    use AlertasGlobales;

    #[Locked]
    public ?int $productoId = null;

    #[Validate('required', message: 'Debe seleccionar un producto.')]
    public ?string $productoSeleccionado;

    #[Validate('required', message: 'Debe seleccionar un motivo.')]
    public ?string $motivoAjuste = '';

    #[Validate('required', message: 'Debe ingresar el stock fisico contado.')]
    public ?int $stockFisico = null;

    public ?string $tipoMovimiento = null;
    public ?string $nombreProducto;
    public ?int $stockActual = null;
    public ?int $stockFinal = null;
    public ?int $diferencia = null;
    public ?string $observaciones = null;


    public function render()
    {
        return view('livewire.almacen.pages.ajuste-inventario');
    }



    #[Computed]
    public function ultimosMovimientos()
    {
        return app(ObtenerUltimosMovimientosAlmacen::class)->ejecutar('ajuste');
    }


    public function buscandoProducto(string $terminoBusqueda)
    {
        return app(BuscarProductosPorCriterio::class)->execute($terminoBusqueda)->get()->toArray();
    }


    public function establecerProducto(int $id): void
    {
        $producto = app(BuscarProductoPorId::class)->execute($id)->first();

        if (is_null($producto)) {
            return;
        }

        $this->productoId = $producto->id;
        $this->nombreProducto = $producto->nombre;
        $this->stockActual = $producto->stock;
        $this->productoSeleccionado = $producto->nombre;


        $this->calcularDiferencia();
    }

    public function updatedStockFisico()
    {
        $this->calcularDiferencia();
    }


    public function registrarAjuste()
    {
        $this->validate();

        $in = new AjusteInventarioIn($this->productoId, Auth::user()->id, $this->stockFisico, $this->motivoAjuste, $this->observaciones);

        $out = app(AjusteInventarioUseCase::class)->ejecutar($in);

        $this->gestionarSalidaAjusteInventario($out);
    }


    public function limpiarData()
    {
        $this->reset(['productoSeleccionado', 'motivoAjuste', 'stockFisico', 'nombreProducto', 'stockActual', 'stockFinal', 'diferencia', 'observaciones', 'tipoMovimiento', 'productoId']);
    }


    public function accionConfirmada() {}


    private function gestionarSalidaAjusteInventario(AjusteInventarioOut $out)
    {
        switch ($out->tipoSalida) {
            case AjusteInventarioStatus::SUCCESS:
                $this->alertSuccess('Buen trabajo!', $out->mensaje);
                $this->limpiarData();
                break;
            case AjusteInventarioStatus::AJUSTE_SIN_DIFERENCIAS:
                $this->alertInfo('Sin cambios', $out->mensaje);
                break;
            default:
                $this->alertError($out->mensaje);
                break;
        }
    }


    private function calcularDiferencia()
    {
        if (is_null($this->productoId)) {
            return;
        }

        $this->diferencia =  $this->stockFisico - $this->stockActual;
        $this->stockFinal = $this->stockFisico;

        if ($this->stockFisico > $this->stockActual) {
            $this->tipoMovimiento = 'Entrada por ajuste';
        } else {
            $this->tipoMovimiento = 'Salida por ajuste';
        }
    }
}
