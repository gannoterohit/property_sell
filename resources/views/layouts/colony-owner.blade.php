@extends('layouts.base')

@push('styles')
<style>
[x-cloak] { display: none !important; }
@media (min-width: 1024px) {
    .owner-workspace > main.owner-main { padding-top: 0; }
}
</style>
<link rel="stylesheet" href="{{ asset('css/owner-sidebar.css') }}?v={{ filemtime(public_path('css/owner-sidebar.css')) }}">
<link rel="stylesheet" href="{{ asset('css/owner-theme.css') }}?v={{ filemtime(public_path('css/owner-theme.css')) }}">
@endpush

@push('sweetalert')
<script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>
@endpush

@section('layout-top-banner')@endsection
@section('layout-navigation')@endsection
@section('layout-footer')@endsection
@section('layout-bottom-navigation')@endsection
@section('layout-popup')@endsection

@section('content')
@php
    $coUser = Auth::user();
    $coUnread = \App\Models\UserNotification::where('user_id', $coUser->id)->where('is_read', false)->count();
    $coLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');
@endphp
<div class="owner-workspace">
    @include('colony-owner.partials.sidebar')

    {{-- Mobile Drawer Backdrop --}}
    <div id="coDrawerBackdrop" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    {{-- Mobile Sidebar Drawer --}}
    <aside id="coMobileDrawer" class="fixed top-0 left-0 z-[55] flex h-screen w-72 max-w-[85vw] -translate-x-full flex-col border-r border-slate-200 bg-white shadow-2xl transition-transform duration-200 lg:hidden" aria-label="Colony Owner mobile navigation">
        <div class="flex h-16 items-center justify-between border-b border-slate-100 px-4">
            <a href="{{ route('colony-owner.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                @if($coLogo)
                    <img src="{{ asset('storage/' . $coLogo) }}" alt="Colony Owner" class="h-8 w-8 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1">
                @else
                    <span class="owner-theme-bg flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-white"><i class="fas fa-map-location-dot text-xs"></i></span>
                @endif
                <span class="min-w-0">
                    <strong class="block truncate text-[13px] text-slate-900">Colony Workspace</strong>
                    <small class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Colony Owner</small>
                </span>
            </a>
            <button type="button" id="coDrawerClose" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close navigation">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto p-3 space-y-1">
            <a href="{{ route('colony-owner.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.dashboard') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-chart-pie w-5 text-center"></i>Dashboard
            </a>
            <a href="{{ route('colony-owner.colonies.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.colonies.index', 'colony-owner.colonies.show', 'colony-owner.colonies.edit') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-map-location-dot w-5 text-center"></i>All Colonies
            </a>
            <a href="{{ route('colony-owner.colonies.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.colonies.create') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-circle-plus w-5 text-center"></i>Add New Colony
            </a>
            <a href="{{ route('colony-owner.colonies.leads') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.colonies.leads*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-user-tag w-5 text-center"></i>Enquiries / Leads
            </a>
            <a href="{{ route('colony-owner.notifications.index') }}" class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.notifications.*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <span class="flex items-center gap-3"><i class="fas fa-bell w-5 text-center"></i>Notifications</span>
                @if($coUnread > 0)<span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-extrabold text-white">{{ $coUnread > 99 ? '99+' : $coUnread }}</span>@endif
            </a>
            <a href="{{ route('colony-owner.activities.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.activities.*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-clock-rotate-left w-5 text-center"></i>Activity Log
            </a>
            <a href="{{ route('colony-owner.profile') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('colony-owner.profile*') ? 'owner-sidebar-group-active font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-user-gear w-5 text-center"></i>My Profile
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
                <button type="button" id="coDrawerOpen" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Open navigation">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-[.16em] font-bold text-slate-400">Colony Owner Workspace</p>
                    <h1 class="text-base font-bold text-slate-800 truncate">@yield('title', 'Colony Dashboard')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ route('colony-owner.notifications.index') }}" class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition" title="Notifications">
                    <i class="fas fa-bell text-sm"></i>
                    @if($coUnread > 0)
                        <span class="absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[9px] font-extrabold text-white">{{ $coUnread > 9 ? '9+' : $coUnread }}</span>
                    @endif
                </a>

                <a href="{{ route('home') }}" target="_blank" class="owner-theme-link hidden sm:flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-600 rounded-lg transition">
                    <i class="fas fa-external-link-alt"></i> View website
                </a>

                <a href="{{ route('colony-owner.profile') }}" class="h-10 pl-1.5 pr-3 rounded-xl border border-slate-200 bg-white flex items-center gap-2.5 shadow-sm hover:bg-slate-50 transition">
                    @if($coUser->avatar)
                        <img src="{{ asset('storage/' . $coUser->avatar) }}" alt="{{ $coUser->name }}" class="w-7 h-7 rounded-lg object-cover ring-1 ring-slate-200">
                    @else
                        <div class="owner-theme-avatar w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shadow-sm">{{ strtoupper(substr($coUser->name, 0, 1)) }}</div>
                    @endif
                    <div class="hidden sm:block leading-tight max-w-[140px]">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $coUser->name }}</p>
                        <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">Colony Owner</p>
                    </div>
                </a>
            </div>
        </header>

        <div class="owner-content">
            @yield('colony-owner-content')
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('coDrawerOpen');
    const closeBtn = document.getElementById('coDrawerClose');
    const drawer = document.getElementById('coMobileDrawer');
    const backdrop = document.getElementById('coDrawerBackdrop');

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

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form.co-confirm');
    if (!form || form.dataset.confirmed === '1') return;

    event.preventDefault();
    if (typeof Swal === 'undefined') {
        if (confirm(form.dataset.confirmText || 'Are you sure?')) {
            form.dataset.confirmed = '1';
            form.submit();
        }
        return;
    }

    const result = await Swal.fire({
        title: form.dataset.confirmTitle || 'Confirm action?',
        text: form.dataset.confirmText || 'Please confirm before continuing.',
        icon: form.dataset.confirmIcon || 'warning',
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmButton || 'Yes, continue',
        cancelButtonText: 'Cancel',
        confirmButtonColor: form.dataset.confirmColor || '#dc2626',
        reverseButtons: true,
        focusCancel: true,
    });

    if (result.isConfirmed) {
        form.dataset.confirmed = '1';
        form.submit();
    }
});
</script>
@endpush
