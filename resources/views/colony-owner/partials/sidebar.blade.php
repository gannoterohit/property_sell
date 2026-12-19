@php
    $owner = Auth::user();
    $ownerLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');
    $unreadNotifCount = \Illuminate\Support\Facades\Auth::check()
        ? \App\Models\UserNotification::where('user_id', \Illuminate\Support\Facades\Auth::id())->where('is_read', false)->count()
        : 0;

    $navGroups = [
        'main' => ['label' => 'Main', 'icon' => 'fa-th-large', 'items' => [
            ['route' => 'colony-owner.dashboard', 'match' => 'colony-owner.dashboard', 'icon' => 'fa-chart-pie', 'label' => 'Dashboard'],
        ]],
        'colonies' => ['label' => 'My Colonies', 'icon' => 'fa-map-location-dot', 'items' => [
            ['route' => 'colony-owner.colonies.index', 'match' => ['colony-owner.colonies.index', 'colony-owner.colonies.show', 'colony-owner.colonies.edit'], 'icon' => 'fa-list', 'label' => 'All Colonies'],
            ['route' => 'colony-owner.colonies.create', 'match' => 'colony-owner.colonies.create', 'icon' => 'fa-plus', 'label' => 'Add New Colony'],
        ]],
        'leads' => ['label' => 'Enquiries & Leads', 'icon' => 'fa-user-tag', 'items' => [
            ['route' => 'colony-owner.colonies.leads', 'match' => 'colony-owner.colonies.leads*', 'icon' => 'fa-inbox', 'label' => 'Colony Leads'],
        ]],
        'account' => ['label' => 'Account', 'icon' => 'fa-user-shield', 'items' => [
            ['route' => 'colony-owner.notifications.index', 'match' => 'colony-owner.notifications.*', 'icon' => 'fa-bell', 'label' => 'Notifications', 'badge' => $unreadNotifCount],
            ['route' => 'colony-owner.activities.index', 'match' => 'colony-owner.activities.*', 'icon' => 'fa-clock-rotate-left', 'label' => 'Activity Log'],
            ['route' => 'colony-owner.profile', 'match' => 'colony-owner.profile*', 'icon' => 'fa-user-gear', 'label' => 'My Profile'],
        ]],
    ];
@endphp

<aside class="owner-sidebar hidden lg:flex bg-white border-r border-slate-200 flex-col sticky top-0 h-screen" id="colonyOwnerSidebar">
    <div class="px-5 py-3 border-b border-slate-100">
        <a href="{{ route('colony-owner.dashboard') }}" class="flex items-center gap-3">
            @if($ownerLogo)
                <img src="{{ asset('storage/' . $ownerLogo) }}" alt="Colony Owner panel" class="w-8 h-8 rounded-xl object-contain border border-slate-200 bg-white p-1">
            @else
                <span class="w-8 h-8 rounded-xl owner-theme-bg flex items-center justify-center">
                    <i class="fas fa-map-location-dot text-sm"></i>
                </span>
            @endif
            <span class="min-w-0">
                <strong class="block text-[13px] text-slate-900 truncate">Colony Workspace</strong>
                <small class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Manage colonies</small>
            </span>
        </a>
    </div>

    <nav class="flex-1 min-h-0 overflow-y-auto pt-4 px-3 pb-3 space-y-1 overscroll-contain" aria-label="Colony Owner navigation">
        @foreach($navGroups as $groupKey => $group)
            @php
                $groupItems = $group['items'];
                $groupActive = collect($groupItems)->contains(function ($item) {
                    $matches = is_array($item['match']) ? $item['match'] : [$item['match']];
                    return request()->routeIs(...$matches);
                });
                $groupOpen = $groupActive || $groupKey === 'colonies';
            @endphp
            <section class="owner-nav-group" data-group="{{ $groupKey }}">
                <button type="button" class="owner-nav-group-toggle group flex w-full items-center justify-between rounded-xl border px-3 py-2.5 text-[13px] font-bold transition {{ $groupActive ? 'owner-sidebar-group-active' : 'border-transparent bg-white text-slate-700 hover:bg-slate-50' }}" aria-expanded="{{ $groupOpen ? 'true' : 'false' }}">
                    <span class="flex min-w-0 items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg shadow-sm {{ $groupActive ? 'owner-sidebar-icon-active' : 'owner-sidebar-icon-idle ring-1 ring-slate-200' }}"><i class="fas {{ $group['icon'] }} text-[12px]"></i></span>
                        <span class="whitespace-nowrap text-[12px]">{{ $group['label'] }}</span>
                    </span>
                    <i class="owner-nav-chevron fas fa-chevron-down text-[9px] text-slate-400 transition-transform {{ $groupOpen ? 'rotate-180' : '' }}"></i>
                </button>
                <div class="owner-sidebar-submenu owner-nav-group-menu {{ $groupOpen ? '' : 'hidden' }} ml-6 mt-2 space-y-1.5 border-l-2 pl-3">
                    @foreach($groupItems as $item)
                        @php
                            $matches = is_array($item['match']) ? $item['match'] : [$item['match']];
                            $itemActive = request()->routeIs(...$matches);
                        @endphp
                        <a href="{{ route($item['route']) }}" class="relative flex items-center justify-between gap-2 rounded-lg px-3 py-2.5 text-[12px] transition {{ $itemActive ? 'owner-sidebar-subitem-active font-extrabold' : 'text-slate-600 font-semibold hover:bg-slate-50 hover:text-slate-900' }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i class="fas {{ $item['icon'] }} w-4 text-center text-[11px] {{ $itemActive ? 'owner-sidebar-active-icon' : 'text-slate-400' }}"></i>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if(!empty($item['badge']) && $item['badge'] > 0)
                                <span class="shrink-0 rounded-full bg-rose-500 px-1.5 py-0.5 text-[9px] font-extrabold text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </nav>

    <div class="p-3 border-t border-slate-100">
        <div class="flex items-center gap-3 px-3 py-2 mb-1">
            @if($owner?->avatar)
                <img src="{{ asset('storage/' . $owner->avatar) }}" width="200" height="200" alt="Colony Owner profile" class="w-8 h-8 rounded-full border border-slate-200 owner-theme-soft object-cover">
            @else
                <div class="w-8 h-8 rounded-full border border-slate-200 owner-theme-soft flex items-center justify-center">
                    <i class="fas fa-user-tie text-xs" aria-hidden="true"></i>
                    <span class="sr-only">Colony Owner profile</span>
                </div>
            @endif
            <span class="min-w-0">
                <strong class="block text-xs text-slate-800 truncate">{{ $owner?->name }}</strong>
                <small class="block text-[10px] text-slate-400 truncate">Colony Owner</small>
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-red-50 border border-red-100 text-red-600 hover:bg-red-600 hover:border-red-600 hover:text-white text-[11px] font-bold transition">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<script>
(() => {
    const sections = document.querySelectorAll('#colonyOwnerSidebar .owner-nav-group');
    sections.forEach(section => {
        const toggle = section.querySelector('.owner-nav-group-toggle');
        const menu = section.querySelector('.owner-nav-group-menu');
        const chevron = section.querySelector('.owner-nav-chevron');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', () => {
            const willOpen = toggle.getAttribute('aria-expanded') !== 'true';
            menu.classList.toggle('hidden', !willOpen);
            chevron?.classList.toggle('rotate-180', willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            toggle.classList.toggle('owner-sidebar-group-active', willOpen);
            toggle.classList.toggle('border-transparent', !willOpen);
            toggle.classList.toggle('bg-white', !willOpen);
            toggle.classList.toggle('text-slate-700', !willOpen);
        });
    });
})();
</script>
