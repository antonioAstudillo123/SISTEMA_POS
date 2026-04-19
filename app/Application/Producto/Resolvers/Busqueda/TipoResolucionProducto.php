<?php

namespace App\Application\Producto\Resolvers\Busqueda;

enum TipoResolucionProducto: string
{
    case POR_TERMINO = 'termino';
    case POR_ID = 'id';
}
