<?php

namespace App\Http\Controllers\Categorias;

use App\Http\Controllers\Controller;


class CategoriaController extends Controller
{
    public function index()
    {
        return view('categorias.pages.index');
    }
}
