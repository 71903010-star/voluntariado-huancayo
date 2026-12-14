@extends('layouts.app')

@section('titulo', 'Actividades de voluntariado')

@section('contenido')
<h1 class="h3 mb-3">Actividades de voluntariado</h1>

{{-- Filtros: formulario GET, por eso no necesita token CSRF --}}
<form method="GET" class="card card-body shadow-sm mb-4" role="search">
    <div class="row g-2">
        <div class="col-md-5">
            <label for="buscar" class="form-label small">¿Qué quieres hacer?</label>
            <input type="search" id="buscar" name="buscar" class="form-control"
                   value="{{ $filtros['buscar'] ?? '' }}" placeholder="Ej.: reforestación, apoyo escolar">
        </div>
        <div class="col-md-3">
            <label for="categoria" class="form-label small">Causa</label>
            <select id="categoria" name="categoria" class="form-select">
                <option value="">Todas</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(($filtros['categoria'] ?? null) == $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="distrito" class="form-label small">Distrito</label>
            <select id="distrito" name="distrito" class="form-select">
                <option value="">Todos</option>
                @foreach($distritos as $distrito)
                    <option @selected(($filtros['distrito'] ?? null) === $distrito)>{{ $distrito }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-rv w-100"><i class="bi bi-funnel"></i> Filtrar</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($actividades as $actividad)
        <div class="col-md-6 col-lg-4">@include('actividades.partials.tarjeta')</div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center">
                No encontramos actividades con esos filtros.
                <a href="{{ route('actividades.index') }}">Ver todas</a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $actividades->links() }}</div>
@endsection
