<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug'      => Str::slug($this->input('name', '')),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $brandId = $this->route('brand')->id;

        return [
            'name'      => ['required', 'string', 'max:100', Rule::unique('brands', 'name')->ignore($brandId)],
            'slug'      => ['required', 'string', 'max:120', Rule::unique('brands', 'slug')->ignore($brandId)],
            'country'   => ['nullable', 'string', 'max:80'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la marca es obligatorio.',
            'name.unique'   => 'Ya existe otra marca registrada con ese nombre.',
            'slug.unique'   => 'Ya existe otra marca con un identificador similar.',
            'country.max'   => 'El país de origen no debe superar los 80 caracteres.',
        ];
    }
}