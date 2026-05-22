<?php

namespace App\Application\Caja\UseCases\AperturarCaja;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaIn;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaOut;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;

class AperturarCaja
{


    public function __construct(private CajaRepository $cajaRepository) {}




    public function ejecutar(AperturarCajaIn $in): AperturarCajaOut
    {

        $cajaExistente  = $this->cajaRepository->obtenerCajaAbierta();

        if (!is_null($cajaExistente)) {
            return new AperturarCajaOut(AperturarCajaResultado::YA_EXISTE_CAJA_ABIERTA, config('cajas.ya_existe_caja_abierta'), null);
        }


        if ($in->montoInicial < 0) {
            return new AperturarCajaOut(AperturarCajaResultado::MONTO_INVALIDO, config('cajas.monto_inicial_invalido'), null);
        }


        try {
            $cajaAperturada =  $this->cajaRepository->crear($this->prepararDataPersistencia($in));
        } catch (QueryException $th) {
            return new AperturarCajaOut(AperturarCajaResultado::ERROR_INESPERADO, config('cajas.error_aperturando_caja'), null);
        }

        return new AperturarCajaOut(
            AperturarCajaResultado::CAJA_APERTURADA,
            config('cajas.caja_aperturada_correctamente'),
            [
                'monto_inicial' => $cajaAperturada->monto_inicial,
                'observaciones_apertura' => $cajaAperturada->observaciones_apertura,
                'fecha_apertura' => $cajaAperturada->fecha_apertura,
                'id' => $cajaAperturada->id
            ]
        );
    }


    private function prepararDataPersistencia(AperturarCajaIn $in): array
    {
        return [
            'monto_inicial' => $in->montoInicial,
            'fecha_apertura' => Carbon::now(),
            'observaciones_apertura' => $in->observacionesApertura
        ];
    }
}
