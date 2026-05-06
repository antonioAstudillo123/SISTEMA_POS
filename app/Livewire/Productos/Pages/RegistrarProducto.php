<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use Illuminate\Support\Collection;
use Livewire\Component;

class RegistrarProducto extends Component
{
    public Collection  $marcas;
    public Collection $categorias;

    public function mount()
    {
        $this->marcas = app(ListarMarcasActivas::class)->listarActivas();
        $this->categorias = app(ListarCategoriasActivas::class)->listarActivas();
    }



    public function render()
    {
        return view('livewire.productos.pages.registrar-producto');
    }
}
