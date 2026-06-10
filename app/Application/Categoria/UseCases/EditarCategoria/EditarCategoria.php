<?php

namespace App\Application\Categoria\UseCases\EditarCategoria;

use App\Application\Categoria\Repositories\CategoriaRepository;
use App\Application\Categoria\UseCases\EditarCategoria\EditarCategoriaIn;
use App\Application\Categoria\Validators\NombreCategoriaValidator;
use App\Application\Categoria\Validators\ResultadoValidacionNombreCategoria;
use Illuminate\Database\QueryException;

class EditarCategoria
{

    public function __construct(private CategoriaRepository $categoriaRepository, private NombreCategoriaValidator $nombreValidator) {}


    public function ejecutar(EditarCategoriaIn $in): EditarCategoriaOut
    {
        $resultado = $this->nombreValidator->validar($in->categoria);

        if (ResultadoValidacionNombreCategoria::NOMBRE_REQUERIDO === $resultado) {
            return new EditarCategoriaOut(ResultadoEditarCategoria::NOMBRE_REQUERIDO, null, config('categorias.mensajes.NOMBRE_REQUERIDO'));
        }


        if (ResultadoValidacionNombreCategoria::NOMBRE_DEMASIADO_LARGO === $resultado) {
            return new EditarCategoriaOut(ResultadoEditarCategoria::NOMBRE_DEMASIADO_LARGO, null, config('categorias.mensajes.NOMBRE_DEMASIADO_LARGO'));
        }

        if ($this->categoriaRepository->existeCategoriaConNombreDistintoId($in->getCategoria(), $in->id)) {
            return new EditarCategoriaOut(ResultadoEditarCategoria::CATEGORIA_YA_EXISTE, null, config('categorias.mensajes.CATEGORIA_YA_EXISTE'));
        }

        //creamos la categoria 
        $data = $this->formatearData($in->getCategoria());

        try {

            $categoriaCreada = $this->categoriaRepository->actualizarCategoria($data, $in->id);

            return new EditarCategoriaOut(ResultadoEditarCategoria::CATEGORIA_ACTUALIZADA, $categoriaCreada->id, config('categorias.mensajes.CATEGORIA_ACTUALIZADA'));
        } catch (QueryException $th) {
            return new EditarCategoriaOut(ResultadoEditarCategoria::ERROR_AL_REGISTRAR, null, config('categorias.mensajes.ERROR_AL_REGISTRAR'));
        }
    }



    private function formatearData(string $categoria)
    {
        return [
            'categoria' => $categoria
        ];
    }
}
