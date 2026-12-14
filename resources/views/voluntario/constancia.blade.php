@extends('layouts.app')

@section('titulo', 'Constancia de voluntariado')

@section('contenido')
<div class="no-imprimir mb-3 d-flex justify-content-between">
    <a href="{{ route('voluntario.postulaciones') }}"><i class="bi bi-arrow-left"></i> Volver</a>
    <button class="btn btn-rv" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir o guardar en PDF</button>
</div>

<div class="card constancia shadow-sm mx-auto" style="max-width: 800px;">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-people-fill text-rv" style="font-size: 3rem;"></i>
            <h1 class="h3 mt-2">Constancia de Voluntariado</h1>
            <p class="text-muted mb-0">Red Voluntaria Huancayo</p>
        </div>

        <p class="fs-5 text-center">
            Se deja constancia de que <strong>{{ $usuario->name }}</strong> participó como voluntario(a)
            en actividades de servicio a la comunidad de Huancayo, acumulando un total de
            <strong>{{ number_format($horas, 1) }} horas</strong>.
        </p>

        <table class="table table-sm mt-4">
            <thead><tr><th>Actividad</th><th>Organización</th><th>Fecha</th><th class="text-end">Horas</th></tr></thead>
            <tbody>
            @foreach($participaciones as $p)
                <tr>
                    <td>{{ $p->actividad->titulo }}</td>
                    <td>{{ $p->actividad->organizacion->nombre }}</td>
                    <td>{{ $p->actividad->fecha->format('d/m/Y') }}</td>
                    <td class="text-end">{{ number_format($p->horas, 1) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between small text-muted mt-4">
            <span>Emitida el {{ now()->translatedFormat('d \d\e F \d\e Y') }}</span>
            <span>Código de verificación: {{ $codigo }}</span>
        </div>
    </div>
</div>
@endsection
