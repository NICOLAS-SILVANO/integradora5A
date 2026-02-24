<?php

namespace App\Enums;

enum EspecieMascota: string
{
    case Perro = 'perro';
    case Gato = 'gato';
    case Otro = 'otro';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Perro => 'Perro',
            self::Gato => 'Gato',
            self::Otro => 'Otro',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Perro => '🐕',
            self::Gato => '🐈',
            self::Otro => '🐾',
        };
    }
}
