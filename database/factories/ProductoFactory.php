<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{

    protected $model = Producto::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombresProductos = [
            // Electrónica
            'Mouse Óptico Inalámbrico',
            'Teclado Mecánico RGB',
            'Monitor 24" Full HD',
            'Cable HDMI 2.0 (2 metros)',
            'Audífonos Bluetooth Noise Cancelling',
            'Memoria USB 64GB',
            'Disco Duro Externo 1TB',
            'Cargador Carga Rápida Tipo C',
            'Bocina Inteligente con Asistente',
            'Adaptador Multi-puerto USB-C',
            'Batería Portátil 10000mAh',
            'Soporte para Laptop Ajustable',
            'Micrófono Condensador USB',
            'Cámara Web 1080p',
            'Tablet 10" Android',
            // Abarrotes
            'Arroz Blanco Grano Largo (1kg)',
            'Frijol Negro Querétaro (1kg)',
            'Aceite Vegetal (1L)',
            'Pasta tipo Spaguetti (500g)',
            'Azúcar Estándar (1kg)',
            'Sal de Mar Refinada (500g)',
            'Café Soluble Clásico (200g)',
            'Té de Manzanilla (20 sobres)',
            'Harina de Trigo Multiusos (1kg)',
            'Atún en Agua (140g)',
            'Mayonesa con Limón (400g)',
            'Salsa de Tomate para Pasta',
            'Mermelada de Fresa (450g)',
            'Cereal de Maíz Azucarado',
            'Galletas de Avena con Chispas',
            // Lácteos
            'Leche Entera (1L)',
            'Leche Deslactosada (1L)',
            'Yogur Natural Sin Azúcar',
            'Queso Panela Fresco (400g)',
            'Queso Oaxaca Hebra (500g)',
            'Mantequilla Sin Sal (90g)',
            'Crema Ácida (200ml)',
            'Huevo Blanco (12 piezas)',
            'Margarina Vegetal',
            'Queso Manchego Rebanado',
            // Bebidas
            'Refresco de Cola (600ml)',
            'Agua Mineral Natural (1.5L)',
            'Jugo de Naranja Natural (1L)',
            'Bebida Energética (473ml)',
            'Té Frío con Limón (500ml)',
            'Cerveza Clara en Lata (355ml)',
            'Vino Tinto Cabernet Sauvignon',
            'Agua Purificada (500ml)',
            'Bebida Isotónica Ponche',
            'Refresco de Limón (2L)',
            // Limpieza
            'Detergente Líquido Ropa Color (1L)',
            'Suavizante de Telas Aroma Primaveral',
            'Jabón Lavatrastes Limón (750ml)',
            'Limpiador Multiusos Pino',
            'Desinfectante en Spray',
            'Esponja para Trastes (2 pack)',
            'Papel Higiénico (4 rollos)',
            'Toallas de Papel Cocina',
            'Bolsas para Basura Grande (10 piezas)',
            'Cloro Concentrado (1L)',
            // Cuidado Personal
            'Shampoo Control Caspa (400ml)',
            'Jabón de Tocador Neutro',
            'Crema Corporal Hidratante',
            'Desodorante en Barra Masculino',
            'Pasta de Dientes Protección Total',
            'Cepillo de Dientes Cerdas Suaves',
            'Gel Antibacterial (250ml)',
            'Espuma para Afeitar Sensible',
            'Enjuague Bucal Menta Fresca',
            'Pañuelos Desechables (Caja)',
            // Panadería
            'Pan de Caja Integral',
            'Pan Dulce tipo Concha',
            'Bolillo Recién Horneado',
            'Pastelitos de Chocolate (Pack 2)',
            'Donas Glaseadas',
            'Pan para Hot Dog (8 piezas)',
            'Tortillas de Harina (10 piezas)',
            'Tostadas de Maíz Horneadas',
            'Baguette Artesanal',
            'Galletas Saladitas (Caja)',
            // Botanas
            'Papas Fritas con Sal',
            'Nachos de Maíz con Queso',
            'Cacahuates Japoneses (150g)',
            'Chocolate con Leche y Almendras',
            'Gomitas de Fruta Ácida',
            'Palomitas Microondas Mantequilla',
            'Mezcla de Nueces y Frutos Secos',
            'Barra de Granola con Miel',
            'Chicles de Menta Sin Azúcar',
            'Paleta de Caramelo Macizo',
            // Frutas y Verduras
            'Manzana Roja (Bolsa 1kg)',
            'Plátano Tabasco (Racimo)',
            'Jitomate Saladet (Malla 1kg)',
            'Cebolla Blanca (Bolsa 1kg)',
            'Limón con Semilla (Malla 1kg)',
            'Aguacate Hass (Malla 3 piezas)',
            'Zanahoria Baby (Bolsa)',
            'Ensalada Mixta Lavada (Domo)',
            'Papas Blancas (Malla 1kg)',
            'Piña Miel (Pieza)'
        ];

        return [
            'marca_id' => Marca::inRandomOrder()->first()->id,
            'categoria_id' =>  Categoria::inRandomOrder()->first()->id,
            'nombre' => $this->faker->unique->randomElement($nombresProductos),
            'descripcion' => $this->faker->sentence(10),
            'sku' => Str::upper($this->faker->unique()->bothify('PROD-####-????')),
            'precio' => $this->faker->randomFloat(2, 50, 500),
            'activo' => $this->faker->boolean(80), // 80% de probabilidad de ser true,
            'stock' => $this->faker->numberBetween(0, 20), // Genera un entero entre 0 y 100
            'presentacion' => $this->faker->randomElement(['Pieza', 'Caja x12', 'Paquete', 'Unidad']),
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),

        ];
    }
}
