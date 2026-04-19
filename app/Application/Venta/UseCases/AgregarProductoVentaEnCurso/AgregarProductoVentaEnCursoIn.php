<?php

namespace App\Application\Venta\UseCases\AgregarProductoVentaEnCurso;

use App\Models\Producto;


class AgregarProductoVentaEnCursoIn
{


    public function __construct(public ?Producto $producto, public array $items, public int $cantidad = 1) {}
}
