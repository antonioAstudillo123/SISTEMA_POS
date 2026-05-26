<?php

namespace App\Livewire\Cajas\Pages;

use App\Application\Caja\Repositories\CajaRepository;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCaja as AperturarCajaService;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaIn;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaOut;
use App\Application\Caja\UseCases\AperturarCaja\AperturarCajaResultado;
use App\Support\Traits\AlertasGlobales;
use App\Support\Traits\FormateoFechas;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AperturarCaja extends Component
{
    use AlertasGlobales;
    use FormateoFechas;

    private bool $cajaAbierta = false;

    #[Validate('required', message: 'El monto inicial es requerido')]
    #[Validate('numeric', message: 'El monto inicial debe ser un valor numérico')]
    public string $montoInicial = '';
    public string $estado;
    public string  $fechaApertura;


    #[Validate('required', message: 'Las observaciones de apertura son obligatorias')]
    #[Validate('max:255', message: 'Las observaciones no deben exceder 255 letras')]
    public string $observacionesApertura = '';


    public function mount()
    {
        $result = app(CajaRepository::class)->obtenerCajaAbierta();



        if (is_null($result)) {
            $this->cajaAbierta = false;
        } else {
            $this->cajaAbierta = true;
            $this->montoInicial = $result->monto_inicial;
            $this->estado = Str::ucfirst($result->estado);
            $this->fechaApertura = $this->formatearFecha($result->fecha_apertura);
            $this->observacionesApertura = $result->observaciones_apertura;
        }
    }

    public function render()
    {
        if ($this->cajaAbierta) {
            return view('livewire.cajas.pages.caja-abierta');
        } else {
            return view('livewire.cajas.pages.aperturar-caja');
        }
    }



    public function aperturarCaja()
    {
        $this->validate();
        $in = new AperturarCajaIn($this->montoInicial, $this->observacionesApertura);
        $out = app(AperturarCajaService::class)->ejecutar($in);
        $this->administrarSalidaAperturaCaja($out);
    }


    private function administrarSalidaAperturaCaja(AperturarCajaOut $out)
    {
        switch ($out->tipoSalida) {
            case AperturarCajaResultado::CAJA_APERTURADA:
                $this->alertSuccess('Buen trabajo', $out->mensaje);
                $this->montoInicial = $out->data['monto_inicial'];
                $this->fechaApertura = $this->formatearFecha($out->data['fecha_apertura']);
                break;
            case AperturarCajaResultado::MONTO_INVALIDO:
                $this->alertError($out->mensaje);
                break;
            case AperturarCajaResultado::ERROR_INESPERADO:
                $this->alertError($out->mensaje);;
                break;
            case AperturarCajaResultado::YA_EXISTE_CAJA_ABIERTA:
                $this->alertError($out->mensaje);
                break;
        }
    }



    public function accionConfirmada()
    {
        $this->cajaAbierta = true;
    }


    public function cancelar()
    {
        return $this->reset(['montoInicial', 'observacionesApertura']);
    }
}
