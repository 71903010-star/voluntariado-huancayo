@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
@include('admin.partials.menu')

<div class="row g-4">
    <div class="col-lg-5">
        <form method="POST" class="card card-body shadow-sm" novalidate
              action="{{ $editar ? route('admin.categorias.update', $editar) : route('admin.categorias.store') }}">
            @csrf
            @if($editar) @method('PUT') @endif
            <h2 class="h5">{{ $editar ? 'Editar categoría' : 'Nueva categoría' }}</h2>
            <div class="mb-2">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $editar?->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required maxlength="60">
            </div>
            <div class="mb-2">
                <label for="icono" class="form-label">Ícono</label>
                <input id="icono" name="icono" value="{{ old('icono', $editar?->icono ?? 'heart') }}" class="form-control @error('icono') is-invalid @enderror" required>
                <div class="form-text">Nombre de <a href="https://icons.getbootstrap.com/" target="_blank" rel="noopener">Bootstrap Icons</a>, por ejemplo: book, tree, heart-pulse.</div>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input id="descripcion" name="descripcion" value="{{ old('descripcion', $editar?->descripcion) }}" class="form-control" maxlength="255">
            </div>
            <div class="d-flex gap-2 justify-content-end">
                @if($editar)<a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Cancelar</a>@endif
                <button class="btn btn-rv">{{ $editar ? 'Guardar' : 'Crear' }}</button>
            </div>
        </form>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <ul class="list-group list-group-flush">
                @foreach($categorias as $categoria)
                    <li class="list-group-item d-flex align-items-center gap-2">
                        <span class="icono-categoria"><i class="bi bi-{{ $categoria->icono }}"></i></span>
                        <div class="flex-grow-1">
                            <strong>{{ $categoria->nombre }}</strong>
                            <div class="small text-muted">{{ $categoria->actividades_count }} actividades</div>
                        </div>
                        <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn-sm btn-outline-secondary" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}" onsubmit="return confirm('¿Eliminar la categoría?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
