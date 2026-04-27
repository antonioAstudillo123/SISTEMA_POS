<?php

namespace App\Application\Venta\UseCases\RegistrarVenta;


class RegistrarVentaOut
{

    public const PRODUCTOS_FALTANTES = 1;
    public const VENTA_REGISTRADA_CON_EXITO = 2;
    public const SIN_PRODUCTOS = 3;
    public const ESTRUCTURA_ITEMS_INVALIDA = 4;
    public const PRODUCTOS_SIN_STOCK_SUFICIENTE = 5;


    public function __construct(public string $tipoSalida, public string $mensaje, public array $data) {}
}
