<?php

namespace App\Enums;

enum EventRegistrationStatus: string
{
    case Registered = 'registered';
    case Attended = 'attended';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Terdaftar',
            self::Attended => 'Hadir',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Registered => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            self::Attended => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::Cancelled => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        };
    }
}
