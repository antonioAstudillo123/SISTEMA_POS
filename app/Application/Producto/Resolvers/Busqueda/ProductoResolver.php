<?php


namespace App\Application\Producto\Resolvers\Busqueda;

use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use App\Models\Producto;

class ProductoResolver
{
    public function por(TipoResolucionProducto $tipoResolucion, int|string $valor): ?Producto
    {

        return match ($tipoResolucion) {
            TipoResolucionProducto::POR_TERMINO => app(BuscarProductosPorCriterio::class)->execute($valor)->with(['categoria' => function ($query) {
                $query->select('id', 'nombre');
            }])->select('id', 'nombre', 'sku', 'precio', 'stock', 'categoria_id')->activos()->first()
        };
    }
}
