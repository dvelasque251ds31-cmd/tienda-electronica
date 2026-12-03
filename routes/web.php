<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('categorias', CategoryController::class)
    ->parameters(['categorias' => 'category']);

Route::resource('productos', ProductController::class)
    ->parameters(['productos' => 'product'])
    ->except(['destroy']);

Route::patch('productos/{product}/estado', [ProductController::class, 'cambiarEstado'])
    ->name('productos.estado');