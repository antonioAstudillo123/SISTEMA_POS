<?php

namespace App\Livewire\Productos\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProducto as RegistrarProductoUseCase;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoIn;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoOut;
use App\Support\Traits\AlertasGlobales;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RegistrarProducto extends Component
{
    use AlertasGlobales;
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
    public string $precio = '0';


    #[Validate('required', message: 'La presentación es obligatoria')]
    #[Validate('max:255', message: 'La descripcion del producto no puede ser mayor a 255 caracteres')]
    #[Validate('min:1', message: 'La presentación debe tener al menos un caracter')]
    public string $presentacion;


    #[Validate('required', message: 'La marca es requerida')]
    #[Validate('integer', message: 'La marca es incorrecta')]
    #[Validate('gt:0', message: 'La marca es incorrecta')]
    public string $marca = '';


    #[Validate('required', message: 'La categoria es requerida')]
    #[Validate('integer', message: 'La categoria es incorrecta')]
    #[Validate('gt:0', message: 'La categoria es incorrecta')]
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

        $in = new RegistrarProductoIn(
            $this->nombreProducto,
            $this->sku,
            $this->descripcion,
            $this->stockInicial,
            $this->precio,
            $this->presentacion,
            $this->marca,
            $this->categoria,
            $this->productoActivo
        );


        $out = app(RegistrarProductoUseCase::class)->execute($in);

        $this->gestionarSalidaOut($out);
    }


    private function gestionarSalidaOut(RegistrarProductoOut $out): void
    {
        switch ($out->tipoSalida) {
            case RegistrarProductoOut::PRODUCTO_NOMBRE_DUPLICADO:
                $this->addError('nombreProducto', $out->mensaje);
                break;
            case RegistrarProductoOut::PRODUCTO_SKU_DUPLICADO:
                $this->addError('sku', $out->mensaje);
                break;
            case RegistrarProductoOut::PRODUCTO_REGISTRADO:
                $this->toastSucces($out->mensaje);
                $this->limpiarData();
                break;
            case RegistrarProductoOut::MARCA_NO_EXISTE:
                $this->addError('marca', $out->mensaje);
                break;
            case RegistrarProductoOut::CATEGORIA_NO_EXISTE:
                $this->addError('categoria', $out->mensaje);
                break;
            case RegistrarProductoOut::DATOS_INVALIDOS:
                $this->toastError($out->mensaje);
                break;
            case RegistrarProductoOut::PRODUCTO_NO_PUDO_PERSISTIR:
                $this->toastError($out->mensaje);
                break;
        }
    }


    private function limpiarData(): void
    {

        $atributos =   ['nombreProducto', 'sku', 'descripcion', 'stockInicial', 'precio', 'presentacion', 'marca', 'categoria', 'productoActivo'];

        $this->reset($atributos);
    }
}
