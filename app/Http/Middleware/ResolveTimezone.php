<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTimezone
{
    /**
     * Tentukan zona waktu tampilan secara otomatis dari cookie perangkat pengguna,
     * lalu fallback ke zona waktu akun atau zona waktu aplikasi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $timezone = $request->cookie('resiku_timezone');

        if (! $this->isValidTimezone($timezone)) {
            $timezone = $request->user()?->timezone;
        }

        if (! $this->isValidTimezone($timezone)) {
            $timezone = config('app.timezone', 'Asia/Makassar');
        }

        app()->instance('resiku.timezone', $timezone);

        return $next($request);
    }

    private function isValidTimezone(mixed $timezone): bool
    {
        return is_string($timezone) && in_array($timezone, timezone_identifiers_list(), true);
    }
}
