@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
@include('admin.partials.menu')

<form method="GET" class="d-flex gap-2 mb-3" role="search" style="max-width: 420px;">
    <label for="buscar" class="visually-hidden">Buscar usuario</label>
    <input type="search" id="buscar" name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Buscar por nombre o correo">
    <button class="btn btn-rv"><i class="bi bi-search"></i></button>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Distrito</th><th>Estado</th><th class="text-end">Acción</th></tr>
            </thead>
            <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td class="small">{{ $usuario->email }}</td>
                    <td><span class="badge text-bg-light border">{{ ucfirst($usuario->rol) }}</span></td>
                    <td class="small">{{ $usuario->distrito }}</td>
                    <td>{!! $usuario->activo ? '<span class="badge text-bg-success">Activo</span>' : '<span class="badge text-bg-secondary">Inactivo</span>' !!}</td>
                    <td class="text-end">
                        @if((int) $usuario->id !== (int) auth()->id())
                            <form method="POST" action="{{ route('admin.usuarios.estado', $usuario) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $usuario->activo ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
