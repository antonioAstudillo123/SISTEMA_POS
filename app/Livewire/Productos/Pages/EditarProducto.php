<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductoPorId;
use App\Livewire\Productos\Pages\ListaProductos;
use Illuminate\Support\Collection;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class EditarProducto extends Component
{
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
    public int $productoID;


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

        $producto = null;

        if (is_null($producto)) {
            $this->dispatch('desactivar-modo-edicion', motivo: 'producto no encontrado')->to(ListaProductos::class);
            return;
        }

        $this->productoID = $producto->id;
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
}
