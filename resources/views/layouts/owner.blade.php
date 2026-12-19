@extends('layouts.base')

@push('styles')
<style>[x-cloak] { display: none !important; }</style>
<link rel="stylesheet" href="{{ asset('css/owner-sidebar.css') }}?v={{ filemtime(public_path('css/owner-sidebar.css')) }}">
<link rel="stylesheet" href="{{ asset('css/owner-theme.css') }}?v={{ filemtime(public_path('css/owner-theme.css')) }}">
@endpush

@section('layout-top-banner')
@endsection

@section('layout-navigation')
@endsection

@section('layout-footer')
@endsection

@section('layout-bottom-navigation')
@endsection

@section('layout-popup')
@endsection

@section('content')
@php
    $ownerUser = Auth::user();
    $ownerLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');
@endphp
<div class="owner-workspace">
    @include('owner.partials.sidebar', ['active' => ''])

    {{-- Mobile Drawer Backdrop --}}
    <div id="ownerDrawerBackdrop" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    {{-- Mobile Sidebar Drawer --}}
    <aside id="ownerMobileDrawer" class="fixed top-0 left-0 z-[55] flex h-screen w-72 max-w-[85vw] -translate-x-full flex-col border-r border-slate-200 bg-white shadow-2xl transition-transform duration-200 lg:hidden" aria-label="Owner mobile navigation">
        <div class="flex h-16 items-center justify-between border-b border-slate-100 px-4">
            <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                @if($ownerLogo)
                    <img src="{{ asset('storage/' . $ownerLogo) }}" alt="Owner panel" class="h-8 w-8 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1">
                @else
                    <span class="owner-theme-bg flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-white"><i class="fas fa-house text-xs"></i></span>
                @endif
                <span class="min-w-0">
                    <strong class="block truncate text-[13px] text-slate-900">Owner Workspace</strong>
                    <small class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Manage properties</small>
                </span>
            </a>
            <button type="button" id="ownerDrawerClose" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close navigation">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto p-3 space-y-1">
            <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('owner.dashboard') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-chart-pie w-5 text-center"></i>Dashboard
            </a>
            <a href="{{ route('owner.rooms') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('owner.rooms') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-list w-5 text-center"></i>All Properties
            </a>
            @if(\App\Models\Setting::areNewListingsEnabled())
                <a href="{{ route('owner.rooms.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('owner.rooms.create') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fas fa-plus w-5 text-center"></i>Add New Property
                </a>
            @endif
            <a href="{{ route('owner.rooms.drafts') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('owner.rooms.drafts*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-folder-open w-5 text-center"></i>My Drafts
            </a>
            <a href="{{ route('owner.plans') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('owner.plans') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-layer-group w-5 text-center"></i>Listing Plans
            </a>
            @if(\App\Models\Setting::isEnabled('wallet_enabled', true))
                <a href="{{ route('wallet') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('wallet') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fas fa-coins w-5 text-center"></i>My Wallet
                </a>
            @endif
            <a href="{{ route('complaints.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('complaints.*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-shield-halved w-5 text-center"></i>My Complaints
            </a>
            @if(\App\Models\Setting::isEnabled('referral_enabled', true))
                <a href="{{ route('referral.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('referral.*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fas fa-gift w-5 text-center"></i>Refer &amp; Earn
                </a>
            @endif
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('profile.*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-user-gear w-5 text-center"></i>Profile Settings
            </a>
        </nav>

        <div class="border-t border-slate-100 p-3 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="flex w-full items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">
                <i class="fas fa-external-link-alt text-[10px]"></i> View website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-red-100 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-600 hover:text-white transition">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="owner-main">
        <header class="owner-topbar">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="ownerDrawerOpen" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Open navigation">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-[.16em] font-bold text-slate-400">Owner Workspace</p>
                    <h1 class="text-base font-bold text-slate-800 truncate">@yield('title', 'Owner Dashboard')</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="owner-theme-link hidden sm:flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-600 rounded-lg transition">
                    <i class="fas fa-external-link-alt"></i> View website
                </a>

                <a href="{{ route('profile.edit') }}" class="h-10 pl-1.5 pr-3 rounded-xl border border-slate-200 bg-white flex items-center gap-2.5 shadow-sm hover:bg-slate-50 transition">
                    @if($ownerUser->avatar)
                        <img src="{{ asset('storage/' . $ownerUser->avatar) }}" alt="{{ $ownerUser->name }}" class="w-7 h-7 rounded-lg object-cover ring-1 ring-slate-200">
                    @else
                        <div class="owner-theme-avatar w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shadow-sm">{{ strtoupper(substr($ownerUser->name, 0, 1)) }}</div>
                    @endif
                    <div class="hidden sm:block leading-tight max-w-[140px]">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $ownerUser->name }}</p>
                        <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">Property Owner</p>
                    </div>
                </a>
            </div>
        </header>
        <div class="owner-content bg-slate-50">
            @yield('owner-content')
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('ownerDrawerOpen');
    const closeBtn = document.getElementById('ownerDrawerClose');
    const drawer = document.getElementById('ownerMobileDrawer');
    const backdrop = document.getElementById('ownerDrawerBackdrop');

    const toggleDrawer = (open) => {
        if (!drawer || !backdrop) return;
        drawer.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    openBtn?.addEventListener('click', () => toggleDrawer(true));
    closeBtn?.addEventListener('click', () => toggleDrawer(false));
    backdrop?.addEventListener('click', () => toggleDrawer(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') toggleDrawer(false);
    });
});
</script>
@endpush
