<?php

namespace App\Livewire\Marcas\Pages;

use App\Application\Marca\Services\ListarTodasLasMarcas;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarca as UseCasesRegistrarMarca;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaIn;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaOut;
use App\Application\Marca\UseCases\RegistrarMarca\ResultadoRegistrarMarca;
use App\Support\Traits\AlertasGlobales;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrarMarca extends Component
{
    use AlertasGlobales;
    use WithPagination;

    public bool $vistaRegistrarMarca = false;
    public string $marca = '';
    public string $buscador = '';



    public function render()
    {
        if ($this->vistaRegistrarMarca) {
            return view('livewire.marcas.pages.crear-marca');
        }


        return view('livewire.marcas.pages.registrar-marca');
    }


    #[Computed]
    public function marcas()
    {
        return app(ListarTodasLasMarcas::class)->listarMarcas($this->buscador, 10);
    }




    public function establecerVistaMarca(bool $valor = true)
    {
        $this->vistaRegistrarMarca = $valor;
    }



    public function guardarMarca()
    {
        $in = new RegistrarMarcaIn($this->marca);

        $out = app(UseCasesRegistrarMarca::class)->ejecutar($in);

        $this->administrarOutRegistrarMarca($out);
    }


    private function administrarOutRegistrarMarca(RegistrarMarcaOut $out)
    {

        switch ($out->resultado) {
            case ResultadoRegistrarMarca::MARCA_REGISTRADA:
                $this->alertSuccess('Buen trabajo', $out->mensaje);
                break;
            case ResultadoRegistrarMarca::ERROR_AL_REGISTRAR:
                $this->alertError($out->mensaje);
                break;
            case ResultadoRegistrarMarca::MARCA_YA_EXISTE:
                $this->alertInfo('Marca ya existe', $out->mensaje);
                break;
            case ResultadoRegistrarMarca::NOMBRE_DEMASIADO_LARGO:
                $this->alertError($out->mensaje);
                break;
            case ResultadoRegistrarMarca::NOMBRE_REQUERIDO:
                $this->alertError($out->mensaje);
                break;
        }
    }


    public function accionConfirmada()
    {
        $this->establecerVistaMarca(false);
        $this->marca = '';
    }


    public function updatedBuscador()
    {
        $this->resetPage();
    }
}
