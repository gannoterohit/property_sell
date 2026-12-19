@extends('layouts.colony-owner')

@section('title', 'Dashboard')

@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    {{-- Welcome Header --}}
    <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <p class="owner-theme-text text-[10px] font-extrabold uppercase tracking-[.18em]">Overview</p>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Welcome back, {{ Auth::user()->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">Track your colony submissions, verification status, views, and buyer enquiries in one place.</p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('colony-owner.colonies.leads') }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-user-tag owner-theme-text"></i>
                <span>View Enquiries</span>
            </a>
            <a href="{{ route('colony-owner.colonies.create') }}" class="owner-theme-bg inline-flex h-10 items-center justify-center gap-2 rounded-xl px-4 text-xs font-bold shadow-sm transition">
                <i class="fas fa-plus"></i>
                <span>Add New Colony</span>
            </a>
        </div>
    </section>

    {{-- Rejected Colonies Alert --}}
    @if($rejectedColonies->isNotEmpty())
        <section class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center gap-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><i class="fas fa-circle-exclamation text-sm"></i></span>
                <div>
                    <h3 class="text-sm font-extrabold text-rose-800">Colonies requiring correction ({{ $rejectedColonies->count() }})</h3>
                    <p class="text-xs text-slate-500">Update the requested details and save to resubmit for Admin verification.</p>
                </div>
            </div>
            <div class="space-y-2.5">
                @foreach($rejectedColonies as $colony)
                    <article class="flex flex-col gap-3 rounded-xl border border-rose-100 bg-rose-50/50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h4 class="text-sm font-extrabold text-slate-900">{{ $colony->name }}</h4>
                            <p class="mt-1 text-xs text-rose-800 whitespace-pre-line">{{ $colony->rejection_reason ?: 'Please review and update your colony details before resubmitting.' }}</p>
                        </div>
                        <a href="{{ route('colony-owner.colonies.edit', $colony) }}" class="owner-theme-bg inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold shadow-sm transition">
                            <i class="fas fa-pen text-[10px]"></i> Correct &amp; Resubmit
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- KPI Cards --}}
    <section class="grid grid-cols-2 gap-3.5 sm:grid-cols-3 lg:grid-cols-6">
        @foreach([
            ['Total Colonies', $stats['total'], 'fa-map-location-dot', 'owner-theme-soft', 'text-slate-900'],
            ['Approved Live', $stats['active'], 'fa-circle-check', 'bg-emerald-50 text-emerald-600', 'text-emerald-600'],
            ['Pending Review', $stats['pending'], 'fa-clock', 'bg-amber-50 text-amber-600', 'text-amber-600'],
            ['Rejected', $stats['rejected'], 'fa-circle-exclamation', 'bg-rose-50 text-rose-600', 'text-rose-600'],
            ['Total Enquiries', $stats['total_leads'], 'fa-user-tag', 'bg-sky-50 text-sky-600', 'text-sky-600'],
            ['Total Views', number_format($stats['total_views']), 'fa-eye', 'bg-slate-100 text-slate-600', 'text-slate-900'],
        ] as [$label, $value, $icon, $iconCls, $valCls])
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $iconCls }}"><i class="fas {{ $icon }} text-xs"></i></span>
                </div>
                <p class="mt-3 text-2xl font-extrabold {{ $valCls }}">{{ $value }}</p>
            </article>
        @endforeach
    </section>

    {{-- Quick Actions --}}
    <section class="grid grid-cols-2 gap-3.5 sm:grid-cols-4">
        @foreach([
            [route('colony-owner.colonies.create'), 'fa-circle-plus', 'Add Colony', 'Submit a new township'],
            [route('colony-owner.colonies.index'), 'fa-list', 'My Colonies', 'View & edit submissions'],
            [route('colony-owner.colonies.leads'), 'fa-inbox', 'Buyer Leads', 'Follow up on enquiries'],
            [route('colony-owner.profile'), 'fa-user-gear', 'My Profile', 'Update contact details'],
        ] as [$href, $icon, $title, $desc])
            <a href="{{ $href }}" class="owner-theme-hover-card flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition">
                <span class="owner-theme-soft flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"><i class="fas {{ $icon }} text-sm"></i></span>
                <div class="min-w-0">
                    <strong class="block truncate text-xs font-extrabold text-slate-900">{{ $title }}</strong>
                    <p class="truncate text-[11px] text-slate-500">{{ $desc }}</p>
                </div>
            </a>
        @endforeach
    </section>

    {{-- Recent Enquiries & Recent Activities --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Recent Enquiries</h3>
                    <p class="text-xs text-slate-500">Latest buyer requests for your colonies</p>
                </div>
                <a href="{{ route('colony-owner.colonies.leads') }}" class="owner-theme-text text-xs font-bold hover:underline">View all</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse(($recentEnquiries ?? collect()) as $enq)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 text-xs">
                        <div class="min-w-0">
                            <p class="truncate font-extrabold text-slate-900">{{ $enq->name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ $enq->colony?->name ?? 'Colony' }} · {{ $enq->phone }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-700">{{ ucfirst(str_replace('_', ' ', $enq->status)) }}</span>
                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $enq->created_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center">
                        <i class="fas fa-inbox text-2xl text-slate-200"></i>
                        <p class="mt-2 text-xs font-semibold text-slate-500">No enquiries received yet.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Recent Colony Activities</h3>
                    <p class="text-xs text-slate-500">Creations, updates, and resubmissions</p>
                </div>
                <a href="{{ route('colony-owner.activities.index') }}" class="owner-theme-text text-xs font-bold hover:underline">View all</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse(($recentActivities ?? collect()) as $act)
                    <div class="flex items-start justify-between gap-3 px-5 py-3.5 text-xs">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <span class="owner-theme-soft mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg"><i class="fas fa-clock-rotate-left text-[10px]"></i></span>
                            <p class="font-semibold text-slate-700 leading-5">{{ $act->description }}</p>
                        </div>
                        <span class="shrink-0 text-[10px] text-slate-400">{{ $act->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center">
                        <i class="fas fa-clock-rotate-left text-2xl text-slate-200"></i>
                        <p class="mt-2 text-xs font-semibold text-slate-500">No recent activities recorded yet.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
