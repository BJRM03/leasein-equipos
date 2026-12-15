<?php

namespace App\Enums;

enum EstadoEquipo: string
{
    case Disponible = 'disponible';
    case Alquilado = 'alquilado';
    case EnMantenimiento = 'mantenimiento';
    case DeBaja = 'de_baja';

    public function label(): string
    {
        return match ($this) {
            self::Disponible => 'Disponible',
            self::Alquilado => 'Alquilado',
            self::EnMantenimiento => 'En mantenimiento',
            self::DeBaja => 'De baja',
        };
    }
}
