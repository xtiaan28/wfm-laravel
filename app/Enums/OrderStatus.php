<?php

namespace App\Enums;

enum OrderStatus: int
{
    case REGISTERED = 0;
    case ASSIGNED = 5;
    case EXECUTING = 6;
    case CLOSED = 8;
    case MOBILIZING = 19;

    public function label(): string
    {
        return match ($this) {
            self::REGISTERED => 'Registrada',
            self::ASSIGNED => 'Asignada',
            self::EXECUTING => 'Usuario ejecutando',
            self::CLOSED => 'Cerrada',
            self::MOBILIZING => 'Unidad movilizando',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::REGISTERED => 'bg-slate-100 text-slate-700',
            self::ASSIGNED => 'bg-blue-50 text-blue-700',
            self::EXECUTING => 'bg-orange-50 text-orange-700',
            self::CLOSED => 'bg-emerald-50 text-emerald-700',
            self::MOBILIZING => 'bg-violet-50 text-violet-700',
        };
    }
}
