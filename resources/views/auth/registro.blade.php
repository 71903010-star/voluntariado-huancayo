@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3 text-center">Crear cuenta</h1>

                <form method="POST" action="{{ route('registro') }}" novalidate>
                    @csrf

                    <fieldset class="mb-3">
                        <legend class="form-label">¿Cómo quieres participar?</legend>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="rol" id="rol-voluntario" value="voluntario" @checked(old('rol', 'voluntario') === 'voluntario')>
                                <label class="btn btn-outline-success w-100 py-3" for="rol-voluntario"><i class="bi bi-person-heart d-block fs-3"></i>Soy voluntario</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="rol" id="rol-ong" value="ong" @checked(old('rol') === 'ong')>
                                <label class="btn btn-outline-success w-100 py-3" for="rol-ong"><i class="bi bi-building d-block fs-3"></i>Soy una organización</label>
                            </div>
                        </div>
                    </fieldset>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre completo <span class="small text-muted">(o del responsable)</span></label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="100" autocomplete="name">
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-7 mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                        </div>
                        <div class="col-sm-5 mb-3">
                            <label for="telefono" class="form-label">Celular <span class="small text-muted">(opcional)</span></label>
                            <input id="telefono" name="telefono" value="{{ old('telefono') }}" class="form-control @error('telefono') is-invalid @enderror" inputmode="numeric" maxlength="9" placeholder="9XXXXXXXX">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="distrito" class="form-label">Distrito</label>
                        <select id="distrito" name="distrito" class="form-select @error('distrito') is-invalid @enderror" required>
                            <option value="">Selecciona…</option>
                            @foreach($distritos as $distrito)
                                <option @selected(old('distrito') === $distrito)>{{ $distrito }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-6 mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('acepta_terminos') is-invalid @enderror" type="checkbox" id="acepta_terminos" name="acepta_terminos" value="1">
                        <label class="form-check-label small" for="acepta_terminos">
                            Acepto que mis datos se usen solo para coordinar actividades de voluntariado
                            (Ley N.° 29733, Ley de Protección de Datos Personales).
                        </label>
                    </div>
                    <button class="btn btn-rv w-100 btn-lg">Crear cuenta</button>
                </form>

                <p class="text-center small mt-3 mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}">Ingresa</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
