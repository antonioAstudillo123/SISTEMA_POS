<?php

namespace Tests\Feature\Ventas;

use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCurso;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AgregarProductoVentaEnCursoTest extends TestCase
{
    use CrearProductos;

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
        $marca = Marca::factory()->create();
        $categoria = Categoria::factory()->create();

        $producto = Producto::factory()->create([
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
            'nombre' => 'Producto Test Unico',
            'sku' => 'SKU-TEST-UNICO',
            'precio' => 100,
            'stock' => 50,
        ]);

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
        $this->assertCount(1, $out->data);
        $this->assertEquals(10, $out->data[0]['cantidad']);
    }
}

/**
 * 
 * 
 * return [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'sku' => $producto->sku,
            'categoria' => $producto->categoria->nombre,
            'precio' => $producto->precio,
        ];
 */
