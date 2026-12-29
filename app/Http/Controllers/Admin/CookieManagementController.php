<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CookieCategory;
use App\Models\CookieConsentLog;
use App\Models\CookieEntry;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CookieManagementController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'settings');
        $allowedTabs = ['settings', 'categories', 'policy', 'consents'];
        if (!in_array($tab, $allowedTabs, true)) {
            $tab = 'settings';
        }

        $settings = [
            'cookie_consent_enabled' => Setting::get('cookie_consent_enabled', '1'),
            'cookie_banner_heading' => Setting::get('cookie_banner_heading', 'Your Privacy & Cookie Preferences'),
            'cookie_banner_description' => Setting::get(
                'cookie_banner_description',
                'We use essential cookies to keep this site secure and working. Optional functional, analytics, and marketing cookies are only activated with your explicit consent.'
            ),
            'cookie_accept_text' => Setting::get('cookie_accept_text', 'Accept All'),
            'cookie_reject_text' => Setting::get('cookie_reject_text', 'Reject Non-Essential'),
            'cookie_customize_text' => Setting::get('cookie_customize_text', 'Customize Preferences'),
            'cookie_save_text' => Setting::get('cookie_save_text', 'Save My Preferences'),
            'cookie_policy_url' => Setting::get('cookie_policy_url', '/cookie-policy'),
            'cookie_consent_days' => Setting::get('cookie_consent_days', '180'),
            'cookie_policy_version' => Setting::get('cookie_policy_version', '1.0'),
            'cookie_policy_updated_at' => Setting::get('cookie_policy_updated_at', now()->toDateString()),
            'cookie_policy_intro' => Setting::get('cookie_policy_intro', ''),
            'cookie_policy_custom_html' => Setting::get('cookie_policy_custom_html', ''),
        ];

        $categories = Schema::hasTable('cookie_categories')
            ? CookieCategory::with('cookies')->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        $consentStats = [
            'total' => 0,
            'accepted_all' => 0,
            'rejected_optional' => 0,
            'custom' => 0,
        ];
        $recentLogs = collect();

        $range = $request->query('range', 'all');
        if (!in_array($range, ['today', '7d', '30d', 'all'], true)) {
            $range = 'all';
        }

        if (Schema::hasTable('cookie_consent_logs')) {
            $logQuery = CookieConsentLog::query();
            if ($range === 'today') {
                $logQuery->whereDate('consented_at', today());
            } elseif ($range === '7d') {
                $logQuery->where('consented_at', '>=', now()->subDays(7));
            } elseif ($range === '30d') {
                $logQuery->where('consented_at', '>=', now()->subDays(30));
            }

            $consentStats['total'] = (clone $logQuery)->count();
            $consentStats['accepted_all'] = (clone $logQuery)->where('status', 'accepted_all')->count();
            $consentStats['rejected_optional'] = (clone $logQuery)->where('status', 'rejected_optional')->count();
            $consentStats['custom'] = (clone $logQuery)->where('status', 'custom')->count();
            $recentLogs = $logQuery->latest('consented_at')->paginate(20)->withQueryString();
        }

        return view('admin.cookies.index', compact('tab', 'range', 'settings', 'categories', 'consentStats', 'recentLogs'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cookie_consent_enabled' => ['nullable', 'boolean'],
            'cookie_banner_heading' => ['required', 'string', 'max:160'],
            'cookie_banner_description' => ['required', 'string', 'max:800'],
            'cookie_accept_text' => ['required', 'string', 'max:60'],
            'cookie_reject_text' => ['required', 'string', 'max:60'],
            'cookie_customize_text' => ['required', 'string', 'max:60'],
            'cookie_save_text' => ['required', 'string', 'max:60'],
            'cookie_policy_url' => ['required', 'string', 'max:255'],
            'cookie_consent_days' => ['required', 'integer', 'min:1', 'max:730'],
            'cookie_policy_version' => ['required', 'string', 'max:32', 'regex:/^[A-Za-z0-9.\-_]+$/'],
        ]);

        $validated['cookie_consent_enabled'] = $request->boolean('cookie_consent_enabled') ? '1' : '0';

        foreach ($validated as $key => $value) {
            Setting::set($key, (string) $value);
        }

        CookieCategory::clearCache();

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'settings'])
            ->with('success', 'Cookie banner settings updated successfully.');
    }

    public function updateCategory(Request $request, CookieCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'is_enabled' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            // Essential category must always stay active
            'is_enabled' => $category->is_essential ? true : $request->boolean('is_enabled'),
            'sort_order' => (int) ($validated['sort_order'] ?? $category->sort_order),
        ]);

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'categories'])
            ->with('success', "Category \"{$category->name}\" updated.");
    }

    public function storeEntry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cookie_category_id' => ['required', 'exists:cookie_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'provider' => ['nullable', 'string', 'max:120'],
            'purpose' => ['required', 'string', 'max:600'],
            'duration' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        CookieEntry::create([
            'cookie_category_id' => $validated['cookie_category_id'],
            'name' => $validated['name'],
            'provider' => $validated['provider'] ?? null,
            'purpose' => $validated['purpose'],
            'duration' => $validated['duration'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) CookieEntry::where('cookie_category_id', $validated['cookie_category_id'])->max('sort_order') + 1,
        ]);

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'categories'])
            ->with('success', "Cookie \"{$validated['name']}\" added to inventory.");
    }

    public function updateEntry(Request $request, CookieEntry $entry): RedirectResponse
    {
        $validated = $request->validate([
            'cookie_category_id' => ['required', 'exists:cookie_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'provider' => ['nullable', 'string', 'max:120'],
            'purpose' => ['required', 'string', 'max:600'],
            'duration' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $entry->update([
            'cookie_category_id' => $validated['cookie_category_id'],
            'name' => $validated['name'],
            'provider' => $validated['provider'] ?? null,
            'purpose' => $validated['purpose'],
            'duration' => $validated['duration'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'categories'])
            ->with('success', "Cookie \"{$entry->name}\" updated.");
    }

    public function destroyEntry(CookieEntry $entry): RedirectResponse
    {
        $name = $entry->name;
        $entry->delete();

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'categories'])
            ->with('success', "Cookie \"{$name}\" removed from inventory.");
    }

    public function updatePolicy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cookie_policy_intro' => ['nullable', 'string', 'max:2000'],
            'cookie_policy_custom_html' => ['nullable', 'string', 'max:25000'],
            'cookie_policy_updated_at' => ['required', 'date'],
        ]);

        Setting::set('cookie_policy_intro', (string) ($validated['cookie_policy_intro'] ?? ''));
        Setting::set('cookie_policy_custom_html', \App\Services\HtmlSanitizer::clean((string) ($validated['cookie_policy_custom_html'] ?? '')));
        Setting::set('cookie_policy_updated_at', $validated['cookie_policy_updated_at']);

        CookieCategory::clearCache();

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'policy'])
            ->with('success', 'Cookie Policy page content updated.');
    }

    public function exportConsents(Request $request)
    {
        $range = $request->query('range', 'all');
        $query = CookieConsentLog::query()->orderByDesc('consented_at');

        if ($range === 'today') {
            $query->whereDate('consented_at', today());
        } elseif ($range === '7d') {
            $query->where('consented_at', '>=', now()->subDays(7));
        } elseif ($range === '30d') {
            $query->where('consented_at', '>=', now()->subDays(30));
        }

        $filename = 'cookie-consents-' . $range . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['consent_id', 'status', 'categories', 'policy_version', 'consented_at', 'expires_at']);
            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->consent_id,
                        $row->status,
                        json_encode($row->categories ?? []),
                        $row->policy_version,
                        optional($row->consented_at)->toIso8601String(),
                        optional($row->expires_at)->toIso8601String(),
                    ]);
                }
            });
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function pruneConsents(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'days' => ['required', 'integer', 'min:30', 'max:1825'],
        ]);

        $deleted = CookieConsentLog::where('consented_at', '<', now()->subDays((int) $validated['days']))->delete();

        return redirect()
            ->route('admin.cookies.index', ['tab' => 'consents'])
            ->with('success', "Deleted {$deleted} consent log(s) older than {$validated['days']} days.");
    }
}
