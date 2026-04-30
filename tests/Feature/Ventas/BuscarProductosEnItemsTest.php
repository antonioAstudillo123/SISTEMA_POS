<?php

namespace Tests\Feature\Ventas;

use App\Application\Venta\Services\BuscarProductoEnItems;
use Tests\TestCase;
use TypeError;

class BuscarProductosEnItemsTest extends TestCase
{

    public function test_comprobar_si_encuentra_producto_existente_en_items(): void
    {
        //Preparamos datos
        $items = $this->crearItems();

        //Ejecutamos metodo a testear
        $resultado = app(BuscarProductoEnItems::class)->buscarIndiceItemPorProductoId(2, $items);

        //Comprobamos si el resultado es el esperado
        $this->assertIsInt($resultado);
    }


    public function test_comprobar_que_devuelva_null_cuando_producto_no_existe(): void
    {
        //Preparamos datos
        $items = $this->crearItems();

        //Ejecutamos metodo a testear
        $resultado = app(BuscarProductoEnItems::class)->buscarIndiceItemPorProductoId(0, $items);


        $this->assertNull($resultado);
    }


    public function test_lanza_type_error_cuando_producto_id_no_es_entero(): void
    {
        //Preparamos datos
        $items = $this->crearItems();

        //Ejecutamos metodo a testear
        $this->expectException(TypeError::class);
        app(BuscarProductoEnItems::class)->buscarIndiceItemPorProductoId('ASD', $items);
    }



    private function crearItems()
    {
        return  [
            ['producto_id' => 1, 'nombre' => 'A'],
            ['producto_id' => 2, 'nombre' => 'B'],
            ['producto_id' => 3, 'nombre' => 'C'],
            ['producto_id' => 4, 'nombre' => 'D'],
            ['producto_id' => 5, 'nombre' => 'E'],
            ['producto_id' => 6, 'nombre' => 'F'],
        ];
    }
}
