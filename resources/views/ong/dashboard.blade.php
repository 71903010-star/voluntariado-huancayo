@extends('layouts.app')

@section('titulo', 'Panel de la organización')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ $organizacion->nombre }}</h1>
        @if($organizacion->verificada)
            <span class="badge text-bg-primary"><i class="bi bi-patch-check-fill"></i> Verificada</span>
        @else
            <span class="badge text-bg-warning">En revisión por el administrador</span>
        @endif
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('ong.organizacion.edit') }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Datos de la organización</a>
        <a href="{{ route('ong.actividades.create') }}" class="btn btn-rv"><i class="bi bi-plus-lg"></i> Nueva actividad</a>
    </div>
</div>

@unless($organizacion->verificada)
    <div class="alert alert-warning">
        Tus actividades no se mostrarán al público hasta que el administrador verifique tu organización.
    </div>
@endunless

<div class="row g-3 mb-4">
    @foreach([['Actividades', $resumen['actividades']], ['Postulaciones por revisar', $resumen['pendientes']], ['Voluntarios que asistieron', $resumen['voluntarios']], ['Horas recibidas', number_format($resumen['horas'], 1)]] as [$texto, $valor])
        <div class="col-6 col-lg-3">
            <div class="card indicador shadow-sm h-100"><div class="card-body">
                <div class="numero">{{ $valor }}</div><div class="small text-muted">{{ $texto }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white"><strong>Mis actividades</strong></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Actividad</th><th>Fecha</th><th>Estado</th><th>Cupos</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse($actividades as $actividad)
                <tr>
                    <td>{{ $actividad->titulo }}<div class="small text-muted">{{ $actividad->categoria->nombre }} · {{ $actividad->distrito }}</div></td>
                    <td>{{ $actividad->fecha->format('d/m/Y') }}</td>
                    <td><span class="badge text-bg-light border">{{ ucfirst($actividad->estado) }}</span></td>
                    <td>{{ $actividad->cupos }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('ong.postulantes.index', $actividad) }}" class="btn btn-sm btn-outline-primary">
                            Postulantes
                            @if($actividad->pendientes_count > 0)<span class="badge text-bg-danger">{{ $actividad->pendientes_count }}</span>@endif
                        </a>
                        <a href="{{ route('ong.actividades.edit', $actividad) }}" class="btn btn-sm btn-outline-secondary" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('ong.actividades.destroy', $actividad) }}" class="d-inline"
                              onsubmit="return confirm('¿Eliminar esta actividad?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aún no publicaste actividades.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
