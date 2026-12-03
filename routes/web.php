<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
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

    // Solo administrador: gestión de catálogo, usuarios y anulación de ventas
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('categorias', CategoryController::class)
            ->parameters(['categorias' => 'category'])
            ->except(['index', 'show']);

        Route::resource('marcas', BrandController::class)
            ->parameters(['marcas' => 'brand'])
            ->except(['index', 'show']);

        Route::resource('productos', ProductController::class)
            ->parameters(['productos' => 'product'])
            ->only(['create', 'store', 'edit', 'update']);

        Route::patch('productos/{product}/estado', [ProductController::class, 'cambiarEstado'])
            ->name('productos.estado');

        Route::patch('ventas/{sale}/anular', [SaleController::class, 'anular'])
            ->name('ventas.anular');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Administrador y vendedor: consulta y registro de ventas
    Route::resource('ventas', SaleController::class)
        ->parameters(['ventas' => 'sale'])
        ->only(['index', 'create', 'store', 'show']);

    Route::resource('categorias', CategoryController::class)
        ->parameters(['categorias' => 'category'])
        ->only(['index', 'show']);

    Route::resource('marcas', BrandController::class)
        ->parameters(['marcas' => 'brand'])
        ->only(['index', 'show']);

    Route::resource('productos', ProductController::class)
        ->parameters(['productos' => 'product'])
        ->only(['index', 'show']);
});