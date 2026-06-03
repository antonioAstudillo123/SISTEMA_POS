<?php

namespace App\Livewire\Cajas\Pages;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\Services\CalculadorCierreCaja;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCaja as UseCasesCerrarCaja;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaIn;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaOut;
use App\Application\Caja\UseCases\CerrarCaja\CerrarCajaResultado;
use App\Application\Venta\Repositories\VentaRepository;
use App\Support\Traits\AlertasGlobales;
use App\Support\Traits\FormateoFechas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CerrarCaja extends Component
{
    use FormateoFechas;
    use AlertasGlobales;


    public int $cajaId = 0;
    public float $montoInicial = 0;
    public string $estatus = '';
    public string $fechaApertura = '';
    public bool $cajaAbierta = true;
    public float $montoFisico = 0.0;
    public string $observacionesCierre = '';


    public function mount()
    {
        $result = app(CajaRepository::class)->obtenerCajaAbierta();

        if (is_null($result)) {
            $this->cajaAbierta = false;
            return;
        }


        $this->montoInicial = $result->monto_inicial;
        $this->fechaApertura = $this->formatearFecha($result->fecha_apertura);
        $this->cajaId = $result->id;
        $this->estatus = Str::ucfirst(Str::lower($result->estatus));
    }



    public function render()
    {
        if ($this->cajaAbierta) {
            return view('livewire.cajas.pages.cerrar-caja');
        } else {
            return view('livewire.cajas.pages.no-hay-cajas-abiertas');
        }
    }


    #[Computed]
    public function ventasEfectivo()
    {
        return app(VentaRepository::class)->obtenerTotalVentasEfectivoPorCajaId($this->cajaId);
    }


    #[Computed]
    public function montoEsperado()
    {
        return app(CalculadorCierreCaja::class)->calcularMontoEsperado($this->montoInicial,  $this->ventasEfectivo);
    }


    #[Computed]
    public function diferencia()
    {
        return app(CalculadorCierreCaja::class)->calcularDiferencia($this->montoEsperado,  $this->montoFisico);
    }



    public function cerrarCaja()
    {
        $in = new CerrarCajaIn($this->montoFisico, $this->observacionesCierre, Auth::user()->id);

        $out = app(UseCasesCerrarCaja::class)->ejecutar($in);

        $this->administrarResultadoCasoUso($out);
    }


    private function administrarResultadoCasoUso(CerrarCajaOut $out)
    {
        switch ($out->tipoSalida) {
            case CerrarCajaResultado::CAJA_CERRADA_EXITOSAMENTE:
                $this->alertSuccess('Buen trabajo', $out->mensaje);
                break;
            case CerrarCajaResultado::CONTEO_FISICO_INVALIDO:
                $this->alertError($out->mensaje);
                break;
            case CerrarCajaResultado::NO_HAY_CAJA_ABIERTA:
                $this->alertError($out->mensaje);
                break;
            case CerrarCajaResultado::CONTEO_FISICO_INVALIDO:
                $this->alertError($out->mensaje);
                break;
            case CerrarCajaResultado::MONTO_FISICO_EN_CERO_PERO_HABIA_VENTAS:
                $this->alertError($out->mensaje);
                break;
        }
    }


    public function accionConfirmada()
    {
        $this->cajaAbierta = false;
    }
}
