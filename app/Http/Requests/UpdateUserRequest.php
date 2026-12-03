<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'max:150', Rule::unique('users', 'email')->ignore($usuario)],
            'rol'      => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'confirmed', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Escribe el nombre del usuario.',
            'email.required'     => 'Escribe el usuario o correo electrónico.',
            'email.unique'       => 'Ya existe un usuario con ese identificador o correo.',
            'rol.required'       => 'Selecciona un rol.',
            'rol.in'             => 'Selecciona un rol de la lista.',
            'password.min'       => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}