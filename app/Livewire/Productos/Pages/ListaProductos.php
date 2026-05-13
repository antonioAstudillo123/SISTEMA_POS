<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Producto\Services\ListarProductos\ListarProductos;
use App\Application\Producto\Services\ListarProductos\ListarProductosIn;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProducto;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoIn;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoOut;
use App\Support\Traits\AlertasGlobales;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ListaProductos extends Component
{
    use WithPagination;
    use AlertasGlobales;



    #[Computed]
    public function productos()
    {
        return app(ListarProductos::class)->listarPaginado(
            new ListarProductosIn(null, null, null, null)
        );
    }

    public function render()
    {
        return view('livewire.productos.pages.lista-productos');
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


    public function desactivar(array $data)
    {
        $productoId = (int)  $data['id'];
        $result = app(DesactivarProducto::class)->execute(new DesactivarProductoIn($productoId, Auth::user()->id));

        $this->gestionarSalidaDesactivarProducto($result);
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
}
