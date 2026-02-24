<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName() . ' ' . fake()->lastName(),
            'telefono' => fake()->numerify('##########'),
            'correo_electronico' => fake()->unique()->safeEmail(),
            'contraseña' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'tipo_usuario' => 'normal',
            'estado' => 'activo',
            'terminos_aceptados' => true,
            'terminos_aceptados_en' => now(),
            'fecha_registro' => now(),
            'fecha_actualizacion' => now(),
        ];
    }
}