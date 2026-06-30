<?php

namespace Tests\Feature\Almacen;

use App\Application\Almacen\Services\MovimientoAlmacenTransactionService;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventario;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventarioIn;
use App\Application\Almacen\UseCases\AjusteInventario\AjusteInventarioStatus;
use App\Models\User;
use App\Support\Traits\CrearProductos;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AjusteInventarioTest extends TestCase
{
    use CrearProductos,  RefreshDatabase;


    public function test_debe_registrar_el_ajuste_de_inventario_exitosamente(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new AjusteInventarioIn($producto->id, $user->id, 9, 'CONTEO_FISICO',  'Observaciones test');
        $out = app(AjusteInventario::class)->ejecutar($in);

        $this->assertEquals(AjusteInventarioStatus::SUCCESS, $out->tipoSalida);
        $this->assertEquals(config('almacen.ajustes.registrado'), $out->mensaje);
        $this->assertNotNull($out->data);

        $this->assertDatabaseCount('movimientos_inventarios', 1);
        $this->assertDatabaseHas(
            'movimientos_inventarios',
            [
                'producto_id' => $producto->id,
                'cantidad' => -1,
                'stock_anterior' => 10,
                'stock_nuevo' => 9,
                'observacion' => 'Observaciones test'
            ]
        );

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 9]);
    }


    public function test_debe_indicar_que_el_producto_no_fue_encontrado(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new AjusteInventarioIn($producto->id + 2, $user->id, 9, 'CONTEO_FISICO',  'Observaciones test');
        $out = app(AjusteInventario::class)->ejecutar($in);

        $this->assertEquals(AjusteInventarioStatus::PRODUCTO_NO_ENCONTRADO, $out->tipoSalida);
        $this->assertEquals(config('almacen.ajustes.producto_no_encontrado'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }



    public function test_debe_indicar_que_el_motivo_del_ajuste_es_invalido(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new AjusteInventarioIn($producto->id, $user->id, 9, 'CONTEO TEST',  'Observaciones test');
        $out = app(AjusteInventario::class)->ejecutar($in);

        $this->assertEquals(AjusteInventarioStatus::MOTIVO_AJUSTE_INVALIDO, $out->tipoSalida);
        $this->assertEquals(config('almacen.ajustes.motivo_invalido'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }


    public function test_debe_indicar_que_el_stock_fisico_es_invalido(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new AjusteInventarioIn($producto->id, $user->id, 0, 'CONTEO_FISICO',  'Observaciones test');
        $out = app(AjusteInventario::class)->ejecutar($in);

        $this->assertEquals(AjusteInventarioStatus::STOCK_FISICO_INVALIDO, $out->tipoSalida);
        $this->assertEquals(config('almacen.ajustes.cantidad_invalida'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }



    public function test_debe_indicar_que_no_existen_diferencias_para_realizar_el_ajuste(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new AjusteInventarioIn($producto->id, $user->id, 10, 'CONTEO_FISICO',  'Observaciones test');
        $out = app(AjusteInventario::class)->ejecutar($in);

        $this->assertEquals(AjusteInventarioStatus::AJUSTE_SIN_DIFERENCIAS, $out->tipoSalida);
        $this->assertEquals(config('almacen.ajustes.sin_diferencias'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);
    }



    public function test_debe_indicar_que_ocurrio_un_error_al_registrar_el_ajuste(): void
    {

        $producto = $this->obtenerProducto(['stock' => 10]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $in = new AjusteInventarioIn($producto->id, $user->id, 9, 'CONTEO_FISICO',  'Observaciones test');


        $this->mock(MovimientoAlmacenTransactionService::class, function ($mock) {

            $queryException = new QueryException(
                'mysql',
                'select * from users where id = ?',
                [1],
                new \Exception('Connection lost')
            );

            $mock->shouldReceive('ejecutar')
                ->once()
                ->andThrow($queryException);
        });


        $out = app(AjusteInventario::class)->ejecutar($in);

        $this->assertEquals(AjusteInventarioStatus::ERROR_AL_REGISTRAR_AJUSTE, $out->tipoSalida);
        $this->assertEquals(config('almacen.ajustes.error_registrar'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('movimientos_inventarios', 0);

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 10]);
    }
}
