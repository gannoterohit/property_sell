<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use App\Models\User;
use App\Support\ReferralReward;
use App\Models\Otp;
use App\Models\SocialAccount;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\PasswordReset;
use Laravel\Socialite\Facades\Socialite;

class ApiAuthController extends BaseApiController
{
    public function __construct(
        protected \App\Services\OtpAuthService $otpAuthService
    ) {}

    public function sendPasswordResetLink(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']]);
        $status = Password::sendResetLink(['email' => $data['email']]);

        if ($status !== Password::RESET_LINK_SENT) {
            return $this->sendError(__($status), ['email' => [__($status)]], 422);
        }

        return $this->sendSuccess([], __($status));
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $data,
            function (User $user) use ($data) {
                $user->forceFill([
                    'password' => Hash::make($data['password']),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return $this->sendError(__($status), ['email' => [__($status)]], 422);
        }

        return $this->sendSuccess([], __($status));
    }

    /**
     * Send OTP â€” works for all 3 modes (email / phone / both)
     */
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'nullable|email',
            'phone' => 'nullable|string|min:10|max:15',
            'role' => 'nullable|in:user,owner,broker,colony_owner',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        // Resolve identifier from input
        $email = $request->filled('email') ? strtolower((string) $request->email) : null;
        $phone = $request->filled('phone') ? preg_replace('/[^0-9+]/', '', (string) $request->phone) : null;

        if (!$email && !$phone) {
            return $this->sendError('Please provide your email or mobile number.', [], 422);
        }

        // Lookup user
        $existingUser = $this->otpAuthService->findUser($email, $phone);

        if ($request->input('context') === 'register') {
            $role = $request->input('role') ?: 'user';
            if ($role === 'owner' && !Setting::isOwnerModuleEnabled()) {
                return $this->sendError('Owner registration is currently unavailable.', [], 503);
            }
            if ($role === 'broker' && !Setting::isBrokerModuleEnabled()) {
                return $this->sendError('Broker registration is currently unavailable.', [], 503);
            }
            if ($role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
                return $this->sendError('Colony Owner registration is currently unavailable.', [], 503);
            }
            if ($role === 'user' && !Setting::isUserPanelEnabled()) {
                return $this->sendError('User panel registration is currently unavailable.', [], 503);
            }
            if ($existingUser && $existingUser->role !== $role) {
                $existingRoleLabel = match ($existingUser->role) {
                    'owner' => 'Property Owner',
                    'broker' => 'Broker / Agent',
                    'colony_owner' => 'Colony Owner',
                    'admin' => 'Administrator',
                    default => 'Customer',
                };
                return $this->sendError("This email or mobile number is already registered as a {$existingRoleLabel} account. Please log in or use a different email/number.", [], 422);
            }
        }

        if ($existingUser && $existingUser->is_blocked) {
            return $this->sendError('Your account has been blocked.', [], 403);
        }
        if ($existingUser && $existingUser->role === 'admin') {
            return $this->sendError('Administrators must use the admin email and password login.', [], 403);
        }
        if ($existingUser?->role === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return $this->sendError('Owner access is currently unavailable.', [], 503);
        }
        if ($existingUser?->role === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return $this->sendError('Broker access is currently unavailable.', [], 503);
        }
        if ($existingUser?->role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return $this->sendError('Colony Owner access is currently unavailable.', [], 503);
        }
        if ($existingUser?->role === 'user' && !Setting::isUserPanelEnabled()) {
            return $this->sendError('User panel is currently unavailable.', [], 503);
        }

        $result = $this->otpAuthService->sendOtp($email, $phone, $existingUser);

        if (!$result['email_sent'] && !$result['sms_sent']) {
            return $this->sendError('Unable to send OTP. Please check your details and try again.', [], 500);
        }

        return $this->sendSuccess([
            'mode'       => $result['mode'],
            'email_sent' => $result['email_sent'],
            'sms_sent'   => $result['sms_sent'],
        ], 'OTP sent successfully.');
    }

    /**
     * Login using OTP â€” all 3 modes: email, phone, or both
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'     => 'nullable|email',
            'phone'     => 'nullable|string|min:10',
            'otp'       => 'required|string|min:6|max:6',
            'fcm_token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        if (!$request->filled('email') && !$request->filled('phone')) {
            return $this->sendError('Please provide email or phone number.', [], 422);
        }

        $email = $request->filled('email') ? strtolower((string) $request->email) : null;
        $phone = $request->filled('phone') ? preg_replace('/[^0-9+]/', '', (string) $request->phone) : null;

        $verified = $this->otpAuthService->verifyOtp($email, $phone, $request->otp);

        if (!$verified) {
            return $this->sendError('Invalid or expired OTP.', [], 401);
        }

        // Find user
        $user = $this->otpAuthService->findUser($email, $phone);

        if (!$user) {
            return $this->sendError('Account not found. Please register first.', [], 404);
        }

        if ($user->is_blocked) {
            return $this->sendError('Your account is blocked.', [], 403);
        }
        if ($user->role === 'admin') {
            return $this->sendError('Administrators must use the admin email and password login.', [], 403);
        }
        if ($user->role === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return $this->sendError('Owner access is currently unavailable.', [], 503);
        }
        if ($user->role === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return $this->sendError('Broker access is currently unavailable.', [], 503);
        }
        if ($user->role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return $this->sendError('Colony Owner access is currently unavailable.', [], 503);
        }
        if ($user->role === 'user' && !Setting::isUserPanelEnabled()) {
            return $this->sendError('User panel is currently unavailable.', [], 503);
        }

        if ($request->filled('fcm_token')) {
            $user->update(['fcm_token' => $request->fcm_token]);
        }

        $token = $user->createToken('flutter_app')->plainTextToken;

        return $this->sendSuccess([
            'token' => $token,
            'user'  => new UserResource($user),
        ], 'Login successful.');
    }

    /**
     * Register a new user with OTP
     */
    public function register(Request $request)
    {
        if ($request->input('role', 'user') === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return $this->sendError('Owner registration is currently unavailable.', [], 403);
        }

        if ($request->input('role', 'user') === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return $this->sendError('Broker registration is currently unavailable.', [], 403);
        }
        if ($request->input('role', 'user') === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return $this->sendError('Colony Owner registration is currently unavailable.', [], 403);
        }
        if ($request->input('role', 'user') === 'user' && !Setting::isUserPanelEnabled()) {
            return $this->sendError('User panel registration is currently unavailable.', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:255',
            'email'           => 'nullable|email|unique:users,email',
            'phone'           => 'nullable|string|max:20|unique:users,phone',
            'role'            => 'nullable|in:user,owner,broker,colony_owner',
            'otp'             => 'required|string|min:6|max:6',
            'agency_name'     => 'nullable|string|max:255',
            'agency_address'  => 'nullable|string|max:500',
            'broker_license'  => 'nullable|string|max:100',
            'agency_gst'      => 'nullable|string|max:50',
            'referral_code'   => 'nullable|string',
            'fcm_token'       => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        $email = $request->filled('email') ? strtolower((string) $request->email) : null;
        $phone = $request->filled('phone') ? preg_replace('/[^0-9+]/', '', (string) $request->phone) : null;

        if (!$email && !$phone) {
            return $this->sendError('Please provide email or phone number.', [], 422);
        }

        $verified = $this->otpAuthService->verifyOtp($email, $phone, $request->otp);

        if (!$verified) {
            return $this->sendError('Invalid or expired OTP.', [], 401);
        }

        // Handle Referral
        $referredBy         = null;
        $initialFreeUnlocks = 0;

        if ($request->referral_code && Setting::isEnabled('referral_enabled', true)) {
            $referrer = User::where('referral_code', $request->referral_code)->first();
            if ($referrer) {
                $referredBy = $referrer->id;
                $referrerReward = ReferralReward::forReferrer();
                $initialFreeUnlocks = ReferralReward::forNewUser();

                if ($referrerReward > 0) {
                    $referrer->increment('free_unlocks', $referrerReward);
                    \App\Services\NotificationService::notifyReferralBonusReceived(
                        $referrer,
                        $referrerReward,
                        'A new user registered using your referral code'
                    );
                }
            }
        }

        $role = $request->input('role', 'user');
        $userData = [
            'name'              => $request->name,
            'email'             => $email,
            'phone'             => $phone,
            'role'              => $role,
            'password'          => Hash::make(Str::random(64)),
            'email_verified_at' => now(),
            'referred_by_id'    => $referredBy,
            'free_unlocks'      => $initialFreeUnlocks,
            'fcm_token'         => $request->fcm_token ?? null,
        ];

        if ($role === 'broker') {
            $approvalRequired = Setting::isBrokerApprovalEnabled();
            $userData['broker_verification_status'] = $approvalRequired ? 'pending' : 'approved';
            $userData['is_broker_active'] = !$approvalRequired;
            $userData['agency_name']    = $request->agency_name ?? null;
            $userData['agency_address'] = $request->agency_address ?? null;
            $userData['broker_license'] = $request->broker_license ?? null;
            $userData['agency_gst']     = $request->agency_gst ?? null;
            if (!$approvalRequired) {
                $userData['broker_verified_at'] = now();
                $userData['broker_approved_at'] = now();
            }
        }

        $user = User::create($userData);

        \App\Services\NotificationService::notifyWelcome($user);

        if ($user->role === 'broker') {
            \App\Services\NotificationService::notifyAdminNewBrokerRegistered($user);
        }

        $token = $user->createToken('flutter_app')->plainTextToken;

        return $this->sendSuccess([
            'token' => $token,
            'user'  => new UserResource($user),
        ], 'Registration successful.');
    }

    /**
     * Get authenticated user profile
     */
    public function user(Request $request)
    {
        return $this->sendSuccess(new UserResource($request->user()));
    }

    /**
     * Social login â€” accepts provider + access_token/id_token
     * and returns a Sanctum API token for the mobile app.
     */
    public function socialLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'required|in:google,facebook',
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Invalid input.', $validator->errors(), 422);
        }

        $provider = $request->input('provider');
        $token = $request->input('token');

        $enabledKey = $provider . '_login_enabled';
        if (!filter_var(Setting::get($enabledKey, '0'), FILTER_VALIDATE_BOOLEAN)) {
            return $this->sendError(ucfirst($provider) . ' login is currently disabled.', [], 403);
        }

        $clientId = Setting::get($provider . '_client_id');
        $clientSecret = Setting::get($provider . '_client_secret');
        $redirectUrl = Setting::get($provider . '_redirect_url');

        if (!$clientId || !$clientSecret || !$redirectUrl) {
            return $this->sendError(ucfirst($provider) . ' login is not configured properly.', [], 500);
        }

        config(['services.' . $provider => [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect' => $redirectUrl,
        ]]);

        try {
            /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
            $driver = Socialite::driver($provider);
            $socialUser = $driver->userFromToken($token);
        } catch (\Exception $e) {
            return $this->sendError('Invalid social token. Please try again.', [], 401);
        }

        if (empty($socialUser->email)) {
            return $this->sendError('Email is required for social login. Please enable email access from your account.', [], 422);
        }

        $socialAccount = SocialAccount::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if ($socialAccount) {
            $user = $socialAccount->user;
            if (!$user) {
                // Orphaned social account record â€” purge and proceed
                $socialAccount->delete();
                $socialAccount = null;
            }
        }

        if (!$socialAccount) {
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'User',
                    'email' => $socialUser->getEmail(),
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'user',
                    'avatar' => $socialUser->getAvatar() ?: null,
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                ]);
                \App\Services\NotificationService::notifyWelcome($user);
            } else {
                // Verify role & module eligibility BEFORE mutating user or linking social account
                if ($user->is_blocked) {
                    return $this->sendError('Your account has been suspended. Please contact support.', [], 403);
                }
                if ($user->role === 'admin') {
                    return $this->sendError('Administrators must use the admin email and password login.', [], 403);
                }
                if ($user->role === 'owner' && !Setting::isOwnerModuleEnabled()) {
                    return $this->sendError('Owner access is currently unavailable.', [], 503);
                }
                if ($user->role === 'broker' && !Setting::isBrokerModuleEnabled()) {
                    return $this->sendError('Broker access is currently unavailable.', [], 503);
                }
                if ($user->role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
                    return $this->sendError('Colony Owner access is currently unavailable.', [], 503);
                }
                if ($user->role === 'user' && !Setting::isUserPanelEnabled()) {
                    return $this->sendError('User panel is currently unavailable.', [], 503);
                }

                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                ]);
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

        if ($user && $user->is_blocked) {
            return $this->sendError('Your account has been suspended. Please contact support.', [], 403);
        }
        if ($user && $user->role === 'admin') {
            return $this->sendError('Administrators must use the admin email and password login.', [], 403);
        }
        if ($user && $user->role === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return $this->sendError('Owner access is currently unavailable.', [], 503);
        }
        if ($user && $user->role === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return $this->sendError('Broker access is currently unavailable.', [], 503);
        }
        if ($user && $user->role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return $this->sendError('Colony Owner access is currently unavailable.', [], 503);
        }
        if ($user && $user->role === 'user' && !Setting::isUserPanelEnabled()) {
            return $this->sendError('User panel is currently unavailable.', [], 503);
        }

        $tokenResult = $user->createToken('flutter_app')->plainTextToken;

        return $this->sendSuccess([
            'token' => $tokenResult,
            'user' => new UserResource($user),
        ], 'Social login successful.');
    }

    /**
     * Logout and revoke tokens â€” clears FCM token
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->update(['fcm_token' => null]);
            $user->tokens()->delete();
        }

        return $this->sendSuccess([], 'Logged out successfully.');
    }
}
