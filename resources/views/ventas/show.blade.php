@extends('layouts.app')

@section('titulo', 'Comprobante ' . $sale->invoice_number)

@section('contenido')
    <hgroup>
        <h1>Comprobante <code>{{ $sale->invoice_number }}</code></h1>
        <p>
            Emitido el {{ $sale->created_at?->format('d/m/Y H:i') }} ·
            Atendido por: <strong>{{ $sale->user?->name ?? '—' }}</strong> ·
            @if ($sale->status === 'completada')
                <span class="badge-estado badge-activo">Completada</span>
            @else
                <span class="badge-estado badge-inactivo">Anulada</span>
            @endif
        </p>
    </hgroup>

    <article>
        <div class="grid">
            <div>
                <p><strong>Cliente:</strong> {{ $sale->customer_name }}</p>
                <p><strong>Documento (DNI/RUC):</strong> {{ $sale->customer_document ?: 'No registrado' }}</p>
            </div>
            <div>
                <p><strong>Método de pago:</strong> {{ ucfirst(str_replace('_', '/', $sale->payment_method)) }}</p>
                <p><strong>Observaciones:</strong> {{ $sale->notes ?: 'Ninguna' }}</p>
            </div>
        </div>
    </article>

    <h2>Productos vendidos</h2>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Marca</th>
                <th>Precio unit.</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->details as $detalle)
                <tr>
                    <td><code>{{ $detalle->product?->sku ?? '—' }}</code></td>
                    <td>{{ $detalle->product?->name ?? 'Producto eliminado' }}</td>
                    <td>{{ $detalle->product?->brand?->name ?? '—' }}</td>
                    <td>S/ {{ number_format($detalle->unit_price, 2) }}</td>
                    <td>{{ $detalle->quantity }}</td>
                    <td><strong>S/ {{ number_format($detalle->subtotal, 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" style="text-align: right;">Subtotal:</th>
                <td>S/ {{ number_format($sale->subtotal, 2) }}</td>
            </tr>
            <tr>
                <th colspan="5" style="text-align: right;">IGV (18%):</th>
                <td>S/ {{ number_format($sale->tax, 2) }}</td>
            </tr>
            <tr>
                <th colspan="5" style="text-align: right;">Total:</th>
                <td><strong>S/ {{ number_format($sale->total, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador') && $sale->status === 'completada')
            <form method="POST" action="{{ route('ventas.anular', $sale) }}"
                  onsubmit="return confirm('¿Anular esta venta? El stock de los productos será repuesto automáticamente.')">
                @csrf
                @method('PATCH')
                <button type="submit" class="secondary">Anular venta y reponer stock</button>
            </form>
        @endif

        <a href="{{ route('ventas.index') }}">Volver al listado</a>
    </div>
@endsection