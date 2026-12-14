<?php

namespace App\Http\Controllers\Ong;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestión de postulantes de una actividad: aceptar, rechazar y registrar asistencia.
 */
class PostulanteController extends Controller
{
    public function index(Actividad $actividad): View
    {
        Gate::authorize('gestionarPostulantes', $actividad);

        $postulaciones = $actividad->postulaciones()->with('voluntario')->oldest()->get();

        return view('ong.postulantes', compact('actividad', 'postulaciones'));
    }

    public function update(Request $request, Actividad $actividad, Postulacion $postulacion): RedirectResponse
    {
        Gate::authorize('gestionarPostulantes', $actividad);

        // La postulación debe pertenecer a la actividad indicada en la URL.
        abort_unless((int) $postulacion->actividad_id === (int) $actividad->id, 404);

        $datos = $request->validate([
            'estado' => ['required', Rule::in(['aceptada', 'rechazada', 'asistio', 'pendiente'])],
            'horas' => ['nullable', 'numeric', 'min:0', 'max:24'],
        ]);

        $nuevoEstado = $datos['estado'];
        $estabaOcupando = in_array($postulacion->estado, ['aceptada', 'asistio'], true);

        // Control de cupos al aceptar.
        if ($nuevoEstado === 'aceptada' && ! $estabaOcupando && $actividad->cuposDisponibles() === 0) {
            return back()->withErrors(['postulacion' => 'Ya no quedan cupos en esta actividad.']);
        }

        // La asistencia solo se registra el día de la actividad o después.
        if ($nuevoEstado === 'asistio' && $actividad->fecha->isFuture()) {
            return back()->withErrors(['postulacion' => 'La asistencia se registra el día de la actividad o después.']);
        }

        $postulacion->estado = $nuevoEstado;
        $postulacion->horas = $nuevoEstado === 'asistio'
            ? ($datos['horas'] ?? $actividad->duracionHoras())
            : 0;
        $postulacion->save();

        return back()->with('ok', 'Postulación de '.$postulacion->voluntario->name.' actualizada.');
    }
}
