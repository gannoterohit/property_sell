@extends('layouts.owner')

@section('title', 'Owner Dashboard - ' . \App\Models\Setting::get('website_name', 'RoomRental'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v={{ filemtime(public_path('css/owner-dashboard.css')) }}">
@endpush

@section('owner-content')
@php $user = Auth::user(); @endphp
<div class="owner-dashboard-content w-full px-4 sm:px-5 lg:px-6">

            @php
                $newListingsOpen = \App\Models\Setting::areNewListingsEnabled();
                $subscriptionsOpen = \App\Models\Setting::isSubscriptionEnabled();
                $dashboardStats = [
                    ['Total properties', $rooms ?? 0, 'fa-building', route('owner.rooms')],
                    ['Live listings', $activeRooms ?? 0, 'fa-check-circle', route('owner.rooms', ['status' => 'active'])],
                    ['Pending review', $pendingRooms ?? 0, 'fa-clock', route('owner.rooms', ['status' => 'pending'])],
                    ['Featured', $featuredRooms ?? 0, 'fa-star', route('owner.rooms')],
                ];
                if (\App\Models\Setting::isEnabled('wallet_enabled', true)) {
                    $dashboardStats[] = ['Wallet balance', '₹' . number_format((float) ($user->wallet_balance ?? 0), 2), 'fa-wallet', route('wallet')];
                }
            @endphp
            <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ count($dashboardStats) }} gap-3.5 mb-6" aria-label="Dashboard statistics">
                @foreach($dashboardStats as $stat)
                    <a href="{{ $stat[3] }}" class="owner-kpi-card block rounded-2xl border bg-white p-4 transition hover:-translate-y-0.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">{{ $stat[0] }}</p>
                                <p class="mt-1.5 text-2xl font-extrabold" style="color: var(--dark-primary, #0F1D32);">{{ $stat[1] }}</p>
                            </div>
                            <span class="owner-kpi-icon flex h-9 w-9 items-center justify-center rounded-xl text-sm"><i class="fas {{ $stat[2] }}"></i></span>
                        </div>
                    </a>
                @endforeach
            </section>

            <section class="owner-dashboard-body">
                <div class="owner-dashboard-panel rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                        <div><h2 class="font-bold text-slate-950">Recent listings</h2><p class="mt-0.5 text-xs text-slate-500">Your latest properties and their current status</p></div>
                        <a href="{{ route('owner.rooms') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">View all</a>
                    </div>
                    @forelse($recentRooms as $room)
                        @php
                            $modStatus = $room->listing_status ?? 'pending';
                        @endphp
                        <div class="flex items-center gap-4 px-5 py-4 border-b border-slate-100 last:border-0">
                            <div class="owner-recent-image">
                                <div class="owner-recent-placeholder"><i class="fas fa-house"></i></div>
                                 @if($room->photo_url)<img src="{{ $room->photo_url }}" alt="" width="400" height="300" loading="lazy" onerror="this.style.display='none'">@endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="truncate text-sm font-bold text-slate-900">{{ $room->title }}</h3>
                                    @if($room->isForSell())
                                        <span class="px-1.5 py-0.5 text-[9px] font-black uppercase rounded bg-purple-100 text-purple-700">Sell</span>
                                    @endif
                                </div>
                                <p class="mt-1 truncate text-xs text-slate-500"><i class="fas fa-location-dot mr-1 text-slate-400"></i>{{ $room->city }}</p>
                                <p class="mt-1 text-sm font-extrabold {{ $room->isForSell() ? 'text-purple-700' : 'text-slate-900' }}">
                                    @if($room->isForSell())
                                        {{ $room->displayPrice() }}
                                    @else
                                        &#8377;{{ number_format($room->rent) }}<span class="text-xs font-normal text-slate-400">/month</span>
                                    @endif
                                </p>
                                @if($modStatus === 'rejected' && $room->rejectionReasons->isNotEmpty())
                                    <p class="mt-1 text-[11px] text-rose-600 truncate"><i class="fas fa-circle-exclamation mr-1"></i>{{ $room->rejectionReasons->last()->reason }}</p>
                                @endif
                            </div>
                            @if($modStatus === 'rejected')
                                <span class="hidden sm:inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase bg-rose-50 text-rose-700 border border-rose-200">Rejected</span>
                            @elseif($modStatus === 'pending')
                                <span class="hidden sm:inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Pending Review</span>
                            @elseif($room->status === 'booked')
                                <span class="hidden sm:inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase bg-slate-100 text-slate-600">{{ $room->isForSell() ? 'Sold' : 'Rented' }}</span>
                            @else
                                <span class="hidden sm:inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Live</span>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl" style="background: var(--bg-primary, #F6F3EC); color: var(--accent-gold, #D4AF6A); border: 1px solid var(--border-subtle, #E4DDD0);">
                                <i class="fas fa-house-circle-xmark text-xl"></i>
                            </span>
                            <h3 class="mt-3 font-bold" style="color: var(--dark-primary, #0F1D32);">No properties listed yet</h3>
                            <p class="mt-1 text-sm text-slate-500">Create your first property listing to get started.</p>
                            @if($newListingsOpen)
                                <a href="{{ route('owner.rooms.create') }}" class="owner-plan-btn mt-4 inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-xs font-bold">
                                    <i class="fas fa-plus"></i> Add Your First Property
                                </a>
                            @else
                                <p class="mt-3 inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-[11px] font-semibold" style="background: var(--bg-primary, #F6F3EC); color: var(--dark-primary, #0F1D32); border: 1px solid var(--border-subtle, #E4DDD0);">
                                    <i class="fas fa-pause-circle" style="color: var(--accent-gold, #D4AF6A);"></i> New property submissions are currently paused by Admin.
                                </p>
                            @endif
                        </div>
                    @endforelse
                </div>

                <aside class="owner-dashboard-side">
                    {{-- Active Subscription Card --}}
                    @if(isset($activePlan) && $activePlan)
                        <div class="owner-plan-card rounded-2xl p-5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider" style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">Active Plan</span>
                                <span class="text-xs font-semibold text-slate-500">Quota-based access</span>
                            </div>
                            <h3 class="mt-3 text-base font-extrabold" style="color: var(--dark-primary, #0F1D32);">{{ $activePlan->plan->name ?? 'Subscription' }}</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                <span class="font-bold" style="color: #215c3e;"><i class="fas fa-layer-group mr-1"></i>Use included listing credits until they run out</span>
                            </p>
                            @if($subscriptionsOpen)
                                <a href="{{ route('owner.plans') }}" class="owner-plan-btn mt-4 flex w-full items-center justify-center rounded-xl py-2.5 text-xs font-bold">
                                    Upgrade / Renew Plan
                                </a>
                            @endif
                        </div>
                    @elseif($subscriptionsOpen)
                        <div class="owner-plan-card rounded-2xl p-5">
                            <div class="flex items-center gap-2" style="color: var(--dark-primary, #0F1D32);">
                                <i class="fas fa-crown" style="color: var(--accent-gold, #D4AF6A);"></i>
                                <span class="text-xs font-extrabold uppercase tracking-wider">No Active Plan</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-600">Subscribe to a plan to unlock more listings and featured property promotions.</p>
                            <a href="{{ route('owner.plans') }}" class="owner-plan-btn mt-3 flex w-full items-center justify-center rounded-xl py-2.5 text-xs font-bold">
                                View Plans
                            </a>
                        </div>
                    @endif

                    <div class="owner-quick-actions shadow-sm">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl" style="background: rgba(var(--accent-gold-rgb, 212, 175, 106), 0.18); color: var(--accent-gold, #D4AF6A);"><i class="fas fa-bolt"></i></span>
                        <h2 class="mt-4 font-bold">Quick actions</h2>
                        <div class="mt-4 space-y-2">
                            @if($newListingsOpen)
                                <a href="{{ route('owner.rooms.create') }}" class="owner-quick-primary flex items-center justify-between rounded-xl px-4 py-3 text-sm font-bold"><span><i class="fas fa-plus mr-2"></i>Add a property</span><i class="fas fa-arrow-right text-xs"></i></a>
                            @endif
                            <a href="{{ route('owner.rooms') }}" class="owner-quick-secondary flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold"><span><i class="fas fa-building mr-2"></i>My properties</span><i class="fas fa-arrow-right text-xs"></i></a>
                            @if($subscriptionsOpen)
                                <a href="{{ route('owner.plans') }}" class="owner-quick-secondary flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold"><span><i class="fas fa-tags mr-2"></i>Listing plans</span><i class="fas fa-arrow-right text-xs"></i></a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="owner-quick-secondary flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold"><span><i class="fas fa-user-gear mr-2"></i>Profile settings</span><i class="fas fa-arrow-right text-xs"></i></a>
                        </div>
                    </div>
                    <div class="owner-account-card rounded-2xl border bg-white shadow-sm" style="border-color: var(--border-subtle, #E4DDD0);"><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Account</p><div class="mt-3 flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full font-bold" style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">{{ strtoupper(substr($user->name, 0, 1)) }}</span><div class="min-w-0"><p class="truncate text-sm font-bold" style="color: var(--dark-primary, #0F1D32);">{{ $user->name }}</p><p class="truncate text-xs text-slate-500">{{ $user->email }}</p></div></div><a href="{{ route('profile.edit') }}" class="mt-4 flex w-full items-center justify-center rounded-xl border py-2.5 text-sm font-bold transition hover:opacity-90" style="border-color: var(--border-subtle, #E4DDD0); color: var(--dark-primary, #0F1D32); background: var(--bg-primary, #F6F3EC);">Manage profile</a></div>
                </aside>
            </section>
        </div>
    </div>
@endsection
