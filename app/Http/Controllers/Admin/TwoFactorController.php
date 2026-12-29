<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Setting;
use App\Models\TwoFactorAuth;
use App\Support\Totp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function setup(Request $request): View
    {
        $user = $request->user();
        $twoFactor = TwoFactorAuth::firstOrCreate(
            ['user_id' => $user->id],
            ['secret' => Totp::generateSecret(), 'is_enabled' => false]
        );

        // Re-enable edge case: row exists but secret is null
        if (!$twoFactor->is_enabled && empty($twoFactor->secret)) {
            $twoFactor->update(['secret' => Totp::generateSecret()]);
            $twoFactor->refresh();
        }

        $issuer = Setting::get('website_name', config('app.name', 'ApnaNest'));
        $qrUri = !$twoFactor->is_enabled && $twoFactor->secret
            ? Totp::makeQrUri($issuer, (string) $user->email, $twoFactor->secret)
            : null;
        $newRecoveryCodes = session('2fa_new_recovery_codes', []);
        $recoveryCount = is_array($twoFactor->recovery_codes) ? count($twoFactor->recovery_codes) : 0;

        return view('admin.2fa.setup', compact('twoFactor', 'qrUri', 'issuer', 'newRecoveryCodes', 'recoveryCount'));
    }

    public function enable(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:12'],
            'generate_recovery_codes' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $twoFactor = TwoFactorAuth::where('user_id', $user->id)->first();

        if (!$twoFactor || empty($twoFactor->secret)) {
            return redirect()->route('admin.2fa.setup')->withErrors([
                'code' => 'Two-factor setup expired. Please scan the new QR code and try again.',
            ]);
        }

        if (!Totp::verifyCode($twoFactor->secret, $validated['code'])) {
            return redirect()->route('admin.2fa.setup')->withErrors([
                'code' => 'Invalid 6-digit verification code. Check your authenticator app clock and try again.',
            ]);
        }

        $recoveryCodes = null;
        if ($request->boolean('generate_recovery_codes')) {
            $recoveryCodes = Totp::generateRecoveryCodes(8);
        }

        $twoFactor->update([
            'is_enabled' => true,
            'recovery_codes' => $recoveryCodes,
            'enabled_at' => now(),
        ]);

        // Prevent immediate redirect/logout loop after enabling
        $request->session()->put('2fa_verified.' . $user->id, true);
        $request->session()->forget('2fa_user_id');

        $this->logActivity($request, '2fa.enabled', 'Enabled Two-Factor Authentication');

        $redirect = redirect()->route('admin.2fa.setup')
            ->with('success', 'Two-Factor Authentication is now enabled for your account.');

        if ($recoveryCodes) {
            $redirect->with('2fa_new_recovery_codes', $recoveryCodes);
        }

        return $redirect;
    }

    public function verify(Request $request): RedirectResponse|View
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            return redirect()->route('admin.login-access');
        }

        $twoFactor = TwoFactorAuth::where('user_id', $user->id)->first();
        if (!$twoFactor || !$twoFactor->is_enabled) {
            $request->session()->put('2fa_verified.' . $user->id, true);
            $request->session()->forget('2fa_user_id');
            return redirect()->route('admin.dashboard');
        }

        if ($request->session()->get('2fa_verified.' . $user->id, false)) {
            return redirect()->route('admin.dashboard');
        }

        $hasRecoveryCodes = is_array($twoFactor->recovery_codes) && count($twoFactor->recovery_codes) > 0;

        return view('auth.admin-2fa-verify', compact('hasRecoveryCodes'));
    }

    public function verifySubmit(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['nullable', 'string', 'max:12'],
            'recovery_code' => ['nullable', 'string', 'max:32'],
        ]);

        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            return redirect()->route('admin.login-access');
        }

        $twoFactor = TwoFactorAuth::where('user_id', $user->id)->first();
        if (!$twoFactor || !$twoFactor->is_enabled) {
            $request->session()->put('2fa_verified.' . $user->id, true);
            $request->session()->forget('2fa_user_id');
            return redirect()->route('admin.dashboard');
        }

        $totpInput = trim((string) $request->input('code', ''));
        $recoveryInput = strtoupper(trim((string) $request->input('recovery_code', '')));
        $verified = false;
        $usedRecovery = false;

        if ($totpInput !== '' && Totp::verifyCode($twoFactor->secret, $totpInput)) {
            $verified = true;
        } elseif ($recoveryInput !== '' && is_array($twoFactor->recovery_codes)) {
            $remaining = [];
            foreach ($twoFactor->recovery_codes as $storedCode) {
                if (!$usedRecovery && hash_equals(strtoupper(trim((string) $storedCode)), $recoveryInput)) {
                    $usedRecovery = true;
                    $verified = true;
                    continue;
                }
                $remaining[] = $storedCode;
            }
            if ($usedRecovery) {
                $twoFactor->update(['recovery_codes' => array_values($remaining)]);
            }
        }

        if (!$verified) {
            return back()->withErrors([
                'code' => 'Invalid verification code or recovery code. Please try again.',
            ]);
        }

        $request->session()->forget('2fa_user_id');
        $request->session()->put('2fa_verified.' . $user->id, true);
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        $this->logActivity(
            $request,
            $usedRecovery ? '2fa.verified_recovery' : '2fa.verified',
            $usedRecovery ? 'Verified admin 2FA using one-time recovery code' : 'Verified admin 2FA using authenticator app'
        );

        return redirect()->intended(route('admin.dashboard'));
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
        ]);

        $user = $request->user();
        if (!Hash::check($request->input('current_password'), (string) $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $twoFactor = TwoFactorAuth::where('user_id', $user->id)->first();
        if ($twoFactor) {
            $twoFactor->update([
                'is_enabled' => false,
                'secret' => null,
                'recovery_codes' => null,
                'enabled_at' => null,
            ]);
        }

        $request->session()->forget('2fa_verified.' . $user->id);
        $request->session()->forget('2fa_user_id');

        $this->logActivity($request, '2fa.disabled', 'Disabled Two-Factor Authentication');

        return redirect()->route('admin.2fa.setup')
            ->with('success', 'Two-Factor Authentication has been disabled.');
    }

    private function logActivity(Request $request, string $action, string $description): void
    {
        try {
            if (Schema::hasTable('admin_activity_logs') && Auth::check()) {
                AdminActivityLog::create([
                    'actor_id' => Auth::id(),
                    'action' => $action,
                    'description' => $description,
                    'route_name' => (string) $request->route()?->getName(),
                    'method' => $request->method(),
                    'subject_type' => TwoFactorAuth::class,
                    'subject_id' => Auth::id(),
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 250),
                ]);
            }
        } catch (\Throwable $e) {
            // Do not interrupt 2FA flow if activity log write fails
        }
    }
}
