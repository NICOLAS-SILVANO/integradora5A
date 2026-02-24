<?php

namespace App\Enums;

enum TamanoMascota: string
{
    case Pequeno = 'pequeno';
    case Mediano = 'mediano';
    case Grande = 'grande';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Pequeno => 'Pequeño',
            self::Mediano => 'Mediano',
            self::Grande => 'Grande',
        };
    }

    public function descripcion(): string
    {
        return match ($this) {
            self::Pequeno => 'Hasta 10 kg',
            self::Mediano => '10-25 kg',
            self::Grande => 'Más de 25 kg',
        };
    }
}
