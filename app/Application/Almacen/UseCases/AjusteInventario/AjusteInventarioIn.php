<?php

namespace App\Application\Almacen\UseCases\AjusteInventario;

final readonly class AjusteInventarioIn
{
    public function __construct(public int $productoId, public int $usuarioId, public int $conteoFisico, public string $motivoAjuste, public ?string $observaciones) {}
}
