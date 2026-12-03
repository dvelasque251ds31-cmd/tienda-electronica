@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <h1>Editar producto</h1>

    <form method="POST" novalidate action="{{ route('productos.update', $product) }}">
        @csrf
        @method('PUT')
        @include('productos._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('productos.show', $product) }}">Cancelar</a>
        </div>
    </form>
@endsection