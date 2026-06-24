<?php


namespace App\Application\Almacen\UseCases\RegistrarEntradaStock;


final readonly class RegistrarEntradaStockDTO
{
    public function __construct(
        public int $productoId,
        public string $motivo,
        public int $cantidad,
        public int $usuarioId,
        public ?string $observaciones = null,
    ) {}
}
