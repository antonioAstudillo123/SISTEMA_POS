<?php


/***
 * Paso que debemos realizar para este caso de uso
 * 
 * 1- Obtener todos los productos de la base de datos que vengan en el array de items de la venta temporal 
 * 2- Verificar si tantos los productos obtenidos como los productos enviados son lo mismos y no hay faltantes
 * 3- Si hay faltantes, entonces buscamos cuales faltan e informamos al cliente de los productos que no estan y que no pueden venderse. 
 * 4- Ya teniendo los productos cargados, empezamos a comprobar si el stock de cada uno de ellos, es suficiente. 
 * 
 */

namespace App\Application\Venta\UseCases\RegistrarVenta;

use App\Application\Producto\Services\BuscarProductosPorCriterio\ServicioCargaLoteProductos;


class RegistrarVenta
{

    public function execute(RegistrarVentaIn $in)
    {

        //obtenemos los ids que nos manda el cliente 
        $ids = collect($in->items)->pluck('producto_id');

        //obtenemos los productos que se encuentren activos y esten dentro del conjunto de productos que el cliente nos manda.
        $productos = app(ServicioCargaLoteProductos::class)->execute($ids->all())->activos()->get();

        //Comprobamos si el lote esta completo entre lo que se encuentra y lo que manda el cliente 

        if (!$this->estaElLoteCompleto($productos->count(), $ids->count())) {
            $productosFaltantes = $this->identificarFaltantes($productos->pluck('id'), $ids);
            return new RegistrarVentaOut(RegistrarVentaOut::PRODUCTOS_FALTANTES, config('ventas.venta_en_curso.productos_faltantes'), ['productos' => $productosFaltantes]);
        }
    }



    private function estaElLoteCompleto(int $productosEncontrados, int $productosBase): bool
    {
        return ($productosEncontrados === $productosBase);
    }


    private function identificarFaltantes($productosEncontrados,   $productosOriginales)
    {
        return  $productosOriginales->diff($productosEncontrados);
    }
}
