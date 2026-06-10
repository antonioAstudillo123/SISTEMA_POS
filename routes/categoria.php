<?php

use App\Http\Controllers\Categorias\CategoriaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('categorias')->name('categorias.')->group(function () {

    Route::controller(CategoriaController::class)->group(function () {
        Route::get('/', 'index')->name('index');
    });
});
