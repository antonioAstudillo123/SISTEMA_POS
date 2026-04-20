<?php

namespace App\Application\Venta\UseCases\AgregarProductoVentaEnCurso;

use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;



class AgregarProductoVentaEnCursoIn
{


    public function __construct(public TipoResolucionProducto $tipoResolucion, public string|int $valor, public array $items = [], public int $cantidad = 1) {}
}
