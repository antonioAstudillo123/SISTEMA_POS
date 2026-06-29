<?php

namespace App\Application\Almacen\UseCases\AjusteInventario;

use App\Application\Almacen\DTOs\RegistrarMovimientoAlmacenDTO;
use App\Application\Almacen\Services\MovimientoAlmacenTransactionService;
use App\Application\Producto\Repositories\ProductoRepository;
use Exception;
use Illuminate\Support\Str;
use Throwable;

class AjusteInventario
{


    public function __construct(private MovimientoAlmacenTransactionService $registrarMovimientoAlmacenService, private ProductoRepository $productoRepository) {}

    public function ejecutar(AjusteInventarioIn $in)
    {
        if (empty($in->productoId) || is_null($in->productoId)) {
            return new AjusteInventarioOut(AjusteInventarioStatus::PRODUCTO_NO_ENCONTRADO, config('almacen.ajustes.producto_no_encontrado'), null);
        }


        if (empty($in->conteoFisico) || $in->conteoFisico < 0) {
            return new AjusteInventarioOut(AjusteInventarioStatus::STOCK_FISICO_INVALIDO, config('almacen.ajustes.cantidad_invalida'), null);
        }

        if (!$this->motivoDeAjusteCorrecto($in->motivoAjuste)) {
            return new AjusteInventarioOut(AjusteInventarioStatus::MOTIVO_AJUSTE_INVALIDO, config('almacen.ajustes.motivo_invalido'), null);
        }

        //Buscamos producto
        $producto = $this->productoRepository->buscarPorID($in->productoId);

        if (is_null($producto)) {
            return new AjusteInventarioOut(AjusteInventarioStatus::PRODUCTO_NO_ENCONTRADO, config('almacen.ajustes.producto_no_encontrado'), null);
        }

        if ($in->conteoFisico === $producto->stock) {
            return new AjusteInventarioOut(AjusteInventarioStatus::AJUSTE_SIN_DIFERENCIAS, config('almacen.ajustes.sin_diferencias'), null);
        }


        try {
            $diferencia =  $in->conteoFisico -  $producto->stock;

            $movimientoDTO = $this->formatearDataMovimiento($diferencia, $producto->stock, $in->conteoFisico, $in->usuarioId, $in->motivoAjuste, $in->observaciones, $producto->id);


            $resultado = $this->registrarMovimientoAlmacenService->ejecutar($movimientoDTO);

            if (is_null($resultado)) {
                throw new Exception('No se pudo registrar el ajuste');
            }
        } catch (Throwable  $e) {
            return new AjusteInventarioOut(AjusteInventarioStatus::ERROR_AL_REGISTRAR_AJUSTE, config('almacen.ajustes.error_registrar'), null);
        }

        return new AjusteInventarioOut(AjusteInventarioStatus::SUCCESS, config('almacen.ajustes.registrado'), $resultado);
    }


    private function formatearDataMovimiento(int $diferencia, int $stockProducto, int $stockNuevo, int $usuarioId, string $motivo, ?string $observaciones, int $productoId): RegistrarMovimientoAlmacenDTO
    {
        return  new RegistrarMovimientoAlmacenDTO(
            'AJUSTE',
            $motivo,
            $diferencia,
            $stockProducto,
            $stockNuevo,
            Str::ucfirst($observaciones),
            $productoId,
            null,
            $usuarioId
        );
    }



    private function motivoDeAjusteCorrecto(string $motivo): bool
    {
        return match ($motivo) {
            'CONTEO_FISICO', 'ERROR_CAPTURA', 'MERMA', 'PRODUCTO_DEFECTUOSO', 'ROBO_PERDIDA', 'CADUCIDAD', 'OTRO' => true,
            default => false,
        };
    }
}
