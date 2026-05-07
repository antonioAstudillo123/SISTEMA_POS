<?php

namespace App\Application\Producto\UseCases\RegistrarProducto;

use App\Application\Categoria\Repositories\CategoriaRepository;
use App\Application\Marca\Repositories\MarcaRepository;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\Validators\ValidadorRegistroProducto;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoIn;
use App\Application\Producto\UseCases\RegistrarProducto\RegistrarProductoOut;


class RegistrarProducto
{

    public function __construct(
        private ProductoRepository $productoRepository,
        private ValidadorRegistroProducto $validadorProducto,
        private MarcaRepository $marcaRepository,
        private CategoriaRepository $categoriaRepository
    ) {}

    public function execute(RegistrarProductoIn $in): RegistrarProductoOut
    {

        if (!$this->validadorProducto->esValido($in)) {
            return new RegistrarProductoOut(RegistrarProductoOut::DATOS_INVALIDOS, config('productos.registrar_producto.datos_invalidos'));
        }

        if ($this->productoRepository->existeCampo('nombre', $in->getNombre())) {
            return new RegistrarProductoOut(RegistrarProductoOut::PRODUCTO_NOMBRE_DUPLICADO, config('productos.registrar_producto.producto_nombre_duplicado'));
        }

        if ($this->productoRepository->existeCampo('sku', $in->getSku())) {
            return new RegistrarProductoOut(RegistrarProductoOut::PRODUCTO_SKU_DUPLICADO, config('productos.registrar_producto.producto_sku_duplicado'));
        }

        if (!$this->marcaRepository->existeCampo('id', $in->marcaId)) {
            return new RegistrarProductoOut(RegistrarProductoOut::MARCA_NO_EXISTE, config('productos.registrar_producto.marca_invalida'));
        }


        if (!$this->categoriaRepository->existeCampo('id', $in->categoriaId)) {
            return new RegistrarProductoOut(RegistrarProductoOut::CATEGORIA_NO_EXISTE, config('productos.registrar_producto.categoria_invalida'));
        }

        $producto =  $this->productoRepository->crear($in->toArray());

        if (is_null($producto)) {
            return new RegistrarProductoOut(RegistrarProductoOut::PRODUCTO_NO_PUDO_PERSISTIR, config('productos.registrar_producto.producto_no_persistido'));
        }

        return new RegistrarProductoOut(RegistrarProductoOut::PRODUCTO_REGISTRADO, config('productos.registrar_producto.producto_registrado'));
    }
}
