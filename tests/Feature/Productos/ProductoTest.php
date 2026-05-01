<?php

namespace Tests\Feature\Productos;


use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductoTest extends TestCase
{

    use CrearProductos;
    use RefreshDatabase;

    public function test_retorna_false_si_el_producto_no_tiene_stock_suficiente(): void
    {

        $producto = $this->obtenerProducto(['stock' => 5]);
        $cantidad = 10;

        $resultado = $producto->tieneStockSuficiente($cantidad);

        $this->assertFalse($resultado);
    }


    public function test_retorna_true_si_el_producto_si_tiene_stock_suficiente(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);
        $cantidad = 10;

        $resultado = $producto->tieneStockSuficiente($cantidad);

        $this->assertTrue($resultado);
    }
}
