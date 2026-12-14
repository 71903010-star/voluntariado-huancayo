<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Catálogo público de actividades (no requiere iniciar sesión).
 */
class ActividadPublicaController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:80'],
            'categoria' => ['nullable', 'integer', 'exists:categorias,id'],
            'distrito' => ['nullable', 'string', 'max:60'],
        ]);

        $actividades = Actividad::visibles()
            ->with(['organizacion', 'categoria'])
            ->withCount(['postulaciones as ocupados' => fn ($q) => $q->whereIn('estado', ['aceptada', 'asistio'])])
            // Búsqueda por texto (Eloquent usa consultas preparadas: evita inyección SQL).
            ->when($filtros['buscar'] ?? null, function ($q, $texto) {
                $q->where(fn ($sub) => $sub->where('titulo', 'like', "%{$texto}%")
                    ->orWhere('descripcion', 'like', "%{$texto}%"));
            })
            ->when($filtros['categoria'] ?? null, fn ($q, $id) => $q->where('categoria_id', $id))
            ->when($filtros['distrito'] ?? null, fn ($q, $d) => $q->where('distrito', $d))
            ->orderBy('fecha')
            ->paginate(9)
            ->withQueryString();

        return view('actividades.index', [
            'actividades' => $actividades,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'distritos' => config('huancayo.distritos'),
            'filtros' => $filtros,
        ]);
    }

    public function show(Actividad $actividad): View
    {
        // Solo se muestran actividades de organizaciones verificadas.
        abort_unless($actividad->organizacion->verificada, 404);

        $actividad->load(['organizacion', 'categoria']);

        $postulacion = auth()->check()
            ? $actividad->postulaciones()->where('user_id', auth()->id())->first()
            : null;

        return view('actividades.show', compact('actividad', 'postulacion'));
    }
}
