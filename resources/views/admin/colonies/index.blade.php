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

    <!-- KPIs -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Colonies</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i class="fas fa-map-location-dot"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-slate-950">{{ $stats['total'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Projects registered</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Active / Live</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600"><i class="fas fa-circle-check"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-emerald-600">{{ $stats['active'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Publicly visible</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Featured Spotlight</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-600"><i class="fas fa-star"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-amber-600">{{ $stats['featured'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Highlighted on homepage</p>
        </article>

        <article class="rounded-2xl border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Buyer Enquiries</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600"><i class="fas fa-comments"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-indigo-600">{{ $stats['total_leads'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Brochure & Visit leads</p>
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
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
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
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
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
                                            <div class="flex items-center gap-1.5">
                                                <a href="{{ route('colonies.show', $c->slug) }}" target="_blank" class="font-extrabold text-slate-900 hover:text-indigo-600 truncate text-sm">
                                                    {{ $c->name }}
                                                </a>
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
                                    @elseif($c->status === 'draft')
                                        <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-extrabold text-slate-600">Draft</span>
                                    @elseif($c->status === 'sold_out')
                                        <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold text-amber-800">Sold Out</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold text-rose-800">Inactive</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.colonies.edit', $c->id) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition" title="Edit Colony">
                                            <i class="fas fa-pen text-[11px]"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.colonies.destroy', $c->id) }}" onsubmit="return confirm('Are you sure you want to delete colony \'{{ $c->name }}\'? This will also unlink any attached rooms.');">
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
@endsection
