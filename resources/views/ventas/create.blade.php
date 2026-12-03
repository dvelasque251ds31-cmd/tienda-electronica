@extends('layouts.app')

@section('titulo', 'Nueva venta')

@section('contenido')
    <hgroup>
        <h1>Registrar nueva venta</h1>
        <p>Selecciona los productos y cantidades. El stock se descontará automáticamente.</p>
    </hgroup>

    @if ($productos->isEmpty())
        <div class="alerta-error">
            No hay productos activos con stock disponible para vender.
        </div>
        <a href="{{ route('ventas.index') }}">Volver al listado</a>
    @else
        <form method="POST" action="{{ route('ventas.store') }}" novalidate>
            @csrf

            <div class="grid">
                <label>Cliente *
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                           placeholder="Nombre completo o razón social"
                           @error('customer_name') aria-invalid="true" @enderror>
                    @error('customer_name') <small class="error-campo">{{ $message }}</small> @enderror
                </label>

                <label>DNI / RUC (opcional)
                    <input type="text" name="customer_document" value="{{ old('customer_document') }}"
                           placeholder="Ej. 71234567 o 20123456789"
                           @error('customer_document') aria-invalid="true" @enderror>
                    @error('customer_document') <small class="error-campo">{{ $message }}</small> @enderror
                </label>

                <label>Método de pago *
                    <select name="payment_method" @error('payment_method') aria-invalid="true" @enderror>
                        <option value="efectivo" @selected(old('payment_method', 'efectivo') === 'efectivo')>Efectivo</option>
                        <option value="tarjeta" @selected(old('payment_method') === 'tarjeta')>Tarjeta</option>
                        <option value="transferencia" @selected(old('payment_method') === 'transferencia')>Transferencia</option>
                        <option value="yape_plin" @selected(old('payment_method') === 'yape_plin')>Yape / Plin</option>
                    </select>
                    @error('payment_method') <small class="error-campo">{{ $message }}</small> @enderror
                </label>
            </div>

            <h3>Detalle de productos</h3>

            @if ($errors->has('items') || $errors->has('items.*'))
                <div class="alerta-error">
                    {{ $errors->first('items') ?: $errors->first('items.*') }}
                </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th style="width: 48%">Producto (Stock disponible)</th>
                        <th style="width: 16%">Precio unit.</th>
                        <th style="width: 14%">Cantidad</th>
                        <th style="width: 16%">Subtotal</th>
                        <th style="width: 6%"></th>
                    </tr>
                </thead>
                <tbody id="tabla-items">
                    @php
                        $itemsPrevios = old('items', [['product_id' => '', 'quantity' => 1]]);
                    @endphp
                    @foreach ($itemsPrevios as $idx => $itemPrevio)
                        <tr class="fila-item">
                            <td>
                                <select name="items[{{ $idx }}][product_id]" class="select-producto" required>
                                    <option value="" data-precio="0" data-stock="0">-- Selecciona un producto --</option>
                                    @foreach ($productos as $prod)
                                        <option value="{{ $prod->id }}"
                                                data-precio="{{ $prod->sale_price }}"
                                                data-stock="{{ $prod->stock }}"
                                                @selected(($itemPrevio['product_id'] ?? '') == $prod->id)>
                                            {{ $prod->sku }} · {{ $prod->name }} ({{ $prod->brand?->name }}) — Stock: {{ $prod->stock }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="celda-precio">S/ 0.00</td>
                            <td>
                                <input type="number" name="items[{{ $idx }}][quantity]"
                                       class="input-cantidad" min="1"
                                       value="{{ $itemPrevio['quantity'] ?? 1 }}" required>
                            </td>
                            <td class="celda-subtotal"><strong>S/ 0.00</strong></td>
                            <td>
                                <button type="button" class="secondary outline btn-quitar" title="Quitar fila">✕</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p>
                <button type="button" id="btn-agregar-item" class="secondary outline">+ Agregar otro producto</button>
            </p>

            <div class="grid">
                <label>Observaciones (opcional)
                    <textarea name="notes" rows="3" placeholder="Notas adicionales de la venta">{{ old('notes') }}</textarea>
                </label>

                <article>
                    <p style="margin-bottom: 0.4rem;">Subtotal: <strong id="resumen-subtotal">S/ 0.00</strong></p>
                    <p style="margin-bottom: 0.4rem;">IGV (18%): <strong id="resumen-igv">S/ 0.00</strong></p>
                    <hr style="margin: 0.5rem 0;">
                    <p style="margin-bottom: 0; font-size: 1.2rem;">Total a cobrar: <strong id="resumen-total">S/ 0.00</strong></p>
                </article>
            </div>

            <div class="acciones">
                <button type="submit">Registrar venta</button>
                <a href="{{ route('ventas.index') }}">Cancelar</a>
            </div>
        </form>

        <template id="plantilla-fila">
            <tr class="fila-item">
                <td>
                    <select name="items[__INDEX__][product_id]" class="select-producto" required>
                        <option value="" data-precio="0" data-stock="0">-- Selecciona un producto --</option>
                        @foreach ($productos as $prod)
                            <option value="{{ $prod->id }}"
                                    data-precio="{{ $prod->sale_price }}"
                                    data-stock="{{ $prod->stock }}">
                                {{ $prod->sku }} · {{ $prod->name }} ({{ $prod->brand?->name }}) — Stock: {{ $prod->stock }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="celda-precio">S/ 0.00</td>
                <td>
                    <input type="number" name="items[__INDEX__][quantity]"
                           class="input-cantidad" min="1" value="1" required>
                </td>
                <td class="celda-subtotal"><strong>S/ 0.00</strong></td>
                <td>
                    <button type="button" class="secondary outline btn-quitar" title="Quitar fila">✕</button>
                </td>
            </tr>
        </template>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const tabla = document.getElementById('tabla-items');
                const plantilla = document.getElementById('plantilla-fila').innerHTML;
                const btnAgregar = document.getElementById('btn-agregar-item');
                let contador = tabla.querySelectorAll('.fila-item').length;

                function recalcular() {
                    let subtotalGeneral = 0;

                    tabla.querySelectorAll('.fila-item').forEach(fila => {
                        const select = fila.querySelector('.select-producto');
                        const inputCant = fila.querySelector('.input-cantidad');
                        const opcion = select.options[select.selectedIndex];

                        const precio = parseFloat(opcion?.dataset.precio || 0);
                        const stock = parseInt(opcion?.dataset.stock || 0, 10);

                        if (stock > 0) {
                            inputCant.max = stock;
                        } else {
                            inputCant.removeAttribute('max');
                        }

                        const cantidad = Math.max(0, parseInt(inputCant.value || 0, 10));
                        const subtotalLinea = precio * cantidad;
                        subtotalGeneral += subtotalLinea;

                        fila.querySelector('.celda-precio').textContent = 'S/ ' + precio.toFixed(2);
                        fila.querySelector('.celda-subtotal').innerHTML = '<strong>S/ ' + subtotalLinea.toFixed(2) + '</strong>';
                    });

                    const igv = subtotalGeneral * 0.18;
                    const total = subtotalGeneral + igv;

                    document.getElementById('resumen-subtotal').textContent = 'S/ ' + subtotalGeneral.toFixed(2);
                    document.getElementById('resumen-igv').textContent = 'S/ ' + igv.toFixed(2);
                    document.getElementById('resumen-total').textContent = 'S/ ' + total.toFixed(2);
                }

                btnAgregar.addEventListener('click', () => {
                    const html = plantilla.replaceAll('__INDEX__', contador++);
                    tabla.insertAdjacentHTML('beforeend', html);
                    recalcular();
                });

                tabla.addEventListener('change', e => {
                    if (e.target.classList.contains('select-producto') || e.target.classList.contains('input-cantidad')) {
                        recalcular();
                    }
                });

                tabla.addEventListener('input', e => {
                    if (e.target.classList.contains('input-cantidad')) {
                        recalcular();
                    }
                });

                tabla.addEventListener('click', e => {
                    if (e.target.classList.contains('btn-quitar')) {
                        const filas = tabla.querySelectorAll('.fila-item');
                        if (filas.length > 1) {
                            e.target.closest('.fila-item').remove();
                            recalcular();
                        }
                    }
                });

                recalcular();
            });
        </script>
    @endif
@endsection