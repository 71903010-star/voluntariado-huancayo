@extends('layouts.app')

@section('titulo', 'Acceso no permitido')

@section('contenido')
<div class="text-center py-5">
    <i class="bi bi-shield-lock text-rv" style="font-size: 4rem;"></i>
    <h1 class="h3 mt-3">No tienes permiso para ver esta página</h1>
    <p class="text-muted">Si crees que es un error, comunícate con el administrador.</p>
    <a href="{{ route('inicio') }}" class="btn btn-rv">Ir al inicio</a>
</div>
@endsection
