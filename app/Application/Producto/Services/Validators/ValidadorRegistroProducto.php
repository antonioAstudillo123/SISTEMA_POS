<?php

namespace App\Application\Producto\Services\Validators;

use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoIn;


class ValidadorRegistroProducto
{


    public function esValido(RegistrarProductoIn $in): bool
    {

        if ($in->nombre == '' || $in->sku === '' || $in->descripcion == '' || $in->presentacion === '') {
            return false;
        }


        if (strlen($in->getNombre()) > 255) {
            return false;
        }

        if (strlen($in->getDescripcion()) > 255) {
            return false;
        }


        if (strlen($in->getPresentacion()) > 255) {
            return false;
        }

        if (strlen($in->getSku()) > 255) {
            return false;
        }


        if ($in->precio <= 0) {
            return false;
        }


        if ($in->stockInicial < 0) {
            return false;
        }


        if (!is_int($in->marcaId)) {
            return false;
        }

        if (!is_int($in->categoriaId)) {
            return false;
        }


        return true;
    }
}
