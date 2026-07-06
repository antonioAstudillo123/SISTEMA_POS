<?php

namespace App\Application\Venta\Repositories;

use App\Models\DetalleVenta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;


class VentaDetalleRepository
{

    public function __construct(private DetalleVenta $modelo) {}



    public function guardarLineas(array $items, int $ventaId)
    {
        foreach ($items as $item) {

            $this->crearLinea($this->formatearLinea($item, $ventaId));
        }
    }

    public function queryBase()
    {
        return $this->modelo->query();
    }


    public function calcularProductosVendidos(Builder $query)
    {
        return $query->sum('cantidad');
    }


    public function obtenerProductosMasVendidos(Builder $query, ?int $limite = 5)
    {
        return $query
            ->select(
                'producto_id',
                'nombre_producto',
                DB::raw('SUM(cantidad) as veces_vendido')
            )
            ->groupBy('producto_id', 'nombre_producto')
            ->orderByDesc('veces_vendido')
            ->limit($limite)
            ->get();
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
