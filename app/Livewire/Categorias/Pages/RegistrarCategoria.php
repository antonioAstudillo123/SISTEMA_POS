<?php

namespace App\Livewire\Categorias\Pages;

use App\Application\Categoria\Services\ListarTodasLasCategorias;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrarCategoria extends Component
{
    use WithPagination;

    public string $buscador = '';


    public function render()
    {
        return view('livewire.categorias.pages.registrar-categoria');
    }


    #[Computed]
    public function categorias()
    {
        return app(ListarTodasLasCategorias::class)->obtenerCategorias($this->buscador);
    }
}
