<?php

namespace Tests\Feature\Marcas;

use App\Application\Marca\UseCases\CambiarEstadoMarca\CambiarEstadoMarca;
use App\Application\Marca\UseCases\CambiarEstadoMarca\CambiarEstadoMarcaIn;
use App\Application\Marca\UseCases\CambiarEstadoMarca\CambiarEstadoMarcaOut;
use App\Application\Marca\UseCases\EditarMarca\EditarMarca;
use App\Application\Marca\UseCases\EditarMarca\EditarMarcaIn;
use App\Application\Marca\UseCases\EditarMarca\ResultadoEditarMarca;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarca;
use App\Application\Marca\UseCases\RegistrarMarca\RegistrarMarcaIn;
use App\Application\Marca\UseCases\RegistrarMarca\ResultadoRegistrarMarca;
use App\Models\Marca;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarcaTest extends TestCase
{
    use RefreshDatabase;


    public function test_puede_registrar_una_marca(): void
    {
        $in = new RegistrarMarcaIn('Marca prueba');

        $out = app(RegistrarMarca::class)->ejecutar($in);


        $this->assertEquals(ResultadoRegistrarMarca::MARCA_REGISTRADA, $out->resultado);
        $this->assertNotNull($out->marcaId);
        $this->assertEquals(config('marcas.mensajes.MARCA_REGISTRADA'), $out->mensaje);

        $this->assertDatabaseHas('marcas', ['id' => $out->marcaId,  'marca' => 'Marca prueba']);
        $this->assertDatabaseCount('marcas', 1);
    }


    public function test_no_puede_registrar_una_marca_duplicada(): void
    {
        $marca = Marca::factory()->create(['marca' => 'Marca prueba 1']);
        $in = new RegistrarMarcaIn($marca->marca);

        $out = app(RegistrarMarca::class)->ejecutar($in);


        $this->assertEquals(ResultadoRegistrarMarca::MARCA_YA_EXISTE, $out->resultado);
        $this->assertNull($out->marcaId);
        $this->assertEquals(config('marcas.mensajes.MARCA_YA_EXISTE'), $out->mensaje);
        $this->assertDatabaseCount('marcas', 1);
    }


    public function test_puede_editar_una_marca(): void
    {
        $marca = Marca::factory()->create(['marca' => 'Marca prueba 1']);


        $in = new EditarMarcaIn('Marca prueba 2', $marca->id);


        $out = app(EditarMarca::class)->ejecutar($in);

        $this->assertEquals(ResultadoEditarMarca::MARCA_ACTUALIZADA, $out->resultado);
        $this->assertEquals(config('marcas.mensajes.MARCA_ACTUALIZADA'), $out->mensaje);
        $this->assertEquals($marca->id, $out->marcaId);

        $this->assertDatabaseCount('marcas', 1);
        $this->assertDatabaseHas('marcas', ['id' => $out->marcaId, 'marca' => 'Marca prueba 2']);
    }



    public function test_puede_activar_una_marca(): void
    {
        $marca = Marca::factory()->create(['activo' =>  false]);

        $in = new CambiarEstadoMarcaIn($marca->id, true);

        $out = app(CambiarEstadoMarca::class)->ejecutar($in);


        $this->assertEquals(CambiarEstadoMarcaOut::MARCA_ACTUALIZADA, $out->tipoSalida);
        $this->assertEquals($marca->id, $out->idMarca);

        $this->assertDatabaseCount('marcas', 1);
        $this->assertDatabaseHas('marcas', ['id' => $marca->id, 'activo' => true]);
    }


    public function test_puede_desactivar_una_marca(): void
    {
        $marca = Marca::factory()->create(['activo' =>  true]);

        $in = new CambiarEstadoMarcaIn($marca->id, false);

        $out = app(CambiarEstadoMarca::class)->ejecutar($in);


        $this->assertEquals(CambiarEstadoMarcaOut::MARCA_ACTUALIZADA, $out->tipoSalida);
        $this->assertEquals($marca->id, $out->idMarca);

        $this->assertDatabaseCount('marcas', 1);
        $this->assertDatabaseHas('marcas', ['id' => $marca->id, 'activo' => false]);
    }
}




/** 
 * 
 * 
test_puede_desactivar_una_marca()
 * 
 * 
 */
