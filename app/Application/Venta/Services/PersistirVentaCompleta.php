<?php

namespace App\Application\Venta\Services;

use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Venta\Exceptions\NoSePudoPersistirVentaException;
use App\Application\Venta\Repositories\VentaDetalleRepository;
use App\Application\Venta\Repositories\VentaRepository;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class PersistirVentaCompleta
{


    public function __construct(private VentaRepository $ventaRepository, private VentaDetalleRepository $ventaDetalleRepository, private ProductoRepository $productoRepository) {}

    public function persistir(array $items, Venta $venta)
    {
        try {
            DB::beginTransaction();

            $venta = $this->ventaRepository->guardar($venta);
            $this->ventaDetalleRepository->guardarLineas($items, $venta->id);
            $this->productoRepository->descontarStockDeVenta($items);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dump($th->getMessage());
            throw new NoSePudoPersistirVentaException('La venta no pudo almacenarse');
        }
    }
}
