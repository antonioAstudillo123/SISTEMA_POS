<?php

namespace App\Application\Producto\Services\ConsultarInventarioActual;

use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\ConsultarInventarioActual\ConsultarInventarioIn;

class ConsultarInventarioActual
{

    public function __construct(private ProductoRepository $productoRepository) {}


    public function ejecutar(ConsultarInventarioIn $in)
    {
        $query = $this->productoRepository->crearQueryBase();

        if ($in->criterioBusqueda !== '') {

            $query = $this->productoRepository->aplicarBusquedaPorCriterio($query, $in->criterioBusqueda);
        } else {

            if (!is_null($in->categoria)) {
                $query = $this->productoRepository->filtrarPorCategoria($query, $in->categoria);
            }

            if (!is_null($in->marca)) {
                $query = $this->productoRepository->filtrarPorMarca($query, $in->marca);
            }


            if ((!is_null($in->estado)) && $in->estado !== 'todos') {
                $query = $this->productoRepository->filtrarPorEstadoInventario($query, $in->estado);
            }
        }


        $query = $this->productoRepository->conCategoriaYMarca($query);


        return $query->paginate($in->paginador);
    }
}
