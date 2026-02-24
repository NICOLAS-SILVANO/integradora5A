<?php

namespace App\Enums;

enum EstadoMascota: string
{
    case Registrada = 'registrada';
    case Perdida = 'perdida';
    case Encontrada = 'encontrada';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Registrada => 'En Casa',
            self::Perdida => 'Perdida',
            self::Encontrada => 'Encontrada',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Registrada => 'green',
            self::Perdida => 'red',
            self::Encontrada => 'blue',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Registrada => '🏠',
            self::Perdida => '🔍',
            self::Encontrada => '✅',
        };
    }
}
