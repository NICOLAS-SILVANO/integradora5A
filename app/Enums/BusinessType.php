<?php

namespace App\Enums;

enum BusinessType: string
{
    case Veterinaria = 'veterinaria';
    case TiendaMascotas = 'tienda_mascotas';
    case Refugio = 'refugio';
    case Paseador = 'paseador';
    case HotelGuarderia = 'hotel_guarderia';
    case EsteticaCanina = 'estetica_canina';
    case Adiestramiento = 'adiestramiento';
    case Otro = 'otro';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Veterinaria => 'Veterinaria',
            self::TiendaMascotas => 'Tienda de Mascotas',
            self::Refugio => 'Refugio',
            self::Paseador => 'Paseador de Perros',
            self::HotelGuarderia => 'Hotel/Guardería',
            self::EsteticaCanina => 'Estética Canina',
            self::Adiestramiento => 'Adiestramiento',
            self::Otro => 'Otro',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Veterinaria => '🏥',
            self::TiendaMascotas => '🏪',
            self::Refugio => '🏠',
            self::Paseador => '🚶',
            self::HotelGuarderia => '🏨',
            self::EsteticaCanina => '✂️',
            self::Adiestramiento => '🎓',
            self::Otro => '📋',
        };
    }
}
