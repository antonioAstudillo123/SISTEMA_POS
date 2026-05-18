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


    public function obtenerProducto(array $atributos = []): Producto
    {

        //Preparamos datos 
        $marca = Marca::factory()->create();
        $categoria = Categoria::factory()->create();

        $defaults = [
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
            'activo' => true,
        ];

        $campos = array_merge($defaults, $atributos);
        $producto = Producto::factory()->create($campos);

        return $producto;
    }


    public function obtenerMarca(): Marca
    {

        return Marca::factory()->create();
    }


    public function obtenerCategoria(): Categoria
    {

        return Categoria::factory()->create();
    }


    public function crearProducto(array $atributos = []): Producto
    {
        $defaults = [
            'activo' => true,
        ];

        $campos = array_merge($defaults, $atributos);
        $producto = Producto::factory()->create($campos);

        return $producto;
    }
}
