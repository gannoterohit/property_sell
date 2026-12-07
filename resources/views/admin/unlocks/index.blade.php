@extends('layouts.admin')
@section('title', 'Contact Unlocks (Leads CRM)')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@endpush

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[.2em] admin-theme-text">Service Marketplace CRM</p>
            <h1 class="mt-1 text-2xl font-extrabold">Contact Unlocks &amp; Leads</h1>
            <p class="text-sm text-slate-500">Monitor all unlocked property contacts, user inquiries, and host connection logs.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.unlocks.export', request()->query()) }}" class="rounded-xl border bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                <i class="fas fa-file-csv mr-2 text-emerald-600"></i>Export Leads CSV
            </a>
            <a href="{{ route('admin.reports') }}" class="rounded-xl border bg-white px-4 py-2.5 text-xs font-bold shadow-sm">
                <i class="fas fa-chart-line mr-2 admin-theme-text"></i>Market Analytics
            </a>
        </div>
    </header>

    <section class="admin-kpis">
        @foreach([
            ['Total Unlocks', number_format($unlockStats['total']), 'fa-unlock-keyhole', 'admin-theme-text', 'admin-theme-soft'],
            ['Unlocked Today', number_format($unlockStats['today']), 'fa-calendar-day', 'text-emerald-600', 'bg-emerald-50'],
            ['Active Seekers', number_format($unlockStats['unique_users']), 'fa-users', 'text-blue-600', 'bg-blue-50'],
            ['Unique Properties', number_format($unlockStats['unique_rooms']), 'fa-building', 'text-amber-600', 'bg-amber-50']
        ] as [$label, $value, $icon, $tone, $bg])
            <article class="rounded-2xl border bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-800">{{ $value }}</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $bg }} {{ $tone }}">
                        <i class="fas {{ $icon }}"></i>
                    </span>
                </div>
            </article>
        @endforeach
    </section>

    <form method="GET" class="rounded-2xl border bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 items-end">
            <div class="relative lg:col-span-2">
                <i class="fas fa-search absolute left-3 top-3.5 text-xs text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Search seeker, host, phone, or title..." class="h-10 w-full rounded-xl pl-9 text-xs border-slate-200">
            </div>
            <div>
                <select name="city" class="h-10 w-full rounded-xl text-xs border-slate-200">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="method" class="h-10 w-full rounded-xl text-xs border-slate-200">
                    <option value="">All Unlock Methods</option>
                    <option value="wallet" @selected(request('method') === 'wallet')>Wallet Deduction</option>
                    <option value="subscription" @selected(request('method') === 'subscription')>Subscription Package</option>
                    <option value="paid" @selected(request('method') === 'paid')>Direct Online Payment</option>
                    <option value="free" @selected(request('method') === 'free')>Free Promo / Quota</option>
                </select>
            </div>
            <div>
                <input type="date" name="from" value="{{ request('from') }}" title="From Date" class="h-10 w-full rounded-xl text-xs border-slate-200">
            </div>
            <div>
                <input type="date" name="to" value="{{ request('to') }}" title="To Date" class="h-10 w-full rounded-xl text-xs border-slate-200">
            </div>
        </div>
        <div class="flex gap-2 justify-end mt-3 pt-3 border-t border-slate-100">
            <a href="{{ route('admin.unlocks.index') }}" class="flex h-9 items-center rounded-xl border px-4 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Reset</a>
            <button type="submit" class="h-9 rounded-xl bg-slate-900 px-5 text-xs font-bold text-white hover:bg-slate-800 transition">Apply Filters</button>
        </div>
    </form>

    <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
        <div class="flex items-center justify-between border-b px-5 py-4 bg-slate-50/50">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Contact Reveal Transactions</h2>
                <p class="text-xs text-slate-500">{{ $unlocks->total() }} total contacts revealed</p>
            </div>
            <span class="rounded-full admin-theme-soft px-3 py-1 text-xs font-bold admin-theme-text whitespace-nowrap">
                Page {{ $unlocks->currentPage() }} of {{ $unlocks->lastPage() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs min-w-[850px]">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Seeker (User)</th>
                        <th class="py-3 px-4">Property Details</th>
                        <th class="py-3 px-4">Host (Owner / Broker)</th>
                        <th class="py-3 px-4">Unlock Mode</th>
                        <th class="py-3 px-4">Unlocked At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($unlocks as $item)
                        @php
                            $user = $item->user;
                            $room = $item->room;
                            $host = $room?->listing_type === 'broker' ? ($room?->broker ?: $room?->owner) : $room?->owner;
                            $userPhone = preg_replace('/[^0-9]/', '', $user?->phone ?? '');
                            $hostPhone = preg_replace('/[^0-9]/', '', $host?->phone ?? '');
                            if (strlen($userPhone) === 10) $userPhone = '91' . $userPhone;
                            if (strlen($hostPhone) === 10) $hostPhone = '91' . $hostPhone;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700 font-bold text-xs">
                                        {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <a href="{{ $user ? route('admin.members.index', ['member_id' => $user->id]) : '#' }}" class="font-bold text-slate-900 hover:text-blue-600 transition truncate max-w-[140px]">
                                                {{ $user?->name ?? 'Deleted User' }}
                                            </a>
                                            @if($userPhone)
                                                <a href="https://wa.me/{{ $userPhone }}?text={{ urlencode('Hello ' . ($user?->name ?? 'User') . ', regarding your property inquiry on ApnaNest...') }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 text-[11px]" title="Chat on WhatsApp">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-slate-500 font-mono">{{ $user?->phone ?: 'No phone' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4">
                                @if($room)
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.rooms.show', $room) }}" class="font-bold text-slate-900 hover:text-blue-600 transition block truncate max-w-[220px]" title="{{ $room->title }}">
                                            {{ $room->title }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold {{ $room->purpose === 'sell' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ strtoupper($room->purpose ?? 'RENT') }}
                                            </span>
                                            <span class="text-[11px] text-slate-500"><i class="fas fa-location-dot text-[10px] mr-1 text-slate-400"></i>{{ $room->city }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Listing deleted</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                @if($host)
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-bold text-slate-900 truncate max-w-[130px]">{{ $host->name }}</span>
                                            @if($hostPhone)
                                                <a href="https://wa.me/{{ $hostPhone }}?text={{ urlencode('Hello ' . $host->name . ', regarding your listing ' . ($room?->title ?? '') . ' on ApnaNest...') }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 text-[11px]" title="Chat on WhatsApp">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[10px] px-1.5 py-0.5 rounded font-bold uppercase {{ $room?->listing_type === 'broker' ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-700' }}">
                                                {{ $room?->listing_type === 'broker' ? 'Broker' : 'Owner' }}
                                            </span>
                                            <span class="text-[11px] text-slate-500 font-mono">{{ $host->phone ?: 'No phone' }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Host unknown</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                @if($item->payment_id)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                                        <i class="fas fa-credit-card text-[9px]"></i> Direct Paid
                                    </span>
                                @elseif(str_contains(strtolower($item->notes ?? ''), 'wallet'))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700">
                                        <i class="fas fa-wallet text-[9px]"></i> Wallet Balance
                                    </span>
                                @elseif(str_contains(strtolower($item->notes ?? ''), 'subscription'))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700">
                                        <i class="fas fa-tags text-[9px]"></i> Subscription Quota
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                        <i class="fas fa-gift text-[9px]"></i> Free Quota
                                    </span>
                                @endif
                                @if($item->notes)
                                    <p class="text-[10px] text-slate-400 mt-1 truncate max-w-[180px]" title="{{ $item->notes }}">{{ $item->notes }}</p>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-900">{{ ($item->unlocked_at ?: $item->created_at)->format('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400">{{ ($item->unlocked_at ?: $item->created_at)->format('h:i A') }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <i class="fas fa-unlock-keyhole text-3xl mb-2 text-slate-300"></i>
                                <p class="font-bold text-sm text-slate-600">No contact unlocks found</p>
                                <p class="text-xs">Adjust your search or filter settings to view records.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($unlocks->hasPages())
            <div class="border-t p-4 bg-slate-50/50">
                {{ $unlocks->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
