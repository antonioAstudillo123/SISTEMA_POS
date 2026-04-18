<?php

namespace App\Livewire\Ventas\Pages;


use App\Application\Producto\Queries\BuscarProductosPorCriterio\BuscarProductosPorCriterio;
use App\Application\Venta\Commands\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCurso;
use App\Application\Venta\Commands\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\Commands\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Models\Producto;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;


class VentaEnCurso extends Component
{
    public array $items = [];

    public function render()
    {
        return view('livewire.ventas.pages.venta-en-curso');
    }


    #[Computed]
    public function productosAgregados(): array
    {
        return  array_map(function ($item) {

            $importe = $item['cantidad'] * $item['precio'];

            return [
                ...$item,
                'importe' => $importe
            ];
        }, $this->items);
    }


    #[Computed]
    public function totalDeProductos()
    {
        return count($this->items);
    }


    /***
     * Este metodo esta en la escucha de un evento del buscador de producto
     */
    #[On('buscarProducto')]
    public function manejarEvento(string $termino)
    {
        $this->agregarProducto($termino);
    }


    private function agregarProducto(string $termino)
    {
        $resultado = app(AgregarProductoVentaEnCurso::class)->execute(new AgregarProductoVentaEnCursoIn($termino, $this->items));


        switch ($resultado->tipo) {
            case AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO:
                $this->items = $resultado->data;
                break;
            case AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO:
                dump('Producto no encontrado');
                break;
            case AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK:
                dump('Producto sin stock');
                break;
        }
    }
}
