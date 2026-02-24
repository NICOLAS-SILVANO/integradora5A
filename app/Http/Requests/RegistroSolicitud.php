<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegistroSolicitud extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:15', 'regex:/^[0-9]{10,15}$/'],
            'correo_electronico' => ['required', 'string', 'email', 'max:150', 'unique:usuarios,correo_electronico'],
            'contraseña' => ['required', 'string', 'confirmed', Password::defaults()],
            'foto_perfil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'terminos_aceptados' => ['required', 'accepted'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'nombres.max' => 'El nombre no debe exceder 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no deben exceder 100 caracteres.',
            'telefono.max' => 'El teléfono no debe exceder 15 caracteres.',
            'telefono.regex' => 'El teléfono debe contener entre 10 y 15 dígitos.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email' => 'El correo electrónico debe ser una dirección válida.',
            'correo_electronico.unique' => 'Este correo electrónico ya está registrado.',
            'contraseña.required' => 'La contraseña es obligatoria.',
            'contraseña.confirmed' => 'Las contraseñas no coinciden.',
            'foto_perfil.image' => 'El archivo debe ser una imagen.',
            'foto_perfil.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'foto_perfil.max' => 'La imagen no debe exceder 2MB.',
            'terminos_aceptados.required' => 'Debes leer y aceptar toda la documentación legal (Términos y Condiciones, Política de Privacidad, Política de Cookies y Aviso Legal) para poder registrarte.',
            'terminos_aceptados.accepted' => 'Debes leer y aceptar toda la documentación legal para poder registrarte.',
        ];
    }
}
