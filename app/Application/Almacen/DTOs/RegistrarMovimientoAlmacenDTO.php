<?php

namespace App\Application\Almacen\DTOs;



final class RegistrarMovimientoAlmacenDTO
{

    public function __construct(

        public string $tipo,
        public string $motivo,
        public int $cantidad,
        public int $stock_anterior,
        public int $stock_nuevo,
        public ?string $obseracion,
        public int $productoId,
        public ?int $ventaId,
        public int $usuarioId

    ) {}
}
