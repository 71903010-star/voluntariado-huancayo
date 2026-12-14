@extends('layouts.app')

@section('titulo', 'Mi perfil')

@section('contenido')
<h1 class="h3 mb-3">Mi perfil</h1>
<div class="row g-4">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('perfil.update') }}" class="card card-body shadow-sm d-flex flex-column" novalidate>
            @csrf @method('PUT')
            <h2 class="h5">Datos personales</h2>
            <div class="mb-2">
                <label for="name" class="form-label">Nombre</label>
                <input id="name" name="name" value="{{ old('name', $usuario->name) }}" class="form-control" required>
            </div>
            <div class="mb-2">
                <label for="email" class="form-label">Correo</label>
                <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-control" required>
            </div>
            <div class="mb-2">
                <label for="telefono" class="form-label">Celular</label>
                <input id="telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}" class="form-control" maxlength="9">
            </div>
            <div class="mb-3">
                <label for="distrito" class="form-label">Distrito</label>
                <select id="distrito" name="distrito" class="form-select">
                    @foreach($distritos as $distrito)
                        <option @selected(old('distrito', $usuario->distrito) === $distrito)>{{ $distrito }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-rv align-self-end">Guardar</button>
        </form>
    </div>
    <div class="col-lg-6">
        <form method="POST" action="{{ route('perfil.password') }}" class="card card-body shadow-sm d-flex flex-column" novalidate>
            @csrf @method('PUT')
            <h2 class="h5">Cambiar contraseña</h2>
            <div class="mb-2">
                <label for="password_actual" class="form-label">Contraseña actual</label>
                <input type="password" id="password_actual" name="password_actual" class="form-control" autocomplete="current-password" required>
            </div>
            <div class="mb-2">
                <label for="password" class="form-label">Nueva contraseña</label>
                <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Repite la nueva contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
            </div>
            <button class="btn btn-outline-secondary align-self-end">Actualizar contraseña</button>
        </form>
    </div>
</div>
@endsection
