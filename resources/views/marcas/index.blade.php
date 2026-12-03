@extends('layouts.app')

@section('titulo', 'Marcas')

@section('contenido')
    <hgroup>
        <h1>Marcas de productos</h1>
        <p>{{ $marcas->total() }} {{ $marcas->total() === 1 ? 'marca encontrada' : 'marcas encontradas' }}</p>
    </hgroup>

    <form method="GET" action="{{ route('marcas.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Buscar por nombre, slug o país">
            <button type="submit">Buscar</button>
        </div>
    </form>

    @if (auth()->user()->tieneRol('administrador'))
        <p>
            <a href="{{ route('marcas.create') }}" role="button">+ Nueva marca</a>
        </p>
    @endif

    @if ($marcas->isEmpty())
        <p>No se encontraron marcas con ese criterio.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>País</th>
                    <th>Productos</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($marcas as $marca)
                    <tr>
                        <td>{{ $marca->name }}</td>
                        <td><code>{{ $marca->slug }}</code></td>
                        <td>{{ $marca->country ?: '—' }}</td>
                        <td>{{ $marca->products_count }}</td>
                        <td><x-estado :activo="$marca->is_active" /></td>
                        <td>
                            <a href="{{ route('marcas.show', $marca) }}">Ver</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $marcas->links() }}
    @endif
@endsection