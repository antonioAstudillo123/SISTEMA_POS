<?php

namespace App\Livewire\Categorias\Pages;

use App\Application\Categoria\Services\ListarTodasLasCategorias;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoria as UseCasesRegistrarCategoria;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoriaIn;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoriaOut;
use App\Application\Categoria\UseCases\RegistrarCategoria\ResultadoRegistrarCategoria;
use App\Support\Traits\AlertasGlobales;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrarCategoria extends Component
{
    use WithPagination;
    use AlertasGlobales;

    public string $buscador = '';
    public bool $registrarCategoriaVista = false;
    public string $categoria = '';


    public function render()
    {

        if ($this->registrarCategoriaVista) {
            return view('livewire.categorias.pages.crear-categoria');
        }

        return view('livewire.categorias.pages.registrar-categoria');
    }


    #[Computed]
    public function categorias()
    {
        return app(ListarTodasLasCategorias::class)->obtenerCategorias($this->buscador);
    }



    public function establecerCategoriaVistaRegistrar()
    {
        $this->registrarCategoriaVista = true;
    }


    public function resetVistas()
    {
        $this->registrarCategoriaVista = false;
    }



    public function guardarCategoria()
    {
        $in = new RegistrarCategoriaIn($this->categoria);


        $out = app(UseCasesRegistrarCategoria::class)->ejecutar($in);

        $this->administrarResultadoRegistrarCategoria($out);
    }


    private function administrarResultadoRegistrarCategoria(RegistrarCategoriaOut $out)
    {
        switch ($out->tipoSalida) {
            case ResultadoRegistrarCategoria::CATEGORIA_REGISTRADA:
                $this->alertSuccess('Buen trabajo!', $out->mensaje);
                $this->categoria = '';
                break;
            case ResultadoRegistrarCategoria::CATEGORIA_YA_EXISTE:
                $this->alertError($out->mensaje);;
                break;
            case ResultadoRegistrarCategoria::NOMBRE_DEMASIADO_LARGO:
                $this->alertError($out->mensaje);
                break;
            case ResultadoRegistrarCategoria::NOMBRE_REQUERIDO:
                $this->alertError($out->mensaje);
                break;
            case ResultadoRegistrarCategoria::ERROR_AL_REGISTRAR:
                $this->alertError($out->mensaje);
                break;
        }
    }


    public function accionConfirmada()
    {
        $this->resetVistas();
    }


    public function updatedBuscador()
    {
        $this->resetPage();
    }
}
