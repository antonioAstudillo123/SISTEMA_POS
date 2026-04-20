<?php

namespace App\Livewire\Ventas\Pages;


use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCurso;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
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
        $this->agregarProducto(TipoResolucionProducto::POR_TERMINO, $termino);
    }


    private function agregarProducto(TipoResolucionProducto $tipoResolucion, string|int $valor)
    {
        $resultado = app(AgregarProductoVentaEnCurso::class)->execute(new AgregarProductoVentaEnCursoIn($tipoResolucion, $valor, $this->items));


        switch ($resultado->tipo) {
            case AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO:
                $this->items = $resultado->data;
                $this->dispatch('limpiarInput');
                break;
            case AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO:
                dump('Producto no encontrado');
                break;
            case AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK:
                dump('Producto sin stock');
                break;
        }
    }


    //Este método se manda a llamar desde un evento click en el DOM. Recibe como parametro el id del producto que se desea incrementar su cantidad
    public function incrementarItem(int $producto_id)
    {
        $this->agregarProducto(TipoResolucionProducto::POR_ID, $producto_id);
    }
}
