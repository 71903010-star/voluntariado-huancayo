<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panel del administrador: indicadores de impacto, verificación de
 * organizaciones y activación/desactivación de usuarios.
 */
class AdminController extends Controller
{
    public function dashboard(): View
    {
        $indicadores = [
            'voluntarios' => User::where('rol', 'voluntario')->count(),
            'organizaciones' => Organizacion::count(),
            'por_verificar' => Organizacion::where('verificada', false)->count(),
            'actividades' => Actividad::count(),
            'horas' => (float) Postulacion::where('estado', 'asistio')->sum('horas'),
        ];

        // Horas de voluntariado por categoría: métrica de impacto social.
        $horasPorCategoria = Postulacion::query()
            ->join('actividades', 'actividades.id', '=', 'postulaciones.actividad_id')
            ->join('categorias', 'categorias.id', '=', 'actividades.categoria_id')
            ->where('postulaciones.estado', 'asistio')
            ->groupBy('categorias.nombre')
            ->selectRaw('categorias.nombre as categoria, SUM(postulaciones.horas) as horas')
            ->orderByDesc('horas')
            ->get();

        return view('admin.dashboard', compact('indicadores', 'horasPorCategoria'));
    }

    public function organizaciones(): View
    {
        $organizaciones = Organizacion::with('responsable')
            ->withCount('actividades')
            ->orderBy('verificada')
            ->latest()
            ->paginate(15);

        return view('admin.organizaciones', compact('organizaciones'));
    }

    public function verificar(Organizacion $organizacion): RedirectResponse
    {
        $organizacion->verificada = ! $organizacion->verificada;
        $organizacion->save();

        $mensaje = $organizacion->verificada ? 'Organización verificada.' : 'Se retiró la verificación.';

        return back()->with('ok', $mensaje);
    }

    public function usuarios(Request $request): View
    {
        $buscar = $request->validate(['buscar' => ['nullable', 'string', 'max:80']])['buscar'] ?? null;

        $usuarios = User::query()
            ->when($buscar, fn ($q) => $q->where(fn ($s) => $s->where('name', 'like', "%{$buscar}%")
                ->orWhere('email', 'like', "%{$buscar}%")))
            ->orderBy('rol')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.usuarios', compact('usuarios', 'buscar'));
    }

    public function cambiarEstadoUsuario(Request $request, User $usuario): RedirectResponse
    {
        // Un administrador no puede desactivarse a sí mismo.
        if ((int) $usuario->id === (int) $request->user()->id) {
            return back()->withErrors(['usuario' => 'No puedes desactivar tu propia cuenta.']);
        }

        $usuario->activo = ! $usuario->activo;
        $usuario->save();

        return back()->with('ok', 'Estado de '.$usuario->name.' actualizado.');
    }
}
