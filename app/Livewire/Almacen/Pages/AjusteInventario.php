<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductoPorId;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AjusteInventario extends Component
{

    #[Locked]
    public ?int $productoId;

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

        dump('Si pasa');
    }


    public function limpiarData()
    {
        $this->reset(['productoSeleccionado', 'motivoAjuste', 'stockFisico', 'nombreProducto', 'stockActual', 'stockFinal', 'diferencia', 'observaciones', 'tipoMovimiento']);
    }



    private function calcularDiferencia()
    {
        if (is_null($this->productoId)) {
            return;
        }

        $this->diferencia = $this->stockActual - $this->stockFisico;
        $this->stockFinal = $this->stockFisico;

        if ($this->stockFisico > $this->stockActual) {
            $this->tipoMovimiento = 'Entrada por ajuste';
        } else {
            $this->tipoMovimiento = 'Salida por ajuste';
        }
    }
}
