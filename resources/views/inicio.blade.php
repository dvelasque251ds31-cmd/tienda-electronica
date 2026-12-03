@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <hgroup>
        <h1>Panel de Gestión · Tienda Electrónica</h1>
        <p>Control de inventario, categorías, marcas y punto de venta.</p>
    </hgroup>

    <div class="grid">
        <article>
            <header><strong>Categorías</strong></header>
            <p>Administra las líneas y familias de productos electrónicos.</p>
            <footer><a href="{{ route('categorias.index') }}" role="button">Ir a categorías</a></footer>
        </article>
        <article>
            <header><strong>Productos</strong></header>
            <p>Consulta el catálogo, precios de venta y niveles de stock.</p>
            <footer><a href="{{ route('productos.index') }}" role="button">Ir a productos</a>
        </article>
    </div>
@endsection