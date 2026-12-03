@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <h1>Usuarios del sistema</h1>
    <p><a href="{{ route('usuarios.create') }}" role="button">+ Nuevo usuario</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Usuario / Correo</th>
                <th>Rol</th>
                <th>Ventas</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach ($usuarios as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td><code>{{ $u->email }}</code></td>
                <td>{{ $u->nombreRol() }}</td>
                <td>{{ $u->sales_count }}</td>
                <td class="acciones">
                    <a href="{{ route('usuarios.edit', $u) }}">Editar</a>
                    @unless ($u->is(auth()->user()))
                        <form method="POST"
                              action="{{ route('usuarios.destroy', $u) }}"
                              onsubmit="return confirm('¿Eliminar a este usuario?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Eliminar</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $usuarios->links() }}
@endsection