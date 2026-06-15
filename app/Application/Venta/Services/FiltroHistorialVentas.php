<?php

namespace App\Application\Venta\Services;


final class FiltroHistorialVentas
{
    public function __construct(public ?string $fechaInicio, public ?string $fechaFin, public ?string $folio,  public ?int $paginador) {}
}
