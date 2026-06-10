<?php

namespace App\Application\Categoria\UseCases\RegistrarCategoria;

use Illuminate\Support\Str;



final class RegistrarCategoriaIn
{


    public function __construct(public string $categoria) {}



    public function getCategoria(): string
    {

        return Str::title(trim($this->categoria));
    }
}
