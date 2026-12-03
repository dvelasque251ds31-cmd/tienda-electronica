@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <article>
        <h1>Iniciar sesión</h1>
        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <label>Usuario o correo electrónico
                <input type="text" name="email" value="{{ old('email') }}"
                       autocomplete="username" autofocus
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <small>{{ $message }}</small> @enderror
            </label>

            <label>Contraseña
                <input type="password" name="password"
                       autocomplete="current-password"
                       @error('password') aria-invalid="true" @enderror>
                @error('password') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                <input type="checkbox" name="recordar" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit">Ingresar</button>
        </form>
    </article>
@endsection