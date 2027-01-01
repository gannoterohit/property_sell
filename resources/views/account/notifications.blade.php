@extends(Auth::user()->role === 'owner' ? 'layouts.owner' : (Auth::user()->role === 'broker' ? 'layouts.agent' : (Auth::user()->role === 'user' ? 'layouts.customer' : 'layouts.public')))
@section('title', 'Notifications - ' . \App\Models\Setting::get('website_name', 'ApnaNest'))

@php
    $role = Auth::user()->role;
    $contentSection = $role === 'owner' ? 'owner-content' : ($role === 'broker' ? 'broker-content' : ($role === 'user' ? 'customer-content' : 'content'));
    $activeFilter = $filter ?? request('filter', 'all');
    $backUrl = match($role) {
        'owner' => route('owner.dashboard'),
        'broker' => route('agent.dashboard'),
        'colony_owner' => route('colony-owner.dashboard'),
        default => route('home'),
    };
@endphp

@section($contentSection)
<style>
.notif-head {
    border: 1px solid var(--border-subtle, #e4ddd0);
    border-left: 4px solid var(--accent-gold, #d4af6a);
    background: #fff;
    border-radius: 16px;
}
.notif-eyebrow {
    color: var(--accent-gold, #d4af6a);
}
.notif-btn-primary {
    background: var(--dark-primary, #0f1d32);
    color: #fff;
    border: 1px solid var(--dark-primary, #0f1d32);
}
.notif-btn-primary:hover {
    opacity: .92;
}
.notif-tab {
    border: 1px solid var(--border-subtle, #e4ddd0);
    background: #fff;
    color: var(--dark-primary, #0f1d32);
}
.notif-tab.is-active {
    background: var(--dark-primary, #0f1d32);
    border-color: var(--dark-primary, #0f1d32);
    color: #fff;
}
.notif-tab-count {
    background: rgba(15, 29, 50, .07);
    color: var(--dark-primary, #0f1d32);
}
.notif-tab.is-active .notif-tab-count {
    background: rgba(212, 175, 106, .25);
    color: var(--accent-gold, #d4af6a);
}
.notif-row {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px 20px;
    border-bottom: 1px solid #f1ece2;
    transition: background .15s ease;
}
.notif-row:last-child { border-bottom: none; }
.notif-row.is-unread {
    background: rgba(212, 175, 106, .08);
    border-left: 3px solid var(--accent-gold, #d4af6a);
}
.notif-row:hover {
    background: rgba(15, 29, 50, .03);
}
.notif-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 15px;
}
.notif-icon-box.is-unread {
    background: var(--dark-primary, #0f1d32);
    color: var(--accent-gold, #d4af6a);
}
.notif-icon-box.is-read {
    background: #f1f5f9;
    color: #94a3b8;
}
.notif-mark-btn {
    border: 1px solid var(--border-subtle, #e4ddd0);
    background: #fff;
    color: var(--dark-primary, #0f1d32);
}
.notif-mark-btn:hover {
    background: var(--dark-primary, #0f1d32);
    border-color: var(--dark-primary, #0f1d32);
    color: var(--accent-gold, #d4af6a);
}
</style>

<div class="w-full px-4 sm:px-5 lg:px-6 py-5 sm:py-6 space-y-5">
    {{-- Executive Header --}}
    <div class="notif-head flex flex-wrap items-center justify-between gap-4 px-5 py-4 shadow-sm">
        <div>
            <p class="notif-eyebrow text-[10px] font-black uppercase tracking-[0.16em] flex items-center gap-1.5">
                <i class="fas fa-bell"></i> Updates & Alerts
            </p>
            <h1 class="text-xl sm:text-2xl font-black tracking-tight mt-0.5" style="color: var(--dark-primary, #0f1d32);">Notifications</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">All listing approvals, enquiries, complaint updates, and platform messages.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            @if($unreadCount > 0)
                <form action="{{ route('user.notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="notif-btn-primary inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-extrabold transition shadow-sm cursor-pointer">
                        <i class="fas fa-check-double" style="color: var(--accent-gold, #d4af6a);"></i> Mark All as Read ({{ $unreadCount }})
                    </button>
                </form>
            @endif
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800">
            <i class="fas fa-check-circle text-emerald-600"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Filter Tabs --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('user.notifications.index') }}" class="notif-tab inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $activeFilter === 'all' ? 'is-active' : '' }}">
            <span>All</span>
            <span class="notif-tab-count rounded-full px-2 py-0.5 text-[10px]">{{ $totalCount ?? $notifications->total() }}</span>
        </a>
        <a href="{{ route('user.notifications.index', ['filter' => 'unread']) }}" class="notif-tab inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $activeFilter === 'unread' ? 'is-active' : '' }}">
            <span>Unread</span>
            <span class="notif-tab-count rounded-full px-2 py-0.5 text-[10px]">{{ $unreadCount }}</span>
        </a>
        <a href="{{ route('user.notifications.index', ['filter' => 'read']) }}" class="notif-tab inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $activeFilter === 'read' ? 'is-active' : '' }}">
            <span>Read</span>
            <span class="notif-tab-count rounded-full px-2 py-0.5 text-[10px]">{{ $readCount ?? 0 }}</span>
        </a>
    </div>

    @if($notifications->count())
        <div class="overflow-hidden rounded-2xl border bg-white shadow-sm" style="border-color: var(--border-subtle, #e4ddd0);">
            @foreach($notifications as $item)
                <div class="notif-row {{ $item->is_read ? 'is-read' : 'is-unread' }}">
                    <div class="notif-icon-box {{ $item->is_read ? 'is-read' : 'is-unread' }}">
                        <i class="fas {{ $item->icon ?: 'fa-bell' }}"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <h3 class="text-sm font-extrabold" style="color: var(--dark-primary, #0f1d32);">{{ $item->title }}</h3>
                                @if(!$item->is_read)
                                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[9px] font-black uppercase tracking-wider" style="background: rgba(212,175,106,.22); color: var(--dark-primary, #0f1d32);">New</span>
                                @endif
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400 whitespace-nowrap">
                                <i class="far fa-clock mr-1"></i>{{ $item->created_at->diffForHumans() }} · {{ $item->created_at->format('d M Y, h:i A') }}
                            </span>
                        </div>

                        @if($item->message)
                            <p class="mt-1.5 text-[13px] leading-relaxed text-slate-600 whitespace-pre-line">{{ $item->message }}</p>
                        @endif

                        @if(!empty($item->image))
                            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="mt-2.5 max-h-44 rounded-xl border border-slate-200 object-cover shadow-xs">
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-2.5">
                            @if(!$item->is_read)
                                <form action="{{ route('user.notifications.read', $item) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="notif-mark-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-[11px] font-extrabold transition cursor-pointer">
                                        <i class="fas fa-check text-[10px]"></i> Mark as Read
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400">
                                    <i class="fas fa-check-double text-[10px]"></i> Read
                                </span>
                            @endif

                            @if($item->link)
                                <a href="{{ $item->link }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-[11px] font-extrabold transition" style="background: rgba(15,29,50,.06); color: var(--dark-primary, #0f1d32);">
                                    Open Details <i class="fas fa-arrow-right text-[9px]"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($notifications->hasPages())
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    @else
        <div class="rounded-2xl border bg-white px-6 py-16 text-center shadow-sm" style="border-color: var(--border-subtle, #e4ddd0);">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl" style="background: rgba(212,175,106,.16); color: var(--accent-gold, #d4af6a);">
                <i class="fas fa-bell-slash text-2xl"></i>
            </span>
            <h2 class="mt-4 text-base font-extrabold" style="color: var(--dark-primary, #0f1d32);">
                {{ $activeFilter === 'unread' ? 'No unread notifications' : ($activeFilter === 'read' ? 'No read notifications yet' : 'No notifications yet') }}
            </h2>
            <p class="mt-1.5 text-sm text-slate-500 max-w-md mx-auto">Listing approvals, enquiries, complaint replies, and admin broadcasts will appear here.</p>
        </div>
    @endif
</div>
@endsection
