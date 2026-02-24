<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Usuario = 'usuario';
    case Comercial = 'comercial';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Usuario => 'Usuario',
            self::Comercial => 'Comercial',
        };
    }

    public function puedeAccederDashboardComercial(): bool
    {
        return $this === self::Comercial || $this === self::Admin;
    }

    public function esAdmin(): bool
    {
        return $this === self::Admin;
    }
}
