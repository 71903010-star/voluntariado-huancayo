@extends('layouts.app')

@section('titulo', 'Datos de la organización')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Datos de la organización</h1>
        <form method="POST" action="{{ route('ong.organizacion.update') }}" class="card card-body shadow-sm" novalidate>
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nombre" class="form-label">Nombre de la organización</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre', $organizacion->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required maxlength="120">
                </div>
                <div class="col-md-4">
                    <label for="ruc" class="form-label">RUC <span class="small text-muted">(opcional)</span></label>
                    <input id="ruc" name="ruc" value="{{ old('ruc', $organizacion->ruc) }}" class="form-control @error('ruc') is-invalid @enderror" inputmode="numeric" maxlength="11">
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">¿A qué se dedica la organización?</label>
                    <textarea id="descripcion" name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror" required>{{ old('descripcion', $organizacion->descripcion) }}</textarea>
                    <div class="form-text">Mínimo 30 caracteres. Cuenta a quién ayudan y desde cuándo.</div>
                </div>
                <div class="col-md-8">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input id="direccion" name="direccion" value="{{ old('direccion', $organizacion->direccion) }}" class="form-control" maxlength="150">
                </div>
                <div class="col-md-4">
                    <label for="distrito" class="form-label">Distrito</label>
                    <select id="distrito" name="distrito" class="form-select @error('distrito') is-invalid @enderror" required>
                        <option value="">Selecciona…</option>
                        @foreach($distritos as $distrito)
                            <option @selected(old('distrito', $organizacion->distrito) === $distrito)>{{ $distrito }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Celular de contacto</label>
                    <input id="telefono" name="telefono" value="{{ old('telefono', $organizacion->telefono) }}" class="form-control @error('telefono') is-invalid @enderror" inputmode="numeric" maxlength="9">
                </div>
                <div class="col-md-6">
                    <label for="correo_contacto" class="form-label">Correo de contacto</label>
                    <input type="email" id="correo_contacto" name="correo_contacto" value="{{ old('correo_contacto', $organizacion->correo_contacto) }}" class="form-control @error('correo_contacto') is-invalid @enderror">
                </div>
            </div>
            <div class="mt-4 d-flex justify-content-end gap-2">
                @if($organizacion->exists)
                    <a href="{{ route('ong.dashboard') }}" class="btn btn-outline-secondary">Cancelar</a>
                @endif
                <button class="btn btn-rv">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
