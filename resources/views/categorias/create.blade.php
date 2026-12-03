@extends('layouts.app')

@section('titulo', 'Nueva categoría')

@section('contenido')
    <h1>Registrar categoría</h1>

    <form method="POST" novalidate action="{{ route('categorias.store') }}">
        @csrf
        @include('categorias._form')

        <div class="acciones">
            <button type="submit">Guardar categoría</button>
            <a href="{{ route('categorias.index') }}">Cancelar</a>
        </div>
    </form>
@endsection