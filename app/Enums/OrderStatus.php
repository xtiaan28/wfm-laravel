<?php

namespace App\Enums;

enum OrderStatus: int
{
    case REGISTERED = 0;
    case ASSIGNED = 5;
    case EXECUTING = 6;

    public function label(): string
    {
        return match ($this) {
            self::REGISTERED => 'Registrada',
            self::ASSIGNED => 'Asignada',
            self::EXECUTING => 'Ejecutando',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::REGISTERED => 'bg-slate-100 text-slate-700',
            self::ASSIGNED => 'bg-blue-50 text-blue-700',
            self::EXECUTING => 'bg-orange-50 text-orange-700',
        };
    }
}
