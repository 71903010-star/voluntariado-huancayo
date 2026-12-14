<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modelo de usuario.
 *
 * Seguridad: el campo "rol" NO está en $fillable para impedir que un
 * usuario cambie su propio rol enviando datos manipulados (asignación masiva).
 * El rol se asigna de forma explícita en el controlador de registro.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROL_ADMIN = 'admin';
    public const ROL_ONG = 'ong';
    public const ROL_VOLUNTARIO = 'voluntario';

    protected $fillable = ['name', 'email', 'password', 'telefono', 'distrito'];

    protected $hidden = ['password', 'remember_token'];

    /** Valores por defecto (iguales a los de la migración). */
    protected $attributes = [
        'rol' => self::ROL_VOLUNTARIO,
        'activo' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // se guarda con bcrypt automáticamente
            'activo' => 'boolean',
        ];
    }

    /* ---------- Relaciones ---------- */

    /** Organización que administra (solo usuarios con rol "ong"). */
    public function organizacion(): HasOne
    {
        return $this->hasOne(Organizacion::class);
    }

    /** Postulaciones realizadas (solo usuarios con rol "voluntario"). */
    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /* ---------- Ayudantes de rol ---------- */

    public function esAdmin(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    public function esOng(): bool
    {
        return $this->rol === self::ROL_ONG;
    }

    public function esVoluntario(): bool
    {
        return $this->rol === self::ROL_VOLUNTARIO;
    }

    /** Total de horas de voluntariado con asistencia confirmada. */
    public function horasAcumuladas(): float
    {
        return (float) $this->postulaciones()->where('estado', 'asistio')->sum('horas');
    }
}
