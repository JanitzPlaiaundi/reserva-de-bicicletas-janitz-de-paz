<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EdadController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'edad.minima'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('edad.minima')->get("/bikes", [\App\Http\Controllers\BikeController::class, 'index'])->name('bikes.index');

Route::get('/insertar-edad', function () {
    return view('insertaredad');
})->name('insertar.edad');

Route::patch('/verificar-edad', [EdadController::class, 'store'])->name('verificar.edad');

Route::get('/acceso-denegado', function () {
    return view('accesodenegado');
})->name('acceso.denegado');

require __DIR__.'/auth.php';
