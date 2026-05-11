<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Producto\Services\ListarProductos\ListarProductos;
use App\Application\Producto\Services\ListarProductos\ListarProductosIn;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ListaProductos extends Component
{
    use WithPagination;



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
}
