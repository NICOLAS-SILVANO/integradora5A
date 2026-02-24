<?php

namespace App\Enums;

enum UserStatus: string
{
    case Activo = 'activo';
    case Suspendido = 'suspendido';
    case Inactivo = 'inactivo';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Activo => 'Activo',
            self::Suspendido => 'Suspendido',
            self::Inactivo => 'Inactivo',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Activo => 'green',
            self::Suspendido => 'red',
            self::Inactivo => 'gray',
        };
    }
}
