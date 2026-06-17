<?php

namespace App\Livewire\Forms\Ventas;

use Livewire\Form;

class DetalleVentaForm extends Form
{
    public string $folio;
    public  $fecha;
    public string $metodoPago;
    public string $caja;
    public string $cajero;
    public array $productos = [];
    public float $subtotal;
    public float $descuento;
    public float $total;
    public float $montoRecibido;
    public float $cambio;
}
