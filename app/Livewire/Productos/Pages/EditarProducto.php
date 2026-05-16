<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductoPorId;
use App\Application\Producto\UseCases\EditarProducto\EditarProducto as EditarProductoService;
use App\Application\Producto\UseCases\EditarProducto\EditarProductoIn;
use App\Application\Producto\UseCases\EditarProducto\EditarProductoResultado;
use App\Livewire\Productos\Pages\ListaProductos;
use App\Support\Traits\AlertasGlobales;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class EditarProducto extends Component
{

    use AlertasGlobales;


    public bool $cargandoProducto = true;
    public string $nombreProductoEdit;
    public string $skuEdit;
    public float $precioEdit;
    public string $presentacionEdit;
    public string $descripcionEdit;
    public int $marcaEdit;
    public int $categoriaEdit;
    public bool $activo = true;


    public Collection $marcas;
    public Collection $categorias;


    #[Locked]
    public int $productoId;


    public function mount()
    {
        $this->marcas = app(ListarMarcasActivas::class)->listarActivas();
        $this->categorias = app(ListarCategoriasActivas::class)->listarActivas();
    }



    public function render()
    {
        return view('livewire.productos.pages.editar-producto');
    }

    #[On('recibir-id-producto')]
    public function setearData(int $productoId)
    {
        $this->cargandoProducto = true;
        $producto = app(BuscarProductoPorId::class)->execute($productoId)->first();

        if (is_null($producto)) {
            $this->dispatch('desactivar-modo-edicion', motivo: 'producto no encontrado')->to(ListaProductos::class);
            return;
        }

        $this->productoId = $producto->id;
        $this->nombreProductoEdit = $producto->nombre;
        $this->skuEdit = $producto->sku;
        $this->precioEdit = $producto->precio;
        $this->presentacionEdit = $producto->presentacion;
        $this->descripcionEdit = $producto->descripcion;
        $this->marcaEdit = $producto->marca_id;
        $this->categoriaEdit = $producto->categoria_id;
        $this->activo = $producto->activo;

        $this->cargandoProducto = false;
    }


    public function guardarCambios()
    {
        $result = app(EditarProductoService::class)->execute($this->getData());

        switch ($result->resultado) {
            case EditarProductoResultado::DATOS_INVALIDOS:
                $this->alertError($result->mensaje);
                break;
            case EditarProductoResultado::CATEGORIA_NO_EXISTE:
                $this->alertError($result->mensaje);
                break;
            case EditarProductoResultado::ERROR_ACTUALIZANDO_PRODUCTO:
                $this->alertError($result->mensaje);
                break;
            case EditarProductoResultado::MARCA_NO_EXISTE:
                $this->alertError($result->mensaje);
                break;
            case EditarProductoResultado::PRODUCTO_ACTUALIZADO:
                $this->alertSuccess('¡Buen trabajo!',  $result->mensaje);
                break;
            case EditarProductoResultado::SIN_CAMBIOS:
                $this->alertInfo('¡Sin cambios detectados!',  $result->mensaje);
                break;
            case EditarProductoResultado::PRODUCTO_NO_ENCONTRADO:
                $this->alertError($result->mensaje);
                break;
            case EditarProductoResultado::NOMBRE_PRODUCTO_REPETIDO:
                $this->alertWarning('Producto duplicado', $result->mensaje);
                break;

            case EditarProductoResultado::SKU_DEL_PRODUCTO_REPETIDO:
                $this->alertWarning('SKU ya registrado', $result->mensaje);
                break;
        }
    }


    public function accionConfirmada()
    {
        $this->dispatch('desactivar-modo-edicion', motivo: 'producto actualizado')->to(ListaProductos::class);
    }




    private function getData(): EditarProductoIn
    {
        return new EditarProductoIn(
            $this->nombreProductoEdit,
            $this->skuEdit,
            $this->descripcionEdit,
            $this->precioEdit,
            $this->presentacionEdit,
            $this->marcaEdit,
            $this->categoriaEdit,
            $this->productoId,
            Auth::user()->id
        );
    }
}
