<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validación del formulario de registro.
 * Solo se permite registrarse como "voluntario" u "ong";
 * el rol "admin" nunca se puede elegir desde el formulario.
 */
class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'telefono' => ['nullable', 'regex:/^9\d{8}$/'],
            'distrito' => ['required', Rule::in(config('huancayo.distritos'))],
            'rol' => ['required', Rule::in(['voluntario', 'ong'])],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'acepta_terminos' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'telefono.regex' => 'Ingresa un celular válido de 9 dígitos que empiece con 9.',
            'acepta_terminos.accepted' => 'Debes aceptar el uso responsable de tus datos.',
        ];
    }
}
