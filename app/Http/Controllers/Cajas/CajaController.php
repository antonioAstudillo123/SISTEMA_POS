<?php

namespace App\Http\Controllers\Cajas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CajaController extends Controller
{


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cajas.pages.aperturar-caja');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        return view('cajas.pages.cerrar-caja');
    }


    public function historialCorteCajas()
    {
        return view('cajas.pages.historial-cortes');
    }
}
