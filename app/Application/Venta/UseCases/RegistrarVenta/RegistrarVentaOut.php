<?php

namespace App\Application\Venta\UseCases\RegistrarVenta;


class RegistrarVentaOut
{

    public const PRODUCTOS_FALTANTES = 1;
    public const VENTA_REGISTRADA_CON_EXITO = 2;
    public const SIN_PRODUCTOS = 3;
    public const ESTRUCTURA_ITEMS_INVALIDA = 4;
    public const PRODUCTOS_SIN_STOCK_SUFICIENTE = 5;
    public const NO_SE_PUDO_PERSISTIR_VENTA = 6;
    public const PAGO_INSUFICIENTE = 7;
    public const VENTA_REGISTRA_CON_EXITO = 8;
    public const NO_HAY_CAJAS_ABIERTAS = 9;


    public function __construct(public string $tipoSalida, public string $mensaje, public array $data) {}
}
