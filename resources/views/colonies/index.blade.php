@extends('layouts.public')

@section('title', (request('city') ? 'Gated Townships & Colonies in ' . request('city') : 'Colonies, Townships & Gated Societies') . ' | ' . \App\Models\Setting::get('website_name', config('app.name', 'Property Marketplace')))
@section('description', 'Explore RERA approved colonies, open residential plots with master layout maps (naksha), ready duplex villas, and premium gated townships.')

@push('styles')
<style>
    .colony-hero-bg {
        background: linear-gradient(135deg, #090d16 0%, #0f172a 60%, #064e3b 100%);
    }
    .township-card {
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.28s ease;
    }
    .township-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 22px 40px -10px rgba(15, 23, 42, 0.12), 0 0 0 1px rgba(16, 185, 129, 0.3);
    }
    .glass-pill {
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    .colony-tour-banner {
        background: linear-gradient(135deg, #090d16 0%, #0f172a 60%, #064e3b 100%) !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
        color: #ffffff !important;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-slate-50/70 pb-16">

    <!-- ===== REFINED MODERN HERO & SEARCH ===== -->
    <section class="colony-hero-bg text-white pt-8 pb-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden border-b border-emerald-900/40">
        <!-- Ambient background elements -->
        <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 bottom-0 w-80 h-80 rounded-full bg-blue-500/5 blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 opacity-[0.03] bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-4 font-semibold">
                <a href="{{ url('/') }}" class="hover:text-emerald-400 transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[8px] text-slate-500"></i>
                <span class="text-slate-300">Gated Townships & Colonies</span>
                @if(request('city'))
                    <i class="fas fa-chevron-right text-[8px] text-slate-500"></i>
                    <span class="text-emerald-400 font-bold">{{ request('city') }}</span>
                @endif
            </div>

            <!-- Title & Subtitle -->
            <div class="max-w-3xl mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-black uppercase tracking-wider mb-2.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Verified Gated Societies & Townships
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-white leading-tight">
                    Find Residential Plots, Villas & Townships 
                    @if(request('city'))
                        in <span class="text-emerald-400">{{ request('city') }}</span>
                    @endif
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-slate-300 font-medium leading-relaxed">
                    Explore RERA approved master layout maps (naksha), direct colonizer prices, 40-80 ft wide concrete roads, and campus amenities.
                </p>
            </div>

            <!-- Compact Integrated Search Bar -->
            <div class="w-full bg-white/95 backdrop-blur-md rounded-2xl p-2 sm:p-2.5 shadow-xl border border-white/20 text-slate-900">
                <form method="GET" action="{{ route('colonies.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-2 text-left">
                    <div class="md:col-span-2 lg:col-span-5 relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 pointer-events-none">
                            <i class="fas fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search township, builder, road..." 
                               class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-800 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                    </div>

                    <div class="lg:col-span-3">
                        <select name="city" class="w-full py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                            <option value="">All Cities</option>
                            @foreach($availableCities as $cityName)
                                <option value="{{ $cityName }}" {{ (request('city') == $cityName || (!request('city') && session('user_city') == $cityName)) ? 'selected' : '' }}>
                                    📍 {{ $cityName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <select name="project_type" class="w-full py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                            <option value="">All Types</option>
                            <option value="plotted_development" {{ request('project_type') == 'plotted_development' ? 'selected' : '' }}>Open Plots</option>
                            <option value="built_houses" {{ request('project_type') == 'built_houses' ? 'selected' : '' }}>Villas / Houses</option>
                            <option value="multistorey_apartments" {{ request('project_type') == 'multistorey_apartments' ? 'selected' : '' }}>Flats</option>
                            <option value="mixed_township" {{ request('project_type') == 'mixed_township' ? 'selected' : '' }}>Mixed Township</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 lg:col-span-2">
                        <button type="submit" class="w-full h-full min-h-[40px] rounded-xl bg-emerald-600 hover:bg-emerald-500 active:scale-95 text-white text-xs font-black transition-all flex items-center justify-center gap-1.5 shadow-md shadow-emerald-900/20">
                            <i class="fas fa-search text-[11px]"></i> Search
                        </button>
                    </div>
                </form>
            </div>

            <!-- Popular Locality Quick Chips -->
            @if(isset($popularLocalities) && count($popularLocalities) > 0)
                <div class="mt-3.5 flex items-center gap-2 overflow-x-auto hide-scrollbar text-xs">
                    <span class="text-slate-300 font-bold shrink-0 flex items-center gap-1 text-[11px]">
                        <i class="fas fa-fire text-amber-400"></i> Popular Localities:
                    </span>
                    @foreach($popularLocalities as $loc)
                        <a href="{{ route('colonies.index', ['search' => $loc] + request()->except(['search', 'page'])) }}" 
                           class="px-2.5 py-1 rounded-lg text-[11px] font-bold shrink-0 transition-all {{ request('search') === $loc ? 'bg-emerald-500 text-slate-950 font-black shadow-xs' : 'bg-white/10 hover:bg-white/20 text-slate-200 border border-white/10' }}">
                            {{ $loc }}
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Marketplace Key Assurances Strip -->
            <div class="mt-6 pt-5 border-t border-white/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 text-xs shrink-0">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-white text-[11px]">100% RERA & T&CP</div>
                        <div class="text-[10px] text-slate-400">Govt. Approved Plots</div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-400 text-xs shrink-0">
                        <i class="fas fa-map"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-white text-[11px]">Sanctioned Naksha</div>
                        <div class="text-[10px] text-slate-400">Official Master Layouts</div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-amber-500/20 border border-amber-400/30 flex items-center justify-center text-amber-400 text-xs shrink-0">
                        <i class="fas fa-handshake-simple"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-white text-[11px]">Direct Colonizer Rate</div>
                        <div class="text-[10px] text-slate-400">Zero Buyer Brokerage</div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-500/20 border border-rose-400/30 flex items-center justify-center text-rose-400 text-xs shrink-0">
                        <i class="fas fa-building-columns"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-white text-[11px]">Bank Pre-Approved</div>
                        <div class="text-[10px] text-slate-400">SBI, HDFC up to 80%</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PROJECT TYPE CHIPS & REFINED FILTERS ===== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
        <div class="flex flex-col gap-3 pb-2 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar">
                <a href="{{ route('colonies.index', request()->except(['project_type', 'page'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all shrink-0 {{ !request()->filled('project_type') ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 shadow-2xs' }}">
                    All Projects ({{ $colonies->total() }})
                </a>
                <a href="{{ route('colonies.index', ['project_type' => 'plotted_development'] + request()->except(['project_type', 'page'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all shrink-0 flex items-center gap-1.5 {{ request('project_type') === 'plotted_development' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 shadow-2xs' }}">
                    <i class="fas fa-border-all text-[11px] text-emerald-500"></i>
                    <span>Open Plots (Naksha)</span>
                </a>
                <a href="{{ route('colonies.index', ['project_type' => 'built_houses'] + request()->except(['project_type', 'page'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all shrink-0 flex items-center gap-1.5 {{ request('project_type') === 'built_houses' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 shadow-2xs' }}">
                    <i class="fas fa-house-chimney text-[11px] text-indigo-500"></i>
                    <span>Ready Duplex & Villas</span>
                </a>
                <a href="{{ route('colonies.index', ['project_type' => 'multistorey_apartments'] + request()->except(['project_type', 'page'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all shrink-0 flex items-center gap-1.5 {{ request('project_type') === 'multistorey_apartments' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 shadow-2xs' }}">
                    <i class="fas fa-building text-[11px] text-purple-500"></i>
                    <span>Multi-Storey Flats</span>
                </a>
                <a href="{{ route('colonies.index', ['project_type' => 'mixed_township'] + request()->except(['project_type', 'page'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all shrink-0 flex items-center gap-1.5 {{ request('project_type') === 'mixed_township' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 shadow-2xs' }}">
                    <i class="fas fa-city text-[11px] text-amber-500"></i>
                    <span>Integrated Townships</span>
                </a>
            </div>

            <!-- Right: Budget Filter & Sort Selector -->
            <div class="flex w-full items-center gap-2.5 sm:w-auto lg:ml-auto">
                <!-- Budget Filter Dropdown -->
                <div class="flex min-w-0 flex-1 items-center gap-1.5 sm:flex-none">
                    <span class="text-xs font-bold text-slate-500 hidden sm:inline">Budget:</span>
                    <form method="GET" action="{{ route('colonies.index') }}" id="budgetForm" class="m-0">
                        @foreach(request()->except(['min_price', 'max_price', 'page']) as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select onchange="applyBudgetFilter(this.value)" 
                                class="w-full max-w-full py-1.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 focus:border-emerald-500 outline-none shadow-2xs cursor-pointer sm:w-auto">
                            <option value="">All Budgets</option>
                            <option value="0-4000000" {{ (request('max_price') == '4000000' && !request('min_price')) ? 'selected' : '' }}>Under ₹40 Lakh</option>
                            <option value="4000000-8000000" {{ (request('min_price') == '4000000' && request('max_price') == '8000000') ? 'selected' : '' }}>₹40 L - ₹80 Lakh</option>
                            <option value="8000000-15000000" {{ (request('min_price') == '8000000' && request('max_price') == '15000000') ? 'selected' : '' }}>₹80 L - ₹1.5 Cr</option>
                            <option value="15000000-max" {{ (request('min_price') == '15000000' && !request('max_price')) ? 'selected' : '' }}>₹1.5 Cr & Above</option>
                        </select>
                        <input type="hidden" name="min_price" id="colonyMinPrice" value="{{ request('min_price') }}">
                        <input type="hidden" name="max_price" id="colonyMaxPrice" value="{{ request('max_price') }}">
                    </form>
                </div>

                <!-- Sort By Selector -->
                <div class="flex min-w-0 flex-1 items-center gap-1.5 sm:flex-none">
                    <span class="text-xs font-bold text-slate-500 hidden sm:inline">Sort:</span>
                    <form method="GET" action="{{ route('colonies.index') }}" id="sortForm" class="m-0">
                        @foreach(request()->except(['sort', 'page']) as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="sort" onchange="document.getElementById('sortForm').submit()" 
                                class="w-full max-w-full py-1.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 focus:border-emerald-500 outline-none shadow-2xs cursor-pointer sm:w-auto">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Launched</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MAIN CONTENT CONTAINER ===== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <!-- Results Summary Bar -->
        <div class="flex flex-col gap-2 mb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                    Residential Projects
                    @if(request('city'))
                        in <span class="text-emerald-600">{{ request('city') }}</span>
                    @endif
                </h2>
                <p class="text-xs text-slate-600 font-semibold">
                    Showing {{ $colonies->total() }} verified residential societies & colonizer projects
                </p>
            </div>

            @if(request()->hasAny(['search', 'city', 'project_type', 'sort']))
                <a href="{{ route('colonies.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                    <i class="fas fa-rotate-left text-[10px]"></i> Reset Filters
                </a>
            @endif
        </div>

        @if($colonies->isEmpty())
            <!-- Empty state fallback -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 lg:p-12 text-center my-8 shadow-xs max-w-xl mx-auto">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fas fa-map-location-dot"></i>
                </div>
                <h3 class="text-lg font-black text-slate-900">No Townships Found</h3>
                <p class="text-xs text-slate-600 max-w-md mx-auto mt-1 font-medium">
                    No colonies match your current search criteria. Try modifying your filters or view all verified societies.
                </p>
                <div class="mt-5">
                    <a href="{{ route('colonies.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-black hover:bg-emerald-600 transition-all shadow-md">
                        <i class="fas fa-rotate-left text-[10px]"></i> View All Townships
                    </a>
                </div>
            </div>
        @else
            <!-- ===== EXPANSIVE LUXURY TOWNSHIP CARDS GRID (2-Col Desktop Layout) ===== -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($colonies as $c)
                    <article class="township-card bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col group">
                        
                        <!-- Top Image Banner Area (16:9 Aspect Ratio) -->
                        <div class="relative aspect-[16/9] w-full bg-slate-900 overflow-hidden">
                            <a href="{{ route('colonies.show', $c->slug) }}" class="block h-full w-full">
                                <img src="{{ $c->cover_image_url }}" alt="{{ $c->name }}" 
                                     class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" 
                                     loading="lazy">
                            </a>

                            <!-- Subtle Bottom Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/30 to-transparent pointer-events-none"></div>

                            <!-- Top Unified Badges Bar: Responsive & Non-Overlapping -->
                            <div class="absolute top-3 inset-x-3 flex items-start justify-between gap-2 z-10 pointer-events-none">
                                <!-- Left: Project Type & Legal Approvals -->
                                <div class="flex items-center gap-1.5 flex-wrap pointer-events-auto min-w-0">
                                    <span class="glass-pill text-white text-[10px] sm:text-[11px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full shadow-md border border-white/20 flex items-center gap-1.5 shrink-0">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                                        <span class="truncate">{{ $c->type_short_label ?? $c->type_label }}</span>
                                    </span>

                                    @if($c->rera_approved)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-600/95 backdrop-blur-md px-2 py-0.5 text-[9px] sm:text-[10px] font-black uppercase text-white shadow-md border border-emerald-400/30 shrink-0" title="RERA ID: {{ $c->rera_number }}">
                                            <i class="fas fa-shield-halved text-[8px]"></i> RERA
                                        </span>
                                    @endif

                                    @if($c->tncp_approved)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-600/95 backdrop-blur-md px-2 py-0.5 text-[9px] sm:text-[10px] font-black uppercase text-white shadow-md border border-blue-400/30 shrink-0">
                                            <i class="fas fa-stamp text-[8px]"></i> T&CP
                                        </span>
                                    @endif
                                </div>

                                <!-- Right: Featured Spotlight & Possession Status -->
                                <div class="flex items-center gap-1.5 flex-wrap justify-end pointer-events-auto shrink-0">
                                    @if($c->is_featured)
                                        <span class="rounded-full bg-gradient-to-r from-amber-500 to-orange-500 px-2.5 py-0.5 text-[10px] font-black uppercase text-white shadow-md flex items-center gap-1 shrink-0">
                                            <i class="fas fa-star text-[8px]"></i> Featured
                                        </span>
                                    @endif

                                    @if($c->possession_label)
                                        <span class="rounded-full bg-slate-900/80 backdrop-blur-md px-2.5 py-0.5 text-[10px] font-black uppercase text-emerald-300 shadow-md flex items-center gap-1 border border-emerald-400/30 shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                            <span>{{ $c->possession_label }}</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Bottom Overlay on Image: Key Scale Stats & Per Sqft Rate -->
                            <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white text-xs z-10 pointer-events-none">
                                <div class="flex items-center gap-2 font-bold text-[11px] drop-shadow-md flex-wrap">
                                    @if($c->total_area)
                                        <span class="flex items-center gap-1 bg-black/50 backdrop-blur-xs px-2 py-0.5 rounded-md">
                                             <i class="fas fa-vector-square text-emerald-400 text-[10px]"></i> {{ $c->total_area }} Acres
                                        </span>
                                    @endif
                                    @if($c->road_width_ft)
                                        <span class="flex items-center gap-1 bg-black/50 backdrop-blur-xs px-2 py-0.5 rounded-md">
                                            <i class="fas fa-road text-amber-400 text-[10px]"></i> {{ $c->road_width_ft }} Ft Road
                                        </span>
                                    @endif
                                    @if($c->rate_per_sqft)
                                        <span class="flex items-center gap-1 bg-black/60 backdrop-blur-xs px-2 py-0.5 rounded-md text-emerald-300 font-extrabold">
                                            <i class="fas fa-tag text-[9px]"></i> ₹{{ number_format($c->rate_per_sqft) }}/sqft
                                        </span>
                                    @endif
                                </div>

                                @if($c->master_layout_image)
                                    <a href="{{ route('colonies.show', $c->slug) }}#naksha" class="pointer-events-auto bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-[10px] px-2.5 py-1 rounded-md uppercase tracking-wider flex items-center gap-1 shadow-sm transition">
                                        <i class="fas fa-map text-[9px]"></i> Naksha
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body Content -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Location & Developer Info -->
                                <div class="flex items-center justify-between text-xs text-slate-600 mb-2">
                                    <div class="flex items-center gap-1.5 font-bold text-rose-600 min-w-0">
                                        <i class="fas fa-location-dot text-[11px] shrink-0"></i>
                                        <span class="truncate">{{ $c->landmark ?? ($c->address ?? $c->city) }}, {{ $c->city }}</span>
                                    </div>
                                    @if($c->developer_name)
                                        <span class="text-[11px] font-extrabold text-slate-800 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-md truncate max-w-[170px] shrink-0 flex items-center gap-1">
                                            <i class="fas fa-building text-[10px] text-indigo-500"></i> {{ $c->developer_name }}
                                            <i class="fas fa-circle-check text-emerald-600 text-[10px]" title="Verified Colonizer"></i>
                                        </span>
                                    @endif
                                </div>

                                <!-- Title & Tagline -->
                                <h3 class="text-xl font-black text-slate-900 group-hover:text-emerald-600 transition-colors leading-snug">
                                    <a href="{{ route('colonies.show', $c->slug) }}">{{ $c->name }}</a>
                                </h3>
                                @if($c->tagline)
                                    <p class="text-xs text-slate-600 mt-1 line-clamp-1 font-medium">{{ $c->tagline }}</p>
                                @endif

                                <!-- Real-Estate Buyer Trust Strip (Fully Dynamic from DB) -->
                                <div class="mt-3 flex items-center gap-2.5 text-[11px] text-slate-700 font-bold bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-2 flex-wrap">
                                    @if($c->possession_label)
                                        <span class="flex items-center gap-1 text-emerald-700 font-extrabold">
                                            <i class="fas fa-file-circle-check text-xs"></i> {{ $c->possession_label }}
                                        </span>
                                    @endif
                                    @if($c->road_width_ft)
                                        <span class="text-slate-300">•</span>
                                        <span class="flex items-center gap-1 text-slate-800">
                                            <i class="fas fa-road text-amber-600 text-xs"></i> {{ $c->road_width_ft }} Ft RCC Road
                                        </span>
                                    @endif
                                    @if($c->bank_approved || !empty($c->approved_banks))
                                        <span class="text-slate-300">•</span>
                                        <span class="flex items-center gap-1 text-indigo-700" title="{{ $c->approved_banks ?? 'Bank Approved' }}">
                                            <i class="fas fa-building-columns text-xs"></i> {{ $c->approved_banks ? 'Bank Approved' : 'Loan Tie-ups' }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Plot & Configuration Specs Chips -->
                                @if(is_array($c->unit_configurations) && count($c->unit_configurations) > 0)
                                    <div class="mt-3.5 pt-3 border-t border-slate-100">
                                        <span class="text-[11px] font-extrabold text-slate-600 uppercase tracking-wider block mb-1.5">Available Plot Cuttings & Sizes:</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($c->unit_configurations as $u)
                                                <div class="inline-flex items-center gap-1.5 bg-slate-100/80 hover:bg-emerald-50 border border-slate-200/90 px-2.5 py-1 rounded-xl text-xs transition-colors">
                                                    <span class="font-extrabold text-slate-900">{{ $u['name'] ?? ($u['size'] . ' sqft') }}</span>
                                                    @if(!empty($u['price']))
                                                        <span class="font-extrabold text-emerald-800 bg-emerald-100/90 px-1.5 py-0.5 rounded text-[11px]">{{ $u['price'] }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Key Amenities Tags Strip -->
                                @if(!empty($c->amenities) && is_array($c->amenities))
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($c->amenities, 0, 4) as $amenity)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-700 bg-slate-100/90 border border-slate-200/60 px-2 py-0.5 rounded-lg">
                                                <i class="fas fa-check text-emerald-500 text-[9px]"></i> {{ $amenity }}
                                            </span>
                                        @endforeach
                                        @if(count($c->amenities) > 4)
                                            <span class="text-[11px] font-bold text-slate-500 self-center">
                                                +{{ count($c->amenities) - 4 }} more amenities
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Bank Loan Approvals -->
                                @if($c->approved_banks)
                                    <div class="mt-3 text-xs text-slate-600 flex items-center gap-1.5 font-medium">
                                        <i class="fas fa-building-columns text-emerald-600 text-xs"></i>
                                        <span>Loan Approved: <strong class="text-slate-800 font-bold">{{ $c->approved_banks }}</strong></span>
                                    </div>
                                @endif
                            </div>

                            <!-- Card Footer: Price & Direct WhatsApp / Details CTAs -->
                            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between lg:flex-col xl:flex-row xl:items-center xl:justify-between">
                                <div class="min-w-0">
                                    <span class="text-[11px] text-slate-500 font-extrabold uppercase tracking-wider block leading-none mb-1">
                                        {{ $c->price_prefix ?: 'Starting Plot Price' }}
                                    </span>
                                    <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-none">
                                        {{ $c->formatted_price_range }}
                                    </div>
                                    <span class="text-[10px] text-emerald-700 font-extrabold flex items-center gap-1 mt-1">
                                        <i class="fas fa-shield-halved text-[9px]"></i> Direct Colonizer Rate • 0% Brokerage
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    @php
                                        $colonizerPhone = $c->developer_whatsapp ?: ($c->developer_phone ?: '');
                                        $cleanPhone = preg_replace('/\D+/', '', $colonizerPhone);
                                        if (strlen($cleanPhone) === 10) { $cleanPhone = '91' . $cleanPhone; }
                                        $waSiteName = \App\Models\Setting::get('website_name', config('app.name', 'Property Marketplace'));
                                        $waMsg = "Hello, I saw your township '{$c->name}' on {$waSiteName}. Please share the master layout (naksha), available plot sizes and price list. " . route('colonies.show', $c->slug);
                                        $waUrl = $cleanPhone ? "https://wa.me/{$cleanPhone}?text=" . rawurlencode($waMsg) : route('colonies.show', $c->slug);
                                    @endphp
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                       title="Chat with Colonizer / Builder"
                                       class="w-10 h-10 rounded-xl bg-emerald-500 hover:bg-emerald-600 active:scale-95 text-white flex items-center justify-center text-lg shadow-sm transition-all">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>

                                    <a href="{{ route('colonies.show', $c->slug) }}" 
                                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-emerald-600 active:scale-95 text-xs font-black text-white transition-all shadow-md group/btn">
                                        <span>View Naksha & Details</span>
                                        <i class="fas fa-arrow-right text-[10px] transition-transform group-hover/btn:translate-x-1"></i>
                                    </a>
                                </div>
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

        <!-- ===== VALUE PROPOSITION: WHY BUY IN GATED TOWNSHIPS? ===== -->
        <section class="mt-16 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-black uppercase tracking-wider border border-emerald-200 mb-2">
                    <i class="fas fa-shield-check text-xs text-emerald-600"></i> 100% Peace of Mind
                </span>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Why Choose a Gated Township or Colony?</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 font-medium">Investing in planned gated townships offers superior security, higher appreciation and clear legal titles.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/90 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg mb-3">
                            <i class="fas fa-file-shield"></i>
                        </div>
                        <h4 class="font-black text-sm text-slate-900 mb-1.5">RERA & T&CP Approved</h4>
                        <p class="text-xs text-slate-600 font-medium leading-relaxed">Every township listed has government town planning approval, registry permissions and bank loan tie-ups.</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/90 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg mb-3">
                            <i class="fas fa-map-location-dot"></i>
                        </div>
                        <h4 class="font-black text-sm text-slate-900 mb-1.5">Master Layout Naksha</h4>
                        <p class="text-xs text-slate-600 font-medium leading-relaxed">Check official sanctioned plot cutting, corner units, park-facing locations, and road dimensions before visiting.</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/90 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg mb-3">
                            <i class="fas fa-road"></i>
                        </div>
                        <h4 class="font-black text-sm text-slate-900 mb-1.5">40 to 80 Ft Wide Roads</h4>
                        <p class="text-xs text-slate-600 font-medium leading-relaxed">Spacious concrete road networks, underground drainage, Narmada water lines, and underground electricity.</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/90 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg mb-3">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="font-black text-sm text-slate-900 mb-1.5">High Appreciation ROI</h4>
                        <p class="text-xs text-slate-600 font-medium leading-relaxed">Integrated townships with clubhouse & security historically appreciate 25-40% faster than standalone plots.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== FREE SITE VISIT BOOKING BANNER ===== -->
        <section class="mt-8 rounded-3xl colony-tour-banner p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-emerald-500/15 blur-3xl pointer-events-none"></div>

            @php
                $siteVisitCity = request('city') ?: (session('user_city') ?: ($availableCities->first() ?? 'Your City'));
                $siteBrandName = \App\Models\Setting::get('website_name', config('app.name', 'Property Marketplace'));
                $sysPhone = $supportPhone ?? \App\Models\Setting::get('contact_phone', '9826011223');
                $sysWa = $supportWhatsapp ?? \App\Models\Setting::get('whatsapp_number', $sysPhone);
                $cleanSysWa = preg_replace('/\D+/', '', $sysWa);
                if (strlen($cleanSysWa) === 10) { $cleanSysWa = '91' . $cleanSysWa; }
                $siteVisitWaMsg = "Hello {$siteBrandName}, I would like to schedule a free doorstep cab site visit for townships in {$siteVisitCity}";
            @endphp

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-black uppercase tracking-wider mb-2.5 border border-emerald-400/40">
                        <i class="fas fa-car-side text-xs"></i> Free Doorstep Site Visit
                    </span>
                    <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight">
                        Want a Guided Site Tour of Townships in {{ $siteVisitCity }}?
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-200 mt-2 font-medium leading-relaxed">
                        Book a free cab pickup or schedule an on-site consultation with our township advisor to inspect layout maps and corner plots.
                    </p>
                </div>

                <div class="flex items-center gap-3 flex-wrap shrink-0">
                    <a href="https://wa.me/{{ $cleanSysWa }}?text={{ rawurlencode($siteVisitWaMsg) }}" 
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-400 active:scale-95 text-slate-900 font-black text-xs transition-all shadow-md">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Book Site Visit on WhatsApp</span>
                    </a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $sysPhone) }}" 
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/30 active:scale-95 text-white font-extrabold text-xs transition-all shadow-sm backdrop-blur-sm">
                        <i class="fas fa-phone text-xs text-emerald-400"></i>
                        <span>Call Advisor</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ===== FREQUENTLY ASKED QUESTIONS ===== -->
        <section class="mt-8 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight mb-4 flex items-center gap-2">
                <i class="fas fa-circle-question text-emerald-600 text-base"></i>
                Township & Plot Buying FAQs
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90">
                    <h4 class="font-black text-slate-900 text-sm mb-1.5">What is the difference between RERA and T&CP?</h4>
                    <p class="text-slate-600 font-medium leading-relaxed">T&CP (Town and Country Planning) approves the layout cutting and road planning. RERA provides legal protection guaranteeing possession timeline, escrow funds safety, and developer accountability.</p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90">
                    <h4 class="font-black text-slate-900 text-sm mb-1.5">Can I get a bank loan for purchasing an open plot?</h4>
                    <p class="text-slate-600 font-medium leading-relaxed">Yes! All RERA approved townships listed on {{ $siteBrandName }} are pre-approved by leading nationalized and private banks with plot loans up to 75-80%.</p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90">
                    <h4 class="font-black text-slate-900 text-sm mb-1.5">Are there any hidden brokerage charges on colonies?</h4>
                    <p class="text-slate-600 font-medium leading-relaxed">No. We connect you directly with colonizers, developer sales teams, and verified channel partners with zero buyer brokerage on direct project bookings.</p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90">
                    <h4 class="font-black text-slate-900 text-sm mb-1.5">What does immediate registry & possession mean?</h4>
                    <p class="text-slate-600 font-medium leading-relaxed">It means the development work (roads, drainage, electrification) is already completed, allowing you to complete registry at the sub-registrar office immediately and begin villa construction.</p>
                </div>
            </div>
        </section>

    </main>

    <!-- Floating Free Site Visit Cab Quick Pill -->
    <aside aria-label="Quick Site Visit Assistance" class="fixed bottom-6 right-6 z-40 hidden sm:flex items-center gap-3 bg-slate-900 text-white pl-4 pr-2 py-2 rounded-full shadow-2xl border border-emerald-500/40 hover:border-emerald-400 transition-all hover:scale-105 group">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-black">Free Site Visit Cab</span>
            <span class="text-[10px] text-slate-400">in {{ $siteVisitCity }}</span>
        </div>
        <a href="https://wa.me/{{ $cleanSysWa }}?text={{ rawurlencode($siteVisitWaMsg) }}" 
           target="_blank" rel="noopener"
           class="h-8 px-3.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs flex items-center gap-1.5 shadow-md transition">
            <i class="fa-brands fa-whatsapp text-sm"></i>
            <span>Book Cab</span>
        </a>
    </aside>

</div>
@endsection

@push('scripts')
<script>
function applyBudgetFilter(val) {
    const form = document.getElementById('budgetForm');
    const minInput = document.getElementById('colonyMinPrice');
    const maxInput = document.getElementById('colonyMaxPrice');
    if (!val) {
        minInput.value = '';
        maxInput.value = '';
    } else {
        const parts = val.split('-');
        minInput.value = parts[0] === '0' ? '' : parts[0];
        maxInput.value = parts[1] === 'max' ? '' : parts[1];
    }
    form.submit();
}
</script>
@endpush
