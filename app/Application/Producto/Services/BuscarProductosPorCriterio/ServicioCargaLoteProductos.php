<?php

namespace App\Application\Producto\Services\BuscarProductosPorCriterio;

use App\Models\Producto;


class ServicioCargaLoteProductos
{
    private Producto $modelo;

    public function __construct(Producto $modelo)
    {
        $this->modelo = $modelo;
    }


    public function execute(array $ids)
    {
        return $this->modelo->whereIn('id', $ids);
    }
}

/**
 * Este metodo recibe un arreglo de IDS y obtiene una coleccion con los productos encontrados 
 */
