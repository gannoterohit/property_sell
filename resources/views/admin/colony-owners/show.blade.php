@extends('layouts.admin')
@section('title', 'Colony Owner: '.$user->name)
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@endpush
@section('admin-content')
<div class="space-y-6 p-5 lg:p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
            <span class="admin-theme-soft flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl font-extrabold">{{ strtoupper(substr($user->name,0,1)) }}</span>
            <div>
                <p class="admin-theme-text text-xs font-extrabold uppercase tracking-wider">Colony Owner Profile</p>
                <h1 class="text-2xl font-extrabold text-slate-950">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $user->email }} · {{ $user->phone ?: 'No phone' }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(\App\Models\Setting::isColoniesEnabled() && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.create')))
                <a href="{{ route('admin.colonies.create', ['user_id' => $user->id]) }}" class="inline-flex items-center gap-2 rounded-xl admin-theme-bg px-4 py-2.5 text-sm font-bold text-white"><i class="fas fa-plus"></i>Add Colony</a>
            @endif
            @if(\App\Models\Setting::isColoniesEnabled() && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.edit')))
                <a href="{{ route('admin.colony-owners.edit', $user) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50"><i class="fas fa-pen"></i>Edit</a>
            @endif
            @if($user->phone)
                <x-admin.whatsapp-btn :phone="$user->phone" :name="$user->name" context="Colony Owner Account on ApnaNest" size="sm" :show-text="true" />
            @endif
            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('users.block'))
                <form method="POST" action="{{ route('admin.colony-owners.toggle',$user) }}" class="admin-confirm" data-confirm-title="{{ $user->is_blocked ? 'Activate account?' : 'Deactivate account?' }}" data-confirm-button="{{ $user->is_blocked ? 'Activate' : 'Deactivate' }}">
                    @csrf
                    <input type="hidden" name="block_reason" value="Blocked from Colony Owner admin panel">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold {{ $user->is_blocked ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        <i class="fas {{ $user->is_blocked ? 'fa-play' : 'fa-ban' }}"></i>{{ $user->is_blocked ? 'Activate account' : 'Deactivate account' }}
                    </button>
                </form>
            @endif
            @if(!$user->trashed() && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('users.delete')))
                <form method="POST" action="{{ route('admin.colony-owners.destroy',$user) }}" class="admin-confirm" data-confirm-title="Delete colony owner?" data-confirm-text="The account will be soft deleted and can be restored from Member 360." data-confirm-button="Delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-100">
                        <i class="fas fa-trash"></i>Delete
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.members.index',['q'=>$user->email,'member_id'=>$user->id]) }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white"><i class="fas fa-chart-pie"></i>Member 360</a>
            <a href="{{ route('admin.colony-owners.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50"><i class="fas fa-arrow-left"></i>Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800"><i class="fas fa-circle-check mr-2"></i>{{ session('success') }}</div>
    @endif

    @include('admin.members.nav')

    <section class="people-kpis admin-kpis">
        @foreach([
            ['Owned colonies',$colonies->total(),'fa-map-location-dot','admin-theme-text','admin-theme-soft'],
            ['Account status',$user->is_blocked ? 'Deactivated':'Active',$user->is_blocked ? 'fa-ban':'fa-circle-check',$user->is_blocked?'text-amber-600':'text-emerald-600',$user->is_blocked?'bg-amber-50':'bg-emerald-50'],
            ['Joined',$user->created_at?->format('d M Y'),'fa-calendar','text-sky-600','bg-sky-50'],
            ['Verification',ucfirst(str_replace('_',' ', $user->verification_status ?: 'pending')),'fa-id-card','text-slate-600','bg-slate-100'],
        ] as [$label,$value,$icon,$tone,$bg])
            <div class="rounded-2xl border bg-white p-4 shadow-sm"><div class="flex items-center justify-between"><p class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</p><span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $bg }} {{ $tone }}"><i class="fas {{ $icon }}"></i></span></div><p class="mt-3 text-lg font-extrabold {{ $tone }}">{{ $value }}</p></div>
        @endforeach
    </section>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
            <div class="flex items-center justify-between border-b px-5 py-4"><div><h2 class="text-sm font-extrabold">Owned colonies</h2><p class="text-xs text-slate-500">{{ $colonies->total() }} colony profiles</p></div></div>
            <div class="overflow-x-auto">
                <table class="owners-table admin-table-base">
                    <thead class="bg-slate-50"><tr><th class="px-5 py-3">Colony</th><th class="px-4 py-3">City</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Leads</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                    <tbody class="divide-y">
                    @forelse($colonies as $colony)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-extrabold text-slate-900">{{ $colony->name }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">{{ $colony->city ?: '-' }}</td>
                            <td class="px-4 py-4">
                                @php
                                    $statusTone = match ($colony->status) {
                                        'active', 'approved' => 'bg-emerald-50 text-emerald-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                        'inactive' => 'bg-slate-100 text-slate-600',
                                        default => 'bg-amber-50 text-amber-700',
                                    };
                                @endphp
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-extrabold {{ $statusTone }}">{{ ucfirst(str_replace('_',' ',$colony->status)) }}</span>
                            </td>
                            <td class="px-4 py-4 text-sm font-bold">{{ $colony->enquiries_count }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.colonies.show',$colony) }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200"><i class="fas fa-eye mr-1"></i>View</a>
                                <a href="{{ route('admin.colonies.edit',$colony) }}" class="ml-1 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen mr-1"></i>Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-14 text-center"><i class="fas fa-building-circle-xmark text-3xl text-slate-300"></i><p class="mt-3 text-sm font-bold text-slate-600">No colony profiles found</p></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($colonies->hasPages())<div class="border-t p-4">{{ $colonies->links() }}</div>@endif
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border bg-white p-5 shadow-sm">
                <h2 class="text-sm font-extrabold">Account snapshot</h2>
                <div class="mt-4 space-y-3 text-xs text-slate-500">
                    <p class="flex justify-between gap-3"><span>Email</span><strong class="{{ $user->email_verified_at ? 'text-emerald-600':'text-amber-600' }}">{{ $user->email_verified_at ? 'Verified':'Unverified' }}</strong></p>
                    <p class="flex justify-between gap-3"><span>Wallet</span><strong class="text-slate-800">&#8377;{{ number_format($user->wallet_balance ?: 0,2) }}</strong></p>
                    <p class="flex justify-between gap-3"><span>Free unlocks</span><strong class="text-slate-800">{{ $user->free_unlocks ?: 0 }}</strong></p>
                    <p class="flex justify-between gap-3"><span>Referral code</span><strong class="text-slate-800">{{ $user->referral_code ?: '-' }}</strong></p>
                </div>
            </section>
            <section class="rounded-2xl border bg-white p-5 shadow-sm">
                <h2 class="text-sm font-extrabold">Internal admin notes</h2>
                <p class="mt-3 whitespace-pre-line text-xs leading-6 text-slate-500">{{ $user->admin_notes ?: 'No internal notes recorded.' }}</p>
            </section>
            @if($user->block_reason)<section class="rounded-2xl border border-red-200 bg-red-50 p-5"><h2 class="text-sm font-extrabold text-red-700">Deactivation reason</h2><p class="mt-2 text-xs leading-5 text-red-600">{{ $user->block_reason }}</p></section>@endif
        </aside>
    </div>
</div>
@endsection
