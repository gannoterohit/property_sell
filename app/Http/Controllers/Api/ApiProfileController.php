<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Setting;
use App\Mail\AccountDeletionOtpMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class ApiProfileController extends BaseApiController
{
    /**
     * Get user profile
     */
    public function show()
    {
        return $this->sendSuccess(new UserResource(Auth::user()));
    }

    /**
     * Update profile details.
     * All roles: name, phone, avatar.
     * Broker role additionally: city, agency_name, agency_address, agency_gst, broker_license.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Base validation (all roles)
        $rules = [
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string|max:15',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        // Broker-specific fields (matches web BrokerDashboardController@updateProfile)
        if ($user->role === 'broker') {
            $rules['city']           = 'nullable|string|max:100';
            $rules['agency_name']    = 'nullable|string|max:255';
            $rules['agency_address'] = 'nullable|string|max:500';
            $rules['agency_gst']     = 'nullable|string|max:50';
            $rules['broker_license'] = 'nullable|string|max:100';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        $data = $validator->validated();
        unset($data['avatar']);

        $user->fill($data);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = \App\Services\ImageOptimizer::optimize($request->file('avatar'), 'avatar');
        }

        $user->save();

        return $this->sendSuccess(new UserResource($user), 'Profile updated successfully');
    }

    /**
     * Send OTP for account deletion
     */
    public function sendDeleteOtp()
    {
        $user = Auth::user();
        $otp = random_int(100000, 999999);
        Cache::put(
            'delete_otp_' . $user->id,
            ['hash' => \Illuminate\Support\Facades\Hash::make((string) $otp), 'attempts' => 0],
            now()->addMinutes(10)
        );
        Setting::setMailConfig();

        try {
            Mail::to($user->email)->send(new AccountDeletionOtpMail($otp));
        } catch (\Exception $e) {
            Cache::forget('delete_otp_' . $user->id);
            \Illuminate\Support\Facades\Log::error('Delete OTP mail failed: ' . $e->getMessage());
            return $this->sendError(
                'Unable to send verification email. Please try again later.',
                config('app.debug') ? ['error' => $e->getMessage()] : [],
                500
            );
        }

        return $this->sendSuccess([], 'OTP sent to your email for account deletion verification');
    }

    /**
     * Delete account
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);
        $cacheKey = 'delete_otp_' . $user->id;
        $record = Cache::get($cacheKey);
        if (!is_array($record) || empty($record['hash'])) {
            return $this->sendError('Invalid or expired OTP', [], 422);
        }
        if (($record['attempts'] ?? 0) >= 5) {
            Cache::forget($cacheKey);
            return $this->sendError('Too many invalid attempts. Please request a new OTP.', [], 429);
        }
        if (!\Illuminate\Support\Facades\Hash::check((string) $request->otp, $record['hash'])) {
            $record['attempts'] = ($record['attempts'] ?? 0) + 1;
            Cache::put($cacheKey, $record, now()->addMinutes(10));
            return $this->sendError('Invalid or expired OTP', [], 422);
        }

        $user->tokens()->delete();
        $user->delete();
        Cache::forget($cacheKey);

        return $this->sendSuccess([], 'Account deleted successfully');
    }
}
