<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Tienda Electrónica') — Inventario y Ventas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        nav form {
            margin: 0;
        }
        nav button {
            margin: 0;
            padding: 0.35rem 0.9rem;
        }
        .acciones {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }
        .acciones form {
            margin: 0;
        }
        .alerta-ok {
            padding: 0.85rem 1rem;
            border-radius: 0.5rem;
            background-color: #166534;
            color: #dcfce7;
            margin-bottom: 1.25rem;
        }
        .alerta-error {
            padding: 0.85rem 1rem;
            border-radius: 0.5rem;
            background-color: #7f1d1d;
            color: #fee2e2;
            margin-bottom: 1.25rem;
        }
        .error-campo {
            color: #f87171;
            font-size: 0.875rem;
            display: block;
            margin-top: -0.75rem;
            margin-bottom: 0.75rem;
        }
        .badge-estado {
            display: inline-block;
            padding: 0.15rem 0.55rem;
            border-radius: 0.35rem;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-activo {
            background-color: #166534;
            color: #dcfce7;
        }
        .badge-inactivo {
            background-color: #991b1b;
            color: #fee2e2;
        }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>Tienda Electrónica</strong></li>
            </ul>

            @auth
                <ul>
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                    <li><a href="{{ route('marcas.index') }}">Marcas</a></li>
                    <li><a href="{{ route('productos.index') }}">Productos</a></li>
                    <li><a href="{{ route('ventas.index') }}">Ventas</a></li>
                    @if (auth()->user()->tieneRol('administrador'))
                        <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                    @endif
                </ul>
                <ul>
                    <li>
                        <small>{{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}</small>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <div class="alerta-ok" role="status">{{ session('ok') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta-error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('contenido')
    </main>

    <footer class="container">
        <hr>
        <small>DSI406 · Tecnología Backend · Tienda Electrónica</small>
    </footer>
</body>
</html>