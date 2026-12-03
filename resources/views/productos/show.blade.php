@extends('layouts.app')

@section('titulo', $product->name)

@section('contenido')
    <hgroup>
        <h1>{{ $product->name }}</h1>
        <p>
            SKU: <code>{{ $product->sku }}</code> ·
            Categoría: <strong>{{ $product->category?->name ?? '—' }}</strong> ·
            Marca: <strong>{{ $product->brand?->name ?? '—' }}</strong> ·
            <x-estado :activo="$product->is_active" />
        </p>
    </hgroup>

    <article>
        <div class="grid">
            <div>
                <p><strong>Precio de compra:</strong> S/ {{ number_format($product->purchase_price, 2) }}</p>
                <p><strong>Precio de venta:</strong> S/ {{ number_format($product->sale_price, 2) }}</p>
            </div>
            <div>
                <p><strong>Stock actual:</strong> {{ $product->stock }} unidades</p>
                <p><strong>Stock mínimo:</strong> {{ $product->min_stock ?? 5 }} unidades</p>
            </div>
        </div>

        @if ($product->description)
            <hr>
            <p><strong>Descripción:</strong> {{ $product->description }}</p>
        @endif
    </article>

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('productos.edit', $product) }}" role="button">Editar</a>

            <form method="POST" action="{{ route('productos.estado', $product) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="secondary">
                    {{ $product->is_active ? 'Desactivar producto' : 'Activar producto' }}
                </button>
            </form>
        @endif

        <a href="{{ route('productos.index') }}">Volver al catálogo</a>
    </div>
@endsection