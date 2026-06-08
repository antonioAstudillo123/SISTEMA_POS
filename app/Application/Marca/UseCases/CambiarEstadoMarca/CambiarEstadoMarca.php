<?php

namespace App\Application\Marca\UseCases\CambiarEstadoMarca;

use App\Application\Marca\Repositories\MarcaRepository;

class CambiarEstadoMarca
{


    public function __construct(private MarcaRepository $marcaRepository) {}



    public function ejecutar(CambiarEstadoMarcaIn $in): CambiarEstadoMarcaOut
    {

        $marcaActualizada = $this->marcaRepository->actualizarMarca($this->formatearData($in->estado), $in->marcaId);

        if (is_null($marcaActualizada)) {
            return new CambiarEstadoMarcaOut(CambiarEstadoMarcaOut::ERROR_ACTUALIZAR_MARCA, null);
        }

        return new CambiarEstadoMarcaOut(CambiarEstadoMarcaOut::MARCA_ACTUALIZADA, $marcaActualizada->id);
    }


    private function formatearData(bool $estado)
    {
        return [
            'activo' => $estado
        ];
    }
}
