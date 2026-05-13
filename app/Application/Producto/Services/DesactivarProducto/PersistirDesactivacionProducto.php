<?php

namespace App\Application\Producto\Services\DesactivarProducto;

use App\Application\Producto\Exceptions\ProductoDesactivacionException;
use App\Application\Producto\Repositories\ProductoEventoRepository;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class PersistirDesactivacionProducto
{

    public function __construct(private ProductoRepository $productoRepository,  private ProductoEventoRepository $productoEventoRepository) {}


    public function persistir(Producto $producto, int $usuarioId)
    {

        DB::beginTransaction();

        try {
            $this->productoRepository->desactivar($producto);
            $this->productoEventoRepository->registrarEvento($this->formatearProductoEventoData($producto, $usuarioId));

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ProductoDesactivacionException("No se pudo desactivar: " . $e->getMessage());
        }
    }



    private function formatearProductoEventoData(Producto $producto, int $usuarioId)
    {
        return [
            'producto_id' => $producto->id,
            'usuario_id' => $usuarioId,
            'tipo_evento' => 'Desactivar Producto',
            'descripcion' => 'Desactivando el producto del catalogo',
            'estado_anterior' => 'Activo',
            'estado_nuevo' => 'Inactivo'
        ];
    }
}
