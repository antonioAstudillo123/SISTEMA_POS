<?php


namespace App\Application\Almacen\UseCases\RegistrarEntradaStock;

class RegistrarEntradaStockOut
{


    public function __construct(public RegistrarEntradaStockStatus $tipoSalida, public string $mensaje, public ?array $data = []) {}
}
