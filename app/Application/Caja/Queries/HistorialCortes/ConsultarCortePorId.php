<?php

namespace App\Application\Caja\Queries\HistorialCortes;

use App\Application\Caja\Repositories\CajaRepository;

class ConsultarCortePorId
{

    public function __construct(private CajaRepository $cajaRepository) {}


    public function ejecutar(int $id)
    {

        return $this->cajaRepository->obtenerCajaConUsuario($id);
    }
}
