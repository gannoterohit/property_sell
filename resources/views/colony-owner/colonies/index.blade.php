@extends('layouts.colony-owner')

@section('title', 'My Colonies & Townships - Colony Owner Workspace')

@push('styles')
<style>
    .colony-owner-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .colony-owner-kpi-card:hover {
        box-shadow: 0 4px 12px 0 rgba(0, 0, 0, 0.08);
    }
    .colony-row-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .colony-row-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('colony-owner-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                <i class="fas fa-map-location-dot text-indigo-500"></i> Townships & Societies
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Colonies & Townships</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Showcase complete plot layouts, master naksha, and capture direct buyer leads on your WhatsApp.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('colony-owner.colonies.leads') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-extrabold text-slate-700 shadow-sm transition">
                <i class="fas fa-user-tag text-indigo-600"></i>
                <span>Buyer Leads</span>
                @if($stats['total_leads'] > 0)
                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] bg-indigo-100 text-indigo-800 font-black">
                        {{ $stats['total_leads'] }}
                    </span>
                @endif
            </a>

            <a href="{{ route('colony-owner.colonies.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-xs font-extrabold text-white shadow-sm transition">
                <i class="fas fa-plus"></i>
                <span>Add Colony / Township</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-bold text-emerald-800">
            <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600"><i class="fas fa-check"></i></span>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs font-bold text-rose-800">
            <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-rose-100 text-rose-600"><i class="fas fa-circle-exclamation"></i></span>
            {{ session('error') }}
        </div>
    @endif

    <!-- KPI Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="colony-owner-kpi-card">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Projects</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 text-xs"><i class="fas fa-map-marked-alt"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Colonies listed by you</p>
        </div>

        <div class="colony-owner-kpi-card">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Live & Active</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 text-xs"><i class="fas fa-circle-check"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-emerald-600">{{ $stats['active'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Visible to buyers</p>
        </div>

        <div class="colony-owner-kpi-card">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Direct Buyer Leads</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-50 text-purple-600 text-xs"><i class="fas fa-users-viewfinder"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-purple-600">{{ $stats['total_leads'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Inquiries & brochure downloads</p>
        </div>

        <div class="colony-owner-kpi-card">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Views</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600 text-xs"><i class="fas fa-eye"></i></span>
            </div>
            <p class="mt-2 text-2xl font-black text-amber-600">{{ number_format($stats['total_views']) }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Shopper impressions</p>
        </div>
    </div>

    <!-- Colonies List -->
    @if($colonies->count() > 0)
        <div class="space-y-4">
            @foreach($colonies as $colony)
                <div class="colony-row-card p-4 sm:p-5">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        
                        <!-- Left Image + Details -->
                        <div class="flex items-start gap-4 min-w-0">
                            <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden shrink-0 bg-slate-100 border border-slate-200">
                                <img src="{{ $colony->cover_image_url }}" alt="{{ $colony->name }}" class="w-full h-full object-cover">
                                @if($colony->master_layout_image)
                                    <span class="absolute bottom-1 right-1 bg-black/60 text-white text-[9px] font-bold px-1.5 py-0.5 rounded backdrop-blur-xs">
                                        <i class="fas fa-map"></i> Naksha
                                    </span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700">
                                        {{ $colony->type_label }}
                                    </span>

                                    @if($colony->status === 'active')
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Live
                                        </span>
                                    @elseif($colony->status === 'pending_verification')
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2 py-0.5 text-[10px] font-extrabold text-amber-700 border border-amber-200" title="Submitted for admin verification">
                                            <i class="fas fa-clock text-[9px] text-amber-600"></i> Under Review
                                        </span>
                                    @elseif($colony->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-rose-50 px-2 py-0.5 text-[10px] font-extrabold text-rose-700 border border-rose-200">
                                            <i class="fas fa-circle-exclamation text-[9px]"></i> Needs correction
                                        </span>
                                    @elseif($colony->status === 'inactive')
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">Paused by admin</span>
                                    @elseif($colony->status === 'sold_out')
                                        <span class="inline-flex items-center rounded-lg bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700">Sold Out</span>
                                    @else
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">Draft</span>
                                    @endif

                                    @if($colony->rera_approved)
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-sky-50 px-2 py-0.5 text-[10px] font-bold text-sky-700">
                                            <i class="fas fa-shield-check text-[9px]"></i> RERA
                                        </span>
                                    @endif

                                    @if($colony->user_id !== Auth::id())
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700">
                                            <i class="fas fa-handshake text-[9px]"></i> Partner Assignment
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">
                                    <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="hover:text-indigo-600 transition">
                                        {{ $colony->name }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 truncate mt-0.5">
                                    <i class="fas fa-location-dot text-rose-400 mr-1"></i> {{ $colony->address }}, {{ $colony->city }}
                                </p>
                                @if($colony->status === 'rejected')
                                    <p class="mt-2 line-clamp-2 rounded-lg border border-rose-100 bg-rose-50 px-3 py-2 text-xs text-rose-800"><strong>Admin feedback:</strong> {{ $colony->rejection_reason ?: 'Please review and correct the colony details.' }}</p>
                                @endif

                                <div class="flex flex-wrap items-center gap-3 mt-2 text-xs font-semibold text-slate-600">
                                    <span>
                                        Budget: <strong class="text-slate-900">{{ $colony->formatted_price_range }}</strong>
                                    </span>
                                    <span>•</span>
                                    <span>
                                        Plots: <strong class="text-slate-900">{{ $colony->total_plots ?: 'Multi' }} Units</strong>
                                    </span>
                                    @if($colony->total_acres)
                                        <span>•</span>
                                        <span>
                                            Area: <strong class="text-slate-900">{{ $colony->total_acres }} Acres</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Right Stats & Action Buttons -->
                        <div class="flex flex-wrap lg:flex-col items-center lg:items-end justify-between lg:justify-center gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                            <div class="flex items-center gap-3 text-xs">
                                <a href="{{ route('colony-owner.colonies.leads', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-purple-50 text-purple-700 font-extrabold hover:bg-purple-100 transition">
                                    <i class="fas fa-user-tag text-[10px]"></i>
                                    <span>{{ $colony->enquiries_count }} Leads</span>
                                </a>

                                <span class="text-slate-400 text-[11px] font-semibold">
                                    <i class="fas fa-eye text-[10px] mr-0.5"></i> {{ $colony->views_count }} views
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition" title="Preview Public Showcase">
                                    <i class="fas fa-arrow-up-right-from-square text-indigo-500 text-[11px]"></i>
                                    <span>Preview</span>
                                </a>

                                @if($colony->user_id === Auth::id())
                                    <a href="{{ route('colony-owner.colonies.edit', $colony) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-xs font-extrabold text-indigo-700 transition">
                                        <i class="fas fa-pen-to-square text-[11px]"></i>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('colony-owner.colonies.destroy', $colony) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this colony showcase? All configurations and media will be removed.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-xl border border-slate-200 hover:border-rose-300 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition" title="Delete Colony">
                                            <i class="fas fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $colonies->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="rounded-3xl border-2 border-dashed border-slate-200 bg-white p-12 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 text-2xl mb-4 shadow-sm">
                <i class="fas fa-map-location-dot"></i>
            </div>
            <h3 class="text-lg font-extrabold text-slate-900">No Colonies or Townships Listed Yet</h3>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                Do you deal in plotted developments, gated societies, or new duplex projects? Add your colony showcase here to receive direct customer inquiries on your WhatsApp!
            </p>
            <div class="mt-6">
                <a href="{{ route('colony-owner.colonies.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-5 py-3 text-xs font-extrabold text-white shadow-md transition">
                    <i class="fas fa-plus"></i> Add First Colony Showcase
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
