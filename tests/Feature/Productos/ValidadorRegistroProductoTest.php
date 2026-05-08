<?php

namespace Tests\Feature\Productos;

use App\Application\Producto\Services\Validators\ValidadorRegistroProducto;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoIn;
use Tests\TestCase;

class ValidadorRegistroProductoTest extends TestCase
{
    public function test_retorna_false_cuando_nombre_esta_vacio(): void
    {
        $in = new RegistrarProductoIn(
            nombre: '',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );


        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_sku_esta_vacio(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: '',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );


        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_descripcion_esta_vacia(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: '',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_presentacion_esta_vacia(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: '',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_nombre_excede_255_caracteres()
    {
        $in = new RegistrarProductoIn(
            nombre: 'Monitor Gamer UltraWide Master Pro X-9000 Series de 49 Pulgadas con Resolución Dual 5K, Tasa de Refresco de 360Hz, Panel OLED de Última Generación con Tecnología Quantum Dot, Tiempo de Respuesta de 0.01ms y Soporte Ergonómico con Iluminación RGB Sincronizada',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_sku_excede_255_caracteres(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'SKU-SUPER-LONG-IDENTIFIER-9999-XYZ-ABC-INTERNAL-TRACKING-NUMBER-WH-LOCATION-NORTH-SECTOR-SHELF-B4-LEVEL-2-VERSION-2026-RELEASE-SPECIAL-EDITION-PREMIUM-GOLD-PLATED-CONNECTOR-COMPATIBLE-WITH-ALL-SYSTEMS-GLOBAL-DISTRIBUTION-CODE-VERIFIED-SECURITY-CHIP-ENABLED-00001-XXXX',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_descripcion_excede_255_caracteres(): void
    {

        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Esta es una descripción extremadamente detallada diseñada específicamente para superar el límite estándar de almacenamiento de datos en sistemas SQL tradicionales. Incluye detalles técnicos irrelevantes, especificaciones de manufactura global y una lista interminable de beneficios que no caben en una columna normal de tipo varchar de doscientos cincuenta y cinco caracteres.',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );


        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }

    public function test_retorna_false_cuando_presentacion_excede_255_caracteres()
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Empaque de lujo fabricado con materiales biodegradables de alta resistencia, sellado al vacío con triple capa de protección térmica, incluye manual de usuario en quince idiomas diferentes, kit de herramientas básico para ensamblaje rápido y una tarjeta de garantía extendida de por vida válida únicamente en el territorio nacional de fabricación original.',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_precio_es_cero_o_negativo(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: -230,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );


        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_stock_inicial_es_negativo(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: -60,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }

    public function test_retorna_false_cuando_marca_id_no_es_entero(): void
    {
        $this->expectException(\TypeError::class);
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 's33',
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }


    public function test_retorna_false_cuando_categoria_id_no_es_entero(): void
    {

        $this->expectException(\TypeError::class);
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 'assa',
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertFalse($result);
    }

    public function test_retorna_true_cuando_los_datos_son_validos(): void
    {
        $in = new RegistrarProductoIn(
            nombre: 'Coca Cola 600ml',
            sku: 'COCA-600',
            descripcion: 'Refresco sabor cola de 600ml',
            stockInicial: 25,
            precio: 18.50,
            presentacion: 'Botella',
            marcaId: 1,
            categoriaId: 1,
            productoActivo: true
        );

        $result = (new ValidadorRegistroProducto())->esValido($in);
        $this->assertTrue($result);
    }
}
