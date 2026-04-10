<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MarcaSeeder::class,     // 2. Marcas
            CategoriaSeeder::class, // 3. Categorías
            ProductoSeeder::class,  // 4. Productos (que dependen de los anteriores)
        ]);
    }
}
