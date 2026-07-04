<?php


use App\Http\Controllers\Reportes\ReporteController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('reportes')->name('reportes.')->group(function () {
    Route::controller(ReporteController::class)->group(function () {
        Route::get('/', 'index')->name('index');
    });
});
