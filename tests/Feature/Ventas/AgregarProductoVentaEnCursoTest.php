<?php

namespace Tests\Feature\Ventas;

use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCurso;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgregarProductoVentaEnCursoTest extends TestCase
{
    use CrearProductos;
    use RefreshDatabase;

    public function test_retorna_producto_no_encontrado_cuando_no_existe(): void
    {

        $terminoBusqueda = 'producto_no_existe';

        $in = new AgregarProductoVentaEnCursoIn(TipoResolucionProducto::POR_TERMINO, $terminoBusqueda, []);

        $out = app(AgregarProductoVentaEnCurso::class)->execute($in);


        $this->assertEquals(AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO, $out->tipo);
        $this->assertEquals('Producto no encontrado', $out->mensaje);
        $this->assertNull($out->data);
    }

    public function test_incrementa_cantidad_si_producto_ya_existe_en_items(): void
    {

        $atributos = [
            'nombre' => 'Producto Test Unico',
            'sku' => 'SKU-TEST-UNICO',
            'stock' => 50,
        ];

        $producto = $this->obtenerProducto($atributos);
        $producto->load('categoria');

        $items = [
            [
                'producto_id' => $producto->id,
                'nombre' => $producto->nombre,
                'sku' => $producto->sku,
                'categoria' => $producto->categoria->nombre,
                'precio' => $producto->precio,
                'cantidad' => 9
            ]
        ];

        $in = new AgregarProductoVentaEnCursoIn(TipoResolucionProducto::POR_ID, $producto->id, $items);

        //Ejecutamos metodo a testear 
        $out = app(AgregarProductoVentaEnCurso::class)->execute($in);

        $this->assertEquals(AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO, $out->tipo);
        $this->assertNotNull($out->data);
        $this->assertCount(1, $out->data);
        $this->assertEquals(10, $out->data[0]['cantidad']);
        $this->assertEquals('Producto agregado con exito', $out->mensaje);
    }


    public function test_retorna_producto_sin_stock_cuando_incrementar_producto_supera_stock_disponible(): void
    {
        $atributos = [
            'nombre' => 'Producto Test Unico',
            'sku' => 'SKU-TEST-UNICO',
            'stock' => 5,
        ];

        $producto = $this->obtenerProducto($atributos);


        $items = [
            [
                'producto_id' => $producto->id,
                'nombre' => 'Nombre test',
                'sku' => 'Sku test',
                'categoria' => 'Category 1',
                'precio' => 'Precio test',
                'cantidad' => 5
            ]
        ];

        $in = new AgregarProductoVentaEnCursoIn(TipoResolucionProducto::POR_ID, $producto->id, $items);

        //Procesamos metodo a probar
        $out = app(AgregarProductoVentaEnCurso::class)->execute($in);


        $this->assertEquals(AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK, $out->tipo);
        $this->assertNull($out->data);
        $this->assertEquals('Producto sin stock suficiente', $out->mensaje);
    }


    public function test_agrega_producto_al_carrito_cuando_hay_stock_suficiente()
    {
        $atributos = [
            'nombre' => 'Producto Test Unico',
            'sku' => 'SKU-TEST-UNICO',
            'stock' => 10,
        ];

        $producto = $this->obtenerProducto($atributos);


        $items = [
            [
                'producto_id' => $producto->id,
                'nombre' => 'Nombre test',
                'sku' => 'Sku test',
                'categoria' => 'Category 1',
                'precio' => 'Precio test',
                'cantidad' => 5
            ]
        ];

        $in = new AgregarProductoVentaEnCursoIn(TipoResolucionProducto::POR_ID, $producto->id, $items);;
        //Procesamos metodo a probar
        $out = app(AgregarProductoVentaEnCurso::class)->execute($in);


        $this->assertEquals(AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO, $out->tipo);
        $this->assertNotNull($out->data);
        $this->assertEquals('Producto agregado con exito', $out->mensaje);
    }
}
