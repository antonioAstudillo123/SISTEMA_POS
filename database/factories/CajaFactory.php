<?php

namespace Database\Factories;

use App\Models\Caja;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Caja>
 */
class CajaFactory extends Factory
{

    protected $model = Caja::class;


    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'monto_inicial' => 500,
            'fecha_apertura' => Carbon::now(),
            'fecha_cierre' => Carbon::now()->addDays(7),
            'observaciones_cierre' => 'Cerrando caja de prueba',
            'observaciones_apertura' => 'Haciendo prueba',
            'estatus' => 'ABIERTA'
        ];
    }
}
