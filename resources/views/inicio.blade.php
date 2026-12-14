@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<section class="portada p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="display-6 fw-bold">Tu tiempo puede cambiar Huancayo</h1>
            <p class="lead mb-4">
                Conectamos a personas que quieren ayudar con comedores populares, albergues,
                colegios y organizaciones sociales de nuestra provincia.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('actividades.index') }}" class="btn btn-light btn-lg"><i class="bi bi-search"></i> Ver actividades</a>
                @guest
                    <a href="{{ route('registro') }}" class="btn btn-outline-light btn-lg">Soy una organización</a>
                @endguest
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <i class="bi bi-hand-thumbs-up" style="font-size: 9rem; opacity: .85;"></i>
        </div>
    </div>
</section>

{{-- Indicadores de impacto social --}}
<section class="row g-3 mb-5" aria-label="Indicadores de impacto">
    @php
        $items = [
            ['Actividades abiertas', $indicadores['actividades'], 'calendar-event'],
            ['Organizaciones verificadas', $indicadores['organizaciones'], 'building-check'],
            ['Voluntarios participantes', $indicadores['voluntarios'], 'people'],
            ['Horas de servicio', number_format($indicadores['horas'], 0), 'clock-history'],
        ];
    @endphp
    @foreach($items as [$texto, $valor, $icono])
        <div class="col-6 col-lg-3">
            <div class="card indicador h-100 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-{{ $icono }} text-rv fs-4"></i>
                    <div class="numero">{{ $valor }}</div>
                    <div class="text-muted small">{{ $texto }}</div>
                </div>
            </div>
        </div>
    @endforeach
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 mb-0">Próximas actividades</h2>
        <a href="{{ route('actividades.index') }}">Ver todas <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @forelse($proximas as $actividad)
            <div class="col-md-6 col-lg-4">@include('actividades.partials.tarjeta')</div>
        @empty
            <p class="text-muted">Por ahora no hay actividades publicadas.</p>
        @endforelse
    </div>
</section>

<section class="row g-4 text-center">
    <div class="col-md-4">
        <span class="icono-categoria mb-2"><i class="bi bi-1-circle"></i></span>
        <h3 class="h6">Crea tu cuenta</h3>
        <p class="small text-muted">Como voluntario o como organización, en menos de un minuto.</p>
    </div>
    <div class="col-md-4">
        <span class="icono-categoria mb-2"><i class="bi bi-2-circle"></i></span>
        <h3 class="h6">Elige y postula</h3>
        <p class="small text-muted">Filtra por distrito o causa y envía tu postulación.</p>
    </div>
    <div class="col-md-4">
        <span class="icono-categoria mb-2"><i class="bi bi-3-circle"></i></span>
        <h3 class="h6">Participa y suma horas</h3>
        <p class="small text-muted">La organización confirma tu asistencia y obtienes tu constancia.</p>
    </div>
</section>
@endsection
