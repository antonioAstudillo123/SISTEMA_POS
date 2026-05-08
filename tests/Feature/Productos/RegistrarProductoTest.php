<?php

namespace Tests\Feature\Productos;

use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\Validators\ValidadorRegistroProducto;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProducto;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoIn;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoOut;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RegistrarProductoTest extends TestCase
{
    use CrearProductos;
    use RefreshDatabase;

    public function test_retorna_datos_invalidos_cuando_validador_falla(): void
    {
        $validadorRegistroProductoMock = $this->createMock(ValidadorRegistroProducto::class);

        $validadorRegistroProductoMock->method('esValido')
            ->with($this->isInstanceOf(RegistrarProductoIn::class))
            ->willReturn(false);

        $this->instance(ValidadorRegistroProducto::class, $validadorRegistroProductoMock);

        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );


        $out = app(RegistrarProducto::class)->execute($in);


        $this->assertEquals(RegistrarProductoOut::DATOS_INVALIDOS, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.datos_invalidos'), $out->mensaje);
    }


    public function test_no_permite_registrar_producto_con_nombre_duplicado(): void
    {
        $producto = $this->obtenerProducto(['nombre' => 'Coca Cola 600ml']);

        $in = new RegistrarProductoIn(
            nombre: $producto->nombre,
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $out = app(RegistrarProducto::class)->execute($in);



        $this->assertEquals(RegistrarProductoOut::PRODUCTO_NOMBRE_DUPLICADO, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.producto_nombre_duplicado'), $out->mensaje);
    }

    public function test_no_permite_registrar_producto_con_sku_duplicado(): void
    {
        $this->obtenerProducto(['sku' => 'COCA-600']);

        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $out = app(RegistrarProducto::class)->execute($in);

        $this->assertEquals(RegistrarProductoOut::PRODUCTO_SKU_DUPLICADO, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.producto_sku_duplicado'), $out->mensaje);
    }


    public function test_no_permite_registrar_producto_con_marca_inexistente(): void
    {
        $marca = $this->obtenerMarca();

        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: $marca->id + 1,
            categoriaId: 1,
            productoActivo: true
        );

        $out = app(RegistrarProducto::class)->execute($in);

        $this->assertEquals(RegistrarProductoOut::MARCA_NO_EXISTE, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.marca_invalida'), $out->mensaje);
    }


    public function test_no_permite_registrar_producto_con_categoria_inexistente(): void
    {
        $marca = $this->obtenerMarca();
        $categoria = $this->obtenerCategoria();


        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: $marca->id,
            categoriaId: $categoria->id + 1,
            productoActivo: true
        );

        $out = app(RegistrarProducto::class)->execute($in);

        $this->assertEquals(RegistrarProductoOut::CATEGORIA_NO_EXISTE, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.categoria_invalida'), $out->mensaje);
    }



    public function test_retorna_producto_no_pudo_persistir_cuando_repository_retorna_null(): void
    {
        $productoRepositoryMock = $this->createMock(ProductoRepository::class);

        $productoRepositoryMock
            ->expects($this->once())
            ->method('crear')
            ->willReturn(null);

        $this->instance(ProductoRepository::class, $productoRepositoryMock);

        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: $this->obtenerMarca()->id,
            categoriaId: $this->obtenerCategoria()->id,
            productoActivo: true
        );

        $out = app(RegistrarProducto::class)->execute($in);

        $this->assertEquals(RegistrarProductoOut::PRODUCTO_NO_PUDO_PERSISTIR, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.producto_no_persistido'), $out->mensaje);
    }



    public function test_persiste_producto_cuando_los_datos_son_validos(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: $this->obtenerMarca()->id,
            categoriaId: $this->obtenerCategoria()->id,
            productoActivo: true
        );

        $out = app(RegistrarProducto::class)->execute($in);

        $this->assertEquals(RegistrarProductoOut::PRODUCTO_REGISTRADO, $out->tipoSalida);
        $this->assertEquals(config('productos.registrar_producto.producto_registrado'), $out->mensaje);
        $this->assertDatabaseHas('productos', [
            'sku' => 'COCA-600',
            'nombre' => 'Coca Cola 600ml'
        ]);

        $this->assertDatabaseCount('productos', 1);
    }
}


/**
 *   $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );
 */
