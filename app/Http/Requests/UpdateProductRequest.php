<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')->id;

        return [
            'category_id'     => ['required', 'exists:categories,id'],
            'brand_id'        => ['required', 'exists:brands,id'],
            'sku'             => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($productId)],
            'name'            => ['required', 'string', 'max:150'],
            'model'           => ['nullable', 'string', 'max:100'],
            'description'     => ['nullable', 'string', 'max:1000'],
            'purchase_price'  => ['required', 'numeric', 'min:0'],
            'sale_price'      => ['required', 'numeric', 'min:0', 'gte:purchase_price'],
            'stock'           => ['required', 'integer', 'min:0'],
            'min_stock'       => ['required', 'integer', 'min:0'],
            'warranty_months' => ['required', 'integer', Rule::in(array_keys(Product::GARANTIAS))],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'     => 'Selecciona una categoría.',
            'brand_id.required'        => 'Selecciona una marca.',
            'sku.required'             => 'El código SKU es obligatorio.',
            'sku.unique'               => 'Este código SKU ya pertenece a otro producto.',
            'name.required'            => 'El nombre del producto es obligatorio.',
            'purchase_price.required'  => 'Ingresa el precio de compra.',
            'sale_price.required'      => 'Ingresa el precio de venta.',
            'sale_price.gte'           => 'El precio de venta debe ser mayor o igual al precio de compra.',
            'stock.required'           => 'Ingresa el stock actual.',
            'min_stock.required'       => 'Ingresa el stock mínimo de alerta.',
            'warranty_months.in'       => 'Selecciona un plazo de garantía válido.',
        ];
    }
}