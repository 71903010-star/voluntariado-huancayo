<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Categoría de voluntariado (Educación, Salud, Medio ambiente, ...).
 */
class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'icono', 'descripcion'];

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }
}
