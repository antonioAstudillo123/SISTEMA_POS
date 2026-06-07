<?php

namespace App\Livewire\Marcas\Pages;

use Livewire\Component;

class RegistrarMarca extends Component
{
    public bool $vistaRegistrarMarca = false;




    public function render()
    {
        if ($this->vistaRegistrarMarca) {
            return view('livewire.marcas.pages.crear-marca');
        }


        return view('livewire.marcas.pages.registrar-marca');
    }


    public function establecerVistaMarca(bool $valor = true)
    {
        $this->vistaRegistrarMarca = $valor;
    }



    public function guardarMarca()
    {
        dump('Estoy dentro de guardar marca');
    }
}
