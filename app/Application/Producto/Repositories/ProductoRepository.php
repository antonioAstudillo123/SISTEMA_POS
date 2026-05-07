<?php

namespace App\Application\Producto\Repositories;

use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoIn;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoOut;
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


    public function crear(RegistrarProductoIn $in): ?Producto
    {
        $producto = new Producto();

        $producto->marca_id = $in->marcaId;
        $producto->categoria_id = $in->categoriaId;
        $producto->nombre = $in->getNombre();
        $producto->descripcion = $in->getDescripcion();
        $producto->sku = $in->getSku();
        $producto->precio = $in->precio;
        $producto->stock = $in->stockInicial;
        $producto->activo = $in->productoActivo;
        $producto->presentacion = $in->getPresentacion();

        return $producto->save() ? $producto : null;
    }
}
