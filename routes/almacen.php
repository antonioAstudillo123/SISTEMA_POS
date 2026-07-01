<?php

use App\Http\Controllers\Almacen\AlmacenController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('almacen')->name('almacen.')->group(function () {

    Route::controller(AlmacenController::class)->group(function () {
        Route::get('/inventarioActual', 'inventarioActual')->name('inventarioActual');
        Route::get('/entradasStock', 'entradasStock')->name('entradasStock');
        Route::get('/ajusteInventario', 'ajusteInventario')->name('ajusteInventario');
        Route::get('/historialMovimientos', 'historialMovimientos')->name('historialMovimientos');
    });
});
