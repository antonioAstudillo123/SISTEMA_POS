<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RegistrarProducto extends Component
{
    public Collection  $marcas;
    public Collection $categorias;

    #[Validate('required', message: 'El nombre del producto es requerido')]
    #[Validate('min:3', message: 'El nombre del producto debe ser mayor a 3 caracteres')]
    public string $nombreProducto;



    #[Validate('required', message: 'El sku del producto es requerido')]
    #[Validate('min:3', message: 'El sku del producto debe ser mayor a 3 caracteres')]
    public string $sku;

    #[Validate('required', message: 'La descripción del producto es requerida')]
    #[Validate('max:255', message: 'La descripcion del producto no puede ser mayor a 255 caracteres')]
    public string $descripcion;



    #[Validate('numeric', message: 'El stock inicial debe ser un valor numérico')]
    public int $stockInicial = 0;


    #[Validate('required', message: 'El precio es requerido')]
    #[Validate('numeric', message: 'El precio debe ser un valor numérico')]
    #[Validate('gt:0', message: 'El precio debe ser mayor a cero')]
    public float $precio = 0;


    #[Validate('required', message: 'La presentación es obligatoria')]
    #[Validate('max:255', message: 'La descripcion del producto no puede ser mayor a 255 caracteres')]
    #[Validate('min:1', message: 'La presentación debe tener al menos un caracter')]
    public string $presentacion;


    #[Validate('required', message: 'La marca es requerida')]
    #[Validate('numeric', message: 'La marca es incorrecta')]
    public string $marca = '';


    #[Validate('required', message: 'La categoria es requerida')]
    #[Validate('numeric', message: 'La categoria es incorrecta')]
    public string $categoria = '';


    #[Validate('boolean', message: 'El status del producto no es correcto')]
    public bool $productoActivo = true;








    public function mount()
    {
        $this->marcas = app(ListarMarcasActivas::class)->listarActivas();
        $this->categorias = app(ListarCategoriasActivas::class)->listarActivas();
    }



    public function render()
    {
        return view('livewire.productos.pages.registrar-producto');
    }



    public function registrarProducto()
    {
        $this->validate();
        dump('Entra aqui', $this->nombreProducto);
    }
}
