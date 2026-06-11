<?php

namespace App\Livewire\Categorias\Pages;

use App\Application\Categoria\Services\ListarTodasLasCategorias;
use App\Application\Categoria\Services\ObtenerCategoriaPorId;
use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoria;
use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoriaIn;
use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoriaOut;
use App\Application\Categoria\UseCases\EditarCategoria\EditarCategoria;
use App\Application\Categoria\UseCases\EditarCategoria\EditarCategoriaIn;
use App\Application\Categoria\UseCases\EditarCategoria\EditarCategoriaOut;
use App\Application\Categoria\UseCases\EditarCategoria\ResultadoEditarCategoria;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoria as UseCasesRegistrarCategoria;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoriaIn;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoriaOut;
use App\Application\Categoria\UseCases\RegistrarCategoria\ResultadoRegistrarCategoria;
use App\Support\Traits\AlertasGlobales;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrarCategoria extends Component
{
    use WithPagination;
    use AlertasGlobales;

    public string $buscador = '';
    public bool $registrarCategoriaVista = false;
    public bool $editarCategoriaVista = false;
    public string $categoria = '';


    #[Locked]
    public int $categoriaId;




    public function render()
    {

        if ($this->registrarCategoriaVista) {
            return view('livewire.categorias.pages.crear-categoria');
        } else if ($this->editarCategoriaVista) {
            return view('livewire.categorias.pages.editar-categoria');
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
        $this->categoria = '';
    }


    public function resetVistas()
    {
        $this->registrarCategoriaVista = false;
        $this->editarCategoriaVista = false;
    }



    public function guardarCategoria()
    {
        $in = new RegistrarCategoriaIn($this->categoria);


        $out = app(UseCasesRegistrarCategoria::class)->ejecutar($in);

        $this->administrarResultadoRegistrarCategoria($out);
    }

    public function establecerVistaEditarCategoria(int $categoriaId)
    {
        $this->editarCategoriaVista = true;
        $this->establecerCategoria($categoriaId);
    }


    public function accionConfirmada()
    {
        $this->resetVistas();
    }


    public function updatedBuscador()
    {
        $this->resetPage();
    }

    public function actualizarCategoria()
    {

        $in = new EditarCategoriaIn($this->categoria, $this->categoriaId);

        $out = app(EditarCategoria::class)->ejecutar($in);

        $this->administrarResultadoEditarCategoria($out);
    }



    public function activarCategoria(int $categoriaId)
    {
        $in = new CambiarEstadoCategoriaIn($categoriaId, true);

        $out = app(CambiarEstadoCategoria::class)->ejecutar($in);

        $this->administrarCambiarEstadoCategoria($out);
    }


    public function desactivarCategoria(int $categoriaId)
    {
        $in = new CambiarEstadoCategoriaIn($categoriaId, false);

        $out = app(CambiarEstadoCategoria::class)->ejecutar($in);

        $this->administrarCambiarEstadoCategoria($out);
    }



    private function administrarCambiarEstadoCategoria(CambiarEstadoCategoriaOut $out)
    {
        switch ($out->tipoSalida) {
            case CambiarEstadoCategoriaOut::CATEGORIA_ACTUALIZADA:
                $this->alertSuccess('Buen trabajo', config('categorias.mensajes.CATEGORIA_ACTUALIZADA'));
                break;
            case CambiarEstadoCategoriaOut::ERROR_ACTUALIZAR_CATEGORIA:
                $this->alertError(config('categorias.mensajes.ERROR_AL_ACTUALIZAR'));
                break;
        }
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



    private function administrarResultadoEditarCategoria(EditarCategoriaOut $out)
    {
        switch ($out->tipoSalida) {
            case ResultadoEditarCategoria::CATEGORIA_ACTUALIZADA:
                $this->alertSuccess('Buen trabajo!', $out->mensaje);
                $this->categoria = '';
                break;
            case ResultadoEditarCategoria::CATEGORIA_YA_EXISTE:
                $this->alertError($out->mensaje);;
                break;
            case ResultadoEditarCategoria::NOMBRE_DEMASIADO_LARGO:
                $this->alertError($out->mensaje);
                break;
            case ResultadoEditarCategoria::NOMBRE_REQUERIDO:
                $this->alertError($out->mensaje);
                break;
            case ResultadoEditarCategoria::ERROR_AL_REGISTRAR:
                $this->alertError($out->mensaje);
                break;
        }
    }


    private function establecerCategoria(int $categoriaId)
    {

        $categoria =  app(ObtenerCategoriaPorId::class)->ejecutar($categoriaId);

        if (is_null($categoria)) {
            return;
        }

        $this->categoria = $categoria->categoria;
        $this->categoriaId = $categoria->id;
    }
}
