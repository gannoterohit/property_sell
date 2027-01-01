@php
    $owner = Auth::user();
    $ownerLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');

    // Live per-status property counts for Owner sidebar badges
    $sidebarRoomBase = \App\Models\Room::where('user_id', $owner?->id);
    if (!\App\Models\Setting::isRentEnabled() && !\App\Models\Setting::isSellEnabled()) {
        $sidebarRoomBase->whereRaw('1 = 0');
    } elseif (!\App\Models\Setting::isRentEnabled()) {
        $sidebarRoomBase->where('purpose', 'sell');
    } elseif (!\App\Models\Setting::isSellEnabled()) {
        $sidebarRoomBase->where('purpose', 'rent');
    }
    $sbAllCount      = (clone $sidebarRoomBase)->count();
    $sbActiveCount   = (clone $sidebarRoomBase)->where('status', 'active')->where('listing_status', 'approved')->count();
    $sbPendingCount  = (clone $sidebarRoomBase)->where('listing_status', 'pending')->count();
    $sbRejectedCount = (clone $sidebarRoomBase)->where('listing_status', 'rejected')->count();
    $sbBookedCount   = (clone $sidebarRoomBase)->whereIn('status', ['booked', 'rented', 'sold', 'under_offer'])->count();
    $sbDraftCount    = \Illuminate\Support\Facades\Schema::hasTable('owner_room_drafts')
        ? \Illuminate\Support\Facades\DB::table('owner_room_drafts')->where('user_id', $owner?->id)->count()
        : 0;
    $sbUnreadNotifCount = \Illuminate\Support\Facades\Schema::hasTable('user_notifications')
        ? \App\Models\UserNotification::where('user_id', $owner?->id)->where('is_read', false)->count()
        : 0;

    $navGroups = [
        'main' => ['label' => 'Main', 'icon' => 'fa-th-large', 'items' => [
            ['route' => 'owner.dashboard', 'match' => 'owner.dashboard', 'icon' => 'fa-chart-pie', 'label' => 'Dashboard'],
        ]],
        'properties' => ['label' => 'My Properties', 'icon' => 'fa-building', 'items' => [
            ['route' => 'owner.rooms', 'params' => [], 'status_key' => '', 'match' => 'owner.rooms', 'icon' => 'fa-list', 'label' => 'All Properties', 'badge' => $sbAllCount],
            ['route' => 'owner.rooms.create', 'params' => [], 'match' => 'owner.rooms.create', 'icon' => 'fa-plus-circle', 'label' => 'Add New Property'],
            ['route' => 'owner.rooms', 'params' => ['status' => 'active'], 'status_key' => 'active', 'match' => 'owner.rooms', 'icon' => 'fa-circle-check', 'label' => 'Approved / Live', 'badge' => $sbActiveCount],
            ['route' => 'owner.rooms', 'params' => ['status' => 'pending'], 'status_key' => 'pending', 'match' => 'owner.rooms', 'icon' => 'fa-clock', 'label' => 'Pending Review', 'badge' => $sbPendingCount],
            ['route' => 'owner.rooms', 'params' => ['status' => 'rejected'], 'status_key' => 'rejected', 'match' => 'owner.rooms', 'icon' => 'fa-circle-xmark', 'label' => 'Rejected', 'badge' => $sbRejectedCount, 'alert' => $sbRejectedCount > 0],
            ['route' => 'owner.rooms', 'params' => ['status' => 'booked'], 'status_key' => 'booked', 'match' => 'owner.rooms', 'icon' => 'fa-key', 'label' => 'Rented / Booked', 'badge' => $sbBookedCount],
            ['route' => 'owner.rooms.drafts', 'params' => [], 'match' => 'owner.rooms.drafts*', 'icon' => 'fa-folder-open', 'label' => 'My Drafts', 'badge' => $sbDraftCount],
        ]],
        'plans' => ['label' => 'Plans', 'icon' => 'fa-tags', 'items' => [
            ['route' => 'owner.plans', 'match' => 'owner.plans', 'icon' => 'fa-layer-group', 'label' => 'Listing Plans'],
        ]],
        'financial' => ['label' => 'Financial', 'icon' => 'fa-wallet', 'items' => [
            ['route' => 'wallet', 'match' => 'wallet', 'icon' => 'fa-coins', 'label' => 'My Wallet'],
        ]],
        'more' => ['label' => 'More', 'icon' => 'fa-ellipsis', 'items' => [
            ['route' => 'user.notifications.index', 'match' => 'user.notifications.*', 'icon' => 'fa-bell', 'label' => 'Notifications', 'badge' => $sbUnreadNotifCount, 'alert' => $sbUnreadNotifCount > 0],
            ['route' => 'complaints.index', 'match' => 'complaints.*', 'icon' => 'fa-shield-halved', 'label' => 'My Complaints'],
            ['route' => 'referral.index', 'match' => 'referral.*', 'icon' => 'fa-gift', 'label' => 'Refer & Earn'],
            ['route' => 'profile.edit', 'match' => 'profile.*', 'icon' => 'fa-user-gear', 'label' => 'Profile Settings'],
        ]],
    ];

    $financialGroup = $navGroups['financial']['items'];
    if (!\App\Models\Setting::isSubscriptionEnabled()) {
        $navGroups['plans'] = ['label' => 'Plans', 'icon' => 'fa-tags', 'items' => []];
    }
    if (!\App\Models\Setting::isEnabled('wallet_enabled', true)) {
        $navGroups['financial'] = ['label' => 'Financial', 'icon' => 'fa-wallet', 'items' => []];
    }
    if (!\App\Models\Setting::isEnabled('referral_enabled', true)) {
        $navGroups['more']['items'] = array_values(array_filter($navGroups['more']['items'], fn($i) => $i['route'] !== 'referral.index'));
    }
    if (!\App\Models\Setting::areNewListingsEnabled()) {
        $navGroups['properties']['items'] = array_values(array_filter($navGroups['properties']['items'], fn($i) => $i['route'] !== 'owner.rooms.create'));
    }
@endphp

@once
<link rel="stylesheet" href="{{ asset('css/owner-sidebar.css') }}?v={{ filemtime(public_path('css/owner-sidebar.css')) }}">
<link rel="stylesheet" href="{{ asset('css/owner-theme.css') }}?v={{ filemtime(public_path('css/owner-theme.css')) }}">
@endonce

<aside class="owner-sidebar hidden lg:flex bg-white border-r border-slate-200 flex-col sticky top-0 h-screen">
    <div class="px-5 py-3 border-b border-slate-100">
        <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-3">
            @if($ownerLogo)
                <img src="{{ asset('storage/' . $ownerLogo) }}" alt="Owner panel" class="w-8 h-8 rounded-xl object-contain border border-slate-200 bg-white p-1">
            @else
                <span class="w-8 h-8 rounded-xl owner-theme-bg flex items-center justify-center">
                    <i class="fas fa-house text-sm"></i>
                </span>
            @endif
            <span class="min-w-0">
                <strong class="block text-[13px] text-slate-900 truncate">Owner Workspace</strong>
                <small class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Manage properties</small>
            </span>
        </a>
    </div>

    <nav class="flex-1 min-h-0 overflow-y-auto pt-4 px-3 pb-3 space-y-1 overscroll-contain" aria-label="Owner navigation">
        @foreach($navGroups as $groupKey => $group)
            @php
                $groupItems = $group['items'];
                $groupActive = collect($groupItems)->contains(fn ($item) => request()->routeIs($item['match']));
                $groupOpen = $groupActive;
            @endphp
            @continue($groupOpen === false && empty($groupItems))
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
                            $itemActive = request()->routeIs($item['match']);
                            if ($itemActive && array_key_exists('status_key', $item)) {
                                $itemActive = (string) request('status', '') === $item['status_key'];
                            }
                            $itemUrl = !empty($item['params']) ? route($item['route'], $item['params']) : route($item['route']);
                        @endphp
                        <a href="{{ $itemUrl }}" class="relative flex items-center justify-between gap-2 rounded-lg px-3 py-2 text-[12px] transition {{ $itemActive ? 'owner-sidebar-subitem-active font-extrabold' : 'text-slate-600 font-semibold hover:bg-slate-50 hover:text-slate-900' }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i class="fas {{ $item['icon'] }} w-4 text-center text-[11px] {{ $itemActive ? 'owner-sidebar-active-icon' : 'text-slate-400' }}"></i>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if(isset($item['badge']))
                                <span class="owner-sidebar-count {{ !empty($item['alert']) ? 'is-alert' : '' }}">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </nav>

    <div class="p-3 border-t border-slate-100">
        <div class="flex items-center gap-3 px-3 py-2 mb-1">
            @if($owner?->avatar)<img src="{{ asset('storage/'.$owner->avatar) }}" width="200" height="200" alt="Owner profile" class="w-8 h-8 rounded-full border border-slate-200 owner-theme-soft object-cover">@else<div class="w-8 h-8 rounded-full border border-slate-200 owner-theme-soft flex items-center justify-center"><i class="fas fa-user-tie" aria-hidden="true"></i><span class="sr-only">Owner profile</span></div>@endif
            <span class="min-w-0">
                <strong class="block text-xs text-slate-800 truncate">{{ $owner?->name }}</strong>
                <small class="block text-[10px] text-slate-400 truncate">Property Owner</small>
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
    const sections = document.querySelectorAll('.owner-nav-group');
    sections.forEach(section => {
        const toggle = section.querySelector('.owner-nav-group-toggle');
        const menu = section.querySelector('.owner-nav-group-menu');
        const chevron = section.querySelector('.owner-nav-chevron');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', () => {
            const willOpen = toggle.getAttribute('aria-expanded') !== 'true';
            sections.forEach(other => {
                if (other === section) return;
                other.querySelector('.owner-nav-group-menu')?.classList.add('hidden');
                other.querySelector('.owner-nav-chevron')?.classList.remove('rotate-180');
                other.querySelector('.owner-nav-group-toggle')?.setAttribute('aria-expanded', 'false');
                other.querySelector('.owner-nav-group-toggle')?.classList.remove('owner-sidebar-group-active');
                other.querySelector('.owner-nav-group-toggle')?.classList.add('border-transparent', 'bg-white', 'text-slate-700', 'hover:bg-slate-50');
            });
            menu.classList.toggle('hidden', !willOpen);
            chevron.classList.toggle('rotate-180', willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (willOpen) {
                toggle.classList.add('owner-sidebar-group-active');
                toggle.classList.remove('border-transparent', 'bg-white', 'text-slate-700', 'hover:bg-slate-50');
            } else {
                toggle.classList.remove('owner-sidebar-group-active');
                toggle.classList.add('border-transparent', 'bg-white', 'text-slate-700', 'hover:bg-slate-50');
            }
        });
    });
})();
</script>
