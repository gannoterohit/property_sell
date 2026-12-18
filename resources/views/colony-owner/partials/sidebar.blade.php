@php
    $logo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');
    $links = [
        ['route' => 'colony-owner.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-chart-pie'],
        ['route' => 'colony-owner.colonies.index', 'label' => 'My Colonies', 'icon' => 'fa-map-location-dot'],
        ['route' => 'colony-owner.colonies.create', 'label' => 'Add Colony', 'icon' => 'fa-circle-plus'],
        ['route' => 'colony-owner.colonies.leads', 'label' => 'Colony Leads', 'icon' => 'fa-user-tag'],
        ['route' => 'colony-owner.profile', 'label' => 'Profile Settings', 'icon' => 'fa-user-gear'],
    ];
@endphp
@once
<link rel="stylesheet" href="{{ asset('css/owner-sidebar.css') }}">
<link rel="stylesheet" href="{{ asset('css/owner-theme.css') }}">
@endonce
<aside class="owner-sidebar hidden lg:flex bg-white border-r border-slate-200 flex-col sticky top-0 h-screen" id="colonyOwnerSidebar">
    <div class="px-4 py-4 border-b border-slate-100">
        <a href="{{ route('colony-owner.dashboard') }}" class="flex items-center gap-3">
            @if($logo)<img src="{{ asset('storage/'.$logo) }}" alt="Colony Owner" class="w-9 h-9 rounded-xl object-contain border border-slate-200 bg-white p-1">@else<span class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white"><i class="fas fa-map-location-dot"></i></span>@endif
            <span><strong class="block text-sm text-slate-900">Colony Owner</strong><small class="text-[10px] uppercase tracking-wider text-slate-400">Colony workspace</small></span>
        </a>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-1" aria-label="Colony Owner navigation">
        @foreach($links as $link)
            <a href="{{ route($link['route']) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs($link['route']) || ($link['route'] === 'colony-owner.colonies.index' && request()->routeIs('colony-owner.colonies.*')) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas {{ $link['icon'] }} w-5 text-center"></i>{{ $link['label'] }}
            </a>
        @endforeach
    </nav>
    <div class="p-3 border-t border-slate-100"><form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-slate-600 hover:bg-slate-50"><i class="fas fa-right-from-bracket mr-2"></i>Log out</button></form></div>
</aside>
