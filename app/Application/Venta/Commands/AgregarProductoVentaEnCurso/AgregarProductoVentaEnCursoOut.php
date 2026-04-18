<?php


namespace App\Application\Venta\Commands\AgregarProductoVentaEnCurso;



class AgregarProductoVentaEnCursoOut
{

    public const PRODUCTO_AGREGADO = 1;
    public const PRODUCTO_NO_ENCONTRADO = 2;
    public const PRODUCTO_SIN_STOCK = 3;


    public function __construct(public int $tipo, public string $mensaje, public ?array $data) {}
}
