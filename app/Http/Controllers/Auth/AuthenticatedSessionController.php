<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminLoginHistory;
use App\Models\TwoFactorAuth;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function adminAccess(Request $request): RedirectResponse|View
    {
        if (Auth::guard('web')->check() && Auth::user()?->role === 'admin') {
            $user = Auth::user();
            if (Schema::hasTable('two_factor_auth')) {
                $tf = TwoFactorAuth::where('user_id', $user->id)->first();
                if ($tf && $tf->is_enabled && !$request->session()->get('2fa_verified.' . $user->id, false)) {
                    return redirect()->route('admin.2fa.verify');
                }
            }
            return redirect()->route('admin.dashboard');
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.admin-login');
    }

    public function adminAuthenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || $user->role !== 'admin' || !Hash::check($credentials['password'], (string) $user->password)) {
            AdminLoginHistory::create([
                'user_id' => $user?->id,
                'email' => (string) $credentials['email'],
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
                'status' => 'failed',
                'failure_reason' => !$user ? 'Account not found' : ($user->role !== 'admin' ? 'Not an admin account' : 'Invalid password'),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.',
            ]);
        }

        if (!$user->is_staff_active || $user->is_blocked) {
            AdminLoginHistory::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
                'status' => 'blocked',
                'failure_reason' => $user->is_blocked ? 'Account is blocked' : 'Staff account disabled',
            ]);

            throw ValidationException::withMessages([
                'email' => 'This account is inactive. Contact the super admin.',
            ]);
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget('2fa_verified.' . $user->id);
        $request->session()->put('admin_logged_in_at', now()->timestamp);
        $user->forceFill(['last_admin_login_at' => now()])->save();

        AdminLoginHistory::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'status' => 'success',
        ]);

        if (Schema::hasTable('two_factor_auth')) {
            $twoFactor = TwoFactorAuth::where('user_id', $user->id)->first();
            if ($twoFactor && $twoFactor->is_enabled) {
                $request->session()->put('2fa_user_id', $user->id);
                return redirect()->route('admin.2fa.verify');
            }
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('home', ['auth' => 'login']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        Auth::guard('web')->logout();
        if ($userId) {
            $request->session()->forget('2fa_verified.' . $userId);
        }
        $request->session()->forget('2fa_user_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
