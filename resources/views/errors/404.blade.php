@extends('layouts.app')

@section('titulo', 'Página no encontrada')

@section('contenido')
<div class="text-center py-5">
    <i class="bi bi-signpost-split text-rv" style="font-size: 4rem;"></i>
    <h1 class="h3 mt-3">No encontramos lo que buscas</h1>
    <p class="text-muted">La página no existe o ya no está disponible.</p>
    <a href="{{ route('actividades.index') }}" class="btn btn-rv">Ver actividades</a>
</div>
@endsection
