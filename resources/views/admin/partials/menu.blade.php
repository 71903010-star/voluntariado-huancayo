<h1 class="h3 mb-3">Administración</h1>
<ul class="nav nav-pills mb-4 flex-wrap gap-1">
    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.dashboard')) active bg-rv @endif" href="{{ route('admin.dashboard') }}">Resumen</a></li>
    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.organizaciones*')) active bg-rv @endif" href="{{ route('admin.organizaciones') }}">Organizaciones</a></li>
    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.usuarios*')) active bg-rv @endif" href="{{ route('admin.usuarios') }}">Usuarios</a></li>
    <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.categorias.*')) active bg-rv @endif" href="{{ route('admin.categorias.index') }}">Categorías</a></li>
</ul>
