@extends('layouts.admin')

@section('title','Property Owners')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">

@endpush

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">People management</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Property Owners</h1>
            <p class="mt-1 text-sm text-slate-500">Manage owner KYC, listings and account access.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin.data-actions dataset="owners" />
            @if(\App\Models\Setting::isOwnerModuleEnabled())
                <a href="{{ route('admin.owners.create') }}" class="admin-theme-bg inline-flex h-11 items-center gap-2 rounded-xl px-5 text-sm font-extrabold shadow-sm">
                    <i class="fas fa-user-plus"></i>Add Owner
                </a>
            @else
                <span class="inline-flex h-11 items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 text-xs font-bold text-amber-800">
                    <i class="fas fa-circle-info"></i>Owner Module is OFF
                </span>
            @endif
        </div>
    </header>

    @include('admin.members.nav')

    <section class="people-kpis admin-kpis">
        @foreach([
            ['Total owners',$memberStats['total'],'fa-user-tie','admin-theme-text','admin-theme-soft'],
            ['KYC verified',$memberStats['verified'],'fa-user-check','text-emerald-600','bg-emerald-50'],
            ['Blocked',$memberStats['blocked'],'fa-ban','text-amber-600','bg-amber-50'],
            ['Deleted',$memberStats['deleted'],'fa-trash-arrow-up','text-red-600','bg-red-50'],
        ] as [$label,$value,$icon,$tone,$bg])
            <div class="rounded-2xl border bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $bg }} {{ $tone }}"><i class="fas {{ $icon }}"></i></span>
                </div>
                <p class="mt-3 text-2xl font-extrabold {{ $tone }}">{{ $value }}</p>
            </div>
        @endforeach
    </section>

    <form class="owner-filter rounded-2xl border bg-white p-4 shadow-sm">
        <div class="relative">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input name="search" value="{{ request('search') }}" placeholder="Search name, email or phone..." class="h-11 w-full rounded-xl border-slate-200 pl-10 text-sm">
        </div>
        <select name="verification_status" class="h-11 rounded-xl border-slate-200 text-sm">
            <option value="">All KYC states</option>
            @foreach(['pending','under_review','verified','rejected'] as $v)
                <option value="{{ $v }}" @selected(request('verification_status')===$v)>{{ ucfirst(str_replace('_',' ',$v)) }}</option>
            @endforeach
        </select>
        <select name="status" class="h-11 rounded-xl border-slate-200 text-sm">
            <option value="">All accounts</option>
            <option value="active" @selected(request('status')==='active')>Active</option>
            <option value="blocked" @selected(request('status')==='blocked')>Blocked</option>
            <option value="deleted" @selected(request('status')==='deleted')>Deleted</option>
        </select>
        <div class="flex gap-2">
            <button class="h-11 rounded-xl bg-slate-900 px-5 text-xs font-extrabold text-white">Apply</button>
            <a href="{{ route('admin.owners') }}" class="inline-flex h-11 items-center rounded-xl border px-4 text-xs font-extrabold text-slate-600">Reset</a>
        </div>
    </form>

    <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <div>
                <h2 class="text-sm font-extrabold">Owner Directory</h2>
                <p class="text-xs text-slate-500">{{ $owners->total() }} accounts match the current filters</p>
            </div>
            <span class="admin-theme-soft rounded-full px-3 py-1.5 text-[10px] font-extrabold">Page {{ $owners->currentPage() }} / {{ max(1,$owners->lastPage()) }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="owners-table admin-table-base">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3">Owner</th>
                        <th class="px-4 py-3">Listings</th>
                        <th class="px-4 py-3">KYC</th>
                        <th class="px-4 py-3">Account</th>
                        <th class="px-4 py-3">Benefits</th>
                        <th class="px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($owners as $owner)
                        @php
                            $tone=match($owner->verification_status){
                                'verified'=>'bg-emerald-50 text-emerald-700',
                                'rejected'=>'bg-red-50 text-red-700',
                                'under_review'=>'bg-sky-50 text-sky-700',
                                default=>'bg-amber-50 text-amber-700'
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex min-w-[220px] items-center gap-3">
                                    <span class="admin-theme-soft flex h-10 w-10 shrink-0 items-center justify-center rounded-xl font-extrabold">{{ strtoupper(substr($owner->name,0,1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-extrabold text-slate-900">{{ $owner->name }}</p>
                                        <p class="truncate text-xs text-slate-400">#{{ $owner->id }} - {{ $owner->email }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[10px] text-slate-400">{{ $owner->phone ?: 'No phone number' }}</span>
                                            @if($owner->phone)
                                                <x-admin.whatsapp-btn :phone="$owner->phone" :name="$owner->name" context="Property Owner Account on ApnaNest" size="xs" />
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4"><p class="admin-theme-text text-lg font-extrabold">{{ $owner->rooms_count }}</p><p class="text-[10px] text-slate-400">properties</p></td>
                            <td class="px-4 py-4"><span class="rounded-full px-2.5 py-1 text-[10px] font-extrabold {{ $tone }}">{{ ucfirst(str_replace('_',' ',$owner->verification_status)) }}</span></td>
                            <td class="px-4 py-4">
                                <x-admin.status-toggle
                                    :active="!$owner->is_blocked"
                                    active-label="Active"
                                    inactive-label="Blocked"
                                    :action="route('admin.owners.toggleBlock', $owner)"
                                    :data-label="$owner->name"
                                    method="POST"
                                />
                                <p class="mt-1 text-[10px] text-slate-400">Joined {{ $owner->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-4 py-4"><p class="text-xs font-bold">&#8377;{{ number_format($owner->wallet_balance,2) }}</p><p class="text-[10px] text-slate-400">{{ $owner->free_unlocks ?? 0 }} unlocks</p></td>
                            <td class="px-5 py-4">
                                @if($owner->trashed())
                                    <div class="flex justify-end">
                                        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('users.edit'))
                                            <form method="POST" action="{{ route('admin.members.restore',$owner->id) }}" class="admin-confirm" data-confirm-title="Restore {{ $owner->name }}?" data-confirm-text="This owner account will be restored and retain all existing listings." data-confirm-button="Yes, restore" data-confirm-color="#059669" data-confirm-icon="question">@csrf<button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition"><i class="fas fa-rotate-left text-[10px]"></i>Restore</button></form>
                                        @else
                                            <span class="text-xs font-bold text-red-600">Deleted</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="flex justify-end gap-2">
                                        @if($owner->verification_status !== 'verified')
                                            <form method="POST" action="{{ route('admin.owners.remind-kyc', $owner) }}" class="inline">
                                                @csrf
                                                <button type="submit" title="Send 1-Click KYC Reminder" class="rounded-lg bg-amber-50 px-2.5 py-2 text-xs font-bold text-amber-700 hover:bg-amber-100 transition">
                                                    <i class="fas fa-bell"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.owners.detail',$owner) }}#direct-msg-card" title="Send Direct Notification / SMS" class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition"><i class="fas fa-paper-plane"></i></a>
                                        <a href="{{ route('admin.members.index',['q'=>$owner->email,'member_id'=>$owner->id]) }}" title="Member 360" class="admin-theme-soft rounded-lg px-3 py-2 text-xs font-bold"><i class="fas fa-chart-pie"></i></a>
                                        <x-admin.action-icon variant="view" :href="route('admin.owners.detail',$owner)" />
                                        <x-admin.action-icon variant="edit" :href="route('admin.owners.edit',$owner)" />
                                        <form method="POST" action="{{ route('admin.owners.destroy',$owner) }}" class="admin-confirm" data-confirm-title="Delete {{ $owner->name }}?" data-confirm-text="The account will be soft deleted and can be restored from the Deleted filter. Listings are retained." data-confirm-button="Yes, delete owner">
                                            @csrf
                                            @method('DELETE')
                                            <x-admin.action-icon variant="delete" type="submit" />
                                        </form>
                                    </div>

                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-14 text-center"><i class="fas fa-users-slash text-3xl text-slate-300"></i><p class="mt-3 text-sm font-bold text-slate-600">No owners found</p><p class="text-xs text-slate-400">Try changing the filters.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($owners->hasPages())<div class="border-t p-4">{{ $owners->withQueryString()->links() }}</div>@endif
    </section>
</div>
@endsection
