<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Tienda Electrónica') — Inventario y Ventas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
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
            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                <li><a href="#">Marcas</a></li>
                <li><a href="{{ route('productos.index') }}">Productos</a></li>
                <li><a href="#">Ventas</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <div class="alerta-ok">{{ session('ok') }}</div>
        @endif

        @yield('contenido')
    </main>

    <footer class="container">
        <small>DSI406 · Tecnología Backend · Tienda Electrónica</small>
    </footer>
</body>
</html>