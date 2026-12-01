<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

final class Format
{
    public static function rupiah(int|float $amount): string
    {
        return 'Rp '.Number::format($amount, precision: 0, locale: 'id');
    }

    public static function tanggalPendek(Carbon|string|null $date): string
    {
        if ($date === null) {
            return '-';
        }

        return Carbon::parse($date)->translatedFormat('d M Y');
    }

    public static function tanggalLengkap(Carbon|string|null $date): string
    {
        if ($date === null) {
            return '-';
        }

        return Carbon::parse($date)->translatedFormat('d M Y, H:i');
    }

    public static function tanggalHariIni(): string
    {
        return now()->translatedFormat('l, d F Y');
    }

    public static function salam(): string
    {
        $hour = (int) now()->format('H');

        return match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    }

    public static function whatsapp(string $number): string
    {
        $digits = preg_replace('/\D/', '', $number) ?? '';
        $digits = ltrim($digits, '0');

        return 'https://wa.me/62'.$digits;
    }

    public static function initials(string $name): string
    {
        return Str::initials($name, capitalize: true);
    }
}
