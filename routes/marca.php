<?php

use App\Http\Controllers\Marcas\MarcaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('marcas')->name('marcas.')->group(function () {

    Route::controller(MarcaController::class)->group(function () {
        Route::get('/', 'index')->name('index');
    });
});
