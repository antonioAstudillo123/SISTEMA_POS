<?php


namespace App\Application\Producto\Repositories;

use App\Models\ProductoEvento;

class ProductoEventoRepository
{
    public function __construct(private ProductoEvento $modelo) {}


    public function registrarEvento(array $data)
    {

        return $this->modelo->create($data);
    }
}
