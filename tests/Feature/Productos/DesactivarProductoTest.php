<?php

namespace Tests\Feature\Productos;

use App\Application\Producto\Exceptions\ProductoCambioActivoException;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioActivoProductoIn;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioDeActivoProducto;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProducto;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoIn;
use App\Application\Producto\UseCases\DesactivarProducto\DesactivarProductoOut;
use App\Models\User;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesactivarProductoTest extends TestCase
{
    use CrearProductos;
    use RefreshDatabase;



    public function test_retorna_tipo_salida_producto_no_encontrado(): void
    {
        //Mandamos un id de producto que no existe, pues no hay productos registrados en la BD
        $in = new DesactivarProductoIn(1, 1);

        $out = app(DesactivarProducto::class)->execute($in);

        $this->assertEquals(DesactivarProductoOut::PRODUCTO_NO_ENCONTRADO, $out->tipoSalida);
        $this->assertNull($out->nombreProducto);
        $this->assertNull($out->productoId);
    }


    public function test_retorna_tipo_salida_producto_ya_desactivado(): void
    {
        $producto = $this->obtenerProducto(['activo' => false]);

        $in = new DesactivarProductoIn($producto->id, 1);

        $out = app(DesactivarProducto::class)->execute($in);

        $this->assertEquals(DesactivarProductoOut::PRODUCTO_YA_ESTA_DESACTIVADO, $out->tipoSalida);
        $this->assertEquals($producto->id,   $out->productoId);
        $this->assertEquals($producto->nombre, $out->nombreProducto);
    }

    public function test_retorna_tipo_salida_producto_persistir_exception(): void
    {
        //creamos un mock que simule el comportamiento de la pieza encargada de persistir dentro del caso de uso activar producto 
        $this->mock(PersistirCambioDeActivoProducto::class, function ($mock) {
            $mock->shouldReceive('persistir')
                ->with(\Mockery::type(PersistirCambioActivoProductoIn::class))
                ->once()
                ->andThrow(new ProductoCambioActivoException());
        });


        $producto = $this->obtenerProducto(['activo' => true]);

        $in = new DesactivarProductoIn($producto->id, 1);


        $out = app(DesactivarProducto::class)->execute($in);

        $this->assertEquals(DesactivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION, $out->tipoSalida);
        $this->assertNull($out->productoId);
        $this->assertNull($out->nombreProducto);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'activo' => true,
        ]);
    }


    public function test_retorna_tipo_salida_producto_desactivado_correctamente(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $producto = $this->obtenerProducto(['activo' => true]);
        $in = new DesactivarProductoIn($producto->id, $user->id);
        $out = app(DesactivarProducto::class)->execute($in);

        $this->assertEquals(DesactivarProductoOut::PRODUCTO_DESACTIVADO_CORRECTAMENTE, $out->tipoSalida);
        $this->assertEquals($producto->id, $out->productoId);
        $this->assertEquals($producto->nombre, $out->nombreProducto);
        $this->assertDatabaseHas('producto_eventos', [
            'producto_id' => $producto->id,
            'usuario_id' => $user->id,
            'tipo_evento' => 'Desactivar producto',
            'descripcion' => 'Producto desactivado correctamente'
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'activo' => false,
        ]);
    }
}
