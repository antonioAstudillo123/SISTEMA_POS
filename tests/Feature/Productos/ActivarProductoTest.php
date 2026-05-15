<?php

namespace Tests\Feature\Productos;

use App\Application\Producto\Exceptions\ProductoCambioActivoException;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioActivoProductoIn;
use App\Application\Producto\Services\DesactivarProducto\PersistirCambioDeActivoProducto;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProducto;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProductoIn;
use App\Application\Producto\UseCases\ActivarProducto\ActivarProductoOut;
use App\Models\User;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ActivarProductoTest extends TestCase
{

    use CrearProductos;
    use RefreshDatabase;

    public function test_crea_salida_producto_no_encontrado(): void
    {
        //Mandamos un id de producto que no existe, pues no hay productos registrados en la BD
        $in = new ActivarProductoIn(1, 1);

        $out = app(ActivarProducto::class)->execute($in);

        $this->assertEquals(ActivarProductoOut::PRODUCTO_NO_ENCONTRADO, $out->tipoSalida);
        $this->assertNull($out->nombreProducto);
        $this->assertNull($out->productoId);
    }


    public function test_crea_salida_producto_ya_activado(): void
    {
        $producto = $this->obtenerProducto(['activo' => true]);

        $in = new ActivarProductoIn($producto->id, 1);

        $out = app(ActivarProducto::class)->execute($in);

        $this->assertEquals(ActivarProductoOut::PRODUCTO_YA_ESTA_ACTIVADO, $out->tipoSalida);
        $this->assertEquals($producto->id,   $out->productoId);
        $this->assertEquals($producto->nombre, $out->nombreProducto);
    }


    public function test_crea_salida_producto_persistir_exception(): void
    {
        //creamos un mock que simule el comportamiento de la pieza encargada de persistir dentro del caso de uso activar producto 
        $this->mock(PersistirCambioDeActivoProducto::class, function ($mock) {
            $mock->shouldReceive('persistir')
                ->with(\Mockery::type(PersistirCambioActivoProductoIn::class))
                ->once()
                ->andThrow(new ProductoCambioActivoException());
        });


        $producto = $this->obtenerProducto(['activo' => false]);

        $in = new ActivarProductoIn($producto->id, 1);


        $out = app(ActivarProducto::class)->execute($in);

        $this->assertEquals(ActivarProductoOut::PRODUCTO_PERSISTIR_EXCEPTION, $out->tipoSalida);
        $this->assertNull($out->productoId);
        $this->assertNull($out->nombreProducto);
    }


    public function test_crea_salida_producto_activado_correctamente(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $producto = $this->obtenerProducto(['activo' => false]);
        $in = new ActivarProductoIn($producto->id, $user->id);
        $out = app(ActivarProducto::class)->execute($in);



        $this->assertEquals(ActivarProductoOut::PRODUCTO_ACTIVADO_CORRECTAMENTE, $out->tipoSalida);
        $this->assertEquals($producto->id, $out->productoId);
        $this->assertEquals($producto->nombre, $out->nombreProducto);
        $this->assertDatabaseHas('producto_eventos', [
            'producto_id' => $producto->id,
            'usuario_id' => $user->id,
            'tipo_evento' => 'Activar producto',
            'descripcion' => 'Producto activado correctamente'
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'activo' => true,
        ]);
    }
}

/**
 *


  return new ActivarProductoOut(ActivarProductoOut::PRODUCTO_ACTIVADO_CORRECTAMENTE, $producto->id, $producto->nombre);

test_crea_salida_producto_activado_correctamente()


propiedades del objeto out:   public function __construct(public int $tipoSalida, public ?int $productoId, public ?string $nombreProducto) {}
 */
