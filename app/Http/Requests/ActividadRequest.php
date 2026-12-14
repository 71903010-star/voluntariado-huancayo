<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación para crear y editar actividades.
 * La autorización (que la actividad pertenezca a la ONG) se hace
 * en el controlador con ActividadPolicy.
 */
class ActividadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esOng() ?? false;
    }

    public function rules(): array
    {
        $esNueva = $this->isMethod('post');

        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'min:30', 'max:3000'],
            'requisitos' => ['nullable', 'string', 'max:1000'],
            'lugar' => ['required', 'string', 'max:150'],
            'distrito' => ['required', Rule::in(config('huancayo.distritos'))],
            // Una actividad nueva no puede tener fecha pasada.
            'fecha' => $esNueva ? ['required', 'date', 'after_or_equal:today'] : ['required', 'date'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'cupos' => ['required', 'integer', 'min:1', 'max:500'],
            'estado' => ['required', Rule::in(['publicada', 'cerrada', 'finalizada', 'cancelada'])],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ];
    }
}
