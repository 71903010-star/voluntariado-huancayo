<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de los datos de una organización.
 */
class OrganizacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esOng() ?? false;
    }

    public function rules(): array
    {
        $organizacionId = $this->user()->organizacion?->id;

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'ruc' => ['nullable', 'digits:11', Rule::unique('organizaciones', 'ruc')->ignore($organizacionId)],
            'descripcion' => ['required', 'string', 'min:30', 'max:2000'],
            'direccion' => ['nullable', 'string', 'max:150'],
            'distrito' => ['required', Rule::in(config('huancayo.distritos'))],
            'telefono' => ['nullable', 'regex:/^9\d{8}$/'],
            'correo_contacto' => ['nullable', 'email', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'ruc.digits' => 'El RUC debe tener 11 dígitos.',
            'telefono.regex' => 'Ingresa un celular válido de 9 dígitos que empiece con 9.',
        ];
    }
}
