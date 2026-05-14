<?php

namespace App\Application\Producto\UseCases\DesactivarProducto;

use App\Application\Producto\Exceptions\ProductoCambioActivoException;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioActivoProductoIn;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioDeActivoProducto;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoOut;


class DesactivarProducto
{

    public function __construct(private ProductoRepository $productoRepository, private PersistirCambioDeActivoProducto $persistidorDesactivacionProducto) {}




    public function execute(DesactivarProductoIn $in): DesactivarProductoOut
    {

        $producto = $this->productoRepository->buscarPorID($in->productoId);


        if (is_null($producto)) {
            return new DesactivarProductoOut(DesactivarProductoOut::PRODUCTO_NO_ENCONTRADO, null, null);
        }


        if (!$producto->activo) {
            return new DesactivarProductoOut(DesactivarProductoOut::PRODUCTO_YA_ESTA_DESACTIVADO, $producto->id, $producto->nombre);
        }


        try {

            $entradaPersistidor = new PersistirCambioActivoProductoIn(
                $producto,
                $in->usuarioId,
                'Desactivar producto',
                'Producto desactivado correctamente',
                'Activo',
                'Inactivo',
                false
            );

            $this->persistidorDesactivacionProducto->persistir($entradaPersistidor);
        } catch (ProductoCambioActivoException $th) {
            return new DesactivarProductoOut(DesactivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION, null, null);
        }

        return new DesactivarProductoOut(DesactivarProductoOut::PRODUCTO_DESACTIVADO_CORRECTAMENTE, $producto->id, $producto->nombre);
    }
}
