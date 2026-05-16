<?php

namespace App\Application\Producto\Services\Validators;

use App\Application\Producto\UseCases\EditarProducto\EditarProductoIn;


class ValidadorEditarProducto
{

    public function esValido(EditarProductoIn $in)
    {
        if ($in->nombre == '' || $in->sku === '' || $in->descripcion == '' || $in->presentacion === '') {
            return false;
        }


        if (strlen($in->nombre) > 255) {
            return false;
        }

        if (strlen($in->descripcion) > 255) {
            return false;
        }


        if (strlen($in->presentacion) > 255) {
            return false;
        }

        if (strlen($in->sku) > 255) {
            return false;
        }


        if ($in->precio <= 0) {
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
