<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('ventas.pages.registar-venta');
    }


    public function historial()
    {
        return view('ventas.pages.historial-ventas');
    }
}
