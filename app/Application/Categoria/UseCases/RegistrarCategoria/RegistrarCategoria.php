<?php

namespace App\Application\Categoria\UseCases\RegistrarCategoria;

use App\Application\Categoria\Repositories\CategoriaRepository;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoriaIn;
use App\Application\Categoria\Validators\NombreCategoriaValidator;
use App\Application\Categoria\Validators\ResultadoValidacionNombreCategoria;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;


class RegistrarCategoria
{

    public function __construct(private CategoriaRepository $categoriaRepository, private NombreCategoriaValidator $nombreValidator) {}



    public function ejecutar(RegistrarCategoriaIn $in): RegistrarCategoriaOut
    {

        $resultado = $this->nombreValidator->validar($in->categoria);

        if (ResultadoValidacionNombreCategoria::NOMBRE_REQUERIDO === $resultado) {
            return new RegistrarCategoriaOut(ResultadoRegistrarCategoria::NOMBRE_REQUERIDO, null, config('categorias.mensajes.NOMBRE_REQUERIDO'));
        }


        if (ResultadoValidacionNombreCategoria::NOMBRE_DEMASIADO_LARGO === $resultado) {
            return new RegistrarCategoriaOut(ResultadoRegistrarCategoria::NOMBRE_DEMASIADO_LARGO, null, config('categorias.mensajes.NOMBRE_DEMASIADO_LARGO'));
        }


        //Comprobamos que el nombre de la categoria no exista
        if ($this->categoriaRepository->existeCategoriaConNombre(Str::lower($in->categoria))) {
            return new RegistrarCategoriaOut(ResultadoRegistrarCategoria::CATEGORIA_YA_EXISTE, null, config('categorias.mensajes.CATEGORIA_YA_EXISTE'));
        }



        //creamos la categoria 
        $data = $this->formatearData($in->getCategoria());

        try {
            $categoriaCreada = $this->categoriaRepository->crear($data);


            return new RegistrarCategoriaOut(ResultadoRegistrarCategoria::CATEGORIA_REGISTRADA, $categoriaCreada->id, config('categorias.mensajes.CATEGORIA_REGISTRADA'));
        } catch (QueryException $th) {
            return new RegistrarCategoriaOut(ResultadoRegistrarCategoria::ERROR_AL_REGISTRAR, null, config('categorias.mensajes.ERROR_AL_REGISTRAR'));
        }
    }



    private function formatearData(string $categoria)
    {
        return [
            'categoria' => $categoria
        ];
    }
}
