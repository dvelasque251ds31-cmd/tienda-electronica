<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $estado = $request->input('estado', '');

        $ventas = Sale::query()
            ->with('user')
            ->withCount('details')
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('invoice_number', 'ilike', "%$buscar%")
                      ->orWhere('customer_name', 'ilike', "%$buscar%")
                      ->orWhere('customer_document', 'ilike', "%$buscar%");
                });
            })
            ->when($estado, fn ($q, $estado) => $q->where('status', $estado))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('ventas.index', compact('ventas', 'buscar', 'estado'));
    }

    public function create()
    {
        $productos = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('ventas.create', compact('productos'));
    }

    public function store(StoreSaleRequest $request)
    {
        $datos = $request->validated();

        $venta = DB::transaction(function () use ($datos) {
            $subtotalGeneral = 0;
            $lineas = [];

            foreach ($datos['items'] as $item) {
                $producto = Product::lockForUpdate()->findOrFail($item['product_id']);
                $cantidad = (int) $item['quantity'];

                if (! $producto->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "El producto «{$producto->name}» está inactivo.",
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para «{$producto->name}» (disponible: {$producto->stock}).",
                    ]);
                }

                $precioUnitario = (float) $producto->sale_price;
                $subtotalLinea  = round($precioUnitario * $cantidad, 2);
                $subtotalGeneral += $subtotalLinea;

                $lineas[] = [
                    'product_id' => $producto->id,
                    'quantity'   => $cantidad,
                    'unit_price' => $precioUnitario,
                    'subtotal'   => $subtotalLinea,
                ];

                $producto->decrement('stock', $cantidad);
            }

            $siguienteId = (Sale::max('id') ?? 0) + 1;
            $comprobante = 'BOL-' . str_pad((string) $siguienteId, 6, '0', STR_PAD_LEFT);

            $impuesto = round($subtotalGeneral * 0.18, 2);
            $total    = round($subtotalGeneral + $impuesto, 2);

            $venta = Sale::create([
                'user_id'           => Auth::id(),
                'invoice_number'    => $comprobante,
                'customer_name'     => $datos['customer_name'],
                'customer_document' => $datos['customer_document'] ?? null,
                'subtotal'          => $subtotalGeneral,
                'tax'               => $impuesto,
                'total'             => $total,
                'payment_method'    => $datos['payment_method'],
                'status'            => 'completada',
                'notes'             => $datos['notes'] ?? null,
            ]);

            $venta->details()->createMany($lineas);

            return $venta;
        });

        return redirect()->route('ventas.show', $venta)
            ->with('ok', "Venta {$venta->invoice_number} registrada correctamente.");
    }

    public function show(Sale $sale)
    {
        $sale->load(['user', 'details.product.brand']);

        return view('ventas.show', compact('sale'));
    }

    public function anular(Sale $sale)
    {
        if ($sale->status === 'anulada') {
            return back()->with('error', 'Esta venta ya se encuentra anulada.');
        }

        DB::transaction(function () use ($sale) {
            $sale->load('details');

            foreach ($sale->details as $detalle) {
                Product::where('id', $detalle->product_id)
                    ->increment('stock', $detalle->quantity);
            }

            $sale->update(['status' => 'anulada']);
        });

        return redirect()->route('ventas.show', $sale)
            ->with('ok', "Venta {$sale->invoice_number} anulada y stock repuesto.");
    }
}