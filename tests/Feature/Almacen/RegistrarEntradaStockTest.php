<?php

namespace Tests\Feature\Almacen;

use App\Application\Almacen\Services\MovimientoAlmacenTransactionService;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStock;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStockDTO;
use App\Application\Almacen\UseCases\RegistrarEntradaStock\RegistrarEntradaStockStatus;
use App\Models\User;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class RegistrarEntradaStockTest extends TestCase
{
    use RefreshDatabase;
    use CrearProductos;


    public function test_deberia_registrar_una_entrada_de_stock()
    {

        $producto = $this->obtenerProducto(['stock' => 8]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new RegistrarEntradaStockDTO($producto->id, 'RESURTIMIENTO_PRODUCTO',  2, $user->id, 'Entrada mercancia');

        $out = app(RegistrarEntradaStock::class)->ejecutar($in);

        $this->assertEquals(config('almacen.entradas.registrada'), $out->mensaje);
        $this->assertEquals(RegistrarEntradaStockStatus::ENTRADA_REGISTRADA, $out->tipoSalida);
        $this->assertNotNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 1);

        $this->assertDatabaseHas(
            'movimientos_inventarios',
            [
                'id' => $out->data[0]->id,
                'producto_id' => $producto->id,
                'cantidad' => 2,
                'tipo' => 'ENTRADA',
                'motivo' => 'RESURTIMIENTO_PRODUCTO',
            ]
        );


        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 10]);
    }


    public function test_deberia_fallar_si_el_producto_no_existe()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new RegistrarEntradaStockDTO(1, 'RESURTIMIENTO_PRODUCTO',  2, $user->id, 'Entrada mercancia');

        $out = app(RegistrarEntradaStock::class)->ejecutar($in);


        $this->assertEquals(RegistrarEntradaStockStatus::PRODUCTO_NO_ENCONTRADO, $out->tipoSalida);
        $this->assertEquals(config('almacen.entradas.producto_no_encontrado'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }


    public function test_deberia_retornar_cantidad_invalida()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new RegistrarEntradaStockDTO(1, 'RESURTIMIENTO_PRODUCTO',  -2, $user->id, 'Entrada mercancia');

        $out = app(RegistrarEntradaStock::class)->ejecutar($in);


        $this->assertEquals(RegistrarEntradaStockStatus::CANTIDAD_INVALIDA, $out->tipoSalida);
        $this->assertEquals(config('almacen.entradas.cantidad_invalida'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }


    public function test_deberia_retornar_motivo_de_entrada_invalido()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new RegistrarEntradaStockDTO(1, 'COMPRA',  2, $user->id, 'Entrada mercancia');

        $out = app(RegistrarEntradaStock::class)->ejecutar($in);


        $this->assertEquals(RegistrarEntradaStockStatus::MOTIVO_ENTRADA_INVALIDO, $out->tipoSalida);
        $this->assertEquals(config('almacen.entradas.motivo_invalido'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }


    public function test_deberia_retornar_error_al_registrar_la_entrada()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $producto = $this->obtenerProducto(['stock' => 2]);


        $this->mock(MovimientoAlmacenTransactionService::class, function ($mock) {
            $mock->shouldReceive('ejecutar')
                ->once()
                ->andReturnNull();
        });

        $in = new RegistrarEntradaStockDTO($producto->id, 'RESURTIMIENTO_PRODUCTO',  2, $user->id, 'Entrada mercancia');

        $out = app(RegistrarEntradaStock::class)->ejecutar($in);

        $this->assertEquals(RegistrarEntradaStockStatus::ERROR_REGISTRAR_ENTRADA, $out->tipoSalida);
        $this->assertEquals(config('almacen.entradas.error_registrar'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 2]);
    }
}




/**
 * 
 * Estos son los datos que necesita el caso de uso para trabajar 
 * 
 *    int $productoId,
         string $motivo,
         int $cantidad,
         int $usuarioId,
         ?string $observaciones = null,

         estas son las clases que interactuan con este caso de uso

         RegistrarEntradaStockDTO
         RegistrarEntradaStockOut
         RegistrarEntradaStockStatus




         TEST QUE SE VAN A IMPLEMENTAR: 

        
         test_deberia_retornar_error_al_registrar_la_entrada

 */
