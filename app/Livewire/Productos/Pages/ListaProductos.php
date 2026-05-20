<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use App\Application\Producto\Services\ListarProductos\ListarProductos;
use App\Application\Producto\Services\ListarProductos\ListarProductosIn;
use App\Application\Producto\Services\ListarProductos\ObtenerMetricasListaProductosService;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProducto;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProductoIn;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProductoOut;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProducto;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoIn;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoOut;
use App\Support\Traits\AlertasGlobales;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ListaProductos extends Component
{
    use WithPagination;
    use AlertasGlobales;

    public array  $marcas;
    public array $categorias;

    public bool $modoEdicion = false;
    public string $categoria = '';
    public string $marca = '';
    public string $criterioBusqueda = '';
    public string $estado = '';



    #[Computed]
    public function productos()
    {
        return app(ListarProductos::class)->listarPaginado(
            new ListarProductosIn($this->criterioBusqueda, $this->categoria, $this->marca, $this->estado)
        );
    }


    #[Computed]
    public function metricas()
    {
        return app(ObtenerMetricasListaProductosService::class)->ejecutar();
    }



    public function mount()
    {
        $this->marcas = app(ListarMarcasActivas::class)->listarActivas()->toArray();
        $this->categorias = app(ListarCategoriasActivas::class)->listarActivas()->toArray();
    }

    public function render()
    {
        return view('livewire.productos.pages.lista-productos');
    }

    public function desactivar(array $data)
    {
        $productoId = (int)  $data['id'];
        $result = app(DesactivarProducto::class)->execute(new DesactivarProductoIn($productoId, Auth::user()->id));

        $this->gestionarSalidaDesactivarProducto($result);
    }


    public function desactivarProducto(string $id)
    {
        $this->confirmarAlerta('¿Desea desactivar el producto?', 'Presiona una opción')
            ->question()
            ->asConfirm()
            ->withConfirmButton('Si')
            ->onConfirm('desactivar', ['id' => $id])
            ->show();
    }

    public function activar(array $data)
    {
        $productoId = (int)  $data['id'];
        $result = app(ActivarProducto::class)->execute(new ActivarProductoIn($productoId, Auth::user()->id));

        $this->gestionarSalidaActivarProducto($result);
    }


    public function activarProducto(string $id)
    {
        $this->confirmarAlerta('¿Desea activar el producto?', 'Presiona una opción')
            ->question()
            ->asConfirm()
            ->withConfirmButton('Si')
            ->onConfirm('activar', ['id' => $id])
            ->show();
    }


    public function activarModoEdicion(int $productoId)
    {
        $this->modoEdicion = true;
        $this->dispatch('recibir-id-producto', productoId: $productoId)->to(EditarProducto::class);
    }

    #[On('desactivar-modo-edicion')]
    public function desactivarModoEdicion(?string $motivo)
    {
        $this->modoEdicion = false;


        if ($motivo === 'producto no encontrado') {
            unset($this->productos);
        }
    }

    private function gestionarSalidaDesactivarProducto(DesactivarProductoOut $out)
    {
        switch ($out->tipoSalida) {
            case DesactivarProductoOut::PRODUCTO_DESACTIVADO_CORRECTAMENTE:
                $this->toastSucces("Producto $out->nombreProducto  desactivado correctamente");
                unset($this->productos);
                break;
            case DesactivarProductoOut::PRODUCTO_NO_ENCONTRADO:
                $this->toastError("Producto no encontrado");
                break;
            case DesactivarProductoOut::PRODUCTO_YA_ESTA_DESACTIVADO:
                $this->toastError("El producto seleccionado ya está desactivado");
                break;
            case DesactivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION:
                $this->toastError("Error, no pudimos persistir la operacion. Intentelo de nuevo");
                break;
        }
    }



    private function gestionarSalidaActivarProducto(ActivarProductoOut $out)
    {
        switch ($out->tipoSalida) {
            case ActivarProductoOut::PRODUCTO_ACTIVADO_CORRECTAMENTE:
                $this->toastSucces("Producto $out->nombreProducto  activado correctamente");
                unset($this->productos);
                break;
            case ActivarProductoOut::PRODUCTO_NO_ENCONTRADO:
                $this->toastError("Producto no encontrado");
                break;
            case ActivarProductoOut::PRODUCTO_YA_ESTA_ACTIVADO:
                $this->toastError("El producto seleccionado ya está activado");
                break;
            case ActivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION:
                $this->toastError("Error, no pudimos persistir la operacion. Intentelo de nuevo");
                break;
        }
    }



    #[On('buscarProducto')]
    public function establecerCriterioBusqueda(string $termino)
    {
        $this->resetPage();
        $this->criterioBusqueda = $termino;
    }


    public function actualizarFiltros()
    {
        $this->reset(['categoria', 'marca', 'criterioBusqueda', 'estado']);
    }


    public function updatedMarca()
    {
        $this->resetPage();
    }

    public function updatedCategoria()
    {
        $this->resetPage();
    }


    public function updatedEstado()
    {
        $this->resetPage();
    }
}
