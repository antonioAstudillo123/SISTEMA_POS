<?php

namespace App\Application\Producto\Services\ListarProductos;

use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\ListarProductos\ListarProductosIn;

class ListarProductos
{

    public function __construct(private ProductoRepository $productoRepository) {}

    public function listarPaginado(ListarProductosIn $in)
    {
        return $this->productoRepository->obtenerProductosPaginados($in->paginador);
    }
}
