<?php

namespace App\Application\Producto\Services\EditarProducto;

use App\Application\Producto\Exceptions\ProductoActualizacionException;
use App\Application\Producto\Repositories\ProductoEventoRepository;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;


class PersistidorEdicionProducto
{

    public function __construct(private ProductoRepository $productoRepository,  private ProductoEventoRepository $productoEventoRepository) {}



    public function persistir(Producto $producto, array $datosNuevos, int $usuarioId)
    {
        try {
            DB::beginTransaction();

            foreach ($datosNuevos as $campo => $valorNuevo) {
                $data = $this->formatearDataProductoEvento($producto->id, $usuarioId, $campo, $valorNuevo, $producto->getOriginal($campo));
                $this->productoEventoRepository->registrarEvento($data);
            }

            $producto->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ProductoActualizacionException();
        }

        return true;
    }



    private function formatearDataProductoEvento(int $productoId, int $usuarioId, string $campo, string $valorNuevo, string $valorAnterior)
    {
        return [
            'producto_id' => $productoId,
            'usuario_id' => $usuarioId,
            'tipo_evento' => 'Modificacion producto',
            'descripcion' => 'Se modifico una propiedad del producto',
            'estado_anterior' => $valorAnterior,
            'estado_nuevo' => $valorNuevo
        ];
    }
}
