<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;


class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.pages.index');
    }
}
