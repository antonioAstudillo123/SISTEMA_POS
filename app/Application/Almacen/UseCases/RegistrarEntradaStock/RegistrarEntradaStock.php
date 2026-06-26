<?php

namespace App\Application\Almacen\UseCases\RegistrarEntradaStock;

use App\Application\Almacen\DTOs\RegistrarMovimientoAlmacenDTO;
use App\Application\Almacen\Services\MovimientoAlmacenTransactionService;
use App\Application\Producto\Repositories\ProductoRepository;
use App\Models\Producto;
use Exception;
use Illuminate\Support\Str;
use Throwable;

class RegistrarEntradaStock
{


    public function __construct(
        private ProductoRepository $productoRepository,
        private MovimientoAlmacenTransactionService $registrarMovimientoAlmacenService
    ) {}



    public function ejecutar(RegistrarEntradaStockDTO $in)
    {

        if ($in->cantidad <= 0) {
            return new RegistrarEntradaStockOut(RegistrarEntradaStockStatus::CANTIDAD_INVALIDA, config('almacen.entradas.cantidad_invalida'), null);
        }

        if (!$this->validarMotivo($in->motivo)) {
            return new RegistrarEntradaStockOut(RegistrarEntradaStockStatus::MOTIVO_ENTRADA_INVALIDO, config('almacen.entradas.motivo_invalido'), null);
        }


        $producto = $this->productoRepository->buscarPorID($in->productoId);


        if (is_null($producto)) {
            return new RegistrarEntradaStockOut(RegistrarEntradaStockStatus::PRODUCTO_NO_ENCONTRADO, config('almacen.entradas.producto_no_encontrado'), null);
        }

        //Estructuramos la data para que la fachada pueda almacenarla
        $stockNuevo = $producto->stock + $in->cantidad;

        try {
            $movimientoDTO  = $this->formatearDataMovimiento($in, $producto, $stockNuevo);
            $resultado = $this->registrarMovimientoAlmacenService->ejecutar($movimientoDTO);

            if (is_null($resultado)) {
                throw new Exception('No se pudo registrar la entrada');
            }
        } catch (Throwable  $e) {
            return new RegistrarEntradaStockOut(RegistrarEntradaStockStatus::ERROR_REGISTRAR_ENTRADA, config('almacen.entradas.error_registrar'), null);
        }


        return new RegistrarEntradaStockOut(RegistrarEntradaStockStatus::ENTRADA_REGISTRADA, config('almacen.entradas.registrada'), $resultado);
    }


    private function formatearDataMovimiento(RegistrarEntradaStockDTO $in, Producto $producto, int $stockNuevo): RegistrarMovimientoAlmacenDTO
    {
        return  new RegistrarMovimientoAlmacenDTO(
            'ENTRADA',
            $in->motivo,
            $in->cantidad,
            $producto->stock,
            $stockNuevo,
            Str::ucfirst($in->observaciones),
            $producto->id,
            null,
            $in->usuarioId
        );
    }


    private function validarMotivo(string $motivo)
    {
        return match ($motivo) {
            'RESURTIMIENTO_PRODUCTO', 'DEVOLUCION_CLIENTE' => true,
            default => false
        };
    }
}



/**
 * 
 * FLUJO DEL CASO DE USO 
 * 
 * RegistrarEntradaStockUseCase

1. Validar cantidad.
2. Validar motivo.
3. Buscar producto.
4. Si no existe, responder error.
5. Calcular stock anterior y stock nuevo.
6. Armar DTO de movimiento almacén.
7. Mandar a fachada transaccional.
8. Retornar respuesta exitosa.
 */
