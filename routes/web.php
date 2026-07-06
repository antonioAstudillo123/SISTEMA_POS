<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/funciones', function () {
    return view('funciones');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/venta.php';
require __DIR__ . '/producto.php';
require __DIR__ . '/caja.php';
require __DIR__ . '/marca.php';
require __DIR__ . '/categoria.php';
require __DIR__ . '/almacen.php';
require __DIR__ . '/reportes.php';
