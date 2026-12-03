@extends('layouts.app')

@section('titulo', 'Ventas')

@section('contenido')
    <hgroup>
        <h1>Registro de ventas</h1>
        <p>{{ $ventas->total() }} {{ $ventas->total() === 1 ? 'venta registrada' : 'ventas registradas' }}</p>
    </hgroup>

    <form method="GET" action="{{ route('ventas.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Buscar por N° comprobante, cliente o DNI/RUC">
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="completada" @selected($estado === 'completada')>Completadas</option>
                <option value="anulada" @selected($estado === 'anulada')>Anuladas</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>

    <p>
        <a href="{{ route('ventas.create') }}" role="button">+ Nueva venta</a>
    </p>

    @if ($ventas->isEmpty())
        <p>No se encontraron ventas con ese criterio.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Comprobante</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Vendedor</th>
                    <th>Pago</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ventas as $venta)
                    <tr>
                        <td><code>{{ $venta->invoice_number }}</code></td>
                        <td>{{ $venta->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            {{ $venta->customer_name }}
                            @if ($venta->customer_document)
                                <br><small>{{ $venta->customer_document }}</small>
                            @endif
                        </td>
                        <td>{{ $venta->user?->name ?? '—' }}</td>
                        <td>{{ ucfirst(str_replace('_', '/', $venta->payment_method)) }}</td>
                        <td><strong>S/ {{ number_format($venta->total, 2) }}</strong></td>
                        <td>
                            @if ($venta->status === 'completada')
                                <span class="badge-estado badge-activo">Completada</span>
                            @else
                                <span class="badge-estado badge-inactivo">Anulada</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('ventas.show', $venta) }}">Ver</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $ventas->links() }}
    @endif
@endsection