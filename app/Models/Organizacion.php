<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Organización social registrada en la plataforma.
 * "verificada" solo puede cambiarla el administrador (no está en $fillable).
 */
class Organizacion extends Model
{
    protected $table = 'organizaciones';

    protected $fillable = [
        'nombre', 'ruc', 'descripcion', 'direccion',
        'distrito', 'telefono', 'correo_contacto',
    ];

    protected function casts(): array
    {
        return ['verificada' => 'boolean'];
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }
}
