<?php

namespace App\Enums;

enum AuthProvider: string
{
    case Local = 'local';
    case Google = 'google';
    case Facebook = 'facebook';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Local => 'Correo y Contraseña',
            self::Google => 'Google',
            self::Facebook => 'Facebook',
        };
    }

    public function esOAuth(): bool
    {
        return $this === self::Google || $this === self::Facebook;
    }
}
