<?php

namespace App\Http\Controllers;

use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            return redirect()->route('login')->with('status', 'Invalid social login provider.');
        }

        $enabledKey = $provider . '_login_enabled';
        if (!filter_var(\App\Models\Setting::get($enabledKey, '0'), FILTER_VALIDATE_BOOLEAN)) {
            return redirect()->route('login')->with('status', ucfirst($provider) . ' login is currently disabled.');
        }

        $clientId = \App\Models\Setting::get($provider . '_client_id');
        $clientSecret = \App\Models\Setting::get($provider . '_client_secret');
        $redirectUrl = \App\Models\Setting::get($provider . '_redirect_url');

        if (!$clientId || !$clientSecret || !$redirectUrl) {
            return redirect()->route('login')->with('status', ucfirst($provider) . ' login is not configured properly.');
        }

        config(['services.' . $provider => [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect' => $redirectUrl,
        ]]);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            return redirect()->route('login')->with('status', 'Invalid social login provider.');
        }

        $enabledKey = $provider . '_login_enabled';
        if (!filter_var(\App\Models\Setting::get($enabledKey, '0'), FILTER_VALIDATE_BOOLEAN)) {
            return redirect()->route('login')->with('status', ucfirst($provider) . ' login is currently disabled.');
        }

        $clientId = \App\Models\Setting::get($provider . '_client_id');
        $clientSecret = \App\Models\Setting::get($provider . '_client_secret');
        $redirectUrl = \App\Models\Setting::get($provider . '_redirect_url');

        if (!$clientId || !$clientSecret || !$redirectUrl) {
            return redirect()->route('login')->with('status', ucfirst($provider) . ' login is not configured properly.');
        }

        config(['services.' . $provider => [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect' => $redirectUrl,
        ]]);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('status', 'Social login failed. Please try again.');
        }

        if (empty($socialUser->email)) {
            return redirect()->route('login')->with('status', 'Email is required for social login. Please enable email access from your account.');
        }

        $socialAccount = SocialAccount::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if ($socialAccount && $socialAccount->user) {
            $user = $socialAccount->user;
        } else {
            if ($socialAccount && !$socialAccount->user) {
                $socialAccount->delete();
            }

            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'User',
                    'email' => $socialUser->getEmail(),
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'user',
                    'avatar' => $socialUser->getAvatar() ?: null,
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                ]);
                \App\Services\NotificationService::notifyWelcome($user);
            } else {
                if ($user->is_blocked) {
                    return redirect()->route('login')->with('status', 'Your account has been blocked. Please contact support.');
                }
                if ($user->role === 'admin') {
                    return redirect()->route('login')->with('status', 'Administrators must use the admin login page.');
                }
                if ($user->role === 'owner' && !\App\Models\Setting::isOwnerModuleEnabled()) {
                    return redirect()->route('login')->with('status', 'Owner access is currently unavailable.');
                }
                if ($user->role === 'broker' && !\App\Models\Setting::isBrokerModuleEnabled()) {
                    return redirect()->route('login')->with('status', 'Broker access is currently unavailable.');
                }
                if ($user->role === 'colony_owner' && (!\App\Models\Setting::isColoniesEnabled() || !\App\Models\Setting::isColonyOwnerModuleEnabled())) {
                    return redirect()->route('login')->with('status', 'Colony Owner access is currently unavailable.');
                }

                $userUpdate = [
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                ];
                if (!$user->email_verified_at) {
                    $userUpdate['email_verified_at'] = now();
                }
                $user->update($userUpdate);
            }

            SocialAccount::create([
                'user_id' => $user->id,
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'avatar' => $socialUser->getAvatar(),
            ]);
        }

        if (!$user) {
            return redirect()->route('login')->with('status', 'Unable to authenticate social user.');
        }

        if ($user->is_blocked) {
            return redirect()->route('login')->with('status', 'Your account has been blocked. Please contact support.');
        }

        if ($user->role === 'admin') {
            return redirect()->route('login')->with('status', 'Administrators must use the admin login page.');
        }

        if ($user->role === 'owner' && !\App\Models\Setting::isOwnerModuleEnabled()) {
            return redirect()->route('login')->with('status', 'Owner access is currently unavailable.');
        }
        if ($user->role === 'broker' && !\App\Models\Setting::isBrokerModuleEnabled()) {
            return redirect()->route('login')->with('status', 'Broker access is currently unavailable.');
        }
        if ($user->role === 'colony_owner' && (!\App\Models\Setting::isColoniesEnabled() || !\App\Models\Setting::isColonyOwnerModuleEnabled())) {
            return redirect()->route('login')->with('status', 'Colony Owner access is currently unavailable.');
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return match ($user->role) {
            'broker' => redirect()->route('agent.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            'colony_owner' => redirect()->route('colony-owner.dashboard'),
            default => redirect()->intended(route('home')),
        };
    }
}
