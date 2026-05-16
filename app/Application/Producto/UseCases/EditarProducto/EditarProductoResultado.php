<?php

namespace App\Application\Producto\UseCases\EditarProducto;


enum EditarProductoResultado: int
{
    case PRODUCTO_ACTUALIZADO = 1;
    case SIN_CAMBIOS = 2;
    case PRODUCTO_NO_ENCONTRADO = 3;
    case CATEGORIA_NO_EXISTE = 4;
    case MARCA_NO_EXISTE = 5;
    case DATOS_INVALIDOS = 6;
    case ERROR_ACTUALIZANDO_PRODUCTO = 7;
    case NOMBRE_PRODUCTO_REPETIDO = 8;
    case SKU_DEL_PRODUCTO_REPETIDO = 9;
}
