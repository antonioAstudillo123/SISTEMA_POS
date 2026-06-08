<?php

namespace App\Application\Marca\UseCases\CambiarEstadoMarca;


class CambiarEstadoMarcaIn
{
    public function __construct(public int $marcaId, public bool $estado) {}
}
