<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EjemplarController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\UsuarioController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



// ejemplar
Route::get('ejemplar/index', [EjemplarController::class, 'index'])->name('api.v1.ejemplar.index');
Route::post('ejemplar', [EjemplarController::class, 'store'])->name('api.v1.ejemplar.store');
Route::get('ejemplar/{ejemplar}', [EjemplarController::class, 'show'])->name('api.v1.ejemplar.show');
Route::put('ejemplar/{ejemplar}', [EjemplarController::class, 'update'])->name('api.v1.ejemplar.update');
Route::delete('ejemplar/{ejemplar}', [EjemplarController::class, 'destroy'])->name('api.v1.ejemplar.destroy');

// libro
Route::get('libro/index', [LibroController::class, 'index'])->name('api.v1.libro.index');
Route::post('libro', [LibroController::class, 'store'])->name('api.v1.libro.store');
Route::get('libro/{libro}', [LibroController::class, 'show'])->name('api.v1.libro.show');
Route::put('libro/{libro}', [LibroController::class, 'update'])->name('api.v1.libro.update');
Route::delete('libro/{libro}', [LibroController::class, 'destroy'])->name('api.v1.libro.destroy');

// usuario
Route::get('usuario/index', [UsuarioController::class, 'index'])->name('api.v1.usuario.index');
Route::post('usuario', [UsuarioController::class, 'store'])->name('api.v1.usuario.store');
Route::get('usuario/{usuario}', [UsuarioController::class, 'show'])->name('api.v1.usuario.show');
Route::put('usuario/{usuario}', [UsuarioController::class, 'update'])->name('api.v1.usuario.update');
Route::delete('usuario/{usuario}', [UsuarioController::class, 'destroy'])->name('api.v1.usuario.destroy');


