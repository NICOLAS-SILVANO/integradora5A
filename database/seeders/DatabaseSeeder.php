<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Usuario; // Cambiado a User
use Database\Factories\UserFactory as UserFactory;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Usuario::factory()->create([ // Usando User en lugar de UserFactory
            'nombres' => 'Usuario Prueba',
            'correo_electronico' => 'prueba@ejemplo.com',
        ]);
    }
}