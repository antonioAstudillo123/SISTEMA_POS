<?php

namespace App\Application\Venta\Services;

use App\Application\Venta\Exceptions\NoSePudoPersistirVentaException;
use App\Application\Venta\Repositories\VentaRepository;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class PersistirVentaCompleta
{


    public function __construct(private VentaRepository $ventaRepository) {}

    public function persistir(array $items, Venta $venta)
    {
        try {
            DB::beginTransaction();

            $venta = $this->ventaRepository->guardar($venta);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            throw new NoSePudoPersistirVentaException('La venta no pudo almacenarse');
        }
    }
}
