<?php

namespace Database\Factories;

use App\Models\Caja;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venta>
 */
class VentaFactory extends Factory
{

    protected $model = Venta::class;



    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'caja_id' => Caja::factory(),
            'usuario_id' => User::factory(),

            'folio' => fake()->unique()->numerify('VTA-####'),

            'subtotal' => fake()->randomFloat(2, 100, 3000),
            'descuento' => fake()->randomFloat(2, 0, 200),
            'total' => fake()->randomFloat(2, 100, 3000),

            'monto_recibido' => fake()->randomFloat(2, 100, 5000),
            'cambio' => fake()->randomFloat(2, 0, 500),

            'metodo_pago' => 'EFECTIVO',
        ];
    }
}
