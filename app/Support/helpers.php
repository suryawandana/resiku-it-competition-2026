<?php

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Auth;

if (! function_exists('user_timezone')) {
    /**
     * Zona waktu aktif pengguna (fallback ke zona waktu aplikasi).
     */
    function user_timezone(): string
    {
        $timezone = app()->bound('resiku.timezone') ? app('resiku.timezone') : null;

        if (! is_string($timezone) || ! in_array($timezone, timezone_identifiers_list(), true)) {
            $timezone = Auth::user()?->timezone;
        }

        return is_string($timezone) && in_array($timezone, timezone_identifiers_list(), true)
            ? $timezone
            : config('app.timezone', 'Asia/Makassar');
    }
}

if (! function_exists('user_time')) {
    /**
     * Format tanggal/waktu dalam zona waktu pengguna yang sedang login.
     */
    function user_time(CarbonInterface|DateTimeInterface|string|null $date, string $format = 'd M Y · H:i', string $fallback = '—'): string
    {
        if ($date === null || $date === '') {
            return $fallback;
        }

        $carbon = $date instanceof DateTimeInterface
            ? Carbon::instance($date)
            : Carbon::parse($date);

        return $carbon->setTimezone(user_timezone())->translatedFormat($format);
    }
}

if (! function_exists('user_time_input')) {
    /**
     * Format nilai input datetime-local sesuai zona waktu pengguna.
     */
    function user_time_input(CarbonInterface|DateTimeInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        $carbon = $date instanceof DateTimeInterface
            ? Carbon::instance($date)
            : Carbon::parse($date);

        return $carbon->setTimezone(user_timezone())->format('Y-m-d\TH:i');
    }
}

if (! function_exists('to_app_timezone')) {
    /**
     * Konversi input datetime lokal pengguna menjadi zona waktu penyimpanan aplikasi.
     */
    function to_app_timezone(string $dateTime): Carbon
    {
        return Carbon::parse($dateTime, user_timezone())->setTimezone(config('app.timezone'));
    }
}

if (! function_exists('user_timezone_label')) {
    /**
     * Singkatan zona waktu pengguna (WIB/WITA/WIT atau singkatan standar).
     */
    function user_timezone_label(?string $timezone = null): string
    {
        $timezone ??= user_timezone();

        return match ($timezone) {
            'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => (new DateTimeImmutable('now', new DateTimeZone($timezone)))->format('T'),
        };
    }
}

if (! function_exists('user_timezone_groups')) {
    /**
     * Daftar pilihan zona waktu dikelompokkan untuk form pengaturan.
     *
     * @return array<string, array<string, string>>
     */
    function user_timezone_groups(): array
    {
        $common = [
            'Asia/Jakarta' => 'WIB — Jakarta, Jawa, Sumatera, Kalimantan Barat & Tengah',
            'Asia/Pontianak' => 'WIB — Pontianak',
            'Asia/Makassar' => 'WITA — Bali, NTB, NTT, Sulawesi, Kalimantan Selatan & Timur',
            'Asia/Jayapura' => 'WIT — Maluku & Papua',
            'Asia/Singapore' => 'Singapura',
            'Asia/Kuala_Lumpur' => 'Malaysia',
            'Asia/Bangkok' => 'Thailand',
            'Asia/Tokyo' => 'Jepang',
            'Asia/Seoul' => 'Korea Selatan',
            'Asia/Shanghai' => 'Tiongkok',
            'Asia/Kolkata' => 'India',
            'Asia/Dubai' => 'Uni Emirat Arab',
            'Australia/Sydney' => 'Australia (Sydney)',
            'Europe/London' => 'Inggris',
            'Europe/Paris' => 'Eropa Tengah',
            'America/New_York' => 'Amerika Serikat (Timur)',
            'America/Los_Angeles' => 'Amerika Serikat (Barat)',
            'UTC' => 'UTC',
        ];

        $others = array_diff(timezone_identifiers_list(), array_keys($common));

        return [
            'Zona waktu umum' => $common,
            'Semua zona waktu' => array_combine($others, $others),
        ];
    }
}
