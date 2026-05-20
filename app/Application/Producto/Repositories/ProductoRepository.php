<?php

namespace App\Application\Producto\Repositories;

use App\Application\Venta\Exceptions\ProductoStockInsuficiente;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;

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



    public function aplicarPaginacion(Builder $query, int $paginas)
    {
        return $query->paginate($paginas);
    }


    public function establecerActivo(Producto $producto, bool $estado)
    {
        $producto->activo = $estado;
        return $producto->save();
    }


    public function obtenerProductosPaginados(int $paginado)
    {
        $query = $this->crearQueryBase();

        $query = $this->conCategoriaYMarca($query);

        return $this->aplicarPaginacion($query, $paginado);
    }


    public function buscarPorID(int $id): ?Producto
    {
        return $this->modelo->find($id);
    }


    private function conCategoriaYMarca(Builder $query): Builder
    {
        return $query->with(['categoria', 'marca']);
    }


    private function crearQueryBase(): Builder
    {
        return $this->modelo->query();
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
}
