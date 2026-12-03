@extends('layouts.app')

@section('titulo', 'Ficha de producto')

@section('contenido')
    <hgroup>
        <h1>{{ $product->name }}</h1>
        <p>SKU: <code>{{ $product->sku }}</code> ·
           {{ $product->category->name }} · {{ $product->brand->name }} ·
           <x-estado :activo="$product->is_active" /></p>
    </hgroup>

    <article>
        <div class="grid">
            <div>
                <p><strong>Modelo:</strong> {{ $product->model ?: 'No especificado' }}</p>
                <p><strong>Precio de compra:</strong> S/ {{ number_format($product->purchase_price, 2) }}</p>
                <p><strong>Precio de venta:</strong> S/ {{ number_format($product->sale_price, 2) }}</p>
            </div>
            <div>
                <p><strong>Stock actual:</strong> {{ $product->stock }} unidades
                   @if ($product->stock <= $product->min_stock)
                       <small style="color: #f87171;">(Alerta: stock mínimo {{ $product->min_stock }})</small>
                   @endif
                </p>
                <p><strong>Stock mínimo:</strong> {{ $product->min_stock }} unidades</p>
                <p><strong>Garantía:</strong> {{ \App\Models\Product::GARANTIAS[$product->warranty_months] ?? ($product->warranty_months . ' meses') }}</p>
            </div>
        </div>
        @if ($product->description)
            <p><strong>Descripción:</strong> {{ $product->description }}</p>
        @endif
    </article>

    <h2>Últimas ventas registradas</h2>
    @if ($ultimasVentas->isEmpty())
        <p>Este producto aún no tiene movimientos de venta registrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Comprobante</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ultimasVentas as $detalle)
                    <tr>
                        <td><code>{{ $detalle->sale->invoice_number }}</code></td>
                        <td>{{ $detalle->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $detalle->sale->customer_name }}</td>
                        <td>{{ $detalle->quantity }}</td>
                        <td>S/ {{ number_format($detalle->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="acciones">
        <a href="{{ route('productos.edit', $product) }}" role="button">Editar</a>

        <form method="POST" action="{{ route('productos.estado', $product) }}"
              onsubmit="return confirm('¿Cambiar el estado de disponibilidad de este producto?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $product->is_active ? 'Desactivar' : 'Activar' }}
            </button>
        </form>

        <a href="{{ route('productos.index') }}">Volver al catálogo</a>
    </div>
@endsection