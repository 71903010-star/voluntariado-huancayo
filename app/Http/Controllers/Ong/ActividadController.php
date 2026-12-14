<?php

namespace App\Http\Controllers\Ong;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActividadRequest;
use App\Models\Actividad;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * CRUD de actividades de voluntariado (solo para usuarios con rol "ong").
 * Cada acción verifica con ActividadPolicy que la actividad sea de la ONG.
 */
class ActividadController extends Controller
{
    public function create(Request $request): View
    {
        Gate::authorize('create', Actividad::class);

        return view('ong.actividad-form', [
            'actividad' => new Actividad(['cupos' => 10, 'estado' => 'publicada']),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'distritos' => config('huancayo.distritos'),
        ]);
    }

    public function store(ActividadRequest $request): RedirectResponse
    {
        Gate::authorize('create', Actividad::class);

        $request->user()->organizacion->actividades()->create($request->validated());

        return redirect()->route('ong.dashboard')->with('ok', 'Actividad publicada correctamente.');
    }

    public function edit(Actividad $actividad): View
    {
        Gate::authorize('update', $actividad);

        return view('ong.actividad-form', [
            'actividad' => $actividad,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'distritos' => config('huancayo.distritos'),
        ]);
    }

    public function update(ActividadRequest $request, Actividad $actividad): RedirectResponse
    {
        Gate::authorize('update', $actividad);

        $datos = $request->validated();

        // No se puede reducir los cupos por debajo de los voluntarios ya aceptados.
        if ($datos['cupos'] < $actividad->cuposOcupados()) {
            return back()->withInput()->withErrors([
                'cupos' => 'Ya hay '.$actividad->cuposOcupados().' voluntarios aceptados; no puedes poner menos cupos.',
            ]);
        }

        $actividad->update($datos);

        return redirect()->route('ong.dashboard')->with('ok', 'Actividad actualizada.');
    }

    public function destroy(Actividad $actividad): RedirectResponse
    {
        Gate::authorize('delete', $actividad);

        // Si ya hay asistencia registrada no se borra (se conserva el historial
        // de horas de los voluntarios); solo se marca como cancelada.
        if ($actividad->postulaciones()->where('estado', 'asistio')->exists()) {
            $actividad->update(['estado' => 'cancelada']);

            return back()->with('ok', 'La actividad tiene historial de asistencia, por eso se marcó como cancelada en lugar de eliminarse.');
        }

        $actividad->delete();

        return back()->with('ok', 'Actividad eliminada.');
    }
}
