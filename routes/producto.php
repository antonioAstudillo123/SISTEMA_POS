<?php

use App\Http\Controllers\Productos\ProductoController;

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('productos')->name('productos.')->group(function () {

    Route::controller(ProductoController::class)->group(function () {
        Route::get('/registrar', 'create')->name('registrar');
        Route::get('/', 'index')->name('index');
    });
});
