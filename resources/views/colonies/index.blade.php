@extends('layouts.public')

@section('title', 'Colonies, Townships & Gated Societies | ' . \App\Models\Setting::get('website_name', 'ApnaNest'))
@section('description', 'Explore RERA approved colonies, open residential plots with master layout maps, ready duplex villas, and premium gated townships.')

@push('styles')
<style>
    .colony-hero-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #064e3b 100%);
    }
    .colony-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .colony-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.12), 0 4px 12px -2px rgba(15, 23, 42, 0.06);
    }
    .badge-blur {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-slate-50">
    <!-- Hero Banner -->
    <section class="colony-hero-gradient text-white py-12 lg:py-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>
        
        <div class="max-w-6xl mx-auto relative z-10 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 px-3.5 py-1 text-xs font-bold text-emerald-300 mb-4">
                <i class="fas fa-map-marked-alt text-[11px]"></i> Colony & Township Showcase
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white max-w-3xl mx-auto leading-tight">
                Find Your Ideal Plot, Villa or Flat in Gated Townships
            </h1>
            <p class="mt-3 text-sm sm:text-base text-slate-300 max-w-2xl mx-auto">
                Explore master layout maps (naksha), sample house tours, direct colonizer pricing, and available resale units.
            </p>

            <!-- Search & Filters -->
            <div class="mt-8 max-w-4xl mx-auto bg-white rounded-2xl p-2 sm:p-3 shadow-2xl border border-white/20 text-slate-900">
                <form method="GET" action="{{ route('colonies.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2 text-left">
                    <div class="sm:col-span-4 relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 pointer-events-none">
                            <i class="fas fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Colony name, road, builder..." class="w-full pl-9 pr-3 py-2.5 rounded-xl border-0 bg-slate-50 text-xs font-semibold focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="sm:col-span-3">
                        <select name="city" class="w-full py-2.5 px-3 rounded-xl border-0 bg-slate-50 text-xs font-semibold focus:ring-2 focus:ring-emerald-500">
                            <option value="">All Cities</option>
                            @foreach($availableCities as $cityName)
                                <option value="{{ $cityName }}" {{ request('city') == $cityName ? 'selected' : '' }}>{{ $cityName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <select name="project_type" class="w-full py-2.5 px-3 rounded-xl border-0 bg-slate-50 text-xs font-semibold focus:ring-2 focus:ring-emerald-500">
                            <option value="">All Project Types</option>
                            <option value="plotted_development" {{ request('project_type') == 'plotted_development' ? 'selected' : '' }}>Open Plots (Naksha)</option>
                            <option value="built_houses" {{ request('project_type') == 'built_houses' ? 'selected' : '' }}>Ready Houses & Villas</option>
                            <option value="multistorey_apartments" {{ request('project_type') == 'multistorey_apartments' ? 'selected' : '' }}>Multi-Storey Flats</option>
                            <option value="mixed_township" {{ request('project_type') == 'mixed_township' ? 'selected' : '' }}>Mixed Township</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full h-full min-h-[42px] rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-md">
                            <i class="fas fa-search text-[11px]"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Project Type Tabs -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-5 relative z-20">
        <div class="bg-white rounded-xl p-1.5 shadow-md border border-slate-200/80 flex items-center justify-start sm:justify-center gap-1.5 overflow-x-auto text-xs font-bold scrollbar-none">
            <a href="{{ route('colonies.index') }}" class="px-4 py-2 rounded-lg transition shrink-0 {{ !request()->filled('project_type') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                All Projects ({{ $colonies->total() }})
            </a>
            <a href="{{ route('colonies.index', ['project_type' => 'plotted_development'] + request()->except('project_type', 'page')) }}" class="px-4 py-2 rounded-lg transition shrink-0 {{ request('project_type') === 'plotted_development' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i class="fas fa-border-all text-[11px] mr-1 text-emerald-500"></i> Open Plots
            </a>
            <a href="{{ route('colonies.index', ['project_type' => 'built_houses'] + request()->except('project_type', 'page')) }}" class="px-4 py-2 rounded-lg transition shrink-0 {{ request('project_type') === 'built_houses' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i class="fas fa-home text-[11px] mr-1 text-indigo-500"></i> Ready Duplex / Villas
            </a>
            <a href="{{ route('colonies.index', ['project_type' => 'multistorey_apartments'] + request()->except('project_type', 'page')) }}" class="px-4 py-2 rounded-lg transition shrink-0 {{ request('project_type') === 'multistorey_apartments' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i class="fas fa-building text-[11px] mr-1 text-purple-500"></i> Multi-Storey Flats
            </a>
            <a href="{{ route('colonies.index', ['project_type' => 'mixed_township'] + request()->except('project_type', 'page')) }}" class="px-4 py-2 rounded-lg transition shrink-0 {{ request('project_type') === 'mixed_township' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i class="fas fa-city text-[11px] mr-1 text-amber-500"></i> Integrated Townships
            </a>
        </div>
    </div>

    <!-- Main Content Container -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Results Summary Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">
                    @if(request('city'))
                        Colonies & Townships in {{ request('city') }}
                    @else
                        Explore Colonies & Townships
                    @endif
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Showing {{ $colonies->firstItem() ?? 0 }} - {{ $colonies->lastItem() ?? 0 }} of {{ $colonies->total() }} verified residential projects</p>
            </div>

            <!-- Sort By -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-500">Sort:</span>
                <form method="GET" action="{{ route('colonies.index') }}" id="sortForm">
                    @foreach(request()->except('sort', 'page') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <select name="sort" onchange="document.getElementById('sortForm').submit()" class="h-9 rounded-xl border-slate-200 bg-white text-xs font-bold text-slate-700 py-1 pl-3 pr-8 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Launched</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Viewed</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        @if($colonies->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center my-8 shadow-sm">
                <div class="h-16 w-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fas fa-map-location-dot"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">No colonies match your search</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">
                    Try adjusting your filters or search keywords to find open colonies in your preferred city.
                </p>
                <div class="mt-5">
                    <a href="{{ route('colonies.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition">
                        <i class="fas fa-undo text-[10px]"></i> View All Colonies
                    </a>
                </div>
            </div>
        @else
            <!-- Colony Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($colonies as $c)
                    <article class="colony-card rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col h-full shadow-sm">
                        <!-- Top Cover Image -->
                        <div class="relative h-52 bg-slate-100 overflow-hidden">
                            <a href="{{ route('colonies.show', $c->slug) }}" class="block h-full w-full">
                                <img src="{{ $c->cover_image_url }}" alt="{{ $c->name }}" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105" loading="lazy">
                            </a>

                            <!-- Project Type Badge -->
                            <div class="absolute top-3 left-3 flex flex-col gap-1.5 items-start">
                                <span class="badge-blur px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider text-white shadow">
                                    {{ $c->type_label }}
                                </span>
                                @if($c->rera_approved)
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2 py-0.5 text-[9px] font-black uppercase text-white shadow">
                                        <i class="fas fa-shield-halved text-[8px]"></i> RERA Approved
                                    </span>
                                @endif
                            </div>

                            <!-- Master Naksha Indicator -->
                            @if($c->master_layout_image)
                                <div class="absolute bottom-3 left-3">
                                    <span class="badge-blur px-2 py-0.5 rounded-md text-[10px] font-bold text-amber-300 flex items-center gap-1">
                                        <i class="fas fa-map text-[9px]"></i> Master Naksha
                                    </span>
                                </div>
                            @endif

                            @if($c->is_featured)
                                <div class="absolute top-3 right-3">
                                    <span class="rounded-lg bg-amber-500 px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-white shadow flex items-center gap-1">
                                        <i class="fas fa-star text-[9px]"></i> VIP Spotlight
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Location & Builder -->
                                <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                    <span class="flex items-center gap-1 font-semibold text-rose-600 truncate">
                                        <i class="fas fa-location-dot text-[10px]"></i> {{ $c->city }}
                                        @if($c->landmark)
                                            <span class="text-slate-400 font-normal">({{ $c->landmark }})</span>
                                        @endif
                                    </span>
                                    @if($c->developer_name)
                                        <span class="text-slate-400 font-medium truncate max-w-[120px]">{{ $c->developer_name }}</span>
                                    @endif
                                </div>

                                <!-- Title -->
                                <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                    <a href="{{ route('colonies.show', $c->slug) }}" class="hover:text-emerald-700 transition">
                                        {{ $c->name }}
                                    </a>
                                </h3>

                                @if($c->tagline)
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1 font-medium">{{ $c->tagline }}</p>
                                @endif

                                <!-- Key Highlights & Sizing -->
                                <div class="grid grid-cols-2 gap-2 mt-4 py-2.5 border-y border-slate-100 text-xs">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Scale</span>
                                        <span class="font-extrabold text-slate-800">
                                            @if($c->total_plots)
                                                {{ $c->total_plots }} Plots
                                            @elseif($c->total_acres)
                                                {{ $c->total_acres }} Acres
                                            @else
                                                Gated Campus
                                            @endif
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Main Road</span>
                                        <span class="font-extrabold text-slate-800">
                                            {{ $c->road_width_ft ?? 40 }} Ft Wide Road
                                        </span>
                                    </div>
                                </div>

                                <!-- Configurations Preview -->
                                @if(is_array($c->unit_configurations) && count($c->unit_configurations) > 0)
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($c->unit_configurations, 0, 3) as $u)
                                            <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700">
                                                {{ $u['size'] ? $u['size'] . ' sqft' : ($u['dimension'] ?? $u['name']) }}
                                            </span>
                                        @endforeach
                                        @if(count($c->unit_configurations) > 3)
                                            <span class="inline-flex items-center rounded-md bg-slate-50 px-1.5 py-0.5 text-[10px] font-bold text-slate-400">
                                                +{{ count($c->unit_configurations) - 3 }} more
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Live Society Listings Count -->
                                @if($c->rooms_count > 0)
                                    <div class="mt-3 text-[11px] font-bold text-indigo-700 bg-indigo-50/70 rounded-lg px-2.5 py-1 flex items-center justify-between">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fas fa-door-open text-[10px]"></i> {{ $c->rooms_count }} Units Available
                                        </span>
                                        <span class="text-[10px] font-semibold text-indigo-500">Resale & Rent</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Price & CTAs -->
                            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-[10px] text-slate-400 font-semibold block">{{ $c->price_prefix ?: 'Price' }}</span>
                                    <div class="text-sm font-black text-slate-950">
                                        {{ $c->formatted_price_range }}
                                    </div>
                                </div>

                                <a href="{{ route('colonies.show', $c->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-extrabold text-white hover:bg-emerald-700 transition shadow-sm">
                                    <span>Explore</span>
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($colonies->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $colonies->links() }}
                </div>
            @endif
        @endif
    </main>
</div>
@endsection
