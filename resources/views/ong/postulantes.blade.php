@extends('layouts.app')

@section('titulo', 'Postulantes')

@section('contenido')
<a href="{{ route('ong.dashboard') }}"><i class="bi bi-arrow-left"></i> Volver al panel</a>
<h1 class="h3 mt-2">{{ $actividad->titulo }}</h1>
<p class="text-muted">
    {{ $actividad->fecha->translatedFormat('l d \d\e F') }} ·
    {{ $actividad->cuposDisponibles() }} de {{ $actividad->cupos }} cupos libres
</p>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Voluntario</th><th>Contacto</th><th>Motivación</th><th>Estado</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse($postulaciones as $postulacion)
                @php $estado = \App\Models\Postulacion::ESTADOS[$postulacion->estado]; @endphp
                <tr>
                    <td>{{ $postulacion->voluntario->name }}<div class="small text-muted">{{ $postulacion->voluntario->distrito }}</div></td>
                    <td class="small">{{ $postulacion->voluntario->email }}<br>{{ $postulacion->voluntario->telefono }}</td>
                    <td class="small" style="max-width: 260px;">{{ $postulacion->motivacion ?: '—' }}</td>
                    <td>
                        <span class="badge text-bg-{{ $estado['color'] }}">{{ $estado['texto'] }}</span>
                        @if($postulacion->estado === 'asistio')<div class="small">{{ number_format($postulacion->horas, 1) }} h</div>@endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex flex-wrap justify-content-end gap-1">
                            @foreach(['aceptada' => ['Aceptar', 'success'], 'rechazada' => ['Rechazar', 'secondary']] as $valor => [$texto, $color])
                                @if($postulacion->estado !== $valor && $postulacion->estado !== 'asistio')
                                    <form method="POST" action="{{ route('ong.postulantes.update', [$actividad, $postulacion]) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="estado" value="{{ $valor }}">
                                        <button class="btn btn-sm btn-outline-{{ $color }}">{{ $texto }}</button>
                                    </form>
                                @endif
                            @endforeach

                            {{-- Registrar asistencia con horas (solo si fue aceptado) --}}
                            @if(in_array($postulacion->estado, ['aceptada', 'asistio']))
                                <form method="POST" action="{{ route('ong.postulantes.update', [$actividad, $postulacion]) }}" class="d-flex gap-1">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="estado" value="asistio">
                                    <label class="visually-hidden" for="horas-{{ $postulacion->id }}">Horas</label>
                                    <input type="number" step="0.5" min="0" max="24" id="horas-{{ $postulacion->id }}" name="horas"
                                           value="{{ $postulacion->estado === 'asistio' ? $postulacion->horas : $actividad->duracionHoras() }}"
                                           class="form-control form-control-sm" style="width: 75px;">
                                    <button class="btn btn-sm btn-primary text-nowrap">{{ $postulacion->estado === 'asistio' ? 'Actualizar' : 'Asistió' }}</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aún no hay postulantes.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="small text-muted mt-2"><i class="bi bi-shield-lock"></i> Usa los datos de contacto solo para coordinar esta actividad.</p>
@endsection
