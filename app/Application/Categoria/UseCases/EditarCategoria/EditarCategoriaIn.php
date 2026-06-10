<?php

namespace App\Application\Categoria\UseCases\EditarCategoria;

use Illuminate\Support\Str;


class EditarCategoriaIn
{

    public function __construct(public string $categoria, public int $id) {}

    public function getCategoria(): string
    {
        return Str::title(trim($this->categoria));
    }
}
