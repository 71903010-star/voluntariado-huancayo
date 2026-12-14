<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Registro, inicio y cierre de sesión.
 *
 * Medidas de seguridad aplicadas:
 *  - Contraseñas cifradas con bcrypt (cast "hashed" en el modelo User).
 *  - Límite de 5 intentos de login por minuto (protección contra fuerza bruta).
 *  - Regeneración del ID de sesión al iniciar sesión (evita fijación de sesión).
 *  - Invalidación de la sesión y del token CSRF al cerrar sesión.
 */
class AutenticacionController extends Controller
{
    public function mostrarRegistro(): View
    {
        return view('auth.registro', ['distritos' => config('huancayo.distritos')]);
    }

    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $usuario = new User([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'telefono' => $datos['telefono'] ?? null,
            'distrito' => $datos['distrito'],
        ]);
        // El rol se asigna de forma explícita y solo con valores permitidos.
        $usuario->rol = $datos['rol'];
        $usuario->save();

        Auth::login($usuario);
        $request->session()->regenerate();

        // La ONG debe completar los datos de su organización antes de publicar.
        if ($usuario->esOng()) {
            return redirect()->route('ong.organizacion.edit')
                ->with('ok', '¡Cuenta creada! Completa los datos de tu organización para que el administrador la verifique.');
        }

        return redirect()->route('actividades.index')
            ->with('ok', '¡Bienvenido(a)! Ya puedes postular a actividades de voluntariado.');
    }

    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    public function iniciarSesion(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Clave de límite: correo + IP.
        $clave = Str::lower($request->input('email')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $segundos = RateLimiter::availableIn($clave);
            throw ValidationException::withMessages([
                'email' => "Demasiados intentos. Vuelve a intentarlo en {$segundos} segundos.",
            ]);
        }

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            RateLimiter::hit($clave, 60);
            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña no son correctos.',
            ]);
        }

        RateLimiter::clear($clave);
        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    public function cerrarSesion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}
