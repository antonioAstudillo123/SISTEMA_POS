<?php

namespace App\Application\Almacen\UseCases\AjusteInventario;

use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventarioStatus;



final readonly class AjusteInventarioOut
{
    public function __construct(public AjusteInventarioStatus $tipoSalida, public string $mensaje, public ?array $data) {}
}
