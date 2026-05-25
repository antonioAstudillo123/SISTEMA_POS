<?php


namespace App\Application\Caja\UseCases\AperturarCaja;


class AperturarCajaOut
{

    public function __construct(public AperturarCajaResultado $tipoSalida, public ?string $mensaje, public ?array $data) {}
}
