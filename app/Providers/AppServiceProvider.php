<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dynamically load mail configuration from database for both Web and Queue
        \App\Models\Setting::setMailConfig();

        if (!\App::runningInConsole() && app()->environment('local')) {
            \Config::set('app.url', \Request::root());
            \Config::set('filesystems.disks.public.url', \Request::root() . '/storage');
        }

        // Custom Rate Limiting for Security
        // strict_otp: Composite key = IP + identifier (phone or email).
        // Prevents rotating-IP bots from flooding a single user's number while
        // keeping shared/office IPs unaffected for other users.
        \Illuminate\Support\Facades\RateLimiter::for('strict_otp', function (\Illuminate\Http\Request $request) {
            // Normalise identifier: strip everything except digits for phone, lower-case for email
            $raw        = $request->input('phone', $request->input('email', $request->input('identifier', '')));
            $identifier = filter_var($raw, FILTER_VALIDATE_EMAIL)
                ? strtolower(trim($raw))
                : preg_replace('/[^0-9]/', '', $raw);

            $compositeKey = $request->ip() . '|otp|' . ($identifier ?: 'anonymous');

            $response = function () use ($request) {
                $message = 'Too many OTP requests. Please wait 1 minute before trying again.';
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['status' => 'error', 'success' => false, 'message' => $message, 'data' => null, 'errors' => (object)[]], 429);
                }
                return back()->withErrors(['otp' => $message])->withInput();
            };

            return [
                // 3 per minute per composite key (specific user + IP)
                \Illuminate\Cache\RateLimiting\Limit::perMinute(3)->by($compositeKey)->response($response),
                // Hard cap: 10 OTP sends per identifier per hour regardless of IP
                \Illuminate\Cache\RateLimiting\Limit::perHour(10)->by('otp_hour|' . ($identifier ?: 'anonymous'))->response($response),
            ];
        });

        // strict_login: Composite key = IP + email/phone to prevent credential stuffing.
        \Illuminate\Support\Facades\RateLimiter::for('strict_login', function (\Illuminate\Http\Request $request) {
            $raw        = $request->input('email', $request->input('phone', $request->input('identifier', '')));
            $identifier = strtolower(trim((string) $raw));
            $compositeKey = $request->ip() . '|login|' . ($identifier ?: 'anonymous');

            $response = function () use ($request) {
                $message = 'Too many login attempts. Please wait 5 minutes before trying again.';
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['status' => 'error', 'success' => false, 'message' => $message, 'data' => null, 'errors' => (object)[]], 429);
                }
                return back()->withErrors(['email' => $message])->withInput();
            };

            return \Illuminate\Cache\RateLimiting\Limit::perMinutes(5, 5)->by($compositeKey)->response($response);
        });

        \Illuminate\Support\Facades\RateLimiter::for('public_form', function (\Illuminate\Http\Request $request) {
            $response = function () use ($request) {
                $message = 'Too many requests. Please try again later.';
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['status' => 'error', 'success' => false, 'message' => $message, 'data' => null, 'errors' => (object)[]], 429);
                }
                return back()->withErrors(['form' => $message])->withInput();
            };

            return \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by($request->ip())->response($response);
        });
    }
}
