<?php


namespace App\Application\Producto\Services\BuscarProductosPorCriterio;;

use App\Application\Producto\Repositories\ProductoRepository;
use Illuminate\Database\Eloquent\Builder;


class BuscarProductoPorId
{
    public function __construct(private ProductoRepository $repository) {}


    public function execute(int $producto_id): Builder
    {
        return $this->repository->queryPorId($producto_id);
    }
}
