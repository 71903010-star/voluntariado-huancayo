@extends('layouts.app')

@section('titulo', $actividad->titulo)

@section('contenido')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('actividades.index') }}">Actividades</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $actividad->titulo }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <span class="badge text-bg-light mb-2"><i class="bi bi-{{ $actividad->categoria->icono }}"></i> {{ $actividad->categoria->nombre }}</span>
                <h1 class="h3">{{ $actividad->titulo }}</h1>
                <p class="text-muted">
                    Organiza: <strong>{{ $actividad->organizacion->nombre }}</strong>
                    <i class="bi bi-patch-check-fill text-primary" title="Organización verificada"></i>
                </p>

                <h2 class="h6 mt-4">Descripción</h2>
                {{-- nl2br(e()) escapa el texto y luego convierte saltos de línea --}}
                <p>{!! nl2br(e($actividad->descripcion)) !!}</p>

                @if($actividad->requisitos)
                    <h2 class="h6 mt-4">Requisitos</h2>
                    <p>{!! nl2br(e($actividad->requisitos)) !!}</p>
                @endif

                <h2 class="h6 mt-4">Sobre la organización</h2>
                <p class="mb-0">{{ $actividad->organizacion->descripcion }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <ul class="list-unstyled mb-3">
                    <li class="mb-2"><i class="bi bi-calendar3 text-rv"></i> {{ $actividad->fecha->translatedFormat('l d \d\e F \d\e Y') }}</li>
                    <li class="mb-2"><i class="bi bi-clock text-rv"></i> {{ substr($actividad->hora_inicio, 0, 5) }} a {{ substr($actividad->hora_fin, 0, 5) }} ({{ $actividad->duracionHoras() }} h)</li>
                    <li class="mb-2"><i class="bi bi-geo-alt text-rv"></i> {{ $actividad->lugar }}, {{ $actividad->distrito }}</li>
                    <li><i class="bi bi-people text-rv"></i> {{ $actividad->cuposDisponibles() }} de {{ $actividad->cupos }} cupos disponibles</li>
                </ul>

                {{-- Acciones según el estado del usuario --}}
                @guest
                    <a href="{{ route('login') }}" class="btn btn-rv w-100">Ingresa para postular</a>
                    <p class="small text-muted text-center mt-2 mb-0">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
                @else
                    @if($postulacion)
                        <div class="alert alert-{{ \App\Models\Postulacion::ESTADOS[$postulacion->estado]['color'] }} mb-0">
                            Tu postulación está: <strong>{{ \App\Models\Postulacion::ESTADOS[$postulacion->estado]['texto'] }}</strong>
                        </div>
                    @elseif(auth()->user()->esVoluntario() && $actividad->aceptaPostulaciones())
                        <form method="POST" action="{{ route('voluntario.postular', $actividad) }}">
                            @csrf
                            <label for="motivacion" class="form-label small">¿Por qué quieres participar? (opcional)</label>
                            <textarea id="motivacion" name="motivacion" class="form-control mb-2" rows="3" maxlength="500">{{ old('motivacion') }}</textarea>
                            <button class="btn btn-rv w-100"><i class="bi bi-send"></i> Postular</button>
                        </form>
                    @elseif(auth()->user()->esVoluntario())
                        <div class="alert alert-secondary mb-0">Esta actividad ya no recibe postulaciones.</div>
                    @else
                        <div class="alert alert-light border small mb-0">Solo las cuentas de voluntario pueden postular.</div>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
