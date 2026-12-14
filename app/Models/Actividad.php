<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Actividad de voluntariado publicada por una organización.
 */
class Actividad extends Model
{
    protected $table = 'actividades';

    protected $fillable = [
        'categoria_id', 'titulo', 'descripcion', 'requisitos', 'lugar',
        'distrito', 'fecha', 'hora_inicio', 'hora_fin', 'cupos', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cupos' => 'integer',
        ];
    }

    /* ---------- Relaciones ---------- */

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(Organizacion::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /* ---------- Scopes (consultas reutilizables) ---------- */

    /** Actividades visibles al público: publicadas, futuras y de ONGs verificadas. */
    public function scopeVisibles(Builder $query): Builder
    {
        return $query->where('estado', 'publicada')
            ->whereDate('fecha', '>=', now()->toDateString())
            ->whereHas('organizacion', fn ($q) => $q->where('verificada', true));
    }

    /* ---------- Lógica de negocio ---------- */

    /** Cupos ocupados = postulaciones aceptadas o con asistencia. */
    public function cuposOcupados(): int
    {
        return $this->postulaciones()->whereIn('estado', ['aceptada', 'asistio'])->count();
    }

    public function cuposDisponibles(): int
    {
        return max(0, $this->cupos - $this->cuposOcupados());
    }

    /** Duración de la actividad en horas (se usa como valor sugerido de horas). */
    public function duracionHoras(): float
    {
        $inicio = strtotime($this->hora_inicio);
        $fin = strtotime($this->hora_fin);

        return round(max(0, $fin - $inicio) / 3600, 1);
    }

    public function aceptaPostulaciones(): bool
    {
        return $this->estado === 'publicada'
            && $this->fecha->greaterThanOrEqualTo(today())
            && $this->cuposDisponibles() > 0;
    }
}
