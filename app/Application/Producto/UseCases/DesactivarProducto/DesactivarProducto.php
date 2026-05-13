<?php

namespace App\Application\Producto\UseCases\DesactivarProducto;

use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\DesactivarProducto\PersistirDesactivacionProducto;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoOut;
use App\Application\Producto\Exceptions\ProductoDesactivacionException;


class DesactivarProducto
{

    public function __construct(private ProductoRepository $productoRepository, private PersistirDesactivacionProducto $persistidorDesactivacionProducto) {}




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
            $this->persistidorDesactivacionProducto->persistir($producto, $in->usuarioId);
        } catch (ProductoDesactivacionException $th) {
            return new DesactivarProductoOut(DesactivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION, null, null);
        }

        return new DesactivarProductoOut(DesactivarProductoOut::PRODUCTO_DESACTIVADO_CORRECTAMENTE, $producto->id, $producto->nombre);
    }
}
