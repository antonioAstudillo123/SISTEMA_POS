<?php

namespace Database\Factories;

use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Marca>
 */
class MarcaFactory extends Factory
{

    protected $model = Marca::class;


    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'marca' => $this->faker->unique()->randomElement([
                'Sony',
                'Nestlé',
                'Logitech',
                'Samsung',
                'Bimbo',
                'Coca-Cola'
            ]),
        ];
    }
}
