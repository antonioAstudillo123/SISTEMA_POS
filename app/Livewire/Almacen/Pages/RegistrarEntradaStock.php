<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Almacen\Services\ObtenerUltimosMovimientosAlmacen;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStock as RegistrarEntradaStockUseCase;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStockDTO;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStockOut;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStockStatus;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductoPorId;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use App\Support\Traits\AlertasGlobales;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RegistrarEntradaStock extends Component
{
    use AlertasGlobales;

    #[Validate('required', message: 'Debe seleccionar un producto.')]
    public ?string $productoSeleccionado;


    public ?string $nombreProducto;


    #[Validate('required', message: 'Debe ingresar las unidades de entrada para poder registrar un movimiento.')]
    public ?string $unidadesIngresar = '';

    #[Validate('required', message: 'Debe seleccionar un motivo.')]
    public ?string $motivoEntrada = '';


    public ?int $stockActual = 0;
    public ?int $stockNuevo = 0;
    public ?string $observaciones = null;


    #[Locked]
    public ?int $productoId;


    #[Computed]
    public function ultimosMovimientos()
    {
        return app(ObtenerUltimosMovimientosAlmacen::class)->ejecutar('entrada');
    }


    public function render()
    {
        return view('livewire.almacen.pages.registrar-entrada-stock');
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

        $this->calcularStockNuevo();
    }


    public function updatedUnidadesIngresar(): void
    {
        $this->calcularStockNuevo();
    }


    public function registrarMovimiento()
    {
        $this->validate();

        if ($this->stockActual === $this->stockNuevo) {
            $this->alertError('No se registró el movimiento porque no se detectaron cambios en el stock del producto');
            return;
        }


        //Mandamos a llamar al caso de uso y gestionamos respuesta
        $in = new RegistrarEntradaStockDTO($this->productoId, $this->motivoEntrada, $this->unidadesIngresar, Auth::user()->id, $this->observaciones);
        $out = app(RegistrarEntradaStockUseCase::class)->ejecutar($in);

        $this->gestionarSalidaRegistroEntrada($out);
    }

    public function limpiarData()
    {
        $this->reset(['stockActual', 'unidadesIngresar', 'observaciones', 'stockNuevo', 'motivoEntrada', 'nombreProducto', 'productoSeleccionado']);
    }


    public function accionConfirmada() {}


    private function calcularStockNuevo(): void
    {
        $this->stockNuevo = $this->stockActual + (int)$this->unidadesIngresar;
    }


    private function gestionarSalidaRegistroEntrada(RegistrarEntradaStockOut $out)
    {
        switch ($out->tipoSalida) {
            case RegistrarEntradaStockStatus::ENTRADA_REGISTRADA:
                $this->limpiarData();
                $this->alertSuccess('Buen trabajo!', $out->mensaje);
                break;
            default:
                $this->alertError($out->mensaje);
                break;
        }
    }
}
