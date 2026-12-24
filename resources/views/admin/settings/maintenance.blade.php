@extends('layouts.admin')
@section('title', 'Maintenance Controls')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/status-toggle.css') }}">

@endpush
@section('admin-content')
@php
    $on = fn ($key, $default = '0') => filter_var(\App\Models\Setting::get($key, $default), FILTER_VALIDATE_BOOLEAN);
    $brokerOn = fn ($key, $default = '0') => \App\Models\BrokerSetting::isEnabled($key, $default);
    $controlGroups = [
        [
            'title' => 'Property modules & approvals',
            'description' => 'Control which property operations are live and how new submissions are reviewed.',
            'controls' => [
                ['module_rent_enabled', 'Enable Rent Module', 'Enables room & flat rentals, monthly rent searches, and tenant filters across the site.', 'fa-key', '1'],
                ['module_sell_enabled', 'Enable Sell Module', 'ON shows Buy / Sell property options across the portal. OFF hides all sale features.', 'fa-tag', '0'],
                ['module_colonies_enabled', 'Enable Colonies Module', 'ON shows Colonies & Townships pages and navbar tabs. OFF hides all colony features.', 'fa-city', '1'],
            ],
        ],
        [
            'title' => 'Listings & enquiries',
            'description' => 'Control new property posts and enquiries. Existing listings stay visible.',
            'controls' => [
                ['new_listings_enabled', 'New listing submissions', 'Allow owners and brokers to submit new properties. Existing listings are not deleted.', 'fa-building-circle-arrow-right', '1'],
                ['property_enquiry_enabled', 'Property enquiries', 'Allow users and guests to send property enquiries.', 'fa-comments', '1'],
            ],
        ],
        [
            'title' => 'Payments & app access',
            'description' => 'Payment availability is separate from the prices configured in Business Settings.',
            'controls' => [
                ['payments_enabled', 'Payments', 'Allow new purchases and payment-backed services.', 'fa-credit-card', '1'],
                ['contact_unlock_enabled', 'Contact unlock', 'Allow users to unlock owner and broker contact details when payments are available.', 'fa-address-card', '1'],
                ['subscription_enabled', 'Subscriptions', 'Allow new subscription purchases without changing existing records.', 'fa-crown', '1'],
                ['mobile_api_enabled', 'Mobile App API', 'Allow mobile applications to connect to v1 API endpoints.', 'fa-mobile-screen', '1'],
            ],
        ],
        [
            'title' => 'Platform features',
            'description' => 'Independent controls: Referral = free unlocks | Wallet = cash | Promo Codes = discounts.',
            'controls' => [
                ['referral_enabled', 'Referral System', 'ON: gives configured free unlocks after signup. OFF: pauses new rewards; earned unlocks stay.', 'fa-share-nodes', '1'],
                ['wallet_enabled', 'Wallet System', 'ON: use cash balance and view history. OFF: pauses Wallet; balance stays safe.', 'fa-wallet', '1'],
                ['promo_enabled', 'Promo Codes', 'ON: discounts eligible checkouts. OFF: codes pause; saved offers stay. Popups are separate.', 'fa-ticket', '1'],
            ],
        ],
    ];
    $propertyControlGroup = array_shift($controlGroups);
    $platformFeatureGroup = array_pop($controlGroups);
@endphp
<div class="space-y-6 p-5 lg:p-7" x-data="{
    maintenance_mode: {{ $on('maintenance_mode') ? 'true' : 'false' }},
    new_listings_enabled: {{ $on('new_listings_enabled', '1') ? 'true' : 'false' }},
    property_enquiry_enabled: {{ $on('property_enquiry_enabled', '1') ? 'true' : 'false' }},
    contact_unlock_enabled: {{ $on('contact_unlock_enabled', '1') ? 'true' : 'false' }},
    subscription_enabled: {{ $on('subscription_enabled', '1') ? 'true' : 'false' }},
    payments_enabled: {{ $on('payments_enabled', '1') ? 'true' : 'false' }},
    owner_module_enabled: {{ $on('owner_module_enabled', '1') ? 'true' : 'false' }},
    colony_owner_module_enabled: {{ $on('colony_owner_module_enabled', '1') ? 'true' : 'false' }},
    user_panel_enabled: {{ $on('user_panel_enabled', '1') ? 'true' : 'false' }},
    broker_module_enabled: {{ $brokerOn('broker_module_enabled', '1') ? 'true' : 'false' }},
    broker_verification_enabled: {{ $brokerOn('broker_verification_enabled', '1') ? 'true' : 'false' }},
    mobile_api_enabled: {{ $on('mobile_api_enabled', '1') ? 'true' : 'false' }},
    module_rent_enabled: {{ $on('module_rent_enabled', '1') ? 'true' : 'false' }},
    module_sell_enabled: {{ $on('module_sell_enabled', '0') ? 'true' : 'false' }},
    module_colonies_enabled: {{ $on('module_colonies_enabled', '1') ? 'true' : 'false' }},
    referral_enabled: {{ $on('referral_enabled', '1') ? 'true' : 'false' }},
    wallet_enabled: {{ $on('wallet_enabled', '1') ? 'true' : 'false' }},
    promo_enabled: {{ $on('promo_enabled', '1') ? 'true' : 'false' }},
    savingKey: null,
    saveMessage: '',
    saveError: false,
    saveUrl: @js(route('admin.maintenance.update')),
    csrfToken: @js(csrf_token()),
    async saveSetting(key, value = null) {
        const isToggle = value === null;
        this.savingKey = key;
        this.saveMessage = 'Saving...';
        this.saveError = false;

        const body = new FormData();
        body.append('_token', this.csrfToken);
        body.append(key, isToggle ? (this[key] ? '1' : '0') : value);

        try {
            const response = await fetch(this.saveUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body,
                credentials: 'same-origin'
            });

            const text = await response.text();
            let result = {};
            try {
                result = text ? JSON.parse(text) : {};
            } catch (_) {}
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Setting could not be updated.');
            }

            this.saveMessage = 'Saved';
            window.setTimeout(() => { if (this.saveMessage === 'Saved') this.saveMessage = ''; }, 1800);
        } catch (error) {
            if (isToggle) this[key] = !this[key];
            this.saveError = true;
            this.saveMessage = error.message || 'Setting could not be updated.';
        } finally {
            this.savingKey = null;
        }
    }
}">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">System settings</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Maintenance & Availability</h1>
        <p class="mt-1 text-sm text-slate-500">Control which parts of the site are available. This page does not change prices; admin access and payment webhooks always remain available.</p>
    </div>
    <nav class="flex flex-wrap gap-2" aria-label="Related business settings">
        <a href="{{ route('admin.settings') }}#fees" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50"><i class="fas fa-rupee-sign mr-1"></i> Pricing &amp; Fees</a>
        <a href="{{ route('admin.settings') }}#appearance" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50"><i class="fas fa-paint-brush mr-1"></i> Appearance</a>
        <a href="{{ route('admin.settings') }}#landing" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50"><i class="fas fa-home mr-1"></i> Landing Page</a>
    </nav>
    @if($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ $errors->first() }}</div>@endif
    <form action="{{ route('admin.maintenance.update') }}" method="POST" class="space-y-6">@csrf
        <section class="overflow-hidden rounded-2xl border {{ $on('maintenance_mode') ? 'border-red-200' : 'border-slate-200' }} bg-white shadow-sm">
            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6"><div class="flex gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $on('maintenance_mode') ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600' }}"><i class="fas fa-power-off"></i></span><div><h2 class="font-extrabold text-slate-900">Global maintenance mode</h2><p class="mt-1 text-sm text-slate-500">Public website and member workspaces show the maintenance page. Admin stays accessible.</p></div></div><div class="flex shrink-0 items-center gap-3"><input type="hidden" name="maintenance_mode" :value="maintenance_mode ? 1 : 0"><button type="button" role="switch" :aria-checked="maintenance_mode" @click="maintenance_mode = !maintenance_mode; $nextTick(() => saveSetting('maintenance_mode'))" class="toggle-btn" :class="maintenance_mode ? 'toggle-btn-active toggle-btn-danger' : 'toggle-btn-inactive'"><span class="toggle-track" :class="maintenance_mode ? 'toggle-track-active toggle-track-danger' : 'toggle-track-inactive'"><span class="toggle-knob" :class="maintenance_mode ? 'toggle-knob-active' : 'toggle-knob-inactive'"></span></span><span class="toggle-label" x-text="maintenance_mode ? 'ON' : 'OFF'"></span></button></div></div>
            <div class="grid gap-5 border-t border-slate-200 bg-slate-50/60 p-5 sm:p-6 lg:grid-cols-2"><div><label class="mb-2 block text-sm font-bold text-slate-700">Maintenance heading *</label><input name="maintenance_title" required maxlength="120" value="{{ old('maintenance_title', \App\Models\Setting::get('maintenance_title', 'Website is currently under maintenance')) }}" class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm /20"></div><div><label class="mb-2 block text-sm font-bold text-slate-700">Expected reopening time</label><input type="datetime-local" name="maintenance_reopening_at" value="{{ old('maintenance_reopening_at', \App\Models\Setting::get('maintenance_reopening_at')) }}" class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm /20"></div><div class="lg:col-span-2"><label class="mb-2 block text-sm font-bold text-slate-700">Visitor message *</label><textarea name="maintenance_message" required maxlength="500" rows="3" class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm /20">{{ old('maintenance_message', \App\Models\Setting::get('maintenance_message', 'We are improving your experience and will be back soon.')) }}</textarea></div></div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="font-extrabold text-slate-900">Member modules</h2>
                <p class="mt-1 text-sm text-slate-500">Enable or pause owner, colony owner, user, and broker workspaces.</p>
            </div>
            <div class="grid gap-3 lg:grid-cols-2">
                @foreach([
                    ['owner_module_enabled','Owner Module','ON enables owner sign-up, login, dashboard, and listing management. OFF blocks owner workspace access; already-published public listings remain visible.','fa-house-user'],
                    ['colony_owner_module_enabled','Colony Owner Module','ON enables colony owner sign-up, login, dashboard, and panel access. OFF blocks colony owner workspace access; admin colony management and public colonies remain active.','fa-map-location-dot'],
                    ['user_panel_enabled','User Panel','Controls the complete user dashboard, profile, wallet, wishlist, complaints and user APIs.','fa-users'],
                    ['broker_module_enabled','Broker Module','Controls broker/agent registration, login, dashboard, listings and broker APIs.','fa-handshake'],
                ] as [$key,$label,$description,$icon])
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <span class="flex min-w-0 gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white admin-theme-text shadow-sm"><i class="fas {{ $icon }}"></i></span>
                            <span><span class="block text-sm font-bold text-slate-900">{{ $label }}</span><span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $description }}</span></span>
                        </span>
                        <span class="flex shrink-0 items-center gap-2">
                            <input type="hidden" name="{{ $key }}" :value="{{ $key }} ? 1 : 0">
                            <button type="button" role="switch" :aria-checked="{{ $key }}" :disabled="savingKey === '{{ $key }}'" @click="{{ $key }} = !{{ $key }}; $nextTick(() => saveSetting('{{ $key }}'))" class="toggle-btn" :class="{{ $key }} ? 'toggle-btn-active' : 'toggle-btn-inactive'">
                                <span class="toggle-track" :class="{{ $key }} ? 'toggle-track-active' : 'toggle-track-inactive'"><span class="toggle-knob" :class="{{ $key }} ? 'toggle-knob-active' : 'toggle-knob-inactive'"></span></span>
                                <span class="toggle-label" x-text="{{ $key }} ? 'ON' : 'OFF'"></span>
                            </button>
                        </span>
                    </div>
                @endforeach
                <div x-show="broker_module_enabled" x-cloak class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="flex min-w-0 gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white admin-theme-text shadow-sm"><i class="fas fa-user-check"></i></span>
                        <span><span class="block text-sm font-bold text-slate-900">Admin Approval for Brokers</span><span class="mt-0.5 block text-xs leading-5 text-slate-500">ON requires Admin approval for new brokers. OFF automatically approves them after registration.</span></span>
                    </span>
                    <span class="flex shrink-0 items-center gap-2">
                        <input type="hidden" name="broker_verification_enabled" :value="broker_verification_enabled ? 1 : 0">
                        <button type="button" role="switch" :aria-checked="broker_verification_enabled" :disabled="savingKey === 'broker_verification_enabled'" @click="broker_verification_enabled = !broker_verification_enabled; $nextTick(() => saveSetting('broker_verification_enabled'))" class="toggle-btn" :class="broker_verification_enabled ? 'toggle-btn-active' : 'toggle-btn-inactive'">
                            <span class="toggle-track" :class="broker_verification_enabled ? 'toggle-track-active' : 'toggle-track-inactive'"><span class="toggle-knob" :class="broker_verification_enabled ? 'toggle-knob-active' : 'toggle-knob-inactive'"></span></span>
                            <span class="toggle-label" x-text="broker_verification_enabled ? 'ON' : 'OFF'"></span>
                        </button>
                    </span>
                </div>
            </div>
            <p x-show="!broker_module_enabled" x-cloak class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700"><i class="fas fa-circle-info mr-1"></i>Admin Approval is not applicable while Broker Module is OFF.</p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="font-extrabold text-slate-900">{{ $propertyControlGroup['title'] }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $propertyControlGroup['description'] }}</p>
            </div>
            <div class="grid gap-3 lg:grid-cols-2">
                @foreach($propertyControlGroup['controls'] as [$key,$label,$description,$icon,$default])
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 transition">
                        <span class="flex min-w-0 gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white admin-theme-text shadow-sm"><i class="fas {{ $icon }}"></i></span>
                            <span>
                                <span class="block text-sm font-bold text-slate-900">{{ $label }}</span>
                                <span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $description }}</span>
                            </span>
                        </span>
                        <span class="flex shrink-0 items-center gap-2">
                            <input type="hidden" name="{{ $key }}" :value="{{ $key }} ? 1 : 0">
                            <button type="button" role="switch" :aria-checked="{{ $key }}" :disabled="savingKey === '{{ $key }}'" @click="{{ $key }} = !{{ $key }}; $nextTick(() => saveSetting('{{ $key }}'))" class="toggle-btn" :class="{{ $key }} ? 'toggle-btn-active' : 'toggle-btn-inactive'">
                                <span class="toggle-track" :class="{{ $key }} ? 'toggle-track-active' : 'toggle-track-inactive'"><span class="toggle-knob" :class="{{ $key }} ? 'toggle-knob-active' : 'toggle-knob-inactive'"></span></span>
                                <span class="toggle-label" x-text="{{ $key }} ? 'ON' : 'OFF'"></span>
                            </button>
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="font-extrabold text-slate-900">{{ $platformFeatureGroup['title'] }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $platformFeatureGroup['description'] }}</p>
            </div>
            <div class="grid gap-3 lg:grid-cols-2">
                @foreach($platformFeatureGroup['controls'] as [$key,$label,$description,$icon,$default])
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 transition">
                        <span class="flex min-w-0 gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white admin-theme-text shadow-sm"><i class="fas {{ $icon }}"></i></span>
                            <span>
                                <span class="block text-sm font-bold text-slate-900">{{ $label }}</span>
                                <span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $description }}</span>
                            </span>
                        </span>
                        <span class="flex shrink-0 items-center gap-2">
                            <input type="hidden" name="{{ $key }}" :value="{{ $key }} ? 1 : 0">
                            <button type="button" role="switch" :aria-checked="{{ $key }}" :disabled="savingKey === '{{ $key }}'" @click="{{ $key }} = !{{ $key }}; $nextTick(() => saveSetting('{{ $key }}'))" class="toggle-btn" :class="{{ $key }} ? 'toggle-btn-active' : 'toggle-btn-inactive'">
                                <span class="toggle-track" :class="{{ $key }} ? 'toggle-track-active' : 'toggle-track-inactive'"><span class="toggle-knob" :class="{{ $key }} ? 'toggle-knob-active' : 'toggle-knob-inactive'"></span></span>
                                <span class="toggle-label" x-text="{{ $key }} ? 'ON' : 'OFF'"></span>
                            </button>
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 grid gap-3 border-t border-slate-200 pt-5 sm:grid-cols-2">
                <label class="block rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="block text-sm font-bold text-slate-900">Referrer reward</span>
                    <span class="mt-1 block text-xs text-slate-500">Unlocks for the person who shared the link. 0 = no reward.</span>
                    <span class="mt-3 flex items-center gap-2">
                        <input type="number" min="0" max="20" step="1" required
                            value="{{ \App\Models\Setting::get('referral_referrer_unlocks', 1) }}"
                            :disabled="savingKey === 'referral_referrer_unlocks'"
                            @change="saveSetting('referral_referrer_unlocks', $event.target.value)"
                            class="w-24 rounded-lg border-slate-200 bg-white px-3 py-2 text-sm font-bold">
                        <span class="text-xs font-semibold text-slate-500">unlocks per signup</span>
                    </span>
                </label>
                <label class="block rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="block text-sm font-bold text-slate-900">New user reward</span>
                    <span class="mt-1 block text-xs text-slate-500">Unlocks for the friend who signs up. 0 = no reward.</span>
                    <span class="mt-3 flex items-center gap-2">
                        <input type="number" min="0" max="20" step="1" required
                            value="{{ \App\Models\Setting::get('referral_joiner_unlocks', 1) }}"
                            :disabled="savingKey === 'referral_joiner_unlocks'"
                            @change="saveSetting('referral_joiner_unlocks', $event.target.value)"
                            class="w-24 rounded-lg border-slate-200 bg-white px-3 py-2 text-sm font-bold">
                        <span class="text-xs font-semibold text-slate-500">unlocks per signup</span>
                    </span>
                </label>
                <p class="text-xs text-slate-500 sm:col-span-2">Set each reward from 0–20. Changes affect future signups only.</p>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="font-extrabold text-slate-900">Feature availability</h2>
                    <p class="mt-1 text-sm text-slate-500">Use each switch for one clear purpose. Fee amounts are managed separately in Business Settings.</p>
                </div>
                <a href="{{ route('admin.settings') }}#broker" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 inline-flex items-center gap-1.5 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                    <i class="fas fa-handshake"></i> Broker pricing &amp; onboarding rules <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            @foreach($controlGroups as $group)
                <div class="mb-6 last:mb-0">
                    <div class="mb-3">
                        <h3 class="text-sm font-extrabold text-slate-800">{{ $group['title'] }}</h3>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $group['description'] }}</p>
                    </div>
                    <div class="grid gap-3 lg:grid-cols-2">
                        @foreach($group['controls'] as [$key,$label,$description,$icon,$default])
                            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 transition">
                                <span class="flex min-w-0 gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white admin-theme-text shadow-sm"><i class="fas {{ $icon }}"></i></span>
                                    <span>
                                        <span class="block text-sm font-bold text-slate-900">{{ $label }}</span>
                                        <span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $description }}</span>
                                    </span>
                                </span>
                                <span class="flex shrink-0 items-center gap-2">
                                    <input type="hidden" name="{{ $key }}" :value="{{ $key }} ? 1 : 0">
                                    <button type="button" role="switch" :aria-checked="{{ $key }}" :disabled="savingKey === '{{ $key }}'" @click="{{ $key }} = !{{ $key }}; $nextTick(() => saveSetting('{{ $key }}'))" class="toggle-btn" :class="{{ $key }} ? 'toggle-btn-active' : 'toggle-btn-inactive'">
                                        <span class="toggle-track" :class="{{ $key }} ? 'toggle-track-active' : 'toggle-track-inactive'"><span class="toggle-knob" :class="{{ $key }} ? 'toggle-knob-active' : 'toggle-knob-inactive'"></span></span>
                                        <span class="toggle-label" x-text="{{ $key }} ? 'ON' : 'OFF'"></span>
                                    </button>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>

        <div x-show="saveMessage" x-transition class="fixed bottom-5 right-5 z-[1000] rounded-xl px-4 py-3 text-sm font-bold shadow-lg" :class="saveError ? 'bg-red-600 text-white' : 'bg-slate-900 text-white'">
            <i class="mr-1.5" :class="savingKey ? 'fas fa-spinner fa-spin' : (saveError ? 'fas fa-circle-exclamation' : 'fas fa-circle-check')"></i>
            <span x-text="saveMessage"></span>
        </div>
    </form>
</div>
@endsection
