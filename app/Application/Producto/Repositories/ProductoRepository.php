<?php

namespace App\Application\Producto\Repositories;

use App\Application\Producto\Services\ListarProductos\ListarProductosIn;
use App\Application\Venta\Exceptions\ProductoStockInsuficiente;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductoRepository
{

    public function __construct(private Producto $modelo) {}


    public function descontarStockDeVenta(array $items): void
    {
        foreach ($items as $item) {
            $producto = $this->queryPorId($item['producto_id'])->first();

            if (!$producto->tieneStockSuficiente($item['cantidad'])) {

                throw new ProductoStockInsuficiente("No hay stock suficiente para este producto:  {$producto->id}");
            }

            $producto->stock -= $item['cantidad'];
            $producto->save();
        }

        return;
    }

    public function queryPorId(int $producto_id): Builder
    {
        return $this->modelo->query()->where('id', $producto_id);
    }



    public function existeCampo(string $nombreCampo,   string $valor): bool
    {
        return $this->modelo->where($nombreCampo, $valor)->exists();
    }


    public function crear(array $atributos): ?Producto
    {
        return $this->modelo::create($atributos);
    }


    public function actualizar(array $data, int $productoId): bool
    {
        return $this->crearQueryBase()->where('id', $productoId)
            ->update($data);
    }



    public function aplicarPaginacion(Builder $query, int $paginas)
    {
        return $query->paginate($paginas);
    }


    public function establecerActivo(Producto $producto, bool $estado)
    {
        $producto->activo = $estado;
        return $producto->save();
    }

    public function aplicarFiltros(ListarProductosIn $in)
    {
        $query = $this->crearQueryBase();

        if ($in->criterioBusqueda !== '') {
            $query = $this->aplicarBusquedaPorCriterio($query, $in->criterioBusqueda);
        } else {
            $query = $this->filtrarPorMarca($query, $in->marca_id);
            $query = $this->filtrarPorCategoria($query, $in->categoria_id);
            $query = $this->filtrarPorEstado($query, $in->estado);
            $query = $this->conCategoriaYMarca($query);
        }

        return $this->aplicarPaginacion($query, $in->paginador);
    }


    public function buscarPorID(int $id): ?Producto
    {
        return $this->modelo->find($id);
    }

    public function existeOtroConNombre(int $productoId, string $nombre): bool
    {
        return $this->modelo->query()
            ->where('id', '!=', $productoId)
            ->where('nombre', $nombre)
            ->exists();
    }


    public function existeOtroConSku(int $productoId, string $sku): bool
    {
        return $this->modelo->query()
            ->where('id', '!=', $productoId)
            ->where('sku', $sku)
            ->exists();
    }

    public function obtenerMetricasListaProductos(): Producto
    {
        return $this->modelo->query()
            ->selectRaw('COUNT(*) as total_productos')
            ->selectRaw('SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as productos_activos')
            ->selectRaw('SUM(CASE WHEN activo = 0 THEN 1 ELSE 0 END) as productos_inactivos')
            ->selectRaw('SUM(CASE WHEN stock <= 5 THEN 1 ELSE 0 END) as productos_stock_bajo')
            ->first();
    }

    public function obtenerProductosConStockBajo(int $stockMinimo, int $cantidadDeProductos)
    {
        $query = $this->crearQueryBase()->where('stock', '<', $stockMinimo);


        $query = $this->conCategoriaYMarca($query);

        return $query->paginate($cantidadDeProductos);
    }



    public function conCategoriaYMarca(Builder $query): Builder
    {
        return $query->with(['categoria', 'marca']);
    }


    public function crearQueryBase(): Builder
    {
        return $this->modelo->query();
    }


    public function aplicarBusquedaPorCriterio(Builder $query, string $termino): Builder
    {
        $query->where(function ($q) use ($termino) {
            $q->where('sku', 'like', "%$termino%")
                ->orWhere('nombre', 'like', "%$termino%");
        });

        return $query;
    }


    public function filtrarPorMarca(Builder $query, string $marcaId): Builder
    {
        return $query->when($marcaId, function ($query) use ($marcaId) {
            $query->where('marca_id', $marcaId);
        });
    }



    public function filtrarPorCategoria(Builder $query, string $categoriaId): Builder
    {
        return $query->when($categoriaId, function ($query) use ($categoriaId) {
            $query->where('categoria_id', $categoriaId);
        });
    }


    public function filtrarPorEstado(Builder $query, string $estado): Builder
    {
        return $query->when($estado, function ($query) use ($estado) {
            $estado = (Str::lower($estado) === 'activos');
            $query->where('activo', $estado);
        });
    }



    public function filtrarPorEstadoInventario(Builder $query, ?string $estado): Builder
    {
        return $query->when(
            $estado,
            function (Builder $query) use ($estado) {
                match (Str::lower($estado)) {
                    'disponibles' => $query->where('stock', '>', 0)->where('activo', true),
                    'inactivos' => $query->where('activo', false),
                    'stock_bajo'  => $query->where('stock', '>', 0)
                        ->where('stock', '<', 5)->where('activo', true),
                    'agotados'    => $query->where('stock', 0)->where('activo', true),
                    default       => null,
                };
            }
        );
    }


    public function obtenerMetricasInventario(Builder $query)
    {
        return $query
            ->selectRaw('
            SUM(CASE WHEN activo = true THEN 1 ELSE 0 END) AS productos_activos,
            COALESCE(SUM(stock), 0) AS unidades_stock,
            SUM(CASE WHEN stock > 0 AND stock < 5 THEN 1 ELSE 0 END) AS stock_bajo,
            SUM(CASE WHEN stock <= 0 AND activo = true THEN 1 ELSE 0 END) AS agotados,
            COALESCE(SUM(stock * precio), 0) AS valor_estimado
        ')
            ->first();
    }
}
