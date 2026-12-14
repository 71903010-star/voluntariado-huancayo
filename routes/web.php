<?php

use App\Http\Controllers\ActividadPublicaController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Auth\AutenticacionController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Ong\ActividadController;
use App\Http\Controllers\Ong\PanelOngController;
use App\Http\Controllers\Ong\PostulanteController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\Voluntario\PostulacionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [InicioController::class, 'inicio'])->name('inicio');
Route::get('/actividades', [ActividadPublicaController::class, 'index'])->name('actividades.index');
Route::get('/actividades/{actividad}', [ActividadPublicaController::class, 'show'])->name('actividades.show');
Route::view('/acerca', 'acerca')->name('acerca');

/*
|--------------------------------------------------------------------------
| Autenticación (solo invitados)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AutenticacionController::class, 'registrar'])->middleware('throttle:10,1');
    Route::get('/login', [AutenticacionController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AutenticacionController::class, 'iniciarSesion']);
});

/*
|--------------------------------------------------------------------------
| Rutas para usuarios autenticados
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AutenticacionController::class, 'cerrarSesion'])->name('logout');
    Route::get('/panel', [InicioController::class, 'panel'])->name('panel');

    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'cambiarPassword'])->name('perfil.password');

    /* ----- Voluntario ----- */
    Route::middleware('rol:voluntario')->prefix('voluntario')->name('voluntario.')->group(function () {
        Route::get('/postulaciones', [PostulacionController::class, 'index'])->name('postulaciones');
        Route::post('/actividades/{actividad}/postular', [PostulacionController::class, 'store'])->name('postular');
        Route::delete('/postulaciones/{postulacion}', [PostulacionController::class, 'destroy'])->name('postulaciones.destroy');
        Route::get('/constancia', [PostulacionController::class, 'constancia'])->name('constancia');
    });

    /* ----- Organización (ONG) ----- */
    Route::middleware('rol:ong')->prefix('ong')->name('ong.')->group(function () {
        Route::get('/', [PanelOngController::class, 'dashboard'])->name('dashboard');
        Route::get('/organizacion', [PanelOngController::class, 'editarOrganizacion'])->name('organizacion.edit');
        Route::put('/organizacion', [PanelOngController::class, 'guardarOrganizacion'])->name('organizacion.update');

        Route::resource('actividades', ActividadController::class)
            ->parameters(['actividades' => 'actividad'])
            ->except(['index', 'show']);

        Route::get('/actividades/{actividad}/postulantes', [PostulanteController::class, 'index'])->name('postulantes.index');
        Route::patch('/actividades/{actividad}/postulantes/{postulacion}', [PostulanteController::class, 'update'])->name('postulantes.update');
    });

    /* ----- Administrador ----- */
    Route::middleware('rol:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/organizaciones', [AdminController::class, 'organizaciones'])->name('organizaciones');
        Route::patch('/organizaciones/{organizacion}/verificar', [AdminController::class, 'verificar'])->name('organizaciones.verificar');
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
        Route::patch('/usuarios/{usuario}/estado', [AdminController::class, 'cambiarEstadoUsuario'])->name('usuarios.estado');

        Route::resource('categorias', CategoriaController::class)
            ->parameters(['categorias' => 'categoria'])
            ->except(['create', 'show']);
    });
});
