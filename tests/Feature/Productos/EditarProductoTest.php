<?php

namespace Tests\Feature\Productos;

use App\Application\Producto\UseCases\EditarProducto\EditarProducto;
use App\Application\Producto\UseCases\EditarProducto\EditarProductoIn;
use App\Application\Producto\UseCases\EditarProducto\EditarProductoResultado;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EditarProductoTest extends TestCase
{
    use RefreshDatabase;
    use CrearProductos;

    public function test_deberia_retornar_datos_invalidos_cuando_el_input_es_invalido(): void
    {


        $in = new EditarProductoIn(
            '',
            'SKU-45',
            'Lorem pias aps',
            815.36,
            'presentacion uno',
            1,
            1,
            1,
            1

        );


        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::DATOS_INVALIDOS);
        $this->assertEquals($out->mensaje, 'Verifica la información capturada antes de continuar.');
        $this->assertNull($out->data);
    }



    public function test_deberia_retornar_marca_no_existente_cuando_la_marca_no_existe(): void
    {

        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();
        $atributos = ['marca_id' => $marca->id, 'categoria_id' => $categoria->id, 'activo' => true];

        $producto = $this->crearProducto($atributos);

        $in = new EditarProductoIn(
            'Producto 1',
            'SKU-45',
            'Lorem pias aps',
            815.36,
            'presentacion uno',
            $marca->id + 3,
            $categoria->id,
            $producto->id,
            1

        );

        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::MARCA_NO_EXISTE);
        $this->assertEquals($out->mensaje, 'La marca seleccionada ya no existe');
        $this->assertNull($out->data);
    }


    public function test_deberia_retornar_categoria_no_existente_cuando_la_categoria_no_existe(): void
    {

        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();
        $atributos = ['marca_id' => $marca->id, 'categoria_id' => $categoria->id, 'activo' => true];

        $producto = $this->crearProducto($atributos);

        $in = new EditarProductoIn(
            'Producto 1',
            'SKU-45',
            'Lorem pias aps',
            815.36,
            'presentacion uno',
            $marca->id,
            $categoria->id + 3,
            $producto->id,
            1

        );

        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::CATEGORIA_NO_EXISTE);
        $this->assertEquals($out->mensaje, 'La categoría seleccionada ya no existe.');
        $this->assertNull($out->data);
    }


    public function test_deberia_retornar_producto_no_encontrado_cuando_el_producto_no_existe(): void
    {

        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();
        $producto = $this->obtenerProducto(['activo' => true]);

        $in = new EditarProductoIn(
            'Producto 1',
            'SKU-45',
            'Lorem pias aps',
            815.36,
            'presentacion uno',
            $marca->id,
            $categoria->id,
            $producto->id + 4,
            1

        );

        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::PRODUCTO_NO_ENCONTRADO);
        $this->assertEquals($out->mensaje, 'No pudimos encontrar el producto seleccionado.');
        $this->assertNull($out->data);
    }


    public function test_deberia_retornar_nombre_duplicado_cuando_ya_existe_otro_producto_con_el_mismo_nombre(): void
    {
        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();
        $producto1 = $this->obtenerProducto(['activo' => true]);
        $producto2 = $this->obtenerProducto(['activo' => true]);

        $in = new EditarProductoIn(
            $producto1->nombre,
            'SKU-45',
            'Lorem pias aps',
            815.36,
            'presentacion uno',
            $marca->id,
            $categoria->id,
            $producto2->id,
            1
        );

        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::NOMBRE_PRODUCTO_REPETIDO);
        $this->assertEquals($out->mensaje, 'Ya existe un producto con ese nombre.');
        $this->assertNull($out->data);
    }


    public function test_deberia_retornar_sku_duplicado_cuando_ya_existe_otro_producto_con_el_mismo_sku(): void
    {
        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();
        $producto1 = $this->obtenerProducto(['activo' => true]);
        $producto2 = $this->obtenerProducto(['activo' => true]);

        $in = new EditarProductoIn(
            $producto2->nombre,
            $producto1->sku,
            'Lorem pias aps',
            815.36,
            'presentacion uno',
            $marca->id,
            $categoria->id,
            $producto2->id,
            1
        );

        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::SKU_DEL_PRODUCTO_REPETIDO);
        $this->assertEquals($out->mensaje, 'Ya existe un producto con ese SKU.');
        $this->assertNull($out->data);
    }


    public function test_deberia_no_actualizar_el_producto_cuando_no_hay_cambios_en_los_datos(): void
    {
        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();
        $atributos = ['marca_id' => $marca->id, 'categoria_id' => $categoria->id, 'activo' => true];
        $producto = $this->crearProducto($atributos);

        $datosOriginales = $producto->only([
            'nombre',
            'sku',
            'descripcion',
            'precio',
            'presentacion',
            'marca_id',
            'categoria_id',
            'activo',
        ]);


        $in = new EditarProductoIn(
            $producto->nombre,
            $producto->sku,
            $producto->descripcion,
            number_format((float) $producto->precio, 2, '.', ''),
            $producto->presentacion,
            $producto->marca_id,
            $producto->categoria_id,
            $producto->id,
            1
        );



        // dump(['original' => $producto, 'input' => $in]);


        $out = app(EditarProducto::class)->execute($in);


        $this->assertEquals($out->resultado, EditarProductoResultado::SIN_CAMBIOS);
        $this->assertEquals($out->mensaje, 'No se detectaron cambios en el producto.');
        $this->assertNull($out->data);
        $this->assertDatabaseCount('producto_eventos', 0);


        $producto->refresh();

        $this->assertEquals($datosOriginales, $producto->only([
            'nombre',
            'sku',
            'descripcion',
            'precio',
            'presentacion',
            'marca_id',
            'categoria_id',
            'activo',
        ]));
    }
}
