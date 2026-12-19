@extends('layouts.colony-owner')
@section('title', 'Notifications')
@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Notifications</h1>
        <p class="mt-1 text-sm text-slate-500">Updates on colony approvals, rejections, new enquiries, and account status.</p>
    </div>
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-700">{{ session('success') }}</div>
    @endif
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $notif)
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 {{ !$notif->is_read ? 'bg-indigo-50/40' : '' }}">
                <div class="flex items-start gap-3 min-w-0">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ !$notif->is_read ? 'bg-indigo-100 text-indigo-600' : 'bg-slate-100 text-slate-500' }}">
                        <i class="fas {{ $notif->icon ?: 'fa-bell' }}"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-slate-900">{{ $notif->title }}</p>
                        <p class="text-xs text-slate-600 mt-1 leading-5">{{ $notif->message }}</p>
                        <p class="text-[10px] text-slate-400 mt-1.5">{{ $notif->created_at?->diffForHumans() }}</p>
                        @if($notif->link)
                            <a href="{{ $notif->link }}" class="inline-flex items-center gap-1 mt-2 text-xs font-bold text-indigo-600 hover:underline">Open <i class="fas fa-arrow-right text-[9px]"></i></a>
                        @endif
                    </div>
                </div>
                @if(!$notif->is_read)
                    <form method="POST" action="{{ route('colony-owner.notifications.read', $notif) }}">
                        @csrf
                        <button type="submit" class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-slate-600 hover:bg-slate-50">Mark read</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="p-14 text-center">
                <i class="fas fa-bell-slash text-3xl text-slate-200"></i>
                <p class="mt-3 text-sm font-bold text-slate-600">No notifications yet</p>
            </div>
        @endforelse
    </div>
    @if($notifications->hasPages())<div>{{ $notifications->links() }}</div>@endif
</div>
@endsection
