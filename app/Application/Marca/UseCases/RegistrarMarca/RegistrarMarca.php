<?php

namespace App\Application\Marca\UseCases\RegistrarMarca;

use App\Application\Marca\Repositories\MarcaRepository;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaIn;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaOut;
use App\Application\Marca\Validators\NombreMarcaValidator;
use App\Application\Marca\Validators\ResultadoValidacionNombreMarca;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;


class RegistrarMarca
{

    public function __construct(private NombreMarcaValidator $validadorNombre, private MarcaRepository $marcaRepository) {}

    public function ejecutar(RegistrarMarcaIn $in): RegistrarMarcaOut
    {

        $validandoNombre = $this->validadorNombre->validar($in->getMarca());

        if (!is_null($validandoNombre)) {


            $validandoNombre = ($validandoNombre ===  ResultadoValidacionNombreMarca::NOMBRE_REQUERIDO) ? ResultadoRegistrarMarca::NOMBRE_REQUERIDO : ResultadoRegistrarMarca::NOMBRE_DEMASIADO_LARGO;


            return new RegistrarMarcaOut($validandoNombre, null, (ResultadoRegistrarMarca::NOMBRE_REQUERIDO === $validandoNombre) ? config('marcas.mensajes.NOMBRE_REQUERIDO') : config('marcas.mensajes.NOMBRE_DEMASIADO_LARGO'));
        }

        if ($this->marcaRepository->existeMarcaConNombre($in->getMarca())) {
            return new RegistrarMarcaOut(ResultadoRegistrarMarca::MARCA_YA_EXISTE, null, config('marcas.mensajes.MARCA_YA_EXISTE'));
        }

        try {
            $marcaCreada = $this->marcaRepository->crearMarca($this->formatearData($in->getMarca()));

            if (is_null($marcaCreada)) {
                return new RegistrarMarcaOut(ResultadoRegistrarMarca::ERROR_AL_REGISTRAR, null, config('marcas.mensajes.ERROR_AL_REGISTRAR'));
            }
        } catch (QueryException $th) {
            return new RegistrarMarcaOut(ResultadoRegistrarMarca::ERROR_AL_REGISTRAR, null, config('marcas.mensajes.ERROR_AL_REGISTRAR'));
        }

        return new RegistrarMarcaOut(ResultadoRegistrarMarca::MARCA_REGISTRADA, $marcaCreada->id, config('marcas.mensajes.MARCA_REGISTRADA'));
    }



    private function formatearData(string $marca)
    {
        return [
            'marca' => Str::title($marca),
            'activo' => true
        ];
    }
}
