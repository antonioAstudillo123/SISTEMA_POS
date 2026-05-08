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
                'Bimbo',
                'Coca-Cola',
                'Pepsi',
                'Sabritas',
                'Lala',
                'Nestlé',
                'Gamesa',
                'Marinela',
                'Kellogg\'s',
                'Herdez',
                'La Costeña',
                'FUD',
                'Nescafé',
                'Danone',
                'Bonafont',
                'Cloralex',
                'Ariel',
                'Colgate',
                'Nutri',
                'Pedigree',
            ]),
        ];
    }
}
