<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Escribe tu nombre, usuario o correo electrónico.',
            'password.required' => 'Escribe tu contraseña.',
        ]);

        $identificador = trim($datos['email']);
        $recordar      = $request->boolean('recordar');

        // Busca al usuario por email exacto o por nombre (sin importar mayúsculas/minúsculas)
        $usuario = User::where('email', $identificador)
            ->orWhere('name', 'ilike', $identificador)
            ->first();

        if (! $usuario || ! Auth::attempt(['email' => $usuario->email, 'password' => $datos['password']], $recordar)) {
            return back()
                ->withErrors(['email' => 'Nombre/correo o contraseña incorrectos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('inicio'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}