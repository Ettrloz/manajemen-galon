<?php

namespace App\Enums;

enum TransaksiStatus: string
{
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Selesai => 'Selesai',
            self::Batal => 'Batal',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Selesai => 'bg-emerald-100 text-emerald-700',
            self::Batal => 'bg-red-100 text-red-700',
        };
    }
}
