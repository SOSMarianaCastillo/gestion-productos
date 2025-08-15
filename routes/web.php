<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController; // <-- Importa tu controlador
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Esta será nuestra nueva ruta principal después de iniciar sesión
Route::get('/dashboard', [ProductoController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rutas para crear y guardar productos
Route::post('/productos', [ProductoController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('productos.store');

// Ruta para actualizar productos
Route::put('/productos/{producto}', [ProductoController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('productos.update');

// Ruta para eliminar un producto
Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('productos.destroy');

Route::middleware('auth')->group(function () {

    // ... (rutas de perfil) ...
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
   Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';