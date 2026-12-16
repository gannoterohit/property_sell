<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class BrokerActive
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        if ($user->role !== 'broker') {
            return $next($request);
        }

        if (!$user->isBrokerApproved()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'success' => false,
                    'message' => 'Your broker account must be approved and active.',
                ], 403);
            }
            return redirect()->route('agent.dashboard')
                ->with('error', 'Your broker account must be approved and active before you can manage properties.');
        }

        return $next($request);
    }
}
