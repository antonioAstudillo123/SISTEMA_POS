<?php

namespace App\Support\Traits;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;


trait CrearProductos
{

    public function crearProductos()
    {
        Marca::factory(6)->create();
        Categoria::factory(6)->create();
        Producto::factory(10)->create();
    }


    public function obtenerProducto(): Producto
    {
        $marca = Marca::factory()->create();
        $categoria = Categoria::factory()->create();

        $producto = Producto::factory()->create([
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
        ]);


        return $producto;
    }
}
