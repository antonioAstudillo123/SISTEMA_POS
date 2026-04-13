<?php

namespace App\Livewire\Ventas\Pages;

use Livewire\Attributes\On;
use Livewire\Component;

class VentaEnCurso extends Component
{
    public function render()
    {
        return view('livewire.ventas.pages.venta-en-curso');
    }


    #[On('buscarProducto')]
    public function manejarEvento(string $termino)
    {
        dump('Del componente hijo me llego lo siguiente', $termino);
    }
}
