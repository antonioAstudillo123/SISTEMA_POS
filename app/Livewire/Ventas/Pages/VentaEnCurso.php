<?php

namespace App\Livewire\Ventas\Pages;


use App\Application\Producto\Queries\BuscarProducto\BuscarProducto;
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
        $result = $this->obtenerProducto($termino);

        //Si el producto existe, lo agregamos a la propiedas items, caso contrario, emitimos un evento para notificarle 
        //al usuario que no existen coincidencias para el producto buscado. 

        if ($result) {
            $this->agregarItem($this->mapearProductoAItem($result));
        } else {
            dump('No me deja añadirlo');
        }
    }


    private function obtenerProducto(string $termino): ?Producto
    {
        return  app(BuscarProducto::class)->execute($termino)->with(['categoria' => function ($query) {
            $query->select('id', 'nombre');
        }])->select('id', 'nombre', 'sku', 'precio', 'categoria_id')->activos()->first();
    }


    private function agregarItem(array $item)
    {
        $result = $this->buscarItem($item);

        if (is_null($result)) {
            $this->items[] = $item;
        } else {
            $this->items[$result]['cantidad']++;
        }
    }


    private function buscarItem(array $item)
    {
        return array_find_key($this->items, fn($elemento) => $elemento['producto_id'] === $item['producto_id']);
    }

    private function mapearProductoAItem($producto): array
    {
        return [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'sku' => $producto->sku,
            'categoria' => $producto->categoria->nombre,
            'precio' => $producto->precio,
            'cantidad' => 1,
        ];
    }
}
