<?php

namespace App\Livewire\Almacen\Pages;

use App\Application\Categoria\Services\ListarCategoriasActivas;
use App\Application\Marca\Services\ListarMarcasActivas;
use App\Application\Producto\Services\ConsultarInventarioActual\ConsultarInventarioActual;
use App\Application\Producto\Services\ConsultarInventarioActual\ConsultarInventarioIn;
use App\Application\Producto\Services\MetricasInventario\MetricasInventario;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class InventarioActual extends Component
{

    use WithPagination;

    public ?string $criterio = '';
    public ?int $categoria = null;
    public ?int $marca = null;
    public ?string $estado = null;
    public ?array $marcas = [];
    public ?array $categorias = [];


    public function mount()
    {
        $this->marcas = app(ListarMarcasActivas::class)->listarActivas()->toArray();
        $this->categorias = app(ListarCategoriasActivas::class)->listarActivas()->toArray();
    }

    public function render()
    {
        return view('livewire.almacen.pages.inventario-actual');
    }

    #[Computed]
    public function metricas()
    {
        $in = new ConsultarInventarioIn($this->criterio, $this->categoria, $this->marca, $this->estado);

        return app(MetricasInventario::class)->obtener($in);
    }


    #[Computed]
    public function productos()
    {
        $in = new ConsultarInventarioIn($this->criterio, $this->categoria, $this->marca, $this->estado);
        return app(ConsultarInventarioActual::class)->ejecutar($in);
    }



    public function updatedEstado()
    {
        $this->resetPage();
    }


    public function updatedCriterio()
    {
        $this->resetPage();
    }


    public function limpiarFiltros()
    {
        return $this->reset(['marca', 'categoria', 'estado', 'criterio']);
    }
}
