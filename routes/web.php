<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::resource('categorias', CategoryController::class)
        ->parameters(['categorias' => 'category']);

    Route::resource('productos', ProductController::class)
        ->parameters(['productos' => 'product'])
        ->except(['destroy']);

    Route::patch('productos/{product}/estado', [ProductController::class, 'cambiarEstado'])
        ->name('productos.estado');
});