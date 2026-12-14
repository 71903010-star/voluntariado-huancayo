<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD de categorías de voluntariado (solo administrador).
 */
class CategoriaController extends Controller
{
    public function index(): View
    {
        return view('admin.categorias', [
            'categorias' => Categoria::withCount('actividades')->orderBy('nombre')->get(),
            'editar' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Categoria::create($this->validar($request));

        return back()->with('ok', 'Categoría creada.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('admin.categorias', [
            'categorias' => Categoria::withCount('actividades')->orderBy('nombre')->get(),
            'editar' => $categoria,
        ]);
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($this->validar($request, $categoria));

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->actividades()->exists()) {
            return back()->withErrors(['categoria' => 'No se puede eliminar: hay actividades que usan esta categoría.']);
        }

        $categoria->delete();

        return back()->with('ok', 'Categoría eliminada.');
    }

    private function validar(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:60', Rule::unique('categorias', 'nombre')->ignore($categoria?->id)],
            // Solo letras minúsculas, números y guiones (nombre de Bootstrap Icon).
            'icono' => ['required', 'regex:/^[a-z0-9-]{2,40}$/'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
