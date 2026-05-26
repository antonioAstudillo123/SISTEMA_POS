<?php

namespace App\Support\Traits;

use Illuminate\Support\Carbon;


trait FormateoFechas
{


    public function formatearFecha($fecha)
    {
        $fecha = Carbon::parse($fecha);
        return $fecha->format('d/m/Y h:i A');
    }
}
