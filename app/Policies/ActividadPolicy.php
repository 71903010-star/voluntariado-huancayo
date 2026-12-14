<?php

namespace App\Policies;

use App\Models\Actividad;
use App\Models\User;

/**
 * Reglas de autorización sobre actividades.
 * Una ONG solo puede editar o eliminar SUS propias actividades,
 * aunque intente cambiar el ID en la URL (protección contra IDOR).
 */
class ActividadPolicy
{
    public function create(User $user): bool
    {
        return $user->esOng() && $user->organizacion !== null;
    }

    public function update(User $user, Actividad $actividad): bool
    {
        return $user->esOng()
            && (int) $user->organizacion?->id === (int) $actividad->organizacion_id;
    }

    public function delete(User $user, Actividad $actividad): bool
    {
        return $this->update($user, $actividad);
    }

    /** Gestionar postulantes = ser la ONG dueña de la actividad. */
    public function gestionarPostulantes(User $user, Actividad $actividad): bool
    {
        return $this->update($user, $actividad);
    }
}
