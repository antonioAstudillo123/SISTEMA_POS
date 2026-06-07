<?php

namespace App\Application\Marca\UseCases\EditarMarca;

use App\Application\Marca\Repositories\MarcaRepository;
use App\Application\Marca\UseCases\EditarMarca\EditarMarcaIn;
use App\Application\Marca\Validators\NombreMarcaValidator;
use App\Application\Marca\Validators\ResultadoValidacionNombreMarca;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;


class EditarMarca
{


    public function __construct(private NombreMarcaValidator $validadorNombre, private MarcaRepository $marcaRepository) {}



    public function ejecutar(EditarMarcaIn $in)
    {
        $validandoNombre = $this->validadorNombre->validar($in->getMarca());

        if (!is_null($validandoNombre)) {

            $validandoNombre = ($validandoNombre ===  ResultadoValidacionNombreMarca::NOMBRE_REQUERIDO) ? ResultadoEditarMarca::NOMBRE_REQUERIDO : ResultadoEditarMarca::NOMBRE_DEMASIADO_LARGO;



            return new EditarMarcaOut($validandoNombre, null, (ResultadoEditarMarca::NOMBRE_REQUERIDO === $validandoNombre) ? config('marcas.mensajes.NOMBRE_REQUERIDO') : config('marcas.mensajes.NOMBRE_DEMASIADO_LARGO'));
        }


        if ($this->marcaRepository->existeMarcaConNombreDistintoId($in->getMarca(), $in->marcaId)) {
            return new EditarMarcaOut(ResultadoEditarMarca::MARCA_YA_EXISTE, null, config('marcas.mensajes.MARCA_YA_EXISTE'));
        }



        try {
            $marcaActualizada = $this->marcaRepository->actualizarMarca($this->formatearData($in->getMarca()), $in->marcaId);

            if (is_null($marcaActualizada)) {
                return new EditarMarcaOut(ResultadoEditarMarca::ERROR_AL_REGISTRAR, null, config('marcas.mensajes.ERROR_AL_REGISTRAR'));
            }
        } catch (QueryException $th) {
            return new EditarMarcaOut(ResultadoEditarMarca::ERROR_AL_REGISTRAR, null, config('marcas.mensajes.ERROR_AL_REGISTRAR'));
        }

        return new EditarMarcaOut(ResultadoEditarMarca::MARCA_ACTUALIZADA, $marcaActualizada->id, config('marcas.mensajes.MARCA_ACTUALIZADA'));
    }

    private function formatearData(string $marca)
    {
        return [
            'marca' => Str::title($marca),
        ];
    }
}
