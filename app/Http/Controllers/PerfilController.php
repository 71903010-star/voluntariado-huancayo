<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Edición de datos personales y cambio de contraseña.
 */
class PerfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('perfil', [
            'usuario' => $request->user(),
            'distritos' => config('huancayo.distritos'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($usuario->id)],
            'telefono' => ['nullable', 'regex:/^9\d{8}$/'],
            'distrito' => ['required', Rule::in(config('huancayo.distritos'))],
        ]);

        $usuario->update($datos);

        return back()->with('ok', 'Perfil actualizado.');
    }

    public function cambiarPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password_actual' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('ok', 'Contraseña actualizada.');
    }
}
