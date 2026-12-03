@extends('layouts.app')

@section('titulo', 'Detalle de categoría')

@section('contenido')
    <hgroup>
        <h1>{{ $category->name }}</h1>
        <p>Slug: <code>{{ $category->slug }}</code> ·
           Estado: <strong>{{ $category->is_active ? 'Activa' : 'Inactiva' }}</strong></p>
    </hgroup>

    <article>
        <p><strong>Descripción:</strong> {{ $category->description ?: 'Sin descripción registrada.' }}</p>
        <p><strong>Total de productos asociados:</strong> {{ $category->products_count }}</p>
    </article>

    <h2>Productos en esta categoría</h2>
    @if ($productos->isEmpty())
        <p>Aún no hay productos registrados en esta categoría.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Marca</th>
                    <th>Precio venta</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td><code>{{ $producto->sku }}</code></td>
                        <td>{{ $producto->name }}</td>
                        <td>{{ $producto->brand?->name ?? '—' }}</td>
                        <td>S/ {{ number_format($producto->sale_price, 2) }}</td>
                        <td>{{ $producto->stock }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('categorias.edit', $category) }}" role="button">Editar</a>

            @if ($category->products_count === 0)
                <form method="POST" action="{{ route('categorias.destroy', $category) }}"
                      onsubmit="return confirm('¿Eliminar esta categoría vacía?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="secondary">Eliminar</button>
                </form>
            @endif
        @endif

        <a href="{{ route('categorias.index') }}">Volver al listado</a>
    </div>
@endsection