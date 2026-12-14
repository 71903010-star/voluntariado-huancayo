<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paginación con estilos de Bootstrap 5.
        Paginator::useBootstrapFive();

        // Fechas en español ("sábado 20 de diciembre").
        Carbon::setLocale('es');

        // En desarrollo, lanza un error si se intenta asignar un campo que no
        // está en $fillable (ayuda a detectar intentos de asignación masiva).
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());
    }
}
