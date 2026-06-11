<?php

namespace Tests\Feature\Categorias;

use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoria;
use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoriaIn;
use App\Application\Categoria\UseCases\CambiarEstadoCategoria\CambiarEstadoCategoriaOut;
use App\Application\Categoria\UseCases\EditarCategoria\EditarCategoria;
use App\Application\Categoria\UseCases\EditarCategoria\EditarCategoriaIn;
use App\Application\Categoria\UseCases\EditarCategoria\ResultadoEditarCategoria;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoria;
use App\Application\Categoria\UseCases\RegistrarCategoria\RegistrarCategoriaIn;
use App\Application\Categoria\UseCases\RegistrarCategoria\ResultadoRegistrarCategoria;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoriaTest extends TestCase
{
    use RefreshDatabase;


    public function test_puede_registrar_una_categoria(): void
    {
        $in = new RegistrarCategoriaIn('Categoria prueba');

        $out = app(RegistrarCategoria::class)->ejecutar($in);


        $this->assertEquals(ResultadoRegistrarCategoria::CATEGORIA_REGISTRADA, $out->tipoSalida);
        $this->assertNotNull($out->categoriaId);
        $this->assertEquals(config('categorias.mensajes.CATEGORIA_REGISTRADA'), $out->mensaje);

        $this->assertDatabaseHas('categorias', ['id' => $out->categoriaId,  'categoria' => 'Categoria prueba']);
        $this->assertDatabaseCount('categorias', 1);
    }


    public function test_no_puede_registrar_una_categoria_duplicada(): void
    {
        $categoria = Categoria::factory()->create(['categoria' => 'Categoria prueba 1']);
        $in = new RegistrarCategoriaIn($categoria->categoria);

        $out = app(RegistrarCategoria::class)->ejecutar($in);


        $this->assertEquals(ResultadoRegistrarCategoria::CATEGORIA_YA_EXISTE, $out->tipoSalida);
        $this->assertNull($out->categoriaId);
        $this->assertEquals(config('categorias.mensajes.CATEGORIA_YA_EXISTE'), $out->mensaje);
        $this->assertDatabaseCount('categorias', 1);
    }


    public function test_puede_editar_una_categoria(): void
    {
        $categoria = Categoria::factory()->create(['categoria' => 'Categoria prueba 1']);


        $in = new EditarCategoriaIn('Categoria prueba 2', $categoria->id);


        $out = app(EditarCategoria::class)->ejecutar($in);

        $this->assertEquals(ResultadoEditarCategoria::CATEGORIA_ACTUALIZADA, $out->tipoSalida);
        $this->assertEquals(config('categorias.mensajes.CATEGORIA_ACTUALIZADA'), $out->mensaje);
        $this->assertEquals($categoria->id, $out->categoriaId);

        $this->assertDatabaseCount('categorias', 1);
        $this->assertDatabaseHas('categorias', ['id' => $out->categoriaId, 'categoria' => 'Categoria prueba 2']);
    }



    public function test_puede_activar_una_categoria(): void
    {
        $categoria = Categoria::factory()->create(['activo' =>  false]);

        $in = new CambiarEstadoCategoriaIn($categoria->id, true);

        $out = app(CambiarEstadoCategoria::class)->ejecutar($in);


        $this->assertEquals(CambiarEstadoCategoriaOut::CATEGORIA_ACTUALIZADA, $out->tipoSalida);
        $this->assertEquals($categoria->id, $out->categoriaId);

        $this->assertDatabaseCount('categorias', 1);
        $this->assertDatabaseHas('categorias', ['id' => $categoria->id, 'activo' => true]);
    }


    public function test_puede_desactivar_una_categoria(): void
    {
        $categoria = Categoria::factory()->create(['activo' =>  true]);

        $in = new CambiarEstadoCategoriaIn($categoria->id, false);

        $out = app(CambiarEstadoCategoria::class)->ejecutar($in);


        $this->assertEquals(CambiarEstadoCategoriaOut::CATEGORIA_ACTUALIZADA, $out->tipoSalida);
        $this->assertEquals($categoria->id, $out->categoriaId);

        $this->assertDatabaseCount('categorias', 1);
        $this->assertDatabaseHas('categorias', ['id' => $categoria->id, 'activo' => false]);
    }
}
