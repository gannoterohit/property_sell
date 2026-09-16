@extends(Auth::user()->role === 'owner' ? 'layouts.owner' : (Auth::user()->role === 'broker' ? 'layouts.agent' : (Auth::user()->role === 'user' ? 'layouts.customer' : 'layouts.public')))
@section('title', 'My Notifications | ' . \App\Models\Setting::get('website_name', 'ApnaNest'))

@php
    $role = Auth::user()->role;
    $contentSection = $role === 'owner' ? 'owner-content' : ($role === 'broker' ? 'broker-content' : ($role === 'user' ? 'customer-content' : 'content'));
@endphp

@section($contentSection)
<div class="account-header">
    <div class="account-container">
        <div>
            <span class="account-eyebrow">Updates & Alerts</span>
            <h1>Notifications</h1>
            <p>Stay updated on listings, enquiries, complaints, and platform announcements.</p>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('user.notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit" class="account-action secondary">
                    <i class="fas fa-check-double"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>
</div>

<div class="account-container account-body">
    @if(session('success'))
        <div class="account-flash success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($notifications->count())
        <div class="account-card">
            <div class="account-card-head">
                <div>
                    <h2>All Activity</h2>
                    <p>{{ $unreadCount }} unread {{ \Illuminate\Support\Str::plural('notification', $unreadCount) }}</p>
                </div>
            </div>

            <div class="notification-list">
                @foreach($notifications as $item)
                    <div class="notification-row {{ $item->is_read ? 'read' : 'unread' }}">
                        <div class="notification-icon-wrap {{ $item->is_read ? 'is-read' : 'is-unread' }}">
                            <i class="fas {{ $item->icon ?: 'fa-bell' }}"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title-row">
                                <h3 class="notification-title">{{ $item->title }}</h3>
                                <span class="notification-time">{{ $item->created_at->diffForHumans() }}</span>
                            </div>
                            @if($item->message)
                                <p class="notification-desc">{{ $item->message }}</p>
                            @endif
                            <div class="notification-actions-row">
                                @if($item->link)
                                    <a href="{{ $item->link }}" class="notification-link">
                                        View Details <i class="fas fa-arrow-right"></i>
                                    </a>
                                @endif
                                @if(!$item->is_read)
                                    <form action="{{ route('user.notifications.read', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="mark-single-read">
                                            Mark as read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($notifications->hasPages())
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    @else
        <div class="account-card account-empty">
            <span><i class="fas fa-bell-slash"></i></span>
            <h2>No notifications yet</h2>
            <p>When you have new enquiries, room approvals, or status updates, you will see them here.</p>
            <a href="{{ route('home') }}" class="account-action">Back to Home</a>
        </div>
    @endif
</div>

@include('account.partials.page-styles')
<style>
.notification-list {
    display: flex;
    flex-direction: column;
}
.notification-row {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s ease;
}
.notification-row:last-child {
    border-bottom: none;
}
.notification-row.unread {
    background: #f8faff;
}
.notification-row:hover {
    background: #f1f5f9;
}
.notification-icon-wrap {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.notification-icon-wrap.is-unread {
    background: #eff6ff;
    color: #2563eb;
}
.notification-icon-wrap.is-read {
    background: #f1f5f9;
    color: #94a3b8;
}
.notification-content {
    flex: 1;
    min-width: 0;
}
.notification-title-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.notification-title {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.notification-time {
    font-size: 11px;
    color: #94a3b8;
    white-space: nowrap;
}
.notification-desc {
    font-size: 13px;
    color: #475569;
    margin: 4px 0 8px;
    line-height: 1.45;
}
.notification-actions-row {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: 12px;
}
.notification-link {
    color: #2563eb;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.notification-link:hover {
    text-decoration: underline;
}
.mark-single-read {
    background: none;
    border: none;
    padding: 0;
    color: #64748b;
    font-size: 12px;
    cursor: pointer;
    text-decoration: underline;
}
.mark-single-read:hover {
    color: #0f172a;
}
</style>
@endsection
