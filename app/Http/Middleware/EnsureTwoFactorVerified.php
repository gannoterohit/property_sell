<?php

namespace App\Http\Middleware;

use App\Models\TwoFactorAuth;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EnsureTwoFactorVerified
{
    private const WHITELIST = [
        'admin.2fa.verify',
        'admin.2fa.verify.submit',
        'logout',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            return $next($request);
        }

        $routeName = (string) $request->route()?->getName();
        if (in_array($routeName, self::WHITELIST, true)) {
            return $next($request);
        }

        if (!Schema::hasTable('two_factor_auth')) {
            return $next($request);
        }

        $twoFactor = TwoFactorAuth::where('user_id', $user->id)->first();
        if ($twoFactor && $twoFactor->is_enabled && !$request->session()->get('2fa_verified.' . $user->id, false)) {
            $request->session()->put('2fa_user_id', $user->id);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Two-factor authentication verification required.',
                    'redirect' => route('admin.2fa.verify'),
                ], 403);
            }

            return redirect()->route('admin.2fa.verify');
        }

        return $next($request);
    }
}
