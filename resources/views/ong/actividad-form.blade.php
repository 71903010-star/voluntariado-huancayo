@extends('layouts.app')

@section('titulo', $actividad->exists ? 'Editar actividad' : 'Nueva actividad')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-3">{{ $actividad->exists ? 'Editar actividad' : 'Publicar una nueva actividad' }}</h1>

        {{-- El mismo formulario sirve para crear (POST) y editar (PUT) --}}
        <form method="POST" novalidate class="card card-body shadow-sm"
              action="{{ $actividad->exists ? route('ong.actividades.update', $actividad) : route('ong.actividades.store') }}">
            @csrf
            @if($actividad->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="titulo" class="form-label">Título</label>
                    <input id="titulo" name="titulo" value="{{ old('titulo', $actividad->titulo) }}" class="form-control @error('titulo') is-invalid @enderror" required maxlength="150" placeholder="Ej.: Apoyo en reparto de almuerzos">
                </div>
                <div class="col-md-4">
                    <label for="categoria_id" class="form-label">Causa</label>
                    <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
                        <option value="">Selecciona…</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $actividad->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">¿Qué harán los voluntarios?</label>
                    <textarea id="descripcion" name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror" required>{{ old('descripcion', $actividad->descripcion) }}</textarea>
                </div>
                <div class="col-12">
                    <label for="requisitos" class="form-label">Requisitos <span class="small text-muted">(opcional)</span></label>
                    <textarea id="requisitos" name="requisitos" rows="2" class="form-control" placeholder="Ej.: mayor de 16 años, llevar gorro y bloqueador">{{ old('requisitos', $actividad->requisitos) }}</textarea>
                </div>
                <div class="col-md-8">
                    <label for="lugar" class="form-label">Lugar</label>
                    <input id="lugar" name="lugar" value="{{ old('lugar', $actividad->lugar) }}" class="form-control @error('lugar') is-invalid @enderror" required maxlength="150">
                </div>
                <div class="col-md-4">
                    <label for="distrito" class="form-label">Distrito</label>
                    <select id="distrito" name="distrito" class="form-select @error('distrito') is-invalid @enderror" required>
                        @foreach($distritos as $distrito)
                            <option @selected(old('distrito', $actividad->distrito) === $distrito)>{{ $distrito }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $actividad->fecha?->format('Y-m-d')) }}" class="form-control @error('fecha') is-invalid @enderror" required>
                </div>
                <div class="col-md-3">
                    <label for="hora_inicio" class="form-label">Hora de inicio</label>
                    <input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', $actividad->hora_inicio ? substr($actividad->hora_inicio, 0, 5) : '') }}" class="form-control @error('hora_inicio') is-invalid @enderror" required>
                </div>
                <div class="col-md-3">
                    <label for="hora_fin" class="form-label">Hora de fin</label>
                    <input type="time" id="hora_fin" name="hora_fin" value="{{ old('hora_fin', $actividad->hora_fin ? substr($actividad->hora_fin, 0, 5) : '') }}" class="form-control @error('hora_fin') is-invalid @enderror" required>
                </div>
                <div class="col-md-3">
                    <label for="cupos" class="form-label">Cupos</label>
                    <input type="number" id="cupos" name="cupos" min="1" max="500" value="{{ old('cupos', $actividad->cupos) }}" class="form-control @error('cupos') is-invalid @enderror" required>
                </div>
                <div class="col-md-4">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        @foreach(['publicada' => 'Publicada (recibe postulaciones)', 'cerrada' => 'Cerrada (no recibe más)', 'finalizada' => 'Finalizada', 'cancelada' => 'Cancelada'] as $valor => $texto)
                            <option value="{{ $valor }}" @selected(old('estado', $actividad->estado) === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('ong.dashboard') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button class="btn btn-rv">{{ $actividad->exists ? 'Guardar cambios' : 'Publicar actividad' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
