<?php

namespace Tests\Feature\Cajas;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCaja;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaIn;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaResultado;
use App\Models\Caja;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class CerrarCajaTest extends TestCase
{
    use RefreshDatabase;
    private Caja $caja;

    private function setCaja(array $atributos = []): void
    {
        $this->caja = Caja::factory()->create(array_merge([
            'monto_inicial' => 500,
            'estatus' => 'ABIERTA',
        ], $atributos));
    }


    public function test_cierra_la_caja_correctamente()
    {
        $this->setCaja();
        $usuario = User::factory()->create();
        $in = new CerrarCajaIn(200, 'Observaciones de prueba', $usuario->id);


        $out = app(CerrarCaja::class)->ejecutar($in);


        $this->assertEquals(config('cajas.caja_cerrada_correctamente'), $out->mensaje);
        $this->assertEquals(CerrarCajaResultado::CAJA_CERRADA_EXITOSAMENTE, $out->tipoSalida);
        $this->assertDatabaseHas('cajas', ['id' => $this->caja->id, 'estatus' => 'CERRADA', 'conteo_fisico' => $in->conteoFisico, 'observaciones_cierre' => 'Observaciones de prueba', 'usuario_cierre_id' => $usuario->id]);
        $this->assertDatabaseCount('cajas', 1);
    }



    public function test_calcula_correctamente_monto_final_y_diferencia(): void
    {
        $this->setCaja();
        $usuario = User::factory()->create();
        $ventas =  Venta::factory()->count(3)->create(
            [
                'caja_id' => $this->caja->id,
                'usuario_id' => $usuario->id,
                'subtotal' => 100,
                'total' => 100,
                'monto_recibido' => 300,
                'cambio' => 100,
                'descuento' => 0
            ]
        );

        $in = new CerrarCajaIn(500, 'Observaciones de prueba', $usuario->id);


        $totalCalculado = $ventas->reduce(function ($carry,  $item) {
            return $carry + $item->total;
        }, 0);

        $montoFinalEsperado = $totalCalculado + $this->caja->monto_inicial;
        $diferencia =  $in->conteoFisico - $montoFinalEsperado;

        $out = app(CerrarCaja::class)->ejecutar($in);

        $this->assertEquals(config('cajas.caja_cerrada_correctamente'), $out->mensaje);
        $this->assertEquals(CerrarCajaResultado::CAJA_CERRADA_EXITOSAMENTE, $out->tipoSalida);
        $this->assertDatabaseHas(
            'cajas',
            [
                'id' => $this->caja->id,
                'estatus' => 'CERRADA',
                'conteo_fisico' => $in->conteoFisico,
                'observaciones_cierre' => 'Observaciones de prueba',
                'monto_final_esperado' =>   $montoFinalEsperado,
                'diferencia' => $diferencia,
                'usuario_cierre_id' => $usuario->id
            ]
        );

        $this->assertDatabaseCount('cajas', 1);
    }


    public function test_retorna_error_cuando_no_hay_caja_abierta(): void
    {
        $this->setCaja(['estatus' => 'CERRADA']);
        $usuario = User::factory()->create();
        $in = new CerrarCajaIn(500, 'Observaciones de prueba', $usuario->id);

        $out = app(CerrarCaja::class)->ejecutar($in);



        $this->assertEquals(CerrarCajaResultado::NO_HAY_CAJA_ABIERTA, $out->tipoSalida);
        $this->assertEquals(config('cajas.no_hay_caja_abierta'), $out->mensaje);
        $this->assertNull($out->data);
    }


    public function test_retorna_error_cuando_el_conteo_fisico_es_invalido(): void
    {
        $this->setCaja();
        $usuario = User::factory()->create();
        $in = new CerrarCajaIn(-100, 'Observaciones de prueba', $usuario->id);

        $out = app(CerrarCaja::class)->ejecutar($in);



        $this->assertEquals(CerrarCajaResultado::CONTEO_FISICO_INVALIDO, $out->tipoSalida);
        $this->assertEquals(config('cajas.conteo_fisico_invalido'), $out->mensaje);
        $this->assertNull($out->data);
    }


    public function test_retorna_error_cuando_falla_la_persistencia(): void
    {
        $this->setCaja();
        $usuario = User::factory()->create();
        $in = new CerrarCajaIn(100, 'Observaciones de prueba', $usuario->id);

        $this->mock(CajaRepository::class, function ($mock) {
            $mock->shouldReceive('obtenerCajaAbierta')
                ->once()
                ->andReturn($this->caja);



            $mock->shouldReceive('actualizar')
                ->once()
                ->with(
                    Mockery::type('array'),
                    Mockery::type('int')
                )
                ->andReturnNull();
        });

        $out = app(CerrarCaja::class)->ejecutar($in);

        $this->assertEquals(CerrarCajaResultado::ERROR, $out->tipoSalida);
        $this->assertEquals(config('cajas.error_cerrando_caja'), $out->mensaje);
        $this->assertNull($out->data);

        $this->assertDatabaseHas('cajas', ['id' => $this->caja->id, 'estatus' => 'ABIERTA']);
        $this->assertDatabaseCount('cajas', 1);
    }
}
