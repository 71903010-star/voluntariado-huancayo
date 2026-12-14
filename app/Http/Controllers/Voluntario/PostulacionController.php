<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Acciones del voluntario: postular, cancelar, ver historial y constancia.
 */
class PostulacionController extends Controller
{
    /** Historial de postulaciones del voluntario con sus horas acumuladas. */
    public function index(Request $request): View
    {
        $usuario = $request->user();

        $postulaciones = $usuario->postulaciones()
            ->with('actividad.organizacion')
            ->latest()
            ->get();

        return view('voluntario.postulaciones', [
            'postulaciones' => $postulaciones,
            'horas' => $usuario->horasAcumuladas(),
        ]);
    }

    public function store(Request $request, Actividad $actividad): RedirectResponse
    {
        $datos = $request->validate([
            'motivacion' => ['nullable', 'string', 'max:500'],
        ]);

        // Transacción con bloqueo: evita que dos personas tomen el último cupo a la vez.
        $resultado = DB::transaction(function () use ($request, $actividad, $datos) {
            $actividad = Actividad::whereKey($actividad->id)->lockForUpdate()->first();

            if (! $actividad->aceptaPostulaciones()) {
                return 'Esta actividad ya no recibe postulaciones.';
            }

            $yaPostulo = $actividad->postulaciones()->where('user_id', $request->user()->id)->exists();
            if ($yaPostulo) {
                return 'Ya postulaste a esta actividad.';
            }

            $postulacion = new Postulacion(['motivacion' => $datos['motivacion'] ?? null]);
            $postulacion->user_id = $request->user()->id;
            $postulacion->estado = 'pendiente';
            $actividad->postulaciones()->save($postulacion);

            return null;
        });

        if ($resultado) {
            return back()->withErrors(['postulacion' => $resultado]);
        }

        return redirect()->route('voluntario.postulaciones')
            ->with('ok', 'Postulación enviada. La organización revisará tu solicitud.');
    }

    /** El voluntario puede retirarse mientras la actividad no haya ocurrido. */
    public function destroy(Request $request, Postulacion $postulacion): RedirectResponse
    {
        abort_unless((int) $postulacion->user_id === (int) $request->user()->id, 403);

        if ($postulacion->estado === 'asistio') {
            return back()->withErrors(['postulacion' => 'No puedes retirar una participación ya registrada.']);
        }

        $postulacion->delete();

        return back()->with('ok', 'Te retiraste de la actividad. ¡Gracias por avisar a tiempo!');
    }

    /** Constancia de horas de voluntariado (vista imprimible / PDF desde el navegador). */
    public function constancia(Request $request): View
    {
        $usuario = $request->user();

        $participaciones = $usuario->postulaciones()
            ->where('estado', 'asistio')
            ->with('actividad.organizacion')
            ->get();

        abort_if($participaciones->isEmpty(), 404, 'Aún no tienes horas registradas.');

        return view('voluntario.constancia', [
            'usuario' => $usuario,
            'participaciones' => $participaciones,
            'horas' => $participaciones->sum('horas'),
            'codigo' => strtoupper(substr(hash('sha256', $usuario->id.'|'.$usuario->email.'|'.config('app.key')), 0, 10)),
        ]);
    }
}
