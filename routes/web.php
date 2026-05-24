<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ImagenController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rutas 100% PÚBLICAS para todos los controladores (incluye index, create, store, edit, update y destroy)
Route::resource('alumnos', AlumnoController::class);
Route::resource('autores', AutorController::class);
Route::resource('carreras', CarreraController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('imagenes', ImagenController::class);
Route::resource('libros', LibroController::class);
Route::resource('pedidos', PedidoController::class);

// --- De aquí para abajo son cosas internas de Laravel Breeze, las dejamos por si acaso pero no te van a molestar ---

Route::get('/dashboard', function () {
    return view('welcome');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';