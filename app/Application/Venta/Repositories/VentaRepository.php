<?php

namespace App\Application\Venta\Repositories;

use App\Models\Venta;

class VentaRepository
{

    public function __construct(private Venta $modelo) {}

    public function guardar(Venta $venta): Venta
    {
        $venta->save();
        return $venta;
    }
}
