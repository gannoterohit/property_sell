@extends('layouts.admin')
@section('title', 'Colony Owners')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@endpush
@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">Colony management</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Colony Owners</h1>
            <p class="mt-1 text-sm text-slate-500">Manage owner accounts, colonies and account access.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin.data-actions dataset="colony-owners" />
            @if(\App\Models\Setting::isColoniesEnabled() && \App\Models\Setting::isColonyOwnerModuleEnabled())
                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.create') || auth()->user()->hasAdminPermission('colonies.edit'))
                    <a href="{{ route('admin.colony-owners.create') }}" class="admin-theme-bg inline-flex h-11 items-center gap-2 rounded-xl px-5 text-sm font-extrabold shadow-sm">
                        <i class="fas fa-user-plus"></i>Add Colony Owner
                    </a>
                @endif
            @elseif(!\App\Models\Setting::isColoniesEnabled())
                <span class="inline-flex h-11 items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 text-xs font-bold text-amber-800"><i class="fas fa-circle-info"></i>Colony Module is OFF</span>
            @else
                <span class="inline-flex h-11 items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 text-xs font-bold text-amber-800"><i class="fas fa-circle-info"></i>Colony Owner Module is OFF</span>
            @endif
        </div>
    </header>

    @include('admin.members.nav')

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            <i class="fas fa-circle-check mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <section class="people-kpis admin-kpis">
        @foreach([
            ['Total owners',$stats['total'],'fa-map-location-dot','admin-theme-text','admin-theme-soft'],
            ['Active',$stats['active'],'fa-circle-check','text-emerald-600','bg-emerald-50'],
            ['Deactivated',$stats['blocked'],'fa-ban','text-amber-600','bg-amber-50'],
            ['Deleted',$stats['deleted'],'fa-trash-arrow-up','text-red-600','bg-red-50'],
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

    <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
        @foreach([
            ['Total Colonies', $stats['colonies_total'] ?? 0, 'fa-city', 'text-slate-800', 'bg-slate-100', route('admin.colonies.index')],
            ['Pending Review', $stats['colonies_pending'] ?? 0, 'fa-clock', 'text-amber-700', 'bg-amber-50', route('admin.colonies.index', ['status' => 'pending_verification'])],
            ['Approved Live', $stats['colonies_approved'] ?? 0, 'fa-circle-check', 'text-emerald-700', 'bg-emerald-50', route('admin.colonies.index', ['status' => 'active'])],
            ['Rejected', $stats['colonies_rejected'] ?? 0, 'fa-circle-exclamation', 'text-rose-700', 'bg-rose-50', route('admin.colonies.index', ['status' => 'rejected'])],
            ['Colony Enquiries', $stats['enquiries_total'] ?? 0, 'fa-user-tag', 'text-indigo-700', 'bg-indigo-50', route('admin.colonies.leads')],
        ] as [$label,$value,$icon,$tone,$bg,$href])
            <a href="{{ $href }}" class="rounded-2xl border bg-white p-4 shadow-sm transition hover:border-indigo-200 hover:bg-slate-50/40">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $bg }} {{ $tone }}"><i class="fas {{ $icon }} text-xs"></i></span>
                </div>
                <p class="mt-2 text-xl font-extrabold {{ $tone }}">{{ $value }}</p>
            </a>
        @endforeach
    </section>

    <form class="owner-filter rounded-2xl border bg-white p-4 shadow-sm">
        <div class="relative">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input name="search" value="{{ request('search') }}" placeholder="Search name, email or phone..." class="h-11 w-full rounded-xl border-slate-200 pl-10 text-sm">
        </div>
        <select name="status" class="h-11 rounded-xl border-slate-200 text-sm">
            <option value="">All accounts</option>
            <option value="active" @selected(request('status')==='active')>Active</option>
            <option value="blocked" @selected(request('status')==='blocked')>Deactivated</option>
            <option value="deleted" @selected(request('status')==='deleted')>Deleted</option>
        </select>
        <select name="sort" class="h-11 rounded-xl border-slate-200 text-sm">
            <option value="latest" @selected(request('sort','latest')==='latest')>Newest first</option>
            <option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option>
            <option value="name" @selected(request('sort')==='name')>Name (A–Z)</option>
            <option value="colonies_count" @selected(request('sort')==='colonies_count')>Most colonies</option>
        </select>
        <div class="flex gap-2">
            <button class="h-11 rounded-xl bg-slate-900 px-5 text-xs font-extrabold text-white">Apply</button>
            <a href="{{ route('admin.colony-owners.index') }}" class="inline-flex h-11 items-center rounded-xl border px-4 text-xs font-extrabold text-slate-600">Reset</a>
        </div>
    </form>

    <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <div><h2 class="text-sm font-extrabold">Colony Owner Directory</h2><p class="text-xs text-slate-500">{{ $owners->total() }} accounts match the current filters</p></div>
            <span class="admin-theme-soft rounded-full px-3 py-1.5 text-[10px] font-extrabold">Page {{ $owners->currentPage() }} / {{ max(1,$owners->lastPage()) }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="owners-table admin-table-base">
                <thead class="bg-slate-50"><tr><th class="px-5 py-3">Owner</th><th class="px-4 py-3">Colonies</th><th class="px-4 py-3">Account</th><th class="px-4 py-3">Joined</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y">
                @forelse($owners as $owner)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="flex min-w-[220px] items-center gap-3">
                                <span class="admin-theme-soft flex h-10 w-10 shrink-0 items-center justify-center rounded-xl font-extrabold">{{ strtoupper(substr($owner->name,0,1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-slate-900">{{ $owner->name }}</p>
                                    <p class="truncate text-xs text-slate-400">#{{ $owner->id }} - {{ $owner->email }}</p>
                                    <div class="flex items-center gap-1.5 mt-0.5"><span class="text-[10px] text-slate-400">{{ $owner->phone ?: 'No phone number' }}</span>@if($owner->phone)<x-admin.whatsapp-btn :phone="$owner->phone" :name="$owner->name" context="Colony Owner Account on ApnaNest" size="xs" />@endif</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4"><p class="admin-theme-text text-lg font-extrabold">{{ $owner->colonies_count }}</p><p class="text-[10px] text-slate-400">colonies</p></td>
                        <td class="px-4 py-4">
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('users.block'))
                                <form method="POST" action="{{ route('admin.colony-owners.toggle',$owner) }}">
                                    @csrf
                                    <input type="hidden" name="block_reason" value="Blocked from Colony Owner directory">
                                    <button class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[10px] font-extrabold {{ $owner->is_blocked ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        <i class="fas {{ $owner->is_blocked ? 'fa-ban' : 'fa-circle-check' }}"></i>{{ $owner->is_blocked ? 'Deactivated' : 'Active' }}
                                    </button>
                                </form>
                            @else
                                <span class="rounded-full px-3 py-1.5 text-[10px] font-extrabold {{ $owner->is_blocked ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $owner->is_blocked ? 'Deactivated' : 'Active' }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-xs text-slate-500">{{ $owner->created_at?->format('d M Y') }}</td>
                        <td class="px-5 py-4">
                            @if($owner->trashed())
                                <div class="flex justify-end">
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('users.edit'))
                                        <form method="POST" action="{{ route('admin.members.restore',$owner->id) }}" class="admin-confirm" data-confirm-title="Restore {{ $owner->name }}?" data-confirm-text="This Colony Owner account will be restored with all existing colonies intact." data-confirm-button="Yes, restore" data-confirm-color="#059669" data-confirm-icon="question">@csrf<button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition"><i class="fas fa-rotate-left text-[10px]"></i>Restore</button></form>
                                    @else
                                        <span class="text-xs font-bold text-red-600">Deleted</span>
                                    @endif
                                </div>
                            @else
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.members.index',['q'=>$owner->email,'member_id'=>$owner->id]) }}" title="Member 360" class="admin-theme-soft rounded-lg px-3 py-2 text-xs font-bold"><i class="fas fa-chart-pie"></i></a>
                                    @if(\App\Models\Setting::isColoniesEnabled() && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.edit')))
                                        <x-admin.action-icon variant="edit" :href="route('admin.colony-owners.edit',$owner)" />
                                    @endif
                                    <x-admin.action-icon variant="view" :href="route('admin.colony-owners.show',$owner)" />
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-14 text-center"><i class="fas fa-users-slash text-3xl text-slate-300"></i><p class="mt-3 text-sm font-bold text-slate-600">No colony owners found</p><p class="text-xs text-slate-400">Try changing the filters.</p></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($owners->hasPages())<div class="border-t p-4">{{ $owners->withQueryString()->links() }}</div>@endif
    </section>
</div>
@endsection
