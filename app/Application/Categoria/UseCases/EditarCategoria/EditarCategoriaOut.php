<?php

namespace App\Application\Categoria\UseCases\EditarCategoria;


class EditarCategoriaOut
{

    public function __construct(public ResultadoEditarCategoria $tipoSalida, public ?int $categoriaId, public ?string $mensaje) {}
}
