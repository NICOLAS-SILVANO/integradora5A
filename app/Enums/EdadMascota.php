<?php

namespace App\Enums;

enum EdadMascota: string
{
    case Cachorro = 'cachorro';
    case Joven = 'joven';
    case Adulto = 'adulto';
    case Senior = 'senior';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Cachorro => 'Cachorro',
            self::Joven => 'Joven',
            self::Adulto => 'Adulto',
            self::Senior => 'Senior',
        };
    }

    public function rangoEdad(): string
    {
        return match ($this) {
            self::Cachorro => '0-1 año',
            self::Joven => '1-3 años',
            self::Adulto => '3-8 años',
            self::Senior => 'Más de 8 años',
        };
    }
}
