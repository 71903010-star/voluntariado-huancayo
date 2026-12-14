{{--
    Plantilla base de la aplicación.
    - Bootstrap 5.3 (licencia MIT) para el diseño responsive.
    - Bootstrap Icons (licencia MIT) para los íconos.
    Todo el contenido dinámico se imprime con {{ }}, que escapa el HTML
    automáticamente y evita ataques XSS.
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Inicio') · Red Voluntaria Huancayo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<a class="visually-hidden-focusable p-2 bg-white" href="#contenido">Saltar al contenido</a>

<nav class="navbar navbar-expand-lg navbar-dark bg-rv shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('inicio') }}">
            <i class="bi bi-people-fill"></i> Red Voluntaria <span class="fw-light">Huancayo</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('actividades.*')) active @endif" href="{{ route('actividades.index') }}">Actividades</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('acerca')) active @endif" href="{{ route('acerca') }}">¿Cómo funciona?</a></li>

                @auth
                    @if(auth()->user()->esVoluntario())
                        <li class="nav-item"><a class="nav-link" href="{{ route('voluntario.postulaciones') }}">Mis postulaciones</a></li>
                    @elseif(auth()->user()->esOng())
                        <li class="nav-item"><a class="nav-link" href="{{ route('ong.dashboard') }}">Panel de mi organización</a></li>
                    @elseif(auth()->user()->esAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Administración</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm ms-lg-2 mt-2 mt-lg-0" href="{{ route('registro') }}">Crear cuenta</a></li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('perfil.edit') }}"><i class="bi bi-gear"></i> Mi perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main id="contenido" class="flex-grow-1 py-4">
    <div class="container">
        @include('partials.alertas')
        @yield('contenido')
    </div>
</main>

<footer class="bg-light border-top py-3 mt-auto">
    <div class="container small text-muted d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>© {{ date('Y') }} Red Voluntaria Huancayo · Proyecto académico de Programación Web</span>
        <span>Hecho con Laravel y Bootstrap (licencias MIT)</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
