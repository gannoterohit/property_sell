<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use App\Support\ReferralReward;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class OtpController extends Controller
{
    public function __construct(
        protected \App\Services\OtpAuthService $otpAuthService
    ) {}

    /**
     * Send OTP to the provided email (and/or phone based on admin setting)
     */
    public function sendOtp(Request $request)
    {
        $rawIdentifier = trim((string) ($request->input('identifier') ?? $request->input('email') ?? ''));
        $parsed = $this->otpAuthService->parseIdentifier($rawIdentifier);

        if (!$parsed['is_valid']) {
            return response()->json(['success' => false, 'message' => 'Enter a valid email address or 10-digit mobile number.'], 422);
        }

        $email = $parsed['email'];
        $phone = $parsed['phone'];
        $context = $request->input('context') ?? $request->input('mode') ?? 'login';

        if ($context === 'register') {
            $role = $request->input('role') ?: 'user';
            if (!in_array($role, ['user', 'owner', 'broker', 'colony_owner'], true)) {
                return response()->json(['success' => false, 'message' => 'Select a valid account type.'], 422);
            }
            if ($role === 'owner' && !Setting::isOwnerModuleEnabled()) {
                return response()->json(['success' => false, 'message' => 'Owner registration is currently unavailable.'], 503);
            }
            if ($role === 'broker' && !Setting::isBrokerModuleEnabled()) {
                return response()->json(['success' => false, 'message' => 'Broker registration is currently unavailable.'], 503);
            }
            if ($role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
                return response()->json(['success' => false, 'message' => 'Colony Owner registration is currently unavailable.'], 503);
            }
            if ($role === 'user' && !Setting::isUserPanelEnabled()) {
                return response()->json(['success' => false, 'message' => 'User panel registration is currently unavailable.'], 503);
            }
        }

        // Lookup user
        $existingUser = $this->otpAuthService->findUser($email, $phone);

        // If user is trying to register but account already exists, show clear message first
        if ($context === 'register' && $existingUser) {
            $existingRoleLabel = match ($existingUser->role) {
                'owner' => 'Property Owner',
                'broker' => 'Broker / Agent',
                'colony_owner' => 'Colony Owner',
                'admin' => 'Administrator',
                default => 'Customer',
            };
            return response()->json([
                'success' => false,
                'already_registered' => true,
                'message' => "This email or mobile number is already registered as a {$existingRoleLabel} account. Please login or use a different email/number."
            ], 422);
        }

        if ($existingUser?->role === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return response()->json(['success' => false, 'message' => 'Owner access is currently unavailable.'], 503);
        }
        if ($existingUser?->role === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return response()->json(['success' => false, 'message' => 'Broker access is currently unavailable.'], 503);
        }
        if ($existingUser?->role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return response()->json(['success' => false, 'message' => 'Colony Owner access is currently unavailable.'], 503);
        }
        if ($existingUser?->role === 'user' && !Setting::isUserPanelEnabled()) {
            return response()->json(['success' => false, 'message' => 'User panel is currently unavailable.'], 503);
        }
        if ($existingUser && $existingUser->is_blocked) {
            return response()->json(['success' => false, 'message' => 'Your account has been blocked.'], 403);
        }
        if ($existingUser && $existingUser->role === 'admin') {
            return response()->json(['success' => false, 'message' => 'Admin accounts must use the admin login page.'], 403);
        }

        $result = $this->otpAuthService->sendOtp($email, $phone, $existingUser);

        if (!$result['email_sent'] && !$result['sms_sent']) {
            return response()->json(['success' => false, 'message' => 'Unable to send OTP. Please check your mobile number / email and try again.'], 500);
        }

        $sentVia = array_filter(['email' => $result['email_sent'], 'SMS' => $result['sms_sent']]);
        $message = 'OTP sent via ' . implode(' and ', array_keys($sentVia));

        return response()->json(['success' => true, 'message' => $message, 'mode' => $result['mode']]);
    }

    /**
     * Verify OTP for login â€” accepts email OR phone identifier
     */
    public function verifyLoginOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'      => 'nullable|email',
            'phone'      => 'nullable|string',
            'identifier' => 'nullable|string',
            'otp'        => 'required|string|min:6|max:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Invalid input', 'errors' => $validator->errors()], 422);
        }

        // Resolve identifier
        $rawId = $request->input('identifier') ?? $request->input('email') ?? $request->input('phone');
        $parsed = $this->otpAuthService->parseIdentifier($rawId);
        $email = $parsed['email'];
        $phone = $parsed['phone'];

        $verified = $this->otpAuthService->verifyOtp($email, $phone, $request->otp);

        if (!$verified) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP'], 401);
        }

        // Find user
        $user = $this->otpAuthService->findUser($email, $phone);

        if ($user && $user->role === 'admin') {
            return response()->json(['success' => false, 'message' => 'Admin and staff accounts must use the admin login page.'], 403);
        }

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No account found. Please register first.'], 404);
        }

        if ($user->role === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return response()->json(['success' => false, 'message' => 'Owner access is currently unavailable.'], 503);
        }
        if ($user->role === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return response()->json(['success' => false, 'message' => 'Broker access is currently unavailable.'], 503);
        }
        if ($user->role === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return response()->json(['success' => false, 'message' => 'Colony Owner access is currently unavailable.'], 503);
        }
        if ($user->role === 'user' && !Setting::isUserPanelEnabled()) {
            return response()->json(['success' => false, 'message' => 'User panel is currently unavailable.'], 503);
        }

        if ($user->is_blocked) {
            return response()->json(['success' => false, 'message' => 'Your account has been blocked. Please contact support.'], 403);
        }

        auth()->login($user);
        $request->session()->regenerate();

        $redirect = match ($user->role) {
            'admin'  => route('admin.dashboard'),
            'broker' => route('agent.dashboard'),
            'owner'  => route('owner.dashboard'),
            'colony_owner' => route('colony-owner.dashboard'),
            default  => route('home'),
        };

        return response()->json(['success' => true, 'message' => 'Login successful', 'redirect' => $redirect]);
    }

    /**
     * Verify OTP for registration
     */
    public function verifyRegistrationOtp(Request $request)
    {
        if ($request->input('role') === 'owner' && !Setting::isOwnerModuleEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Owner registration is currently unavailable.',
            ], 403);
        }

        if ($request->input('role') === 'broker' && !Setting::isBrokerModuleEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Broker registration is currently unavailable.',
            ], 403);
        }

        if ($request->input('role') === 'colony_owner' && (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled())) {
            return response()->json(['success' => false, 'message' => 'Colony Owner registration is currently unavailable.'], 403);
        }

        if ($request->input('role') === 'user' && !Setting::isUserPanelEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'User panel registration is currently unavailable.',
            ], 403);
        }

        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string)$request->email))]);
        }
        if ($request->has('phone')) {
            $request->merge(['phone' => trim((string)$request->phone)]);
        }

        $messages = [
            'email.unique'           => 'This email address is already registered. Please login instead.',
            'email.required'         => 'Please enter your email address.',
            'email.required_without' => 'Please enter an email address or mobile number.',
            'email.email'            => 'Please enter a valid email address.',
            'phone.unique'           => 'This phone number is already registered. Please login instead.',
            'name.required'          => 'Please enter your full name.',
            'otp.required'           => 'Please enter the 6-digit verification code.',
            'otp.min'                => 'Verification code must be 6 digits.',
            'otp.max'                => 'Verification code must be 6 digits.',
        ];

        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:255',
            'email'           => 'required_without:phone|nullable|email|unique:users,email',
            'phone'           => 'nullable|string|max:20|unique:users,phone',
            'role'            => 'nullable|in:user,owner,broker,colony_owner',
            'otp'             => 'required|string|min:6|max:6',
            'agency_name'     => 'nullable|string|max:255',
            'agency_address'  => 'nullable|string|max:500',
            'broker_license'  => 'nullable|string|max:100',
            'agency_gst'      => 'nullable|string|max:50',
        ], $messages);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            $alreadyRegistered = ($validator->errors()->has('email') || $validator->errors()->has('phone')) && str_contains(strtolower($firstError), 'already registered');
            return response()->json([
                'success' => false,
                'already_registered' => $alreadyRegistered,
                'message' => $firstError ?: 'Please check your information.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $email = $request->filled('email') ? strtolower(trim((string)$request->email)) : null;
        $otp   = preg_replace('/\D/', '', (string) $request->otp);
        $phone = $request->filled('phone') ? preg_replace('/[^0-9]/', '', (string)$request->phone) : null;

        $isValidOtp = false;
        if ($email) {
            $isValidOtp = Otp::verify($email, $otp);
        }
        if (!$isValidOtp && $phone) {
            $isValidOtp = Otp::verifyByIdentifier($phone, $otp);
        }

        if (!$isValidOtp) {
            return response()->json([
                'success' => false,
                'message' => 'The verification code you entered is invalid or has expired. Please check or click Resend code.'
            ], 401);
        }

        // Handle Referral
        $referredBy         = null;
        $initialFreeUnlocks = 0;

        $referralCode = $request->referral_code ?? session('referral_code');

        if ($referralCode && Setting::isEnabled('referral_enabled', true)) {
            $referrer = User::where('referral_code', $referralCode)->first();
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

        $userData = [
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'role'              => $request->role ?? 'user',
            'password'          => Hash::make(Str::random(64)),
            'email_verified_at' => now(),
            'referred_by_id'    => $referredBy,
            'free_unlocks'      => $initialFreeUnlocks,
        ];

        if ($request->role === 'broker') {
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

        // Send Welcome email and notification
        \App\Services\NotificationService::notifyWelcome($user);

        if ($user->role === 'broker') {
            \App\Services\NotificationService::notifyAdminNewBrokerRegistered($user);
        }

        // Clear referral session
        session()->forget('referral_code');

        // Log in the user
        auth()->login($user);
        $request->session()->regenerate();

        $msg = 'Registration successful!';
        if ($initialFreeUnlocks > 0) {
            $msg .= " You have received {$initialFreeUnlocks} Free Contact Unlock as a joining bonus!";
        }

        // Flash signup success for Google Ads tracking
        session(['signup_success' => true]);

        // Role-based redirect
        $redirect = route('home');
        if ($user->role === 'broker') {
            $redirect = route('agent.dashboard');
        } elseif ($user->role === 'owner') {
            $redirect = route('owner.dashboard');
        } elseif ($user->role === 'colony_owner') {
            $redirect = route('colony-owner.dashboard');
        }

        return response()->json([
            'success'  => true,
            'message'  => $msg,
            'redirect' => $redirect,
        ]);
    }
}
