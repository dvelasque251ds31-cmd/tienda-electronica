@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <hgroup>
        <h1>Categorías de productos</h1>
        <p>{{ $categorias->total() }} {{ $categorias->total() === 1 ? 'categoría encontrada' : 'categorías encontradas' }}</p>
    </hgroup>

    <form method="GET" action="{{ route('categorias.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Buscar por nombre, slug o descripción">
            <button type="submit">Buscar</button>
        </div>
    </form>

    @if (auth()->user()->tieneRol('administrador'))
        <p>
            <a href="{{ route('categorias.create') }}" role="button">+ Nueva categoría</a>
        </p>
    @endif

    @if ($categorias->isEmpty())
        <p>No se encontraron categorías con ese criterio.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Productos</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->name }}</td>
                        <td><code>{{ $categoria->slug }}</code></td>
                        <td>{{ $categoria->products_count }}</td>
                        <td>{{ $categoria->is_active ? 'Activa' : 'Inactiva' }}</td>
                        <td>
                            <a href="{{ route('categorias.show', $categoria) }}">Ver</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $categorias->links() }}
    @endif
@endsection