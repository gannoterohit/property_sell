<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Otp extends Model
{
    use HasFactory;

    public const MAX_VERIFY_ATTEMPTS = 5;

    protected $fillable = ['email', 'phone', 'identifier', 'code', 'expires_at', 'used'];

    /**
     * Generate OTP by email (legacy + still used for email-mode)
     */
    public static function generate(string $email): string
    {
        $cleanEmail = strtolower(trim($email));
        self::where('email', $cleanEmail)->orWhere('identifier', $cleanEmail)->delete();

        $code = random_int(100000, 999999);

        self::create([
            'email'      => $cleanEmail,
            'identifier' => $cleanEmail,
            'code'       => Hash::make((string) $code),
            'expires_at' => now()->addMinutes(10),
        ]);

        return (string) $code;
    }

    /**
     * Generate OTP by phone number
     */
    public static function generateForPhone(string $phone): string
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        self::where('phone', $cleanPhone)
            ->orWhere('identifier', $cleanPhone)
            ->delete();

        $code = random_int(100000, 999999);

        self::create([
            'phone'      => $cleanPhone,
            'identifier' => $cleanPhone,
            'code'       => Hash::make((string) $code),
            'expires_at' => now()->addMinutes(10),
        ]);

        return (string) $code;
    }

    /**
     * Verify OTP by email (legacy)
     */
    public static function verify(string $email, string $code): bool
    {
        $cleanEmail = strtolower(trim($email));
        $cleanCode  = trim($code);

        return DB::transaction(function () use ($cleanEmail, $cleanCode): bool {
            $otp = self::where(function ($q) use ($cleanEmail) {
                    $q->where('email', $cleanEmail)->orWhere('identifier', $cleanEmail);
                })
                ->where('expires_at', '>', now())
                ->where('used', false)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$otp) {
                return false;
            }

            $attemptKey = 'otp_attempts:' . $otp->id;
            $valid = str_starts_with($otp->code, '$')
                ? Hash::check($cleanCode, $otp->code)
                : hash_equals((string) $otp->code, $cleanCode);

            if (!$valid) {
                $attempts = (int) Cache::get($attemptKey, 0) + 1;
                if ($attempts >= self::MAX_VERIFY_ATTEMPTS) {
                    $otp->update(['used' => true]);
                    Cache::forget($attemptKey);
                } else {
                    Cache::put($attemptKey, $attempts, now()->addMinutes(15));
                }
                return false;
            }

            Cache::forget($attemptKey);
            $otp->update(['used' => true]);
            return true;
        });
    }

    /**
     * Verify OTP by identifier (email or phone)
     */
    public static function verifyByIdentifier(string $identifier, string $code): bool
    {
        $cleanIdentifier = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $identifier
            : preg_replace('/[^0-9]/', '', $identifier);

        return DB::transaction(function () use ($cleanIdentifier, $code): bool {
            $otp = self::where('identifier', $cleanIdentifier)
                ->where('expires_at', '>', now())
                ->where('used', false)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$otp) {
                return false;
            }

            $attemptKey = 'otp_attempts:' . $otp->id;
            $valid = str_starts_with($otp->code, '$')
                ? Hash::check($code, $otp->code)
                : hash_equals((string) $otp->code, $code);

            if (!$valid) {
                $attempts = (int) Cache::get($attemptKey, 0) + 1;
                if ($attempts >= self::MAX_VERIFY_ATTEMPTS) {
                    $otp->update(['used' => true]);
                    Cache::forget($attemptKey);
                } else {
                    Cache::put($attemptKey, $attempts, now()->addMinutes(15));
                }
                return false;
            }

            Cache::forget($attemptKey);
            $otp->update(['used' => true]);
            return true;
        });
    }

    public static function generateForIdentifier(string $identifier): string
    {
        return filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? self::generate($identifier)
            : self::generateForPhone($identifier);
    }

    public static function saveForIdentifier(string $identifier, string $code): void
    {
        $isEmail = (bool) filter_var($identifier, FILTER_VALIDATE_EMAIL);
        $clean = $isEmail
            ? strtolower(trim($identifier))
            : (string) preg_replace('/[^0-9]/', '', $identifier);

        self::query()
            ->where('identifier', $clean)
            ->orWhere('phone', $clean)
            ->orWhere('email', $clean)
            ->delete();

        self::create([
            'email'      => $isEmail ? $clean : null,
            'phone'      => $isEmail ? null : $clean,
            'identifier' => $clean,
            'code'       => Hash::make((string) $code),
            'expires_at' => now()->addMinutes(10),
        ]);
    }
}
