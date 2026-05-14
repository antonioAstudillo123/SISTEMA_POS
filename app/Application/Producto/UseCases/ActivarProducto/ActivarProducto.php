<?php

namespace App\Application\Producto\UseCases\ActivarProducto;

use App\Application\Producto\Exceptions\ProductoCambioActivoException;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioActivoProductoIn;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioDeActivoProducto;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProductoIn;


class ActivarProducto
{

    public function __construct(private ProductoRepository $productoRepository, private PersistirCambioDeActivoProducto $persistidorDesactivacionProducto) {}


    public function execute(ActivarProductoIn $in): ActivarProductoOut
    {

        $producto = $this->productoRepository->buscarPorID($in->productoId);


        if (is_null($producto)) {
            return new ActivarProductoOut(ActivarProductoOut::PRODUCTO_NO_ENCONTRADO, null, null);
        }


        if ($producto->activo) {
            return new ActivarProductoOut(ActivarProductoOut::PRODUCTO_YA_ESTA_ACTIVADO, $producto->id, $producto->nombre);
        }


        try {

            $entradaPersistidor = new PersistirCambioActivoProductoIn(
                $producto,
                $in->usuarioId,
                'Activar producto',
                'Producto actiado correctamente',
                'Inactivo',
                'Activo',
                true
            );

            $this->persistidorDesactivacionProducto->persistir($entradaPersistidor);
        } catch (ProductoCambioActivoException $th) {
            return new ActivarProductoOut(ActivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION, null, null);
        }

        return new ActivarProductoOut(ActivarProductoOut::PRODUCTO_ACTIVADO_CORRECTAMENTE, $producto->id, $producto->nombre);
    }
}
