<?php


namespace App\Application\Venta\Services;

use App\Application\Venta\Exceptions\PagoInsuficienteException;
use App\Models\Venta;



class ArmadorVenta
{


    public function preparar(array $items, float $montoRecibido, int $usuario_id, string $metodo_pago, int $caja_id): Venta
    {

        $venta = new Venta();

        $venta->usuario_id = $usuario_id;
        $venta->subtotal = $this->calcularSubtotal($items);
        $venta->descuento = 0;
        $venta->total = $this->calcularTotal($items);
        $venta->monto_recibido = $montoRecibido;
        $venta->cambio = $this->calcularCambio($venta->total, $venta->monto_recibido);
        $venta->metodo_pago = $metodo_pago;
        $venta->caja_id = $caja_id;


        return $venta;
    }



    private function calcularSubtotal(array $items)
    {

        return array_reduce($items, function ($carry, $item) {

            return $carry += $item['importe'];
        }, 0);
    }

    private function calcularTotal(array $items)
    {

        return array_reduce($items, function ($carry, $item) {

            return $carry += $item['importe'];
        }, 0);
    }


    private function calcularCambio(float $total,   float $montoRecibido)
    {
        if ($total > $montoRecibido) {
            throw new PagoInsuficienteException('El monto recibido es menor al total de la compra');
        }

        return $montoRecibido - $total;
    }
}
