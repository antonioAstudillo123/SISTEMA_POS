<?php

namespace App\Application\Almacen\Repositories;

use App\Models\MovimientoInventario;

class MovimientosInventarioRepository
{
    public function __construct(private MovimientoInventario $modelo) {}


    public function registrarMovimiento(array $data): ?MovimientoInventario
    {
        return $this->modelo->create($data);
    }
}
