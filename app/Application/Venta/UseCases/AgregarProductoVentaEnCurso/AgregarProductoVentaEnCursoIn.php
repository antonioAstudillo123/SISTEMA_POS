<?php

namespace App\Application\Venta\UseCases\AgregarProductoVentaEnCurso;


class AgregarProductoVentaEnCursoIn
{


    public function __construct(public string $termino, public array $items, public int $cantidad = 1) {}
}
