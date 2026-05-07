<?php

namespace App\Application\Producto\UseCases\RegistrarProducto;

class RegistrarProductoOut
{
    public const PRODUCTO_REGISTRADO = 1;
    public const PRODUCTO_NOMBRE_DUPLICADO = 2;
    public const PRODUCTO_SKU_DUPLICADO = 3;
    public const DATOS_INVALIDOS = 4;
    public const MARCA_NO_EXISTE = 5;
    public const CATEGORIA_NO_EXISTE = 6;
    public const PRODUCTO_NO_PUDO_PERSISTIR = 7;



    public function __construct(public string $tipoSalida, public string $mensaje) {}
}
