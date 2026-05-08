<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{

    protected $model = Categoria::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria' => $this->faker->unique()->randomElement([
                'Abarrotes',
                'Lácteos',
                'Panadería',
                'Botanas',
                'Bebidas',
                'Carnes Frías',
                'Congelados',
                'Frutas y Verduras',
                'Limpieza',
                'Cuidado Personal',
                'Mascotas',
                'Dulcería',
                'Higiene',
                'Enlatados',
                'Harinas y Cereales',
                'Salsas y Aderezos',
                'Desechables',
                'Huevos',
                'Refrescos',
                'Agua Embotellada',
            ]),
        ];
    }
}
