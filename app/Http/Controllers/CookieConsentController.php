<?php

namespace App\Http\Controllers;

use App\Models\CookieCategory;
use App\Models\CookieConsentLog;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CookieConsentController extends Controller
{
    public function policy(): View
    {
        $config = CookieCategory::publicConfig();
        $siteName = Setting::get('website_name', 'ApnaNest');
        $contactEmail = Setting::get('contact_email', '');
        $contactPhone = Setting::get('contact_phone', '');
        $intro = trim((string) Setting::get('cookie_policy_intro', ''));
        if ($intro === '') {
            $intro = "This Cookie Policy explains how {$siteName} uses cookies and similar browser storage technologies when you visit our website, browse listings, or interact with our services.";
        }
        $customHtml = trim((string) Setting::get('cookie_policy_custom_html', ''));

        $seo = [
            'title' => "Cookie Policy | {$siteName}",
            'description' => "Learn how {$siteName} uses essential, functional, analytics, and marketing cookies, and manage your cookie preferences anytime.",
            'canonical' => route('cookie-policy'),
            'robots' => 'index, follow',
        ];

        return view('pages.cookie-policy', compact(
            'config',
            'siteName',
            'contactEmail',
            'contactPhone',
            'intro',
            'customHtml',
            'seo'
        ));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'functional' => ['required', 'boolean'],
            'analytics' => ['required', 'boolean'],
            'marketing' => ['required', 'boolean'],
            'performance' => ['nullable', 'boolean'],
            'consent_id' => ['nullable', 'string', 'max:64'],
        ]);

        $config = CookieCategory::publicConfig();
        $consentDays = (int) $config['consent_days'];
        $policyVersion = (string) $config['policy_version'];

        $categories = [
            'essential' => true,
            'functional' => (bool) $validated['functional'],
            'analytics' => (bool) $validated['analytics'],
            'marketing' => (bool) $validated['marketing'],
            'performance' => (bool) ($validated['performance'] ?? false),
        ];

        $optionalValues = [
            $categories['functional'],
            $categories['analytics'],
            $categories['marketing'],
            $categories['performance'],
        ];

        if (!in_array(false, $optionalValues, true)) {
            $status = 'accepted_all';
        } elseif (!in_array(true, $optionalValues, true)) {
            $status = 'rejected_optional';
        } else {
            $status = 'custom';
        }

        $consentId = trim((string) ($validated['consent_id'] ?? ''));
        if ($consentId === '' || !preg_match('/^[A-Za-z0-9\-_]{8,64}$/', $consentId)) {
            $consentId = (string) Str::uuid();
        }

        $now = now();
        $expiresAt = $now->copy()->addDays($consentDays);

        if (Schema::hasTable('cookie_consent_logs')) {
            CookieConsentLog::create([
                'consent_id' => $consentId,
                'status' => $status,
                'categories' => $categories,
                'policy_version' => $policyVersion,
                'consented_at' => $now,
                'expires_at' => $expiresAt,
            ]);
        }

        $payload = array_merge($categories, [
            'status' => $status,
            'version' => $policyVersion,
            'consent_id' => $consentId,
            'updated_at' => $now->toIso8601String(),
            'expires_at' => $expiresAt->toIso8601String(),
        ]);

        // Set first-party cookie with SameSite=Lax and Secure when HTTPS
        $minutes = $consentDays * 24 * 60;
        $cookie = cookie(
            'apnanest_cookie_consent',
            json_encode($payload),
            $minutes,
            '/',
            null,
            $request->isSecure(),
            false, // readable by JS consent loader; stores zero PII
            false,
            'Lax'
        );

        return response()->json([
            'ok' => true,
            'consent' => $payload,
        ])->withCookie($cookie);
    }
}
