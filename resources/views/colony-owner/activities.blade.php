@extends('layouts.colony-owner')
@section('title', 'Activity Log')
@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Activity Log</h1>
        <p class="mt-1 text-sm text-slate-500">Recent colony creations, edits, resubmissions, and enquiry updates.</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($activities as $act)
            <div class="p-4 flex items-start justify-between gap-4 text-xs">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i class="fas fa-clock-rotate-left"></i></span>
                    <div>
                        <p class="font-bold text-slate-900">{{ $act->description }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ str_replace('colony_owner.', '', $act->action) }} · {{ $act->created_at?->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                <span class="text-[10px] font-semibold text-slate-400 shrink-0">{{ $act->created_at?->diffForHumans() }}</span>
            </div>
        @empty
            <div class="p-14 text-center">
                <i class="fas fa-clock-rotate-left text-3xl text-slate-200"></i>
                <p class="mt-3 text-sm font-bold text-slate-600">No activity recorded yet</p>
            </div>
        @endforelse
    </div>
    @if($activities->hasPages())<div>{{ $activities->links() }}</div>@endif
</div>
@endsection
