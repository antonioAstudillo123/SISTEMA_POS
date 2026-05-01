<?php

namespace Tests\Feature\Productos;

use App\Application\Producto\Resolvers\Busqueda\ProductoResolver;
use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;

use Tests\TestCase;

class ProductoResolverTest extends TestCase
{
    use RefreshDatabase;
    use CrearProductos;

    public function test_retorna_null_cuando_resuelve_por_id_con_valor_tipo_sku(): void
    {
        $producto = app(ProductoResolver::class)
            ->por(TipoResolucionProducto::POR_ID, 'SKU44');

        $this->assertNull($producto);
    }


    public function test_retorna_producto_valido_cuando_se_manda_id_correcto(): void
    {

        //Preparamos datos
        $marca = Marca::factory()->create();
        $categoria = Categoria::factory()->create();

        $producto = Producto::factory()->create([
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
            'activo' => true,
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
        ]);

        // Ejecutamos proceso que queremos validar
        $resultado = app(ProductoResolver::class)
            ->por(TipoResolucionProducto::POR_ID, $producto->id);


        //Comprobamos que las respuestas sean las esperadas
        $this->assertNotNull($resultado);
        $this->assertEquals($producto->id, $resultado->id);
    }


    public function test_retorna_null_cuando_termino_de_busqueda_no_existe(): void
    {


        $terminoBusqueda = 'PRODUCTO_INEXISTENTE_999999';

        //Ejecutamos proceso que queremos validar
        $resultado = app(ProductoResolver::class)
            ->por(TipoResolucionProducto::POR_TERMINO, $terminoBusqueda);

        //Commrobamos resultado esperado
        $this->assertNull($resultado);
    }


    public function test_retorna_producto_cuando_termino_de_busqueda_existe(): void
    {
        //Preparamos datos 
        $marca = Marca::factory()->create();
        $categoria = Categoria::factory()->create();

        $producto = Producto::factory()->create([
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
            'activo' => true,
        ]);

        //Ejecutamos proceso a validar
        $resultado = app(ProductoResolver::class)
            ->por(TipoResolucionProducto::POR_TERMINO, $producto->nombre);


        $this->assertNotNull($resultado);
        $this->assertEquals($producto->id, $resultado->id);
    }
}
