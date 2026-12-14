@extends('layouts.app')

@section('titulo', 'Mis postulaciones')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Mis postulaciones</h1>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge text-bg-success fs-6"><i class="bi bi-clock-history"></i> {{ number_format($horas, 1) }} horas de voluntariado</span>
        @if($horas > 0)
            <a href="{{ route('voluntario.constancia') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-award"></i> Mi constancia</a>
        @endif
    </div>
</div>

@if($postulaciones->isEmpty())
    <div class="alert alert-light border text-center">
        Todavía no postulaste a ninguna actividad.
        <a href="{{ route('actividades.index') }}" class="btn btn-rv btn-sm ms-2">Buscar actividades</a>
    </div>
@else
    <div class="table-responsive card shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Actividad</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Horas</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
            @foreach($postulaciones as $postulacion)
                @php $estado = \App\Models\Postulacion::ESTADOS[$postulacion->estado]; @endphp
                <tr>
                    <td>
                        <a href="{{ route('actividades.show', $postulacion->actividad) }}">{{ $postulacion->actividad->titulo }}</a>
                        <div class="small text-muted">{{ $postulacion->actividad->organizacion->nombre }}</div>
                    </td>
                    <td>{{ $postulacion->actividad->fecha->format('d/m/Y') }}</td>
                    <td><span class="badge text-bg-{{ $estado['color'] }}">{{ $estado['texto'] }}</span></td>
                    <td>{{ $postulacion->estado === 'asistio' ? number_format($postulacion->horas, 1) : '—' }}</td>
                    <td class="text-end">
                        @if($postulacion->estado !== 'asistio')
                            <form method="POST" action="{{ route('voluntario.postulaciones.destroy', $postulacion) }}"
                                  onsubmit="return confirm('¿Seguro que deseas retirarte de esta actividad?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Retirarme</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
