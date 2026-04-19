<?php

namespace App\Application\Producto\Services\BuscarProductosPorCriterio;


use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;



class BuscarProductosPorCriterio
{

    public function __construct(private Producto $modelo) {}


    public function execute(String $termino): Builder
    {

        $query = $this->modelo->query();

        if ($termino === '') {
            return $query;
        }

        $termino = trim($termino);


        $query->where(function ($q) use ($termino) {
            $q->where('sku', 'like', "%$termino%")
                ->orWhere('nombre', 'like', "%$termino%");
        });

        return $query;
    }
}
