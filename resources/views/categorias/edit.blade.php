@extends('layouts.app')

@section('titulo', 'Editar categoría')

@section('contenido')
    <h1>Editar categoría</h1>

    <form method="POST" novalidate action="{{ route('categorias.update', $category) }}">
        @csrf
        @method('PUT')
        @include('categorias._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('categorias.show', $category) }}">Cancelar</a>
        </div>
    </form>
@endsection