<?php

namespace App\Application\Almacen\Services;

use App\Application\Almacen\DTOs\RegistrarMovimientoAlmacenDTO;
use App\Application\Almacen\Repositories\MovimientosInventarioRepository;
use App\Application\Producto\Repositories\ProductoRepository;
use Illuminate\Support\Facades\DB;

class MovimientoAlmacenTransactionService
{



    public function __construct(private ProductoRepository $productoRepository, private MovimientosInventarioRepository $movimientosRepository) {}



    public function ejecutar(RegistrarMovimientoAlmacenDTO $in): array
    {
        return DB::transaction(function () use ($in) {
            $dataProducto = ['stock' => $in->stock_nuevo];
            $this->productoRepository->actualizar($dataProducto, $in->productoId);

            $dataMovimiento = [
                'tipo' => $in->tipo,
                'motivo' => $in->motivo,
                'cantidad' => $in->cantidad,
                'stock_anterior' => $in->stock_anterior,
                'stock_nuevo' => $in->stock_nuevo,
                'observacion' => $in->obseracion,
                'producto_id' => $in->productoId,
                'venta_id' => $in->ventaId,
                'usuario_id' => $in->usuarioId
            ];

            $movimientoRegistrado = $this->movimientosRepository->registrarMovimiento($dataMovimiento);


            return ['movimientoRegistrado' => $movimientoRegistrado];
        });
    }
}
