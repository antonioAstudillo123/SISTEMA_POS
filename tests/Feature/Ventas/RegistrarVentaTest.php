<?php

namespace Tests\Feature\Ventas;

use App\Application\Venta\Exceptions\NoSePudoPersistirVentaException;
use App\Application\Venta\Services\PersistirVentaCompleta;
use App\Application\Venta\UseCases\RegistrarVenta\RegistrarVenta;
use App\Application\Venta\UseCases\RegistrarVenta\RegistrarVentaIn;
use App\Application\Venta\UseCases\RegistrarVenta\RegistrarVentaOut;
use App\Models\Caja;
use App\Models\User;
use App\Support\Traits\CrearProductos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrarVentaTest extends TestCase
{

    use CrearProductos;
    use RefreshDatabase;


    protected function setUp(): void
    {
        parent::setUp();

        Caja::factory()->create([
            'estatus' => 'ABIERTA',
            'monto_inicial' => 500,
            'fecha_apertura' => now(),
        ]);
    }



    public function test_no_permite_registrar_venta_sin_productos(): void
    {
        //Preparamos data
        $in = new RegistrarVentaIn([], 'efectivo', 600);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);

        //Verificamos que la salida debe ser igual a sin productos, eso significa que el metodo del caso de uso
        //esta validando correctamente cuando se manda un array vacio sin items agregados
        $this->assertEquals(RegistrarVentaOut::SIN_PRODUCTOS, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.no_hay_productos_agregados'), $out->mensaje);
    }


    public function test_no_permite_registrar_venta_cuando_un_item_no_tiene_producto_id(): void
    {

        //Preparamos data
        $items = [
            [
                'producto_id' => 1,
                'cantidad' => 8
            ],
            [
                'cantidad' => 3,
            ]
        ];

        $in = new RegistrarVentaIn($items, 'efectivo', 600);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);

        //Comprobamos que las salidas sean correctas
        $this->assertEquals(RegistrarVentaOut::ESTRUCTURA_ITEMS_INVALIDA, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.productos_carrito_invalidos'), $out->mensaje);
    }

    public function test_no_permite_registrar_venta_si_existe_un_item_sin_cantidad(): void
    {

        //Preparamos data
        $items = [
            [
                'producto_id' => 1,
                'cantidad' => 8
            ],
            [
                'producto_id' => 3,
            ]
        ];

        $in = new RegistrarVentaIn($items, 'efectivo', 600);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);

        //Comprobamos que las salidas sean correctas
        $this->assertEquals(RegistrarVentaOut::ESTRUCTURA_ITEMS_INVALIDA, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.productos_carrito_invalidos'), $out->mensaje);
    }


    public function test_no_permite_registrar_venta_cuando_un_item_tiene_cantidad_invalida(): void
    {

        //Preparamos data
        $items = [
            [
                'producto_id' => 1,
                'cantidad' => 8
            ],
            [
                'producto_id' => 2,
                'cantidad' => 3,
            ],
            [
                'producto_id' => 2,
                'cantidad' => -1,
            ]
        ];

        $in = new RegistrarVentaIn($items, 'efectivo', 600);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);

        //Comprobamos que las salidas sean correctas
        $this->assertEquals(RegistrarVentaOut::ESTRUCTURA_ITEMS_INVALIDA, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.productos_carrito_invalidos'), $out->mensaje);
    }


    public function test_no_permite_registrar_venta_cuando_existen_productos_inactivos_en_items(): void
    {
        //Preparamos data
        $items = [];

        $productoInactivo = $this->obtenerProducto(['activo' => false, 'stock' => 10]);

        $items[] = ['producto_id' => $productoInactivo->id, 'cantidad' => 3];

        $productoActivo = $this->obtenerProducto(['activo' => true, 'stock' => 5]);

        $items[] = ['producto_id' => $productoActivo->id, 'cantidad' => 3];

        $in = new RegistrarVentaIn($items, 'efectivo', 600);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);

        //comprobamos que respuesta sea correcta
        $this->assertEquals(RegistrarVentaOut::PRODUCTOS_FALTANTES, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.productos_faltantes'), $out->mensaje);

        $this->assertEquals(
            ['productos' => [$productoInactivo->id]],
            $out->data
        );
    }

    public function test_no_permite_registrar_venta_cuando_la_cantidad_supera_el_stock_disponible(): void
    {
        $producto = $this->obtenerProducto(['stock' => 10]);

        $items = [
            [
                'producto_id' => $producto->id,
                'cantidad' => 12
            ]
        ];

        $in = new RegistrarVentaIn($items, 'efectivo', 600);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);


        $this->assertEquals(RegistrarVentaOut::PRODUCTOS_SIN_STOCK_SUFICIENTE, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.productos_sin_stock_suficiente'), $out->mensaje);
        $this->assertTrue(
            collect($out->data['productos'])
                ->pluck('producto_id')
                ->contains($producto->id)
        );
    }


    public function test_no_permite_registrar_venta_cuando_el_monto_recibido_es_menor_a_total_venta(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $producto = $this->obtenerProducto(['stock' => 10, 'precio' => 500]);

        $items = [
            [
                'producto_id' => $producto->id,
                'cantidad' => 3,
            ]
        ];
        // total esperado = 1500, monto recibido = 200 → pago insuficiente
        $in = new RegistrarVentaIn($items, 'efectivo', 200);

        //Ejecutamos metodo a testear
        $out = app(RegistrarVenta::class)->execute($in);

        $this->assertEquals(RegistrarVentaOut::PAGO_INSUFICIENTE, $out->tipoSalida);
        $this->assertEquals(config('ventas.venta_en_curso.pago_insuficiente'), $out->mensaje);
    }

    public function test_no_permite_registrar_venta_cuando_falla_la_persistencia(): void
    {
        // Preparamos usuario autenticado
        $user = User::factory()->create();
        $this->actingAs($user);

        // Preparamos producto válido
        $producto = $this->obtenerProducto([
            'activo' => true,
            'stock' => 10,
            'precio' => 100,
        ]);

        $items = [
            [
                'producto_id' => $producto->id,
                'cantidad' => 2,
            ],
        ];

        $in = new RegistrarVentaIn($items, 'efectivo', 500);

        // Mockeamos el persistidor para simular falla en BD/transacción
        $this->mock(PersistirVentaCompleta::class, function ($mock) {
            $mock->shouldReceive('persistir')
                ->once()
                ->andThrow(new NoSePudoPersistirVentaException());
        });

        // Ejecutamos caso de uso
        $out = app(RegistrarVenta::class)->execute($in);

        // Verificamos salida
        $this->assertEquals(
            RegistrarVentaOut::NO_SE_PUDO_PERSISTIR_VENTA,
            $out->tipoSalida
        );

        $this->assertEquals(
            config('ventas.venta_en_curso.venta_no_persistida'),
            $out->mensaje
        );
    }


    public function test_registra_venta_con_exito_cuando_los_datos_son_validos(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $stockInicial = 10;
        $cantidadVendida = 3;
        $precio = 100;
        $montoRecibido = 500;

        $producto = $this->obtenerProducto([
            'activo' => true,
            'stock' => $stockInicial,
            'precio' => $precio,
        ]);

        $items = [
            [
                'producto_id' => $producto->id,
                'cantidad' => $cantidadVendida,
            ],
        ];

        $in = new RegistrarVentaIn($items, 'efectivo', $montoRecibido);

        $out = app(RegistrarVenta::class)->execute($in);

        $this->assertEquals(
            RegistrarVentaOut::VENTA_REGISTRA_CON_EXITO,
            $out->tipoSalida
        );

        $this->assertEquals(
            config('ventas.venta_en_curso.venta_registrada_con_exito'),
            $out->mensaje
        );

        $this->assertTrue(
            collect($out->data['productos'])
                ->pluck('producto_id')
                ->contains($producto->id)
        );

        $this->assertDatabaseHas('ventas', [
            'usuario_id' => $user->id,
            'metodo_pago' => 'efectivo',
            'monto_recibido' => $montoRecibido,
        ]);

        $this->assertDatabaseHas('detalle_ventas', [
            'producto_id' => $producto->id,
            'cantidad' => $cantidadVendida,
            'precio_unitario' => $precio,
            'subtotal' => $precio * $cantidadVendida,
        ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => $stockInicial - $cantidadVendida,
        ]);
    }
}
