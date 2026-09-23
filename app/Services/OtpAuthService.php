<?php

namespace App\Services;

use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpAuthService
{
    /**
     * Resolve OTP delivery mode from admin settings.
     */
    public function getDeliveryMode(): string
    {
        return Setting::get('otp_delivery', 'email');
    }

    /**
     * Parse raw identifier into email and/or normalized phone.
     */
    public function parseIdentifier(?string $raw): array
    {
        $raw = trim((string) $raw);
        if (empty($raw)) {
            return ['email' => null, 'phone' => null, 'is_valid' => false];
        }

        $isEmail = filter_var($raw, FILTER_VALIDATE_EMAIL) !== false;
        $isPhone = !$isEmail && preg_match('/^[0-9+\-\s]{10,15}$/', preg_replace('/\s/', '', $raw));

        return [
            'email'    => $isEmail ? strtolower($raw) : null,
            'phone'    => $isPhone ? preg_replace('/[^0-9+]/', '', $raw) : null,
            'is_valid' => $isEmail || $isPhone,
        ];
    }

    /**
     * Lookup existing user by email or phone (+91 prefixes supported).
     */
    public function findUser(?string $email, ?string $phone): ?User
    {
        if (!empty($email)) {
            return User::where('email', strtolower($email))->first();
        }

        if (!empty($phone)) {
            $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
            return User::where('phone', $cleanPhone)
                ->orWhere('phone', '91' . $cleanPhone)
                ->orWhere('phone', '+91' . $cleanPhone)
                ->first();
        }

        return null;
    }

    /**
     * Send OTP via configured channels (Email, SMS, or Both).
     */
    public function sendOtp(?string $email, ?string $phone, ?User $existingUser = null): array
    {
        $mode = $this->getDeliveryMode();
        $emailSent = false;
        $smsSent = false;
        $code = null;

        $targetEmail = $email ?? ($existingUser?->email ?? null);
        $targetPhone = $phone ?? ($existingUser?->phone ?? null);

        // 1. Email OTP
        $sendEmail = $email && ($mode === 'email' || $mode === 'both');
        $sendEmailViaPhone = $phone && $mode === 'both' && $targetEmail;

        if ($sendEmail || $sendEmailViaPhone) {
            if ($targetEmail) {
                $code = Otp::generate($targetEmail);
                Setting::setMailConfig();
                Mail::purge();
                try {
                    Mail::to($targetEmail)->send(new OtpMail($code));
                    $emailSent = true;
                } catch (\Throwable $e) {
                    Log::error("OTP email failed for {$targetEmail}: " . $e->getMessage());
                }
            }
        }

        // 2. SMS OTP
        $sendSms = $phone && in_array($mode, ['sms', 'phone', 'both'], true);
        $sendSmsViaEmail = $email && $mode === 'both' && $targetPhone;

        if ($sendSms || $sendSmsViaEmail) {
            if ($targetPhone) {
                if (!$code) {
                    $code = Otp::generateForIdentifier($targetPhone);
                } else {
                    Otp::saveForIdentifier($targetPhone, $code);
                }

                try {
                    $smsSent = SmsService::sendOtp($targetPhone, $code);
                } catch (\Throwable $e) {
                    Log::error("SMS OTP dispatch failed for {$targetPhone}: " . $e->getMessage());
                }
            }
        }

        return [
            'email_sent'   => $emailSent,
            'sms_sent'     => $smsSent,
            'code'         => $code,
            'target_email' => $targetEmail,
            'target_phone' => $targetPhone,
            'mode'         => $mode,
        ];
    }

    /**
     * Verify OTP code against email or phone identifier.
     */
    public function verifyOtp(?string $email, ?string $phone, string $otp): bool
    {
        if (!empty($email)) {
            return Otp::verify($email, $otp);
        }

        if (!empty($phone)) {
            return Otp::verifyByIdentifier($phone, $otp);
        }

        return false;
    }
}
