<?php


namespace App\Application\Marca\UseCases\RegistrarMarca;

use Illuminate\Support\Str;


class RegistrarMarcaIn
{

    public function __construct(public string $marca) {}


    public function getMarca(): string
    {
        return Str::lower(trim($this->marca));
    }
}
