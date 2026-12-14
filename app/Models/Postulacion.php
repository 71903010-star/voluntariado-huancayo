<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Postulación de un voluntario a una actividad.
 * Los campos "estado" y "horas" solo los modifica la ONG dueña de la actividad.
 */
class Postulacion extends Model
{
    protected $table = 'postulaciones';

    protected $fillable = ['motivacion'];

    protected function casts(): array
    {
        return ['horas' => 'float'];
    }

    public const ESTADOS = [
        'pendiente' => ['texto' => 'Pendiente', 'color' => 'warning'],
        'aceptada' => ['texto' => 'Aceptada', 'color' => 'success'],
        'rechazada' => ['texto' => 'Rechazada', 'color' => 'secondary'],
        'asistio' => ['texto' => 'Asistió', 'color' => 'primary'],
    ];

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function voluntario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
