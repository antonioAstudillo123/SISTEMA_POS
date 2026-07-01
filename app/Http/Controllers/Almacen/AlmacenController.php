<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AlmacenController extends Controller
{
    public function inventarioActual()
    {
        return view('almacen.pages.inventario-actual');
    }


    public function entradasStock()
    {
        return view('almacen.pages.entradas-stock');
    }


    public function ajusteInventario()
    {
        return view('almacen.pages.ajuste-inventario');
    }


    public function historialMovimientos()
    {
        return view('almacen.pages.historial-movimientos');
    }
}
