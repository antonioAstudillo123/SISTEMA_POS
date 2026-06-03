<?php

use App\Http\Controllers\Cajas\CajaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('cajas')->name('cajas.')->group(function () {

    Route::controller(CajaController::class)->group(function () {
        Route::get('/aperturar', 'create')->name('aperturar');
        Route::get('/cerrar', 'destroy')->name('cerrar');
        Route::get('/historial-cortes', 'historialCorteCajas')->name('historial.cortes');
    });
});
