<?php


namespace App\Application\Venta\UseCases\AgregarProductoVentaEnCurso;

use App\Application\Producto\Resolvers\Busqueda\ProductoResolver;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Models\Producto;

class AgregarProductoVentaEnCurso
{


    public function __construct(private ProductoResolver $resolver) {}



    public function execute(AgregarProductoVentaEnCursoIn $in): AgregarProductoVentaEnCursoOut
    {

        //Obtenemos el producto
        $producto = $this->resolver->por($in->tipoResolucion, $in->valor);


        //Si el producto no existe retornamos salida en un escenario de producto no encontrado 
        if (is_null($producto)) {
            return (new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO, 'Producto no encontrado', null));
        }


        //Si el producto existe, entonces buscamos dentro del array de items, si el modelo obtenido ya se encuentra almacenado en items 
        $indiceItem = $this->buscarItem($in->items, $producto->id);

        //Modificamos la cantidad que se pretende añadir
        $cantidad = is_null($indiceItem) ? $in->cantidad : $in->cantidad + (int) $in->items[$indiceItem]['cantidad'];


        if (!$producto->tieneStockSuficiente($cantidad)) {
            return (new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK, 'Producto sin stock suficiente', null));
        }

        $item = array_merge($this->mapearProductoAItem($producto), ['cantidad' => $cantidad]);


        $items = $this->agregarItem($item, $in->items, $indiceItem);

        return new AgregarProductoVentaEnCursoOut(AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO, 'Producto agregado con exito', $items);
    }



    private function mapearProductoAItem(Producto $producto): array
    {
        return [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'sku' => $producto->sku,
            'categoria' => $producto->categoria->nombre,
            'precio' => $producto->precio,
        ];
    }

    private function agregarItem(array $item, array $items, int|null $indiceItem): array
    {
        if (is_null($indiceItem)) {
            $items[] = $item;
            return $items;
        }

        $items[$indiceItem]['cantidad'] = $item['cantidad'];
        return $items;
    }



    private function buscarItem(array $items, int $id)
    {
        return array_find_key($items, fn($elemento) => $elemento['producto_id'] === $id);
    }
}
