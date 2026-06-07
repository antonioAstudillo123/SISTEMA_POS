<?php

namespace App\Application\Marca\UseCases\EditarMarca;

use Illuminate\Support\Str;


final class EditarMarcaIn
{

    public function __construct(public string $marca, public int $marcaId) {}


    public function getMarca(): string
    {
        return Str::lower(trim($this->marca));
    }
}
