@extends('layouts.app')

@section('titulo', 'Organizaciones')

@section('contenido')
@include('admin.partials.menu')

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Organización</th><th>Responsable</th><th>RUC</th><th>Actividades</th><th>Estado</th><th class="text-end">Acción</th></tr>
            </thead>
            <tbody>
            @forelse($organizaciones as $org)
                <tr>
                    <td>
                        <strong>{{ $org->nombre }}</strong>
                        <div class="small text-muted">{{ $org->distrito }} · {{ \Illuminate\Support\Str::limit($org->descripcion, 70) }}</div>
                    </td>
                    <td class="small">{{ $org->responsable->name }}<br>{{ $org->responsable->email }}</td>
                    <td class="small">{{ $org->ruc ?? '—' }}</td>
                    <td>{{ $org->actividades_count }}</td>
                    <td>
                        @if($org->verificada)
                            <span class="badge text-bg-primary">Verificada</span>
                        @else
                            <span class="badge text-bg-warning">Pendiente</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.organizaciones.verificar', $org) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $org->verificada ? 'btn-outline-danger' : 'btn-rv' }}">
                                {{ $org->verificada ? 'Quitar verificación' : 'Verificar' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay organizaciones registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $organizaciones->links() }}</div>
@endsection
