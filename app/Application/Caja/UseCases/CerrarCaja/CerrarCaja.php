<?php

namespace App\Application\Caja\UseCases\CerrarCaja;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\Services\CalculadorCierreCaja;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaOut;
use App\Application\Venta\Repositories\VentaRepository;
use Illuminate\Support\Carbon;

class CerrarCaja
{

    public function __construct(private CajaRepository $cajaRepository, private  VentaRepository $ventaRepository, private  CalculadorCierreCaja $calculadorCierreCaja) {}



    public function ejecutar(CerrarCajaIn $in): CerrarCajaOut
    {
        if ($in->conteoFisico < 0) {
            return new CerrarCajaOut(CerrarCajaResultado::CONTEO_FISICO_INVALIDO, config('cajas.conteo_fisico_invalido'), null);
        }

        $cajaAbierta = $this->cajaRepository->obtenerCajaAbierta();

        if (is_null($cajaAbierta)) {
            return new CerrarCajaOut(CerrarCajaResultado::NO_HAY_CAJA_ABIERTA, config('cajas.no_hay_caja_abierta'), null);
        }


        $totalVentasPorCaja = $this->ventaRepository->obtenerTotalVentasEfectivoPorCajaId($cajaAbierta->id);
        $totalEsperado = $this->calculadorCierreCaja->calcularMontoEsperado($cajaAbierta->monto_inicial, $totalVentasPorCaja);
        $diferencia = $this->calculadorCierreCaja->calcularDiferencia($totalEsperado, $in->conteoFisico);

        $data = $this->formatearDataPersistencia($totalEsperado, $in->conteoFisico, $diferencia, $in->observacionesCierre, $in->usuario__cierre_id);



        $result = $this->cajaRepository->actualizar($data, $cajaAbierta->id);


        if (is_null($result)) {
            return new CerrarCajaOut(CerrarCajaResultado::ERROR, config('cajas.error_cerrando_caja'), null);
        }

        return new CerrarCajaOut(
            CerrarCajaResultado::CAJA_CERRADA_EXITOSAMENTE,
            config('cajas.caja_cerrada_correctamente'),

            [
                'caja_id' => $result->id,
                'monto_inicial' => $result->monto_inicial,
                'monto_final_esperado' => $result->monto_final_esperado,
                'conteo_fisico' => $result->conteo_fisico,
                'diferencia' => $result->diferencia,
                'fecha_cierre' => $result->fecha_cierre,
                'estatus' => $result->estatus,
                'observaciones_cierre' => $result->observaciones_cierre,
                'usuario_cierre_id' => $result->usuario_cierre_id
            ]
        );
    }


    private function formatearDataPersistencia(float $montoFinalEsperado, float $conteoFisico, float $diferencia, string $observacionesCierre, int $usuarioId): array

    {
        return [
            'monto_final_esperado' => $montoFinalEsperado,
            'conteo_fisico' => $conteoFisico,
            'diferencia' => $diferencia,
            'fecha_cierre' => Carbon::now(),
            'observaciones_cierre' => $observacionesCierre,
            'usuario_cierre_id' => $usuarioId,
            'estatus' => 'CERRADA'

        ];
    }
}
