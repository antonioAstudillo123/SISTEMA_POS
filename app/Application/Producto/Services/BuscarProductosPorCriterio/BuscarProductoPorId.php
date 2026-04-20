<?php


namespace App\Application\Producto\Services\BuscarProductosPorCriterio;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;


class BuscarProductoPorId
{
    public function __construct(private Producto $modelo) {}


    public function execute(int $producto_id): Builder
    {

        return $this->modelo->query()->where('id', $producto_id);
    }
}
