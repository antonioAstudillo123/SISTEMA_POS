<?php

namespace App\Exports;

use App\Application\Almacen\Services\ObtenerMovimientosService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MovimientosInventarioExport implements FromCollection, WithHeadings
{
    public function __construct(
        private ?string $fechaInicio,
        private ?string $fechaFin,
        private ?string $tipoMovimiento
    ) {}



    public function collection()
    {
        return app(ObtenerMovimientosService::class)->ejecutar($this->fechaInicio, $this->fechaFin, $this->tipoMovimiento)->get()
            ->map(fn($movimiento) => [
                'fecha' => $movimiento->created_at->format('d/m/Y H:i'),
                'producto' => $movimiento->producto->nombre,
                'sku' => $movimiento->producto->sku,
                'tipo' => $movimiento->tipo,
                'cantidad' => $movimiento->cantidad,
                'motivo' => $movimiento->motivo,
                'stock_anterior' => $movimiento->stock_anterior,
                'stock_nuevo' => $movimiento->stock_nuevo,
                'usuario' => $movimiento->usuario->name,
            ]);
    }

    public function headings(): array
    {
        return [
            'Fecha',
            'Producto',
            'SKU',
            'Tipo',
            'Cantidad',
            'Motivo',
            'Stock anterior',
            'Stock nuevo',
            'Usuario'
        ];
    }
}
