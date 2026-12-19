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
    $agentUser = Auth::user();
    $agentLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');
@endphp
<div class="owner-workspace">
    @include('broker.partials.sidebar', ['active' => ''])

    {{-- Mobile Drawer Backdrop --}}
    <div id="agentDrawerBackdrop" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    {{-- Mobile Sidebar Drawer --}}
    <aside id="agentMobileDrawer" class="fixed top-0 left-0 z-[55] flex h-screen w-72 max-w-[85vw] -translate-x-full flex-col border-r border-slate-200 bg-white shadow-2xl transition-transform duration-200 lg:hidden" aria-label="Agent mobile navigation">
        <div class="flex h-16 items-center justify-between border-b border-slate-100 px-4">
            <a href="{{ route('agent.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                @if($agentLogo)
                    <img src="{{ asset('storage/' . $agentLogo) }}" alt="Agent panel" class="h-8 w-8 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1">
                @else
                    <span class="owner-theme-bg flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-white"><i class="fas fa-user-tie text-xs"></i></span>
                @endif
                <span class="min-w-0">
                    <strong class="block truncate text-[13px] text-slate-900">Agent Workspace</strong>
                    <small class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Manage listings</small>
                </span>
            </a>
            <button type="button" id="agentDrawerClose" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close navigation">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto p-3 space-y-1">
            <a href="{{ route('agent.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.dashboard') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-chart-pie w-5 text-center"></i>Dashboard
            </a>
            <a href="{{ route('agent.properties') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.properties') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-list w-5 text-center"></i>All Properties
            </a>
            @if(\App\Models\Setting::areNewListingsEnabled())
                <a href="{{ route('agent.rooms.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.rooms.create') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fas fa-plus-circle w-5 text-center"></i>Add New Property
                </a>
            @endif
            <a href="{{ route('agent.rooms.drafts') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.rooms.drafts*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-folder-open w-5 text-center"></i>My Drafts
            </a>
            <a href="{{ route('agent.enquiries') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.enquiries') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-inbox w-5 text-center"></i>All Enquiries
            </a>
            <a href="{{ route('agent.requirements.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.requirements.*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-handshake w-5 text-center"></i>Co-Broker Demands
            </a>
            <a href="{{ route('agent.plans') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.plans') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-layer-group w-5 text-center"></i>Listing Plans
            </a>
            <a href="{{ route('agent.payments') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.payments') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-credit-card w-5 text-center"></i>Payments
            </a>
            <a href="{{ route('agent.transactions') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.transactions') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-receipt w-5 text-center"></i>Transactions
            </a>
            <a href="{{ route('wallet') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('wallet') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-coins w-5 text-center"></i>Wallet
            </a>
            <a href="{{ route('agent.profile') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('agent.profile') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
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
                <button type="button" id="agentDrawerOpen" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Open navigation">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-[.16em] font-bold text-slate-400">Agent Workspace</p>
                    <h1 class="text-base font-bold text-slate-800 truncate">@yield('title', 'Agent Dashboard')</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="owner-theme-link hidden sm:flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-600 rounded-lg transition">
                    <i class="fas fa-external-link-alt"></i> View website
                </a>

                <a href="{{ route('agent.profile') }}" class="h-10 pl-1.5 pr-3 rounded-xl border border-slate-200 bg-white flex items-center gap-2.5 shadow-sm hover:bg-slate-50 transition">
                    @if($agentUser->avatar)
                        <img src="{{ asset('storage/' . $agentUser->avatar) }}" alt="{{ $agentUser->name }}" class="w-7 h-7 rounded-lg object-cover ring-1 ring-slate-200">
                    @else
                        <div class="owner-theme-avatar w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shadow-sm">
                            {{ strtoupper(substr($agentUser->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="hidden sm:block leading-tight max-w-[140px]">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $agentUser->name }}</p>
                        <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">Agent</p>
                    </div>
                </a>
            </div>
        </header>

        <div class="owner-content bg-slate-50">
            @yield('broker-content')
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('agentDrawerOpen');
    const closeBtn = document.getElementById('agentDrawerClose');
    const drawer = document.getElementById('agentMobileDrawer');
    const backdrop = document.getElementById('agentDrawerBackdrop');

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
