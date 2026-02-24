<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarPerfilSolicitud extends FormRequest
{
    /**
     * Determinar si el usuario está autorizado para hacer esta solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtener las reglas de validación que aplican a la solicitud.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $idUsuario = $this->user()->id_usuario;

        return [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['nullable', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:15', 'regex:/^[0-9\s\-\+\(\)]+$/'],
            'correo_electronico' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('usuarios', 'correo_electronico')->ignore($idUsuario, 'id_usuario'),
            ],
        ];
    }

    /**
     * Obtener los mensajes de error personalizados para la validación.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'nombres.max' => 'El nombre no puede tener más de 100 caracteres.',
            'apellidos.max' => 'Los apellidos no pueden tener más de 100 caracteres.',
            'telefono.max' => 'El teléfono no puede tener más de 15 caracteres.',
            'telefono.regex' => 'El formato del teléfono no es válido.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email' => 'El correo electrónico debe ser válido.',
            'correo_electronico.unique' => 'Este correo electrónico ya está en uso.',
            'correo_electronico.max' => 'El correo electrónico no puede tener más de 150 caracteres.',
        ];
    }
}
