<?php

namespace App\Enums;

enum SexoMascota: string
{
    case Macho = 'macho';
    case Hembra = 'hembra';
    case Desconocido = 'desconocido';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Macho => 'Macho',
            self::Hembra => 'Hembra',
            self::Desconocido => 'Desconocido',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Macho => '♂️',
            self::Hembra => '♀️',
            self::Desconocido => '❓',
        };
    }
}
