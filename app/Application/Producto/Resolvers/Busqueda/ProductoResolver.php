<?php


namespace App\Application\Producto\Resolvers\Busqueda;

use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductoPorId;
use App\Application\Producto\Services\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;

class ProductoResolver
{
    public function por(TipoResolucionProducto $tipoResolucion, int|string $valor): ?Producto
    {

        return match ($tipoResolucion) {
            TipoResolucionProducto::POR_TERMINO =>  $this->prepararConsulta(app(BuscarProductosPorCriterio::class)->execute($valor)),
            TipoResolucionProducto::POR_ID => (ctype_digit((string) $valor)) ? $this->prepararConsulta(app(BuscarProductoPorId::class)->execute($valor)) : NULL,
        };
    }


    private function prepararConsulta(Builder $query): ?Producto
    {
        return $query->conCategoria()
            ->seleccionarCampos(['id', 'nombre', 'sku', 'precio', 'stock', 'categoria_id'])
            ->activos()
            ->first();
    }
}
