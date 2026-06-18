<?php

namespace App\Application\Producto\Services\ConsultarInventarioActual;


final class ConsultarInventarioIn
{
    public function __construct(public ?string $criterioBusqueda, public ?int $categoria, public ?int $marca, public ?string $estado, public int $paginador = 10) {}
}
