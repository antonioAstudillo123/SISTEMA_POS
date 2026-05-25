<?php

namespace Tests\Feature\Cajas;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCaja;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaIn;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaResultado;
use App\Models\Caja;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AperturarCajaTest extends TestCase
{
    use RefreshDatabase;


    public function test_puede_aperturar_una_caja_correctamente(): void
    {

        $in = new AperturarCajaIn(300, 'Haciendo prueba de funcionamiento');

        $out = app(AperturarCaja::class)->ejecutar($in);


        $this->assertEquals(AperturarCajaResultado::CAJA_APERTURADA, $out->tipoSalida);
        $this->assertEquals(config('cajas.caja_aperturada_correctamente'), $out->mensaje);
        $this->assertNotNull($out->data);
        $this->assertDatabaseHas(
            'cajas',
            [
                'id' => $out->data['id'],
                'monto_inicial' => $out->data['monto_inicial'],
                'observaciones_apertura' => $out->data['observaciones_apertura'],
                'estatus' => 'ABIERTA'
            ]
        );
        $this->assertDatabaseCount('cajas', 1);
    }



    public function test_no_puede_aperturar_una_caja_si_ya_existe_una_abierta(): void
    {

        Caja::factory()->create();
        $in = new AperturarCajaIn(300, 'Haciendo prueba de funcionamiento');


        $out = app(AperturarCaja::class)->ejecutar($in);


        $this->assertEquals(AperturarCajaResultado::YA_EXISTE_CAJA_ABIERTA, $out->tipoSalida);
        $this->assertEquals(config('cajas.ya_existe_caja_abierta'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('cajas', 1);
    }


    public function test_no_puede_aperturar_una_caja_con_un_monto_inicial_invalido(): void
    {
        $in = new AperturarCajaIn(-58, 'Haciendo prueba de funcionamiento');


        $out = app(AperturarCaja::class)->ejecutar($in);


        $this->assertEquals(AperturarCajaResultado::MONTO_INVALIDO, $out->tipoSalida);
        $this->assertEquals(config('cajas.monto_inicial_invalido'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('cajas', 0);
    }



    public function test_retorna_error_cuando_falla_la_apertura_de_caja(): void
    {
        $queryExceptionSimulada = new QueryException(
            'mysql',
            'INSERT INTO tabla...',
            [],
            new \Exception('Error interno de la base de datos')
        );


        $this->mock(CajaRepository::class, function ($mock) use ($queryExceptionSimulada) {

            $mock->shouldReceive('obtenerCajaAbierta')
                ->once()
                ->andReturn(null);


            $mock->shouldReceive('crear')
                ->once()
                ->with(Mockery::type('array'))
                ->andThrow($queryExceptionSimulada);
        });

        $in = new AperturarCajaIn(300, 'Haciendo prueba de funcionamiento');
        $out = app(AperturarCaja::class)->ejecutar($in);


        $this->assertEquals(AperturarCajaResultado::ERROR_INESPERADO, $out->tipoSalida);
        $this->assertEquals(config('cajas.error_aperturando_caja'), $out->mensaje);
        $this->assertNull($out->data);
        $this->assertDatabaseCount('cajas', 0);
    }
}
