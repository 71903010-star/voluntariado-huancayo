{{-- Tarjeta resumen de una actividad. Requiere la variable $actividad. --}}
<article class="card tarjeta-actividad h-100 shadow-sm">
    <div class="card-body d-flex flex-column">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="icono-categoria"><i class="bi bi-{{ $actividad->categoria->icono }}"></i></span>
            <span class="badge text-bg-light">{{ $actividad->categoria->nombre }}</span>
        </div>
        <h3 class="h6 card-title">
            <a class="stretched-link text-decoration-none text-dark" href="{{ route('actividades.show', $actividad) }}">
                {{ $actividad->titulo }}
            </a>
        </h3>
        <p class="small text-muted mb-2">{{ $actividad->organizacion->nombre }}</p>
        <ul class="list-unstyled small mb-0 mt-auto">
            <li><i class="bi bi-calendar3"></i> {{ $actividad->fecha->translatedFormat('l d \d\e F') }}</li>
            <li><i class="bi bi-clock"></i> {{ substr($actividad->hora_inicio, 0, 5) }} – {{ substr($actividad->hora_fin, 0, 5) }}</li>
            <li><i class="bi bi-geo-alt"></i> {{ $actividad->distrito }}</li>
            @isset($actividad->ocupados)
                <li><i class="bi bi-people"></i> {{ max(0, $actividad->cupos - $actividad->ocupados) }} cupos libres</li>
            @endisset
        </ul>
    </div>
</article>
