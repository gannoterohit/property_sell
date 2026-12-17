<?php

namespace App\Support;

use App\Models\Setting;

final class ReferralReward
{
    public const DEFAULT_UNLOCKS_PER_PARTICIPANT = 1;
    public const MAX_UNLOCKS_PER_PARTICIPANT = 20;

    public static function forReferrer(): int
    {
        return self::get('referral_referrer_unlocks');
    }

    public static function forNewUser(): int
    {
        return self::get('referral_joiner_unlocks');
    }

    private static function get(string $key): int
    {
        return min(
            self::MAX_UNLOCKS_PER_PARTICIPANT,
            max(0, (int) Setting::get($key, self::DEFAULT_UNLOCKS_PER_PARTICIPANT))
        );
    }
}
