<?php

namespace App\Livewire\Marcas\Pages;

use App\Application\Marca\Services\ListarTodasLasMarcas;
use App\Application\Marca\Services\ObtenerMarcaPorId;
use App\Application\Marca\UseCases\CambiarEstadoMarca\CambiarEstadoMarca;
use App\Application\Marca\UseCases\CambiarEstadoMarca\CambiarEstadoMarcaIn;
use App\Application\Marca\UseCases\CambiarEstadoMarca\CambiarEstadoMarcaOut;
use App\Application\Marca\UseCases\EditarMarca\EditarMarca;
use App\Application\Marca\UseCases\EditarMarca\EditarMarcaIn;
use App\Application\Marca\UseCases\EditarMarca\EditarMarcaOut;
use App\Application\Marca\UseCases\EditarMarca\ResultadoEditarMarca;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarca as UseCasesRegistrarMarca;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaIn;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaOut;
use App\Application\Marca\UseCases\RegistrarMarca\ResultadoRegistrarMarca;
use App\Support\Traits\AlertasGlobales;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrarMarca extends Component
{
    use AlertasGlobales;
    use WithPagination;

    public bool $vistaRegistrarMarca = false;
    public bool $vistaEditarMarca = false;
    public string $marca = '';
    public string $buscador = '';


    #[Locked]
    public int $marcaId;



    public function render()
    {
        if ($this->vistaRegistrarMarca) {
            return view('livewire.marcas.pages.crear-marca');
        } elseif ($this->vistaEditarMarca) {
            return view('livewire.marcas.pages.editar-marca');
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

    public function establecerVistaEditarMarca(bool $valor = true, int $id)
    {
        $this->vistaEditarMarca = $valor;
        $this->establecerAtributos($id);
    }

    public function resetearVistas()
    {
        $this->vistaRegistrarMarca = false;
        $this->vistaEditarMarca = false;
        $this->resetearAtributos();
    }


    public function guardarMarca()
    {
        $in = new RegistrarMarcaIn($this->marca);

        $out = app(UseCasesRegistrarMarca::class)->ejecutar($in);

        $this->administrarOutRegistrarMarca($out);
    }



    public function actualizarMarca()
    {


        $in = new EditarMarcaIn($this->marca, $this->marcaId);


        $out = app(EditarMarca::class)->ejecutar($in);

        $this->administrarOutEditarMarca($out);
    }


    public function accionConfirmada()
    {
        $this->resetearVistas();
    }


    public function updatedBuscador()
    {
        $this->resetPage();
    }


    public function activarMarca(int $marcaId)
    {
        $in = new CambiarEstadoMarcaIn($marcaId, true);

        $out = app(CambiarEstadoMarca::class)->ejecutar($in);


        switch ($out->tipoSalida) {
            case CambiarEstadoMarcaOut::MARCA_ACTUALIZADA:
                $this->alertSuccess('Buen trabajo', 'La marca se actualizo correctamente');
                break;
            case CambiarEstadoMarcaOut::ERROR_ACTUALIZAR_MARCA:
                $this->alertError('No pudimos actualizar la marca, intente de nuevo');
                break;
        }
    }


    public function desactivarMarca(int $marcaId)
    {
        $in = new CambiarEstadoMarcaIn($marcaId, false);

        $out = app(CambiarEstadoMarca::class)->ejecutar($in);


        switch ($out->tipoSalida) {
            case CambiarEstadoMarcaOut::MARCA_ACTUALIZADA:
                $this->alertSuccess('Buen trabajo', 'La marca se actualizo correctamente');
                break;
            case CambiarEstadoMarcaOut::ERROR_ACTUALIZAR_MARCA:
                $this->alertError('No pudimos actualizar la marca, intente de nuevo');
                break;
        }
    }



    private function administrarOutEditarMarca(EditarMarcaOut $out)
    {

        switch ($out->resultado) {
            case ResultadoEditarMarca::MARCA_ACTUALIZADA:
                $this->alertSuccess('Buen trabajo', $out->mensaje);
                break;
            case ResultadoEditarMarca::ERROR_AL_REGISTRAR:
                $this->alertError($out->mensaje);
                break;
            case ResultadoEditarMarca::MARCA_YA_EXISTE:
                $this->alertInfo('Marca ya existe', $out->mensaje);
                break;
            case ResultadoEditarMarca::NOMBRE_DEMASIADO_LARGO:
                $this->alertError($out->mensaje);
                break;
            case ResultadoEditarMarca::NOMBRE_REQUERIDO:
                $this->alertError($out->mensaje);
                break;
        }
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



    private function establecerAtributos(int $id)
    {
        $marca = app(ObtenerMarcaPorId::class)->obtenerMarca($id);

        $this->marcaId = $marca->id;
        $this->marca = $marca->marca;
    }


    private function resetearAtributos()
    {
        $this->reset(['marca', 'marcaId']);
    }
}
