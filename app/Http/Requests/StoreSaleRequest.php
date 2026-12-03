<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $items = collect($this->input('items', []))
            ->filter(fn ($item) => ! empty($item['product_id']) && (int) ($item['quantity'] ?? 0) > 0)
            ->values()
            ->all();

        $this->merge([
            'items' => $items,
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name'       => ['required', 'string', 'max:150'],
            'customer_document'   => ['nullable', 'string', 'max:20'],
            'payment_method'      => ['required', Rule::in(['efectivo', 'tarjeta', 'transferencia', 'yape_plin'])],
            'notes'               => ['nullable', 'string', 'max:500'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.product_id'  => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity'    => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'      => 'El nombre del cliente es obligatorio.',
            'payment_method.required'     => 'Selecciona un método de pago.',
            'payment_method.in'           => 'Método de pago no válido.',
            'items.required'              => 'Agrega al menos un producto a la venta.',
            'items.min'                   => 'Agrega al menos un producto a la venta.',
            'items.*.product_id.distinct' => 'No repitas el mismo producto en dos líneas.',
            'items.*.product_id.exists'   => 'Uno de los productos seleccionados no existe.',
            'items.*.quantity.min'        => 'La cantidad mínima por producto es 1.',
        ];
    }
}