<?php

namespace App\Application\Venta\Commands\AgregarProductoVentaEnCurso;


class AgregarProductoVentaEnCursoIn
{


    public function __construct(public string $termino, public array $items, public int $cantidad = 1) {}
}
