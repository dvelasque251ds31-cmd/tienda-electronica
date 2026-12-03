<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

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