<?php

namespace App\Enums;

enum EstadoReporte: string
{
    case Activo = 'activo';
    case Resuelto = 'resuelto';
    case Cerrado = 'cerrado';
    case Cancelado = 'cancelado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Activo => 'Buscando Activamente',
            self::Resuelto => 'Encontrada',
            self::Cerrado => 'Caso Cerrado',
            self::Cancelado => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Activo => 'yellow',
            self::Resuelto => 'green',
            self::Cerrado => 'gray',
            self::Cancelado => 'gray',
        };
    }
}
