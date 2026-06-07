<?php

namespace App\Application\Marca\UseCases\EditarMarca;

use App\Application\Marca\UseCases\EditarMarca\ResultadoEditarMarca;


final class EditarMarcaOut
{
    public function __construct(
        public ResultadoEditarMarca $resultado,
        public ?int $marcaId = null,
        public ?string $mensaje = null,
    ) {}
}
