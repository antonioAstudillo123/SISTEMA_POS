<?php

namespace App\Application\Venta\Repositories;

use App\Models\DetalleVenta;


class VentaDetalleRepository
{

    public function __construct(private DetalleVenta $modelo) {}



    public function guardarLineas(array $items, int $ventaId)
    {
        foreach ($items as $item) {

            $this->crearLinea($this->formatearLinea($item, $ventaId));
        }
    }


    private function crearLinea(array $item)
    {
        return $this->modelo->create($item);
    }

    private function formatearLinea(array $item, int $ventaId)
    {

        return [
            'venta_id' => $ventaId,
            'producto_id' => $item['producto_id'],
            'precio_unitario' => $item['precio'],
            'cantidad' => $item['cantidad'],
            'nombre_producto' => $item['nombre_producto'],
            'sku' => $item['sku'],
            'subtotal' => $item['importe']
        ];
    }
}
