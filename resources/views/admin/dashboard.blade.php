@extends('layouts.app')

@section('titulo', 'Administración')

@section('contenido')
@include('admin.partials.menu')

<div class="row g-3 mb-4">
    @foreach([['Voluntarios', $indicadores['voluntarios'], 'people'], ['Organizaciones', $indicadores['organizaciones'], 'building'], ['Por verificar', $indicadores['por_verificar'], 'hourglass-split'], ['Actividades', $indicadores['actividades'], 'calendar-event'], ['Horas de servicio', number_format($indicadores['horas'], 1), 'clock-history']] as [$texto, $valor, $icono])
        <div class="col-6 col-md-4 col-xl">
            <div class="card indicador shadow-sm h-100"><div class="card-body">
                <i class="bi bi-{{ $icono }} text-rv"></i>
                <div class="numero">{{ $valor }}</div><div class="small text-muted">{{ $texto }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white"><strong>Impacto: horas de voluntariado por causa</strong></div>
    <div class="card-body">
        @php $maximo = max(1, (float) $horasPorCategoria->max('horas')); @endphp
        @forelse($horasPorCategoria as $fila)
            <div class="mb-2">
                <div class="d-flex justify-content-between small"><span>{{ $fila->categoria }}</span><span>{{ number_format($fila->horas, 1) }} h</span></div>
                <div class="progress" role="progressbar" aria-label="{{ $fila->categoria }}" aria-valuenow="{{ $fila->horas }}" aria-valuemin="0" aria-valuemax="{{ $maximo }}">
                    <div class="progress-bar bg-rv" style="width: {{ round($fila->horas / $maximo * 100) }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-muted mb-0">Todavía no hay horas registradas.</p>
        @endforelse
    </div>
</div>
@endsection
