<?php

namespace App\Application\Producto\UseCases\EditarProducto;

use App\Application\Categoria\Repositories\CategoriaRepository;
use App\Application\Marca\Repositories\MarcaRepository;
use App\Application\Producto\Exceptions\ProductoActualizacionException;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Application\Producto\Services\EditarProducto\PersistidorEdicionProducto;
use App\Application\Producto\Services\Validators\ValidadorEditarProducto;
use App\Application\Producto\UseCases\EditarProducto\EditarProductoOut;



class EditarProducto
{


    public function __construct(
        private ProductoRepository $productoRepository,
        private MarcaRepository $marcaRepository,
        private CategoriaRepository $categoriaRepository,
        private ValidadorEditarProducto $validadorProducto,
        private PersistidorEdicionProducto $persistidorEditProducto,
    ) {}



    public function execute(EditarProductoIn $in)
    {

        if (!$this->validadorProducto->esValido($in)) {
            return new EditarProductoOut(EditarProductoResultado::DATOS_INVALIDOS, 'Verifica la información capturada antes de continuar.', null);
        }

        $producto = $this->productoRepository->buscarPorID($in->productoId);

        if (is_null($producto)) {
            return new EditarProductoOut(EditarProductoResultado::PRODUCTO_NO_ENCONTRADO, 'No pudimos encontrar el producto seleccionado.', null);
        }

        if (!$this->marcaRepository->existeCampo('id', $in->marcaId)) {
            return new EditarProductoOut(EditarProductoResultado::MARCA_NO_EXISTE, 'La marca seleccionada ya no existe', null);
        }

        if (!$this->categoriaRepository->existeCampo('id', $in->categoriaId)) {
            return new EditarProductoOut(EditarProductoResultado::CATEGORIA_NO_EXISTE, 'La categoría seleccionada ya no existe.', null);
        }


        if ($this->productoRepository->existeOtroConNombre($in->productoId, $in->nombre)) {
            return new EditarProductoOut(
                EditarProductoResultado::NOMBRE_PRODUCTO_REPETIDO,
                'Ya existe un producto con ese nombre.'
            );
        }

        if ($this->productoRepository->existeOtroConSku($in->productoId, $in->sku)) {
            return new EditarProductoOut(
                EditarProductoResultado::SKU_DEL_PRODUCTO_REPETIDO,
                'Ya existe un producto con ese SKU.'
            );
        }


        $producto->fill($in->toArray());


        if (!$producto->isDirty()) {
            return new EditarProductoOut(
                resultado: EditarProductoResultado::SIN_CAMBIOS,
                mensaje: 'No se detectaron cambios en el producto.'
            );
        }


        $camposModificados = $producto->getDirty();

        try {
            $this->persistidorEditProducto->persistir($producto, $camposModificados, $in->usuarioId);
        } catch (ProductoActualizacionException $th) {
            return new EditarProductoOut(EditarProductoResultado::ERROR_ACTUALIZANDO_PRODUCTO, 'Ocurrió un error al actualizar el producto. Intenta nuevamente.', null);
        }

        return new EditarProductoOut(EditarProductoResultado::PRODUCTO_ACTUALIZADO, 'El producto se actualizó correctamente.', [
            'producto_id' => $producto->id,
            'producto' => $producto->nombre,
            'campos_modificados' => array_keys($camposModificados),
        ]);
    }
}
