@extends('layouts.admin')

@section('title', 'Cookie Management')
@section('page-title', 'Cookie Consent & Policy')

@section('admin-content')
<div class="space-y-6 p-5 lg:p-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-slate-200 p-5">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                <i class="fas fa-cookie-bite" style="color: var(--accent-gold, #C8A45D);"></i>
                <span>Privacy &amp; Compliance</span>
            </div>
            <h1 class="text-xl font-black text-slate-900 mt-1">Cookie Consent &amp; Policy Management</h1>
            <p class="text-xs text-slate-500 mt-1">
                Control the cookie consent banner, manage categories &amp; cookie inventory, edit the public HTML Cookie Policy, and view anonymized consent stats.
            </p>
        </div>
        <a href="{{ route('cookie-policy') }}" target="_blank" rel="noopener noreferrer"
           class="admin-theme-outline-btn inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold whitespace-nowrap">
            <i class="fas fa-up-right-from-square"></i>
            <span>View Cookie Policy</span>
        </a>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3">
        @php
            $tabs = [
                'settings' => ['label' => 'Banner Settings', 'icon' => 'fa-sliders'],
                'categories' => ['label' => 'Categories & Cookies', 'icon' => 'fa-layer-group'],
                'policy' => ['label' => 'Cookie Policy Page', 'icon' => 'fa-file-contract'],
                'consents' => ['label' => 'Consent Logs', 'icon' => 'fa-chart-column'],
            ];
        @endphp
        @foreach($tabs as $key => $meta)
            <a href="{{ route('admin.cookies.index', ['tab' => $key]) }}"
               class="admin-tab inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold border {{ $tab === $key ? 'active' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <i class="fas {{ $meta['icon'] }}"></i>
                <span>{{ $meta['label'] }}</span>
            </a>
        @endforeach
    </div>

    @if($tab === 'settings')
        <!-- Tab 1: Banner & General Settings -->
        <form action="{{ route('admin.cookies.settings.update') }}" method="POST" class="bg-white border border-slate-200 p-6 space-y-6">
            @csrf
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Consent Banner Configuration</h2>
                    <p class="text-xs text-slate-500 mt-1">All text, button labels, policy version, and expiration duration are rendered dynamically on the public site.</p>
                </div>
                <label class="inline-flex items-center gap-2.5 px-3 py-2 border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="cookie_consent_enabled" value="1" {{ $settings['cookie_consent_enabled'] === '1' ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-xs font-bold text-slate-800">Enable Banner</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Banner Heading</label>
                    <input type="text" name="cookie_banner_heading" value="{{ old('cookie_banner_heading', $settings['cookie_banner_heading']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900 focus:outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Banner Description</label>
                    <textarea name="cookie_banner_description" rows="3" required
                              class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900 focus:outline-none">{{ old('cookie_banner_description', $settings['cookie_banner_description']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Accept All Button Text</label>
                    <input type="text" name="cookie_accept_text" value="{{ old('cookie_accept_text', $settings['cookie_accept_text']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Reject Non-Essential Button Text</label>
                    <input type="text" name="cookie_reject_text" value="{{ old('cookie_reject_text', $settings['cookie_reject_text']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Customize Preferences Button Text</label>
                    <input type="text" name="cookie_customize_text" value="{{ old('cookie_customize_text', $settings['cookie_customize_text']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Save Preferences Button Text</label>
                    <input type="text" name="cookie_save_text" value="{{ old('cookie_save_text', $settings['cookie_save_text']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Cookie Policy Page URL</label>
                    <input type="text" name="cookie_policy_url" value="{{ old('cookie_policy_url', $settings['cookie_policy_url']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900" placeholder="/cookie-policy">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Expiry (Days)</label>
                        <input type="number" name="cookie_consent_days" min="1" max="730" value="{{ old('cookie_consent_days', $settings['cookie_consent_days']) }}" required
                               class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Policy Version</label>
                        <input type="text" name="cookie_policy_version" value="{{ old('cookie_policy_version', $settings['cookie_policy_version']) }}" required
                               class="w-full px-3.5 py-2.5 border border-slate-300 text-sm text-slate-900" placeholder="1.0">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                <p class="text-xs text-slate-500">
                    <i class="fas fa-circle-info mr-1"></i>
                    Changing the <strong>Policy Version</strong> (e.g. <code>1.0</code> → <code>1.1</code>) prompts returning visitors to renew consent.
                </p>
                <button type="submit" class="admin-theme-btn px-5 py-2.5 text-xs font-bold">
                    <i class="fas fa-save mr-1.5"></i> Save Banner Settings
                </button>
            </div>
        </form>
    @elseif($tab === 'categories')
        <!-- Tab 2: Categories & Cookie Inventory -->
        <div class="space-y-6">
            <!-- Add New Cookie Entry -->
            <form action="{{ route('admin.cookies.entries.store') }}" method="POST" class="bg-white border border-slate-200 p-5 space-y-4">
                @csrf
                <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Add New Cookie to Inventory</h2>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Category</label>
                        <select name="cookie_category_id" required class="w-full px-3 py-2 border border-slate-300 text-xs bg-white">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Cookie Name</label>
                        <input type="text" name="name" required placeholder="_ga" class="w-full px-3 py-2 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Provider</label>
                        <input type="text" name="provider" placeholder="Google Analytics" class="w-full px-3 py-2 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Duration</label>
                        <input type="text" name="duration" placeholder="90 days" class="w-full px-3 py-2 border border-slate-300 text-xs">
                    </div>
                    <div class="flex items-end">
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="admin-theme-btn w-full px-4 py-2 text-xs font-bold">
                            <i class="fas fa-plus mr-1"></i> Add Cookie
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Purpose</label>
                    <input type="text" name="purpose" required placeholder="Explain what this cookie does for visitors..." class="w-full px-3 py-2 border border-slate-300 text-xs">
                </div>
            </form>

            <!-- Categories List -->
            @forelse($categories as $cat)
                <div class="bg-white border border-slate-200 overflow-hidden">
                    <form action="{{ route('admin.cookies.categories.update', $cat) }}" method="POST" class="p-5 border-b border-slate-200 bg-slate-50/70 space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="px-2 py-1 text-[10px] font-extrabold uppercase tracking-wider {{ $cat->is_essential ? 'bg-slate-900 text-white' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $cat->is_essential ? 'Always Active' : 'Optional' }}
                                </span>
                                <code class="text-[11px] text-slate-500">{{ $cat->key }}</code>
                            </div>
                            <div class="flex items-center gap-4">
                                @if($cat->is_essential)
                                    <span class="text-xs font-bold text-emerald-700"><i class="fas fa-lock mr-1"></i> Locked ON</span>
                                    <input type="hidden" name="is_enabled" value="1">
                                @else
                                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                                        <input type="checkbox" name="is_enabled" value="1" {{ $cat->is_enabled ? 'checked' : '' }} class="w-4 h-4">
                                        <span>Enabled</span>
                                    </label>
                                @endif
                                <button type="submit" class="admin-theme-outline-btn px-3 py-1.5 text-xs font-bold">Update Category</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <input type="text" name="name" value="{{ $cat->name }}" required class="w-full px-3 py-2 border border-slate-300 bg-white text-xs font-bold">
                            </div>
                            <div class="md:col-span-2">
                                <input type="text" name="description" value="{{ $cat->description }}" class="w-full px-3 py-2 border border-slate-300 bg-white text-xs" placeholder="Category description">
                            </div>
                            <div>
                                <input type="number" name="sort_order" value="{{ $cat->sort_order }}" min="0" class="w-full px-3 py-2 border border-slate-300 bg-white text-xs" placeholder="Sort order">
                            </div>
                        </div>
                    </form>

                    <!-- Cookies inside this category -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-white border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500">
                                    <th class="px-4 py-2.5">Cookie Name</th>
                                    <th class="px-4 py-2.5">Provider</th>
                                    <th class="px-4 py-2.5">Purpose</th>
                                    <th class="px-4 py-2.5">Duration</th>
                                    <th class="px-4 py-2.5">Status</th>
                                    <th class="px-4 py-2.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($cat->cookies as $entry)
                                    <tr>
                                        <form action="{{ route('admin.cookies.entries.update', $entry) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="cookie_category_id" value="{{ $cat->id }}">
                                            <td class="px-4 py-2.5">
                                                <input type="text" name="name" value="{{ $entry->name }}" required class="w-36 px-2 py-1 border border-slate-200 text-xs font-mono">
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <input type="text" name="provider" value="{{ $entry->provider }}" class="w-32 px-2 py-1 border border-slate-200 text-xs">
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <input type="text" name="purpose" value="{{ $entry->purpose }}" required class="w-full min-w-[200px] px-2 py-1 border border-slate-200 text-xs">
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <input type="text" name="duration" value="{{ $entry->duration }}" class="w-28 px-2 py-1 border border-slate-200 text-xs">
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input type="checkbox" name="is_active" value="1" {{ $entry->is_active ? 'checked' : '' }}>
                                                    <span class="text-[11px] font-bold {{ $entry->is_active ? 'text-emerald-700' : 'text-slate-400' }}">{{ $entry->is_active ? 'Active' : 'Off' }}</span>
                                                </label>
                                            </td>
                                            <td class="px-4 py-2.5 text-right whitespace-nowrap">
                                                <button type="submit" class="px-2.5 py-1 border border-slate-300 text-[11px] font-bold hover:bg-slate-100">Save</button>
                                        </form>
                                        <form action="{{ route('admin.cookies.entries.destroy', $entry) }}" method="POST" class="inline-block ml-1" onsubmit="return confirm('Delete this cookie entry?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 border border-red-200 text-red-600 text-[11px] font-bold hover:bg-red-50">Delete</button>
                                        </form>
                                            </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-slate-400">No cookies registered in this category yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-200 p-8 text-center text-sm text-slate-500">
                    No cookie categories found. Run <code>php artisan db:seed --class=CookieManagementSeeder</code>.
                </div>
            @endforelse
        </div>
    @elseif($tab === 'policy')
        <!-- Tab 3: Cookie Policy Page Content -->
        <form action="{{ route('admin.cookies.policy.update') }}" method="POST" class="bg-white border border-slate-200 p-6 space-y-5">
            @csrf
            <div class="pb-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">HTML Cookie Policy Page Content</h2>
                    <p class="text-xs text-slate-500 mt-1">Manage the introduction, last updated date, and optional supplemental notes displayed at <code>/cookie-policy</code>. The live cookie table is always generated automatically from your inventory.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Last Updated Date</label>
                    <input type="date" name="cookie_policy_updated_at" value="{{ old('cookie_policy_updated_at', $settings['cookie_policy_updated_at']) }}" required
                           class="w-full px-3.5 py-2.5 border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Policy Introduction</label>
                <textarea name="cookie_policy_intro" rows="3"
                          class="w-full px-3.5 py-2.5 border border-slate-300 text-sm">{{ old('cookie_policy_intro', $settings['cookie_policy_intro']) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Optional Additional HTML Notice</label>
                <textarea name="cookie_policy_custom_html" rows="6" placeholder="<p>Optional regional disclosures or specific partner notes...</p>"
                          class="w-full px-3.5 py-2.5 border border-slate-300 text-xs font-mono">{{ old('cookie_policy_custom_html', $settings['cookie_policy_custom_html']) }}</textarea>
                <p class="text-[11px] text-slate-500 mt-1">Leave blank to use the standard structured 13-section Cookie Policy template populated with your site details and live cookie inventory.</p>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-200">
                <button type="submit" class="admin-theme-btn px-5 py-2.5 text-xs font-bold">
                    <i class="fas fa-save mr-1.5"></i> Save Cookie Policy
                </button>
            </div>
        </form>
    @elseif($tab === 'consents')
        <!-- Tab 4: Anonymized Consent Logs -->
        <div class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 bg-white border border-slate-200 p-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Range:</span>
                    @foreach(['today' => 'Today', '7d' => 'Last 7 Days', '30d' => 'Last 30 Days', 'all' => 'All Time'] as $rKey => $rLabel)
                        <a href="{{ route('admin.cookies.index', ['tab' => 'consents', 'range' => $rKey]) }}"
                           class="px-3 py-1.5 text-xs font-bold border {{ ($range ?? 'all') === $rKey ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                            {{ $rLabel }}
                        </a>
                    @endforeach
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form action="{{ route('admin.cookies.logs.prune') }}" method="POST" class="inline-flex items-center gap-1.5" onsubmit="return confirm('Delete old consent logs permanently?');">
                        @csrf
                        <select name="days" class="px-2.5 py-1.5 text-xs font-semibold border border-slate-200 bg-white">
                            <option value="180">Older than 180d</option>
                            <option value="365" selected>Older than 1 yr</option>
                            <option value="730">Older than 2 yrs</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 text-xs font-bold border border-red-200 text-red-700 bg-red-50 hover:bg-red-100">
                            <i class="fas fa-broom mr-1"></i> Prune
                        </button>
                    </form>
                    <a href="{{ route('admin.cookies.export', ['range' => $range ?? 'all']) }}"
                       class="admin-theme-outline-btn inline-flex items-center gap-2 px-3.5 py-1.5 text-xs font-bold">
                        <i class="fas fa-file-csv"></i>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            @php
                $totalLogs = max(1, (int) $consentStats['total']);
                $pctAccept = $consentStats['total'] > 0 ? round(($consentStats['accepted_all'] / $totalLogs) * 100, 1) : 0;
                $pctCustom = $consentStats['total'] > 0 ? round(($consentStats['custom'] / $totalLogs) * 100, 1) : 0;
                $pctReject = $consentStats['total'] > 0 ? round(($consentStats['rejected_optional'] / $totalLogs) * 100, 1) : 0;
            @endphp
            @if($consentStats['total'] > 0)
                <div class="bg-white border border-slate-200 p-4 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
                        <span class="text-slate-800 uppercase tracking-wider text-[11px]">Consent Breakdown</span>
                        <div class="flex flex-wrap gap-4 text-[11px]">
                            <span class="text-emerald-700">Accepted All: {{ $pctAccept }}%</span>
                            <span class="text-amber-700">Custom: {{ $pctCustom }}%</span>
                            <span class="text-slate-600">Rejected Optional: {{ $pctReject }}%</span>
                        </div>
                    </div>
                    <div class="w-full h-3 bg-slate-100 flex overflow-hidden border border-slate-200">
                        @if($pctAccept > 0)
                            <div style="width: {{ $pctAccept }}%; background: #047857;" title="Accepted All: {{ $pctAccept }}%"></div>
                        @endif
                        @if($pctCustom > 0)
                            <div style="width: {{ $pctCustom }}%; background: var(--accent-gold, #C8A45D);" title="Custom: {{ $pctCustom }}%"></div>
                        @endif
                        @if($pctReject > 0)
                            <div style="width: {{ $pctReject }}%; background: var(--dark-primary, #14181F);" title="Rejected Optional: {{ $pctReject }}%"></div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-slate-200 p-4">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Consents</span>
                    <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($consentStats['total']) }}</div>
                </div>
                <div class="bg-white border border-slate-200 p-4">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Accepted All</span>
                    <div class="text-2xl font-black text-emerald-700 mt-1">{{ number_format($consentStats['accepted_all']) }}</div>
                </div>
                <div class="bg-white border border-slate-200 p-4">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Custom Selection</span>
                    <div class="text-2xl font-black text-amber-700 mt-1">{{ number_format($consentStats['custom']) }}</div>
                </div>
                <div class="bg-white border border-slate-200 p-4">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Rejected Optional</span>
                    <div class="text-2xl font-black text-slate-700 mt-1">{{ number_format($consentStats['rejected_optional']) }}</div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900">Anonymized Consent Log</h2>
                    <span class="text-[11px] text-slate-500">No IP addresses or personal info stored</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500">
                                <th class="px-4 py-2.5">Consent Token</th>
                                <th class="px-4 py-2.5">Status</th>
                                <th class="px-4 py-2.5">Categories</th>
                                <th class="px-4 py-2.5">Version</th>
                                <th class="px-4 py-2.5">Consented At</th>
                                <th class="px-4 py-2.5">Expires At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-[11px] text-slate-600">{{ \Illuminate\Support\Str::limit($log->consent_id, 18) }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase {{ $log->status === 'accepted_all' ? 'bg-emerald-50 text-emerald-700' : ($log->status === 'rejected_optional' ? 'bg-slate-100 text-slate-700' : 'bg-amber-50 text-amber-800') }}">
                                            {{ str_replace('_', ' ', $log->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-[11px]">
                                        @foreach(($log->categories ?? []) as $k => $v)
                                            <span class="inline-block mr-1.5 {{ $v ? 'text-emerald-700 font-bold' : 'text-slate-400 line-through' }}">{{ $k }}</span>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-2.5 font-mono text-[11px]">v{{ $log->policy_version }}</td>
                                    <td class="px-4 py-2.5 text-slate-600">{{ optional($log->consented_at)->format('d M Y, H:i') }}</td>
                                    <td class="px-4 py-2.5 text-slate-500">{{ optional($log->expires_at)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-slate-400">No consent submissions recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($recentLogs, 'links'))
                    <div class="p-4 border-t border-slate-200">{{ $recentLogs->links() }}</div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
