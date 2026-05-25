<?php

namespace App\Livewire\Ventas\Pages;


use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Producto\Resolvers\Busqueda\TipoResolucionProducto;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCurso;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\AgregarProductoVentaEnCurso\AgregarProductoVentaEnCursoOut;
use App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso\DecrementarProductoVentaEnCurso;
use App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso\DecrementarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\DecrementarProductoVentaEnCurso\DecrementarProductoVentaEnCursoOut;
use App\Application\Venta\UseCases\EliminarProductoVentaEnCurso\EliminarProductoVentaEnCurso;
use App\Application\Venta\UseCases\EliminarProductoVentaEnCurso\EliminarProductoVentaEnCursoIn;
use App\Application\Venta\UseCases\EliminarProductoVentaEnCurso\EliminarProductoVentaEnCursoOut;
use App\Application\Venta\UseCases\RegistrarVenta\RegistrarVenta;
use App\Application\Venta\UseCases\RegistrarVenta\RegistrarVentaIn;
use App\Application\Venta\UseCases\RegistrarVenta\RegistrarVentaOut;
use App\Models\Caja;
use App\Support\Traits\AlertasGlobales;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;


class VentaEnCurso extends Component
{

    use AlertasGlobales;

    public array $items = [];
    public ?float $montoRecibido = 0;
    public ?Caja $cajaAbierta = null;


    public function mount()
    {
        $this->verificarCajaAbierta();
    }

    public function render()
    {



        if (!is_null($this->cajaAbierta)) {
            return view('livewire.ventas.pages.venta-en-curso');
        } else {
            return view('livewire.ventas.pages.no-hay-cajas-abiertas');
        }
    }


    #[Computed]
    public function cambioCalculado(): float
    {
        if ($this->esPosibleCalcularCambio()) {
            return $this->montoRecibido - $this->calcularTotalItems();;
        }
        return 0.0;
    }


    #[Computed]
    public function subtotal(): float
    {

        return $this->calcularTotalItems();
    }

    #[Computed]
    public function total(): float
    {

        return $this->calcularTotalItems();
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

        $this->manejarResultadoAgregarProducto($resultado);
    }


    //Este método se manda a llamar desde un evento click en el DOM. Recibe como parametro el id del producto que se desea incrementar su cantidad
    public function incrementarItem(int $producto_id)
    {
        $this->agregarProducto(TipoResolucionProducto::POR_ID, $producto_id);
    }


    private function manejarResultadoAgregarProducto(AgregarProductoVentaEnCursoOut $out)
    {
        switch ($out->tipo) {
            case AgregarProductoVentaEnCursoOut::PRODUCTO_AGREGADO:
                $this->items = $out->data;
                $this->dispatch('limpiarInput');
                break;
            case AgregarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO:
                $this->toastInfo(config('ventas.venta_en_curso.producto_no_encontrado'));
                break;
            case AgregarProductoVentaEnCursoOut::PRODUCTO_SIN_STOCK:
                $this->toastWarning(config('ventas.venta_en_curso.producto_sin_stock'));
                break;
        }
    }



    public function decrementarItem(int $producto_id)
    {

        $resultado = app(DecrementarProductoVentaEnCurso::class)->execute(new DecrementarProductoVentaEnCursoIn($producto_id, $this->items));

        $this->manejarResultadoDecrementarItem($resultado);
    }

    private function manejarResultadoDecrementarItem(DecrementarProductoVentaEnCursoOut $out)
    {
        switch ($out->tipoSalida) {
            case DecrementarProductoVentaEnCursoOut::PRODUCTO_DECREMENTADO:
                $this->items = $out->items;
                break;
            case DecrementarProductoVentaEnCursoOut::PRODUCTO_EN_CANTIDAD_MINIMA:
                $this->toastWarning(config('ventas.venta_en_curso.cantidad_minima'));
                break;
        }
    }


    public function eliminarItem(int $producto_id)
    {
        $resultado = app(EliminarProductoVentaEnCurso::class)->execute(new EliminarProductoVentaEnCursoIn($producto_id, $this->items));

        $this->manejarResultadoEliminacionItem($resultado);
    }


    private function manejarResultadoEliminacionItem(EliminarProductoVentaEnCursoOut $out)
    {
        switch ($out->tipoSalida) {
            case EliminarProductoVentaEnCursoOut::PRODUCTO_ELIMINADO:
                $this->items = $out->items;
                $this->toastSucces(config('ventas.venta_en_curso.producto_eliminado'));
                break;
            case EliminarProductoVentaEnCursoOut::PRODUCTO_NO_ENCONTRADO:
                dump('El producto no existe');
                break;
        }
    }

    private function calcularTotalItems(): float
    {
        return  array_reduce($this->items, function ($subtotal, $item) {
            return $subtotal += ($item['cantidad'] * $item['precio']);
        }, 0);
    }


    public function updatedMontoRecibido()
    {
        if (!$this->esPosibleCalcularCambio()) {
            $this->toastError('El monto recibido es menor a la cantidad total de la compra');
        }
    }

    private function esPosibleCalcularCambio(): bool
    {
        if (!(count($this->items) > 0 && $this->montoRecibido !== 0.0)) {

            return false;
        }


        $total = $this->calcularTotalItems();

        if ($total > $this->montoRecibido) {
            return false;
        }

        return true;
    }




    public function registrarVenta()
    {

        $resultado = app(RegistrarVenta::class)->execute(new RegistrarVentaIn($this->items, 'efectivo', $this->montoRecibido));


        switch ($resultado->tipoSalida) {
            case RegistrarVentaOut::PRODUCTOS_FALTANTES:
                $this->toastError($resultado->mensaje);
                break;
            case RegistrarVentaOut::PRODUCTOS_SIN_STOCK_SUFICIENTE:
                $this->toastError($resultado->mensaje);
                break;
            case RegistrarVentaOut::PAGO_INSUFICIENTE:
                $this->toastError($resultado->mensaje);
                break;
            case RegistrarVentaOut::NO_SE_PUDO_PERSISTIR_VENTA:
                $this->toastError($resultado->mensaje);
                break;
            case RegistrarVentaOut::VENTA_REGISTRA_CON_EXITO:
                $this->toastSucces($resultado->mensaje);
                $this->limpiarAtributos();
                break;
            case RegistrarVentaOut::SIN_PRODUCTOS:
                $this->toastInfo($resultado->mensaje);
                break;
            case RegistrarVentaOut::NO_HAY_CAJAS_ABIERTAS:
                $this->toastError($resultado->mensaje);
                break;
        }
    }



    public function verificarCajaAbierta()
    {
        $this->cajaAbierta = app(CajaRepository::class)->obtenerCajaAbierta();
    }


    public function cancelarVenta()
    {
        $this->limpiarAtributos();
    }




    private function limpiarAtributos()
    {
        $this->items = [];
        $this->montoRecibido = 0.0;
    }
}
