<?php

namespace App\Application\Venta\UseCases\RegistrarVenta;


class RegistrarVentaIn
{
    public function __construct(public array $items, public string $tipoDePago, public float $montoRecibido) {}
}
