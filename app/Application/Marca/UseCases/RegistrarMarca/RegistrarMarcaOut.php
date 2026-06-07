<?php

namespace App\Application\Marca\UseCases\RegistrarMarca;

use App\Application\Marca\UseCases\RegistrarMarca\ResultadoRegistrarMarca;




final readonly class RegistrarMarcaOut
{
    public function __construct(
        public ResultadoRegistrarMarca $resultado,
        public ?int $marcaId = null,
        public ?string $mensaje = null,
    ) {}
}
