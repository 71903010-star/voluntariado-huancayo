<?php

namespace App\Http\Controllers\Ong;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizacionRequest;
use App\Models\Organizacion;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panel principal de la ONG y edición del perfil de la organización.
 */
class PanelOngController extends Controller
{
    public function dashboard(Request $request): View|RedirectResponse
    {
        $organizacion = $request->user()->organizacion;

        if (! $organizacion) {
            return redirect()->route('ong.organizacion.edit')
                ->with('ok', 'Primero registra los datos de tu organización.');
        }

        $actividadIds = $organizacion->actividades()->pluck('id');

        $resumen = [
            'actividades' => $actividadIds->count(),
            'pendientes' => Postulacion::whereIn('actividad_id', $actividadIds)->where('estado', 'pendiente')->count(),
            'voluntarios' => Postulacion::whereIn('actividad_id', $actividadIds)->where('estado', 'asistio')->distinct('user_id')->count('user_id'),
            'horas' => (float) Postulacion::whereIn('actividad_id', $actividadIds)->where('estado', 'asistio')->sum('horas'),
        ];

        $actividades = $organizacion->actividades()
            ->with('categoria')
            ->withCount(['postulaciones as pendientes_count' => fn ($q) => $q->where('estado', 'pendiente')])
            ->orderByDesc('fecha')
            ->get();

        return view('ong.dashboard', compact('organizacion', 'resumen', 'actividades'));
    }

    public function editarOrganizacion(Request $request): View
    {
        return view('ong.organizacion', [
            'organizacion' => $request->user()->organizacion ?? new Organizacion,
            'distritos' => config('huancayo.distritos'),
        ]);
    }

    public function guardarOrganizacion(OrganizacionRequest $request): RedirectResponse
    {
        $usuario = $request->user();
        $organizacion = $usuario->organizacion ?? new Organizacion;

        $organizacion->fill($request->validated());
        $organizacion->user_id = $usuario->id;

        // Si cambian datos clave (nombre o RUC) se vuelve a pedir verificación.
        if ($organizacion->exists && $organizacion->isDirty(['nombre', 'ruc'])) {
            $organizacion->verificada = false;
        }

        $organizacion->save();

        return redirect()->route('ong.dashboard')->with('ok', 'Datos de la organización guardados.');
    }
}
