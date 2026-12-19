@extends('layouts.colony-owner')

@section('title', 'My Colonies')

@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    {{-- Header --}}
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="owner-theme-text text-[10px] font-extrabold uppercase tracking-[.18em]">Colony Management</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900">My Colonies &amp; Townships</h1>
            <p class="mt-1 text-sm text-slate-500">Manage colony showcases, verification status, media, and buyer enquiries.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('colony-owner.colonies.leads') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                <i class="fas fa-user-tag owner-theme-text"></i>
                <span>Buyer Leads</span>
                @if($stats['total_leads'] > 0)
                    <span class="owner-theme-soft rounded-full px-2 py-0.5 text-[10px] font-extrabold">{{ $stats['total_leads'] }}</span>
                @endif
            </a>
            <a href="{{ route('colony-owner.colonies.create') }}" class="owner-theme-bg inline-flex h-10 items-center gap-2 rounded-xl px-4 text-xs font-bold shadow-sm transition">
                <i class="fas fa-plus"></i>
                <span>Add New Colony</span>
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800">
            <i class="fas fa-circle-check text-emerald-600"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-bold text-rose-800">
            <i class="fas fa-circle-exclamation text-rose-600"></i>{{ session('error') }}
        </div>
    @endif

    {{-- KPIs --}}
    <section class="grid grid-cols-2 gap-3.5 lg:grid-cols-4">
        @foreach([
            ['Total Projects', $stats['total'], 'fa-map-location-dot', 'owner-theme-soft', 'text-slate-900'],
            ['Approved Live', $stats['active'], 'fa-circle-check', 'bg-emerald-50 text-emerald-600', 'text-emerald-600'],
            ['Buyer Leads', $stats['total_leads'], 'fa-user-tag', 'bg-sky-50 text-sky-600', 'text-sky-600'],
            ['Total Views', number_format($stats['total_views']), 'fa-eye', 'bg-amber-50 text-amber-600', 'text-amber-600'],
        ] as [$label, $val, $icon, $iconCls, $valCls])
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl {{ $iconCls }}"><i class="fas {{ $icon }} text-xs"></i></span>
                </div>
                <p class="mt-2.5 text-2xl font-extrabold {{ $valCls }}">{{ $val }}</p>
            </div>
        @endforeach
    </section>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('colony-owner.colonies.index') }}" class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px_auto]">
        <div class="relative">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search colony name, city or address..." class="owner-input-focus h-10 w-full rounded-xl border-slate-200 pl-9 text-xs font-semibold text-slate-700">
        </div>
        <select name="status" class="owner-input-focus h-10 rounded-xl border-slate-200 text-xs font-semibold text-slate-700">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Approved &amp; Live</option>
            <option value="pending_verification" @selected(request('status') === 'pending_verification')>Pending Review</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rejected / Needs Correction</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Paused</option>
            <option value="sold_out" @selected(request('status') === 'sold_out')>Sold Out</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="owner-theme-bg inline-flex h-10 items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-bold shadow-sm transition">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-600 hover:bg-slate-50" title="Reset">
                    <i class="fas fa-rotate-left"></i>
                </a>
            @endif
        </div>
    </form>

    {{-- Listing Table --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($colonies->isEmpty())
            <div class="p-14 text-center">
                <div class="owner-theme-soft mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-xl">
                    <i class="fas fa-map-location-dot"></i>
                </div>
                <h3 class="mt-4 text-base font-extrabold text-slate-900">No colonies found</h3>
                <p class="mt-1 text-xs text-slate-500">Add your first colony showcase or adjust your search filters.</p>
                <div class="mt-5">
                    <a href="{{ route('colony-owner.colonies.create') }}" class="owner-theme-bg inline-flex h-10 items-center gap-2 rounded-xl px-5 text-xs font-bold shadow-sm">
                        <i class="fas fa-plus"></i> Add New Colony
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Colony</th>
                            <th class="px-4 py-3.5">Type</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5">Enquiries / Views</th>
                            <th class="px-4 py-3.5">Created</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($colonies as $colony)
                            @php
                                $badge = match($colony->status) {
                                    'active' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Approved Live'],
                                    'pending_verification' => ['bg-amber-50 text-amber-700 border-amber-200', 'Pending Review'],
                                    'rejected' => ['bg-rose-50 text-rose-700 border-rose-200', 'Rejected'],
                                    'inactive' => ['bg-slate-100 text-slate-600 border-slate-200', 'Paused'],
                                    'sold_out' => ['bg-rose-50 text-rose-700 border-rose-200', 'Sold Out'],
                                    default => ['bg-slate-100 text-slate-600 border-slate-200', ucfirst(str_replace('_', ' ', $colony->status))],
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-16 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                            <img src="{{ $colony->cover_image_url }}" alt="{{ $colony->name }}" class="h-full w-full object-cover">
                                        </div>
                                        <div class="min-w-0 max-w-xs">
                                            <a href="{{ route('colony-owner.colonies.show', $colony) }}" class="block truncate text-sm font-extrabold text-slate-900 hover:underline">{{ $colony->name }}</a>
                                            <p class="truncate text-[11px] text-slate-500"><i class="fas fa-location-dot mr-1 text-rose-400"></i>{{ $colony->city }}{{ $colony->locality ? ' · ' . $colony->locality : '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-700">{{ $colony->type_label }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[10px] font-extrabold {{ $badge[0] }}">{{ $badge[1] }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <a href="{{ route('colony-owner.colonies.leads', ['colony_id' => $colony->id]) }}" class="owner-theme-soft inline-flex items-center gap-1 rounded-lg px-2 py-0.5 text-[11px] font-bold">
                                        <i class="fas fa-user-tag text-[9px]"></i> {{ $colony->enquiries_count }}
                                    </a>
                                    <span class="ml-2 text-[11px] text-slate-400"><i class="fas fa-eye mr-0.5 text-[10px]"></i>{{ $colony->views_count }}</span>
                                </td>
                                <td class="px-4 py-4 text-slate-500">{{ $colony->created_at?->format('d M Y') }}</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('colony-owner.colonies.show', $colony) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50" title="View details">
                                            <i class="fas fa-eye text-[11px]"></i>
                                        </a>
                                        <a href="{{ route('colony-owner.colonies.edit', $colony) }}" class="owner-theme-soft inline-flex h-8 w-8 items-center justify-center rounded-lg" title="Edit colony">
                                            <i class="fas fa-pen text-[11px]"></i>
                                        </a>
                                        @if($colony->isPubliclyVisible())
                                            <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50" title="View public page">
                                                <i class="fas fa-arrow-up-right-from-square text-[11px]"></i>
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('colony-owner.colonies.destroy', $colony) }}" class="co-confirm inline" data-confirm-title="Delete colony?" data-confirm-text="Delete '{{ addslashes($colony->name) }}'? Colonies with linked listings cannot be deleted." data-confirm-button="Yes, delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-white text-rose-600 hover:bg-rose-50" title="Delete colony">
                                                <i class="fas fa-trash-can text-[11px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($colonies->hasPages())
                <div class="border-t border-slate-100 p-4">{{ $colonies->links() }}</div>
            @endif
        @endif
    </section>
</div>
@endsection
