<?php

namespace App\Http\Controllers\Marcas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        return view('marcas.pages.registrar-marca');
    }
}
