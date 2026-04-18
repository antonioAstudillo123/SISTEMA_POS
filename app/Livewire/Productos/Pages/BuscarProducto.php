<?php

namespace App\Livewire\Productos\Pages;

use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;


/**
 * Componente BuscadorProducto
 *
 * RESPONSABILIDAD:
 * Este componente se encarga únicamente de la captura, validación y normalización
 * del término de búsqueda ingresado por el usuario.
 *
 * Su función principal es notificar al componente padre cuando existe un término
 * de búsqueda válido, para que este último decida cómo procesarlo.
 *
 * LO QUE SÍ HACE:
 * - Escucha la entrada del usuario (input de búsqueda)
 * - Limpia y normaliza el valor ingresado (trim, etc.)
 * - Valida reglas básicas de entrada (no vacío, longitud mínima, etc.)
 * - Emite el término de búsqueda al componente padre
 *
 * LO QUE NO HACE:
 * - No ejecuta consultas a la base de datos
 * - No aplica reglas de negocio (stock, estado, etc.)
 * - No conoce el contexto (ventas, inventario, catálogo)
 * - No renderiza resultados de búsqueda
 * - No depende de servicios de aplicación o repositorios
 *
 * CONTRATO IMPLÍCITO:
 * Se espera que el componente padre escuche el evento emitido por este componente
 * y se encargue de ejecutar la lógica de búsqueda correspondiente según su contexto.
 *
 * OBJETIVO:
 * Reutilizar la interacción de búsqueda de productos sin acoplarla a reglas específicas
 * de negocio o a un módulo en particular.
 */

class BuscarProducto extends Component
{

    public string $nombreBoton;

    #[Validate('required', message: 'El nombre del producto es obligatorio.')]
    #[Validate('min:3', message: 'El nombre del producto debe tener como minimo 3 letras.')]
    public string $termino = '';


    public function mount(string $nombreBoton = 'Buscar'): void
    {
        $this->nombreBoton = $nombreBoton;
    }


    public function render()
    {
        return view('livewire.productos.pages.buscar-producto');
    }

    public function procesarBusqueda()
    {
        $this->termino = trim($this->termino);
        $this->validate();
        $this->dispatch('buscarProducto', termino: $this->termino);
    }


    #[On('limpiarInput')]
    public function limpiarInput()
    {
        $this->termino = '';
    }
}
