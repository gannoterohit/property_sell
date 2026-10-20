<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RejectBlockedUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user() ?? Auth::user();
        if (!$user || !$user->is_blocked) {
            return $next($request);
        }

        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        Auth::logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status'  => 'error',
                'success' => false,
                'message' => 'Your account has been blocked. Please contact support.',
                'data'    => null,
            ], 403);
        }

        return redirect()->route('login')->with('status', 'Your account has been blocked. Please contact support.');
    }
}
