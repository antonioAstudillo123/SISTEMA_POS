<?php

namespace App\Application\Producto\Services\DesactivarProducto;

use App\Application\Producto\Exceptions\ProductoCambioActivoException;
use App\Application\Producto\Repositories\ProductoEventoRepository;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioActivoProductoIn;
use Illuminate\Support\Facades\DB;

class PersistirCambioDeActivoProducto
{

    public function __construct(private ProductoRepository $productoRepository,  private ProductoEventoRepository $productoEventoRepository) {}


    public function persistir(PersistirCambioActivoProductoIn $in): bool
    {

        try {
            DB::beginTransaction();

            $this->productoRepository->establecerActivo($in->producto, $in->nuevoActivo);
            $this->productoEventoRepository->registrarEvento($this->formatearProductoEventoData($in));

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ProductoCambioActivoException("No se pudo desactivar: " . $e->getMessage());
        }

        return true;
    }



    private function formatearProductoEventoData(PersistirCambioActivoProductoIn $in)
    {
        return [
            'producto_id' => $in->producto->id,
            'usuario_id' => $in->usuarioId,
            'tipo_evento' => $in->tipoEvento,
            'descripcion' => $in->descripcion,
            'estado_anterior' => $in->estadoAnterior,
            'estado_nuevo' => $in->estadoNuevo
        ];
    }
}
