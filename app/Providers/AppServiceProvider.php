<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        $tooMany = fn (string $message) => fn (Request $request, array $headers) => back()
            ->withInput($request->except('password', 'password_confirmation'))
            ->with('error', $message);

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by(Str::lower((string) $request->input('username')).'|'.$request->ip())
            ->response($tooMany('Terlalu banyak percobaan masuk. Tunggu sebentar lalu coba lagi.')));

        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(10)
            ->by($request->ip())
            ->response($tooMany('Terlalu banyak pendaftaran dari jaringan ini. Coba lagi sebentar lagi.')));

        RateLimiter::for('checkout', fn (Request $request) => Limit::perMinute(10)
            ->by($request->user()?->id ?: $request->ip())
            ->response($tooMany('Terlalu banyak permintaan checkout. Tunggu sebentar.')));

        RateLimiter::for('gacha-draw', fn (Request $request) => Limit::perMinute(10)
            ->by($request->user()?->id ?: $request->ip())
            ->response($tooMany('Altar gacha sedang panas. Tunggu sebentar sebelum menarik lagi.')));
    }
}
