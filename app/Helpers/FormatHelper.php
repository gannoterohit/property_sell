<?php

namespace App\Helpers;

class FormatHelper
{
    /**
     * Format Indian currency with rupee symbol.
     */
    public static function price(float|int|string|null $amount, bool $showFree = true): string
    {
        $numeric = (float) ($amount ?? 0);

        if ($numeric <= 0 && $showFree) {
            return 'Free';
        }

        if ($numeric >= 10000000) {
            return '₹' . rtrim(rtrim(number_format($numeric / 10000000, 2), '0'), '.') . ' Cr';
        }

        if ($numeric >= 100000) {
            return '₹' . rtrim(rtrim(number_format($numeric / 100000, 2), '0'), '.') . ' Lac';
        }

        return '₹' . number_format($numeric);
    }

    /**
     * Format distance in kilometers or meters.
     */
    public static function distance(float|int|null $km): string
    {
        if ($km === null) {
            return '';
        }

        $numeric = (float) $km;

        if ($numeric < 1.0) {
            return round($numeric * 1000) . ' m away';
        }

        return number_format($numeric, 1) . ' km away';
    }

    /**
     * Mask phone number for privacy, showing only prefix and last 4 digits.
     */
    public static function maskPhone(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        $clean = preg_replace('/[^0-9]/', '', $phone);
        $len = strlen($clean);

        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        $last4 = substr($clean, -4);
        $maskedCount = max(0, $len - 6);

        return substr($clean, 0, 2) . str_repeat('*', $maskedCount) . $last4;
    }

    /**
     * Mask email address for privacy (e.g. j***e@example.com).
     */
    public static function maskEmail(?string $email): string
    {
        if (empty($email) || !str_contains($email, '@')) {
            return '';
        }

        [$name, $domain] = explode('@', $email, 2);
        $len = strlen($name);

        if ($len <= 2) {
            return substr($name, 0, 1) . '*@' . $domain;
        }

        return substr($name, 0, 1) . str_repeat('*', max(1, $len - 2)) . substr($name, -1) . '@' . $domain;
    }
}
