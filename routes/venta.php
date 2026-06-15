<?php

use App\Http\Controllers\Ventas\VentaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('ventas')->name('ventas.')->group(function () {

    Route::controller(VentaController::class)->group(function () {
        Route::get('/registrar', 'index')->name('registrar');
        Route::get('/historial', 'historial')->name('historial');
    });
});
