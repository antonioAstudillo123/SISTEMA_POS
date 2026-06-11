<?php

namespace App\Application\Categoria\UseCases\CambiarEstadoCategoria;

use App\Application\Categoria\Repositories\CategoriaRepository;
use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoriaOut;

class CambiarEstadoCategoria
{


    public function __construct(private CategoriaRepository $categoriaRepository) {}


    public function ejecutar(CambiarEstadoCategoriaIn $in): CambiarEstadoCategoriaOut
    {

        $categoriaActualizada = $this->categoriaRepository->actualizarCategoria($this->formatearData($in->estado), $in->categoriaId);

        if (is_null($categoriaActualizada)) {
            return new CambiarEstadoCategoriaOut(CambiarEstadoCategoriaOut::ERROR_ACTUALIZAR_CATEGORIA, null);
        }

        return new CambiarEstadoCategoriaOut(CambiarEstadoCategoriaOut::CATEGORIA_ACTUALIZADA, $categoriaActualizada->id);
    }


    private function formatearData(bool $estado)
    {
        return [
            'activo' => $estado
        ];
    }
}
