@extends('layouts.app')

@section('titulo', 'Detalle de marca')

@section('contenido')
    <hgroup>
        <h1>{{ $brand->name }}</h1>
        <p>Slug: <code>{{ $brand->slug }}</code> ·
           País: <strong>{{ $brand->country ?: 'No especificado' }}</strong> ·
           <x-estado :activo="$brand->is_active" /></p>
    </hgroup>

    <article>
        <p><strong>Total de productos asociados:</strong> {{ $brand->products_count }}</p>
    </article>

    <h2>Productos de esta marca</h2>
    @if ($productos->isEmpty())
        <p>Aún no hay productos registrados bajo esta marca.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio venta</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td><code>{{ $producto->sku }}</code></td>
                        <td>{{ $producto->name }}</td>
                        <td>{{ $producto->category?->name ?? '—' }}</td>
                        <td>S/ {{ number_format($producto->sale_price, 2) }}</td>
                        <td>{{ $producto->stock }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('marcas.edit', $brand) }}" role="button">Editar</a>

            @if ($brand->products_count === 0)
                <form method="POST" action="{{ route('marcas.destroy', $brand) }}"
                      onsubmit="return confirm('¿Eliminar esta marca sin productos?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="secondary">Eliminar</button>
                </form>
            @endif
        @endif

        <a href="{{ route('marcas.index') }}">Volver al listado</a>
    </div>
@endsection