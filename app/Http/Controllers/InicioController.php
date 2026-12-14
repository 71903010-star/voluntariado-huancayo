<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Organizacion;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Página de inicio pública y redirección al panel según el rol.
 */
class InicioController extends Controller
{
    public function inicio(): View
    {
        // Indicadores de impacto social que se muestran en la portada.
        $indicadores = [
            'actividades' => Actividad::visibles()->count(),
            'organizaciones' => Organizacion::where('verificada', true)->count(),
            'voluntarios' => Postulacion::where('estado', 'asistio')->distinct('user_id')->count('user_id'),
            'horas' => (float) Postulacion::where('estado', 'asistio')->sum('horas'),
        ];

        $proximas = Actividad::visibles()
            ->with(['organizacion', 'categoria'])
            ->orderBy('fecha')
            ->take(3)
            ->get();

        return view('inicio', compact('indicadores', 'proximas'));
    }

    /** Envía a cada usuario a su panel correspondiente. */
    public function panel(): RedirectResponse
    {
        $usuario = Auth::user();

        return match (true) {
            $usuario->esAdmin() => redirect()->route('admin.dashboard'),
            $usuario->esOng() => redirect()->route('ong.dashboard'),
            default => redirect()->route('voluntario.postulaciones'),
        };
    }
}
