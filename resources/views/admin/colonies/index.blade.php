@extends('layouts.admin')

@section('title', 'Colonies & Townships')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@endpush

@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <!-- Header -->
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[.2em] admin-theme-text">Gated Communities & Townships</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Colonies & Townships Showcase</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">
                Manage residential colonies, plot layouts, ready-built duplexes/villas, and multi-storey societies.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.colonies.leads') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-extrabold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                <i class="fas fa-users-viewfinder text-indigo-500"></i> View Leads ({{ $stats['total_leads'] }})
            </a>
            <a href="{{ route('admin.colonies.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl admin-theme-bg px-5 text-xs font-extrabold text-white shadow-sm hover:opacity-95 transition">
                <i class="fas fa-plus"></i> Add New Colony
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100"><i class="fas fa-check"></i></span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('warning'))
        <div class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-bold text-amber-800">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100"><i class="fas fa-triangle-exclamation"></i></span>
            {{ session('warning') }}
        </div>
    @endif

    @if(($stats['pending'] ?? 0) > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-4 text-xs text-amber-900 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 text-sm">
                    <i class="fas fa-clock"></i>
                </span>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Pending Verification Action Required</h3>
                    <p class="text-[11px] text-amber-800 font-medium">
                        <strong>{{ $stats['pending'] }}</strong> colony submission(s) from Colony Owners are awaiting your review and approval.
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.colonies.index', ['status' => 'pending_verification']) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-extrabold text-white shadow-sm hover:bg-amber-700 transition">
                <i class="fas fa-filter"></i> Review Pending ({{ $stats['pending'] }})
            </a>
        </div>
    @endif

    <!-- KPIs -->
    <section class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Colonies</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-600 text-xs"><i class="fas fa-map-location-dot"></i></span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-slate-950">{{ $stats['total'] }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Registered</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Active / Live</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 text-xs"><i class="fas fa-circle-check"></i></span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-emerald-600">{{ $stats['active'] }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Publicly visible</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm {{ ($stats['pending'] ?? 0) > 0 ? 'ring-2 ring-amber-400/40 bg-amber-50/30' : '' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Pending Review</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-700 text-xs"><i class="fas fa-clock"></i></span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-amber-600">{{ $stats['pending'] ?? 0 }}</p>
            <a href="{{ route('admin.colonies.index', ['status' => 'pending_verification']) }}" class="mt-0.5 inline-block text-[11px] font-bold text-amber-700 hover:underline">
                Awaiting approval &rarr;
            </a>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Featured</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-600 text-xs"><i class="fas fa-star"></i></span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-amber-600">{{ $stats['featured'] ?? 0 }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Spotlight</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm col-span-2 md:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Buyer Leads</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 text-xs"><i class="fas fa-comments"></i></span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-indigo-600">{{ $stats['total_leads'] ?? 0 }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Enquiries</p>
        </article>
    </section>

    <!-- Filters & Search -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.colonies.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search colony, builder, city..." class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <select name="project_type" class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Project Types</option>
                    <option value="plotted_development" {{ request('project_type') == 'plotted_development' ? 'selected' : '' }}>Plotted Development (Plots)</option>
                    <option value="built_houses" {{ request('project_type') == 'built_houses' ? 'selected' : '' }}>Ready Built Houses / Villas</option>
                    <option value="multistorey_apartments" {{ request('project_type') == 'multistorey_apartments' ? 'selected' : '' }}>Multi-Storey Apartments</option>
                    <option value="mixed_township" {{ request('project_type') == 'mixed_township' ? 'selected' : '' }}>Mixed Township (Plots + Villas)</option>
                </select>
            </div>

            <div>
                <select name="city" class="h-10 w-full rounded-xl border-slate-200 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Cities</option>
                    @foreach($cities as $c)
                        <option value="{{ $c->name }}" {{ request('city') == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <select name="status" class="h-10 flex-1 rounded-xl border-slate-200 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active (Live)</option>
                    <option value="pending_verification" {{ request('status') == 'pending_verification' ? 'selected' : '' }}>Pending Verification ({{ $stats['pending'] ?? 0 }})</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="sold_out" {{ request('status') == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                </select>
                <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-slate-900 px-4 text-xs font-bold text-white hover:bg-slate-800 transition">
                    <i class="fas fa-filter mr-1.5"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'project_type', 'city', 'status']))
                    <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-600 hover:bg-slate-50 transition" title="Reset">
                        <i class="fas fa-undo"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Colonies List -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        @if($colonies->isEmpty())
            <div class="py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 text-xl">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">No colonies found</h3>
                <p class="mt-1 text-xs text-slate-500">Create your first colony or township showcase to start generating buyer leads.</p>
                <div class="mt-5">
                    <a href="{{ route('admin.colonies.create') }}" class="inline-flex h-10 items-center gap-2 rounded-xl admin-theme-bg px-4 text-xs font-bold text-white shadow-sm hover:opacity-95">
                        <i class="fas fa-plus"></i> Add Colony Now
                    </a>
                </div>
            </div>
        @else
            {{-- Bulk Actions Toolbar --}}
            @php
                $canBulkApprove = auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.approve');
                $canBulkReject = auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.reject');
                $canBulkArchive = auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.delete');
            @endphp
            @if($canBulkApprove || $canBulkReject || $canBulkArchive)
                <form method="POST" action="{{ route('admin.colonies.bulk') }}" id="colonyBulkForm" class="hidden flex-wrap items-center justify-between gap-3 border-b border-indigo-100 bg-indigo-50/70 px-5 py-3">
                    @csrf
                    <input type="hidden" name="bulk_action" id="colonyBulkActionInput" value="">
                    <input type="hidden" name="rejection_reason" id="colonyBulkReasonInput" value="">
                    <div id="colonyBulkIdsContainer"></div>
                    <span class="text-xs font-extrabold text-indigo-900">
                        <span id="colonySelectedCount">0</span> colony(ies) selected
                    </span>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($canBulkApprove)
                            <button type="button" onclick="submitColonyBulk('approve')" class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-xs font-bold text-white hover:bg-emerald-700 transition">
                                <i class="fas fa-check-circle text-[11px]"></i> Bulk Approve
                            </button>
                        @endif
                        @if($canBulkReject)
                            <button type="button" onclick="submitColonyBulk('reject')" class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-rose-600 px-3 text-xs font-bold text-white hover:bg-rose-700 transition">
                                <i class="fas fa-times-circle text-[11px]"></i> Bulk Reject
                            </button>
                        @endif
                        @if($canBulkArchive)
                            <button type="button" onclick="submitColonyBulk('archive')" class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-slate-800 px-3 text-xs font-bold text-white hover:bg-slate-900 transition">
                                <i class="fas fa-box-archive text-[11px]"></i> Bulk Archive
                            </button>
                        @endif
                    </div>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs min-w-[1090px]">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            @if($canBulkApprove || $canBulkReject || $canBulkArchive)
                                <th class="w-10 px-4 py-3.5 text-center">
                                    <input type="checkbox" id="colonySelectAll" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" title="Select all colonies">
                                </th>
                            @endif
                            <th class="px-5 py-3.5">Colony & Builder</th>
                            <th class="px-4 py-3.5">Type & Scale</th>
                            <th class="px-4 py-3.5">Pricing & Range</th>
                            <th class="px-4 py-3.5">Resale / Units</th>
                            <th class="px-4 py-3.5">Leads / Views</th>
                            <th class="px-4 py-3.5 text-center">Spotlight</th>
                            <th class="px-4 py-3.5 text-center">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($colonies as $c)
                            <tr class="hover:bg-slate-50/70 transition">
                                @if($canBulkApprove || $canBulkReject || $canBulkArchive)
                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" value="{{ $c->id }}" class="colony-row-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    </td>
                                @endif
                                <!-- Colony info -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="relative h-12 w-16 shrink-0 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                                            <img src="{{ $c->cover_image_url }}" alt="{{ $c->name }}" class="h-full w-full object-cover">
                                            @if($c->master_layout_image)
                                                <span class="absolute bottom-0.5 right-0.5 rounded bg-black/70 px-1 text-[8px] font-bold text-white" title="Master Naksha available">
                                                    <i class="fas fa-map"></i>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="min-w-0 max-w-xs">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <a href="{{ route('colonies.show', $c->slug) }}" target="_blank" class="font-extrabold text-slate-900 hover:text-indigo-600 truncate text-sm">
                                                    {{ $c->name }}
                                                </a>
                                                @if($c->is_verified)
                                                    <span class="inline-flex items-center gap-0.5 rounded px-1.5 py-0.5 text-[9px] font-black bg-emerald-100 text-emerald-800" title="Verified Colony / Gated Township">
                                                        <i class="fas fa-certificate text-[8px] text-emerald-600"></i> Verified
                                                    </span>
                                                @endif
                                                <a href="{{ route('colonies.show', $c->slug) }}" target="_blank" class="text-slate-400 hover:text-indigo-600 text-[10px]">
                                                    <i class="fas fa-arrow-up-right-from-square"></i>
                                                </a>
                                            </div>
                                            <p class="text-[11px] font-medium text-slate-500 truncate">
                                                <i class="fas fa-location-dot text-[9px] text-rose-500 mr-1"></i>{{ $c->city }}, {{ $c->address }}
                                            </p>
                                            @if($c->developer_name)
                                                <p class="text-[10px] text-slate-400 mt-0.5">By: <strong class="text-slate-600">{{ $c->developer_name }}</strong></p>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Type & Scale -->
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-700">
                                        {{ $c->type_label }}
                                    </span>
                                    <div class="mt-1 text-[11px] text-slate-500">
                                        @if($c->total_plots)
                                            <span>{{ $c->total_plots }} Plots</span>
                                        @endif
                                        @if($c->total_acres)
                                            <span class="ml-1">({{ $c->total_acres }} Acres)</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Price -->
                                <td class="px-4 py-4">
                                    <div class="font-extrabold text-slate-900 text-xs">
                                        {{ $c->formatted_price_range }}
                                    </div>
                                    @if($c->price_per_sqft_min)
                                        <div class="text-[10px] text-slate-500 mt-0.5">
                                            ₹{{ number_format($c->price_per_sqft_min) }}/sq.ft
                                        </div>
                                    @endif
                                </td>

                                <!-- Linked Resale / Rental Properties -->
                                <td class="px-4 py-4">
                                    <a href="{{ route('admin.all-rooms', ['colony_id' => $c->id]) }}" class="inline-flex items-center gap-1.5 font-bold text-indigo-600 hover:text-indigo-800">
                                        <i class="fas fa-home text-[10px]"></i>
                                        <span>{{ $c->rooms_count }} Units Listed</span>
                                    </a>
                                </td>

                                <!-- Leads & Views -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3 text-slate-600">
                                        <a href="{{ route('admin.colonies.leads', ['colony' => $c->id]) }}" class="inline-flex items-center gap-1 font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded hover:bg-emerald-100 transition" title="View Enquiries">
                                            <i class="fas fa-user-tag text-[10px]"></i> {{ $c->enquiries_count }} Leads
                                        </a>
                                        <span class="text-[11px] text-slate-400" title="Total Page Views">
                                            <i class="fas fa-eye text-[10px] mr-0.5"></i> {{ $c->views_count }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Spotlight Toggle -->
                                <td class="px-4 py-4 text-center">
                                    <form method="POST" action="{{ route('admin.colonies.toggle-featured', $c->id) }}">
                                        @csrf
                                        <button type="submit" class="p-1.5 rounded-lg transition {{ $c->is_featured ? 'text-amber-500 hover:text-amber-600 bg-amber-50' : 'text-slate-300 hover:text-slate-400' }}" title="{{ $c->is_featured ? 'Featured on homepage (Click to disable)' : 'Not featured (Click to feature)' }}">
                                            <i class="fas fa-star text-base"></i>
                                        </button>
                                    </form>
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-4 text-center">
                                    @if($c->status === 'active')
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-extrabold text-emerald-800">Active</span>
                                    @elseif($c->status === 'pending_verification')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-extrabold text-amber-800 shadow-sm animate-pulse">
                                            <i class="fas fa-clock text-[9px]"></i> Pending Review
                                        </span>
                                    @elseif($c->status === 'rejected')
                                        <span class="inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold text-rose-800">Rejected</span>
                                    @elseif($c->status === 'draft')
                                        <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-extrabold text-slate-600">Draft</span>
                                    @elseif($c->status === 'sold_out')
                                        <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold text-amber-800">Sold Out</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-extrabold text-slate-700">Inactive</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                        @if($c->status === 'pending_verification' && !$c->is_verified && $c->verification_status === 'pending' && (auth()->user()->isSuperAdmin() || auth()->user()->hasAdminPermission('colonies.approve')))
                                            <form method="POST" action="{{ route('admin.colonies.approve', $c->id) }}" onsubmit="return confirm('Verify and approve \'{{ addslashes($c->name) }}\' for live public marketplace showcase?');">
                                                @csrf
                                                <button type="submit" class="inline-flex h-8 px-2.5 items-center justify-center gap-1 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 text-[11px] font-extrabold shadow-sm transition" title="Approve & Publish Live">
                                                    <i class="fas fa-check-circle"></i> Approve
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.colonies.show', $c->id) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-indigo-600 hover:bg-indigo-50 transition" title="View / Moderate Colony">
                                            <i class="fas fa-eye text-[11px]"></i>
                                        </a>

                                        <a href="{{ route('admin.colonies.edit', $c->id) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition" title="Edit Colony">
                                            <i class="fas fa-pen text-[11px]"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.colonies.destroy', $c->id) }}" onsubmit="return confirm('Are you sure you want to delete colony \'{{ $c->name }}\'? Attached rooms will be preserved safely.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-white text-rose-600 hover:bg-rose-50 transition" title="Delete Colony">
                                                <i class="fas fa-trash text-[11px]"></i>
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
                <div class="border-t border-slate-100 p-4">
                    {{ $colonies->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('colonySelectAll');
    const rowBoxes = Array.from(document.querySelectorAll('.colony-row-checkbox'));
    const bulkForm = document.getElementById('colonyBulkForm');
    const countEl = document.getElementById('colonySelectedCount');

    const updateBulkBar = () => {
        if (!bulkForm) return;
        const selected = rowBoxes.filter(cb => cb.checked);
        if (countEl) countEl.textContent = selected.length;
        bulkForm.classList.toggle('hidden', selected.length === 0);
        bulkForm.classList.toggle('flex', selected.length > 0);
        if (selectAll) {
            selectAll.checked = rowBoxes.length > 0 && selected.length === rowBoxes.length;
        }
    };

    selectAll?.addEventListener('change', () => {
        rowBoxes.forEach(cb => cb.checked = selectAll.checked);
        updateBulkBar();
    });
    rowBoxes.forEach(cb => cb.addEventListener('change', updateBulkBar));
});

async function submitColonyBulk(action) {
    const selectedIds = Array.from(document.querySelectorAll('.colony-row-checkbox:checked')).map(cb => cb.value);
    if (selectedIds.length === 0) return;

    let reason = '';
    if (action === 'reject') {
        const res = await Swal.fire({
            title: `Reject ${selectedIds.length} colony(ies)?`,
            input: 'textarea',
            inputLabel: 'Rejection reason (required, min 5 characters)',
            inputPlaceholder: 'Explain what owners need to correct...',
            showCancelButton: true,
            confirmButtonText: 'Reject Selected',
            confirmButtonColor: '#e11d48',
            inputValidator: (val) => (!val || val.trim().length < 5) ? 'Please enter at least 5 characters.' : null,
        });
        if (!res.isConfirmed) return;
        reason = res.value.trim();
    } else {
        const labels = {
            approve: { title: `Approve ${selectedIds.length} pending colony(ies)?`, text: 'Only pending unverified colonies will be published live; others will be safely skipped.', btn: 'Approve Selected', color: '#059669' },
            archive: { title: `Archive ${selectedIds.length} colony(ies)?`, text: 'Colonies with attached properties will be marked Inactive to protect property data.', btn: 'Archive Selected', color: '#1e293b' },
        }[action];
        const res = await Swal.fire({
            title: labels.title,
            text: labels.text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: labels.btn,
            confirmButtonColor: labels.color,
            reverseButtons: true,
        });
        if (!res.isConfirmed) return;
    }

    const container = document.getElementById('colonyBulkIdsContainer');
    container.innerHTML = selectedIds.map(id => `<input type="hidden" name="colony_ids[]" value="${id}">`).join('');
    document.getElementById('colonyBulkActionInput').value = action;
    document.getElementById('colonyBulkReasonInput').value = reason;
    document.getElementById('colonyBulkForm').submit();
}
</script>
@endpush
@endsection
