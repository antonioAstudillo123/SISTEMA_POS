<?php


namespace App\Application\Categoria\UseCases\RegistrarCategoria;

use App\Application\Categoria\UseCases\RegistrarCategoria\ResultadoRegistrarCategoria;



final class RegistrarCategoriaOut
{


    public function __construct(public ResultadoRegistrarCategoria $tipoSalida, ?int $categoriaId, ?string $mensaje) {}
}
