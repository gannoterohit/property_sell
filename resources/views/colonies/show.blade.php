@extends('layouts.public')

@section('title', $colony->meta_title ?: ($colony->name . ', ' . $colony->city . ' - Plots, Houses & Master Layout | ' . \App\Models\Setting::get('website_name', 'ApnaNest')))
@section('description', $colony->meta_description ?: ($colony->name . ' in ' . $colony->city . '. ' . ($colony->tagline ?: 'Explore plots, sample houses, master layout naksha, pricing, and amenities.')))

@push('styles')
<style>
    .colony-hero-bg {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.75) 0%, rgba(15, 23, 42, 0.95) 100%), url('{{ $colony->cover_image_url }}') center/cover no-repeat;
    }
    .naksha-container {
        position: relative;
        cursor: zoom-in;
        transition: transform 0.3s ease;
    }
    .naksha-container:hover img {
        filter: brightness(1.05);
    }
    .spec-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1rem;
    }
    .glass-pill {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.25);
    }
    .sticky-bottom-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 999;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-top: 1px solid #e2e8f0;
        box-shadow: 0 -8px 24px rgba(15, 23, 42, 0.08);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-slate-50 pb-24 lg:pb-16">
    <!-- Breadcrumb -->
    <nav class="bg-slate-900 text-slate-400 text-xs py-3 px-4 sm:px-6 lg:px-8 border-b border-slate-800">
        <div class="max-w-6xl mx-auto flex items-center gap-2 overflow-x-auto whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span>/</span>
            <a href="{{ route('colonies.index') }}" class="hover:text-white transition">Colonies</a>
            <span>/</span>
            <a href="{{ route('colonies.index', ['city' => $colony->city]) }}" class="hover:text-white transition">{{ $colony->city }}</a>
            <span>/</span>
            <span class="text-emerald-400 font-bold truncate">{{ $colony->name }}</span>
        </div>
    </nav>

    <!-- Grand Showcase Hero Section -->
    <header class="colony-hero-bg text-white py-12 lg:py-16 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <!-- Left Details -->
                <div class="max-w-3xl">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/30 border border-emerald-400/40 px-3 py-1 text-xs font-bold text-emerald-300">
                            <i class="fas fa-map-marked-alt text-[11px]"></i> {{ $colony->type_label }}
                        </span>

                        @if($colony->rera_approved)
                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-500/30 border border-blue-400/40 px-3 py-1 text-xs font-bold text-blue-200">
                                <i class="fas fa-shield-halved text-[10px]"></i> RERA Approved
                                @if($colony->rera_number)
                                    <span class="text-[10px] text-blue-300">({{ $colony->rera_number }})</span>
                                @endif
                            </span>
                        @endif

                        @if($colony->is_featured)
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/30 border border-amber-400/40 px-3 py-1 text-xs font-bold text-amber-300">
                                <i class="fas fa-star text-[10px]"></i> VIP Spotlight
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">
                        {{ $colony->name }}
                    </h1>

                    @if($colony->tagline)
                        <p class="text-base sm:text-lg text-slate-200 mt-2 font-medium">
                            {{ $colony->tagline }}
                        </p>
                    @endif

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm text-slate-300 mt-3 font-semibold">
                        <span class="flex items-center gap-1.5">
                            <i class="fas fa-location-dot text-rose-400"></i> {{ $colony->address }}, {{ $colony->city }}
                        </span>
                        @if($colony->landmark)
                            <span class="text-slate-400">
                                <i class="fas fa-compass text-amber-400 mr-1"></i>Near {{ $colony->landmark }}
                            </span>
                        @endif
                        @if($colony->user && $colony->user->isBroker())
                            <span class="text-slate-300 inline-flex items-center gap-1.5">
                                <i class="fas fa-user-tie text-emerald-400"></i> Marketed by <strong class="text-white">{{ $colony->user->agency_name ?: $colony->user->name }}</strong>
                                <span class="bg-emerald-500/30 text-emerald-300 text-[10px] px-2 py-0.5 rounded-full font-extrabold border border-emerald-400/40 ml-1 inline-flex items-center gap-1">
                                    <i class="fas fa-circle-check text-[9px]"></i> Verified Partner
                                </span>
                            </span>
                        @elseif($colony->developer_name)
                            <span class="text-slate-300">
                                <i class="fas fa-building text-indigo-400 mr-1"></i>By <strong class="text-white">{{ $colony->developer_name }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Right Price & Quick Actions -->
                <div class="lg:text-right shrink-0 bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-white/20">
                    <span class="text-xs text-slate-300 uppercase tracking-wider font-bold block">{{ $colony->price_prefix ?: 'Starting from' }}</span>
                    <div class="text-3xl sm:text-4xl font-black text-white mt-0.5">
                        {{ $colony->formatted_price_range }}
                    </div>
                    @if($colony->price_per_sqft_min)
                        <div class="text-xs font-bold text-emerald-300 mt-1">
                            ₹{{ number_format($colony->price_per_sqft_min) }}/sq.ft
                            @if($colony->price_per_sqft_max)
                                - ₹{{ number_format($colony->price_per_sqft_max) }}/sq.ft
                            @endif
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap lg:justify-end gap-2">
                        <button type="button" onclick="openBrochureModal('brochure')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 px-4 py-2.5 text-xs font-extrabold text-white transition shadow-lg">
                            <i class="fas fa-file-pdf"></i> Download Brochure
                        </button>
                        @php
                            $waLink = $colony->whatsapp_link;
                        @endphp
                        <a href="{{ $waLink }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2.5 text-xs font-extrabold text-white transition shadow-lg">
                            <i class="fab fa-whatsapp text-sm"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Key Metrics Strip -->
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-3 mt-8 pt-6 border-t border-white/15">
                <div class="glass-pill rounded-xl p-3 text-center">
                    <span class="text-[10px] uppercase font-bold text-slate-300 block">Total Campus</span>
                    <strong class="text-sm sm:text-base font-black text-white mt-0.5 block">
                        {{ $colony->total_acres ? $colony->total_acres . ' Acres' : 'Gated Society' }}
                    </strong>
                </div>

                <div class="glass-pill rounded-xl p-3 text-center">
                    <span class="text-[10px] uppercase font-bold text-slate-300 block">Total Units/Plots</span>
                    <strong class="text-sm sm:text-base font-black text-white mt-0.5 block">
                        {{ $colony->total_plots ? $colony->total_plots . ' Units' : 'Available' }}
                    </strong>
                </div>

                <div class="glass-pill rounded-xl p-3 text-center">
                    <span class="text-[10px] uppercase font-bold text-slate-300 block">Main Road Width</span>
                    <strong class="text-sm sm:text-base font-black text-white mt-0.5 block">
                        {{ $colony->road_width_ft ?? 40 }} Feet Road
                    </strong>
                </div>

                <div class="glass-pill rounded-xl p-3 text-center">
                    <span class="text-[10px] uppercase font-bold text-slate-300 block">Plot / House Sizes</span>
                    <strong class="text-sm sm:text-base font-black text-white mt-0.5 block">
                        @if($colony->plot_min_size)
                            {{ (int)$colony->plot_min_size }} - {{ (int)$colony->plot_max_size }} Sq.ft
                        @else
                            Multiple Sizes
                        @endif
                    </strong>
                </div>

                <div class="glass-pill rounded-xl p-3 text-center col-span-2 sm:col-span-4 lg:col-span-1">
                    <span class="text-[10px] uppercase font-bold text-slate-300 block">Possession</span>
                    <strong class="text-sm sm:text-base font-black text-emerald-300 mt-0.5 block">
                        {{ $colony->possession_date ?: 'Immediate Possession' }}
                    </strong>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

        <!-- 1. Master Layout (Naksha / Blueprint) -->
        @if($colony->master_layout_image)
            <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 text-xs">
                                <i class="fas fa-map"></i>
                            </span>
                            <h2 class="text-xl font-extrabold text-slate-900">Colony Master Layout (Naksha)</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Official approved layout map showing plot allocations, road networks, parks, and club house.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="openMasterLayoutModal()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 transition">
                            <i class="fas fa-magnifying-glass-plus text-emerald-600"></i> Fullscreen Zoom
                        </button>
                        <button type="button" onclick="openBrochureModal('layout_download')" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-xs font-bold text-white transition shadow-sm">
                            <i class="fas fa-download"></i> Download HD Naksha
                        </button>
                    </div>
                </div>

                <!-- Interactive Naksha Viewer Box -->
                <div class="naksha-container rounded-2xl overflow-hidden border border-slate-200 bg-slate-900/5 relative group" onclick="openMasterLayoutModal()">
                    <img src="{{ $colony->master_layout_url }}" alt="{{ $colony->name }} Master Layout Naksha" class="w-full h-auto max-h-[550px] object-contain mx-auto transition-transform duration-300 group-hover:scale-[1.01]">
                    
                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                        <span class="rounded-xl bg-white/90 backdrop-blur-md px-5 py-2.5 text-xs font-extrabold text-slate-900 shadow-xl flex items-center gap-2">
                            <i class="fas fa-search-plus text-emerald-600 text-sm"></i> Click to Zoom Fullscreen
                        </span>
                    </div>

                    <div class="absolute bottom-3 right-3 bg-black/60 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-lg pointer-events-none">
                        <i class="fas fa-expand mr-1"></i> Tap to Enlarge
                    </div>
                </div>
            </section>
        @endif

        <!-- 2. Available Unit Configurations (Plots, Duplex, Villas) -->
        @if(is_array($colony->unit_configurations) && count($colony->unit_configurations) > 0)
            <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-700 text-xs">
                                <i class="fas fa-cubes"></i>
                            </span>
                            <h2 class="text-xl font-extrabold text-slate-900">Unit Configurations & Sizes</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Available plot dimensions, duplex house options, and starting rates.</p>
                    </div>
                </div>

                <!-- Desktop Table -->
                <div class="hidden sm:block overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase text-[11px]">
                                <th class="px-5 py-3.5">Category</th>
                                <th class="px-5 py-3.5">Configuration</th>
                                <th class="px-4 py-3.5">Dimension</th>
                                <th class="px-4 py-3.5">Area (Sq.ft)</th>
                                <th class="px-4 py-3.5">Facing</th>
                                <th class="px-5 py-3.5">Price</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Inquire</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($colony->unit_configurations as $unit)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-4 font-bold text-slate-800">
                                        <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                            {{ $unit['type'] ?? 'Plot' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 font-extrabold text-slate-900">
                                        {{ $unit['name'] }}
                                    </td>
                                    <td class="px-4 py-4 text-slate-600 font-medium">
                                        {{ $unit['dimension'] ?: '-' }}
                                    </td>
                                    <td class="px-4 py-4 font-bold text-slate-800">
                                        {{ $unit['size'] ? $unit['size'] . ' sq.ft' : '-' }}
                                    </td>
                                    <td class="px-4 py-4 text-slate-500">
                                        {{ $unit['facing'] ?: 'Open' }}
                                    </td>
                                    <td class="px-5 py-4 font-black text-slate-900 text-sm">
                                        {{ $unit['price'] ?: 'On Request' }}
                                    </td>
                                    <td class="px-4 py-4">
                                        @if(($unit['status'] ?? 'Available') === 'Available')
                                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-extrabold text-emerald-800">Available</span>
                                        @elseif(($unit['status'] ?? '') === 'Sold Out')
                                            <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[10px] font-extrabold text-rose-800">Sold Out</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-extrabold text-amber-800">{{ $unit['status'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" onclick="openBrochureModal('price_quote', '{{ $unit['name'] }}')" class="inline-flex items-center gap-1 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 px-3 py-1.5 font-extrabold text-xs transition">
                                            <i class="fab fa-whatsapp text-emerald-600"></i> Quote
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="sm:hidden space-y-3">
                    @foreach($colony->unit_configurations as $unit)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $unit['type'] ?? 'Plot' }}</span>
                                    <h4 class="font-extrabold text-slate-900 text-sm">{{ $unit['name'] }}</h4>
                                </div>
                                <span class="text-sm font-black text-slate-900">{{ $unit['price'] ?: 'On Request' }}</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mt-3 pt-2 border-t border-slate-200 text-xs">
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Dimension:</span>
                                    <span class="font-bold text-slate-700">{{ $unit['dimension'] ?: '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Area:</span>
                                    <span class="font-bold text-slate-700">{{ $unit['size'] ? $unit['size'] . ' sq.ft' : '-' }}</span>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between pt-2">
                                <span class="text-[10px] font-extrabold {{ ($unit['status'] ?? 'Available') === 'Available' ? 'text-emerald-700' : 'text-amber-700' }}">
                                    ● {{ $unit['status'] ?? 'Available' }}
                                </span>
                                <button type="button" onclick="openBrochureModal('price_quote', '{{ $unit['name'] }}')" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 text-white px-3 py-1 text-xs font-bold shadow-sm">
                                    <i class="fab fa-whatsapp"></i> Get Price
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 3. Sample House & Site Photo Gallery -->
        @if(is_array($colony->gallery_images) && count($colony->gallery_images) > 0)
            <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-100 text-sky-700 text-xs">
                        <i class="fas fa-camera"></i>
                    </span>
                    <h2 class="text-xl font-extrabold text-slate-900">Sample House & Campus Gallery</h2>
                </div>
                <p class="text-xs text-slate-500 mb-6">Real images of the campus entrance, model duplex houses, roads, and landscape.</p>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($colony->gallery_images as $index => $gImg)
                        <div class="relative group h-40 sm:h-48 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 cursor-pointer" onclick="openImageLightbox('{{ asset('storage/' . $gImg) }}')">
                            <img src="{{ asset('storage/' . $gImg) }}" alt="{{ $colony->name }} Photo {{ $index + 1 }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                            <div class="absolute inset-0 bg-black/25 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                <i class="fas fa-search-plus mr-1"></i> View
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 4. Floor Plans (for ready houses / villas) -->
        @if(is_array($colony->floor_plan_images) && count($colony->floor_plan_images) > 0)
            <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 text-xs">
                        <i class="fas fa-drafting-compass"></i>
                    </span>
                    <h2 class="text-xl font-extrabold text-slate-900">Architectural Floor Plans</h2>
                </div>
                <p class="text-xs text-slate-500 mb-6">2D & 3D floor layout plans for duplex houses and villas.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($colony->floor_plan_images as $fplan)
                        <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 p-2 text-center cursor-pointer group" onclick="openImageLightbox('{{ asset('storage/' . $fplan) }}')">
                            <div class="h-64 rounded-xl overflow-hidden bg-white border border-slate-100 relative">
                                <img src="{{ asset('storage/' . $fplan) }}" alt="Floor Plan" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                    <i class="fas fa-expand mr-1"></i> Enlarge Plan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 5. Drone / Walkthrough Video Tour (if provided) -->
        @if($colony->video_tour_url)
            <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-100 text-rose-700 text-xs">
                        <i class="fas fa-video"></i>
                    </span>
                    <h2 class="text-xl font-extrabold text-slate-900">Video Walkthrough & Drone View</h2>
                </div>
                <p class="text-xs text-slate-500 mb-6">Aerial drone view and virtual site tour of {{ $colony->name }}.</p>

                @php
                    $videoUrl = $colony->video_tour_url;
                    $embedUrl = null;
                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/i', $videoUrl, $m)) {
                        $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                    }
                @endphp

                @if($embedUrl)
                    <div class="aspect-video w-full rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-black">
                        <iframe src="{{ $embedUrl }}" class="w-full h-full" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    </div>
                @else
                    <a href="{{ $videoUrl }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-rose-600 text-white font-bold text-xs hover:bg-rose-700 transition">
                        <i class="fas fa-play"></i> Watch Virtual Video Tour
                    </a>
                @endif
            </section>
        @endif

        <!-- 6. Campus Amenities & Infrastructure -->
        @if(is_array($colony->amenities) && count($colony->amenities) > 0)
            <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 text-xs">
                        <i class="fas fa-tree"></i>
                    </span>
                    <h2 class="text-xl font-extrabold text-slate-900">Township Amenities & Facilities</h2>
                </div>
                <p class="text-xs text-slate-500 mb-6">Modern township infrastructure designed for comfortable community living.</p>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($colony->amenities as $am)
                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-700 text-sm">
                                <i class="fas fa-circle-check"></i>
                            </span>
                            <span class="text-xs font-bold text-slate-800 leading-tight">{{ $am }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 7. Society Grouping: Available Resale & Rental Units in this Colony -->
        @if($societyRooms->count() > 0)
            <section class="bg-gradient-to-br from-indigo-900 to-slate-900 rounded-3xl p-6 lg:p-8 text-white shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-500/30 text-indigo-300 text-xs">
                                <i class="fas fa-building-circle-check"></i>
                            </span>
                            <h2 class="text-xl font-extrabold text-white">Available Resale & Rental Units</h2>
                        </div>
                        <p class="text-xs text-indigo-200 mt-1">
                            Individual flats, plots and duplexes listed by owners and verified brokers in {{ $colony->name }}.
                        </p>
                    </div>

                    <a href="{{ route('rooms.index', ['search' => $colony->name]) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 text-xs font-bold text-white transition">
                        <span>View All ({{ $societyRooms->count() }})</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($societyRooms as $room)
                        <div class="rounded-2xl border border-white/15 bg-white/5 backdrop-blur-md overflow-hidden text-slate-100 flex flex-col justify-between hover:bg-white/10 transition">
                            <div class="relative h-44 bg-slate-800">
                                <a href="{{ route('rooms.show', $room->slug) }}" target="_blank">
                                    <img src="{{ $room->displayPhotoUrl() }}" alt="{{ $room->title }}" class="w-full h-full object-cover">
                                </a>
                                <div class="absolute top-2.5 left-2.5">
                                    <span class="rounded-md px-2 py-0.5 text-[9px] font-black uppercase text-white shadow {{ $room->isForSell() ? 'bg-purple-600' : 'bg-indigo-600' }}">
                                        {{ $room->isForSell() ? 'FOR SALE' : 'FOR RENT' }}
                                    </span>
                                </div>
                                <div class="absolute bottom-2.5 right-2.5 bg-black/70 backdrop-blur-sm px-2 py-0.5 rounded text-xs font-black text-white">
                                    {{ $room->isForSell() ? '₹' . number_format($room->price) : '₹' . number_format($room->rent) . '/mo' }}
                                </div>
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="text-sm font-extrabold text-white leading-snug line-clamp-1">
                                        <a href="{{ route('rooms.show', $room->slug) }}" target="_blank" class="hover:text-emerald-400">
                                            {{ $room->title }}
                                        </a>
                                    </h4>
                                    <p class="text-[11px] text-slate-300 mt-1">
                                        {{ $room->roomTypeLabel() }} • {{ (int)$room->area_sqft }} sq.ft
                                    </p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                                    <span class="text-[10px] text-slate-400">By {{ $room->owner?->name ?? 'Verified Host' }}</span>
                                    <a href="{{ route('rooms.show', $room->slug) }}" target="_blank" class="text-xs font-bold text-emerald-400 hover:text-emerald-300 flex items-center gap-1">
                                        View Details <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 7.5 Authorized Channel Partner / Colonizer Sales Desk & Direct Lead Booking -->
        <section class="rounded-3xl border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-indigo-50/30 p-6 lg:p-8 shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Left: Partner / Colonizer Profile -->
                <div class="lg:col-span-5 space-y-4 border-b lg:border-b-0 lg:border-r border-slate-200 pb-6 lg:pb-0 lg:pr-8">
                    @php
                        $listingUser = $colony->user;
                        $isBroker = $listingUser && $listingUser->isBroker();
                        $partnerName = $isBroker ? ($listingUser->agency_name ?: $listingUser->name) : ($colony->developer_name ?: ($colony->name . ' Sales Office'));
                        $contactPerson = $colony->contact_person ?: ($listingUser?->name ?: 'Sales Team');
                        $contactPhone = $colony->contact_phone ?: ($listingUser?->phone ?: config('app.support_phone', '919876543210'));
                        $contactWhatsapp = $colony->contact_whatsapp ?: ($listingUser?->whatsapp_no ?: $contactPhone);
                    @endphp

                    <div class="flex items-center gap-3.5">
                        @if($isBroker && ($listingUser->agency_logo || $listingUser->avatar))
                            <img src="{{ asset('storage/' . ($listingUser->agency_logo ?: $listingUser->avatar)) }}" alt="{{ $partnerName }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shadow-sm bg-white p-1">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-2xl font-black shadow-md">
                                <i class="fas {{ $isBroker ? 'fa-user-tie' : 'fa-building' }}"></i>
                            </div>
                        @endif

                        <div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $isBroker ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800' }}">
                                <i class="fas fa-circle-check text-[9px]"></i> {{ $isBroker ? 'Authorized Marketing Partner' : 'Official Colonizer Desk' }}
                            </span>
                            <h3 class="text-lg font-black text-slate-900 leading-tight mt-1">{{ $partnerName }}</h3>
                            <p class="text-xs text-slate-500 font-semibold mt-0.5">Contact: {{ $contactPerson }}</p>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $isBroker 
                            ? 'Connect directly with the authorized channel partner for verified plot availability, booking assistance, government registry guidance, and exclusive site visit tours.'
                            : 'Connect directly with the official township desk for verified layouts, transparent pricing, and direct booking.'
                        }}
                    </p>

                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <a href="{{ $colony->whatsapp_link }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-extrabold text-white shadow-md transition">
                            <i class="fab fa-whatsapp text-sm"></i>
                            <span>Chat on WhatsApp</span>
                        </a>

                        @if($contactPhone)
                            <a href="tel:{{ $contactPhone }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition">
                                <i class="fas fa-phone text-indigo-600 text-xs"></i>
                                <span>Call {{ $contactPhone }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Right: Instant Callback & Free Site Visit Booking Form -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">Book Free Site Visit or Request Quote</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Get direct price quote and free pickup for site inspection.</p>
                            </div>
                            <span class="h-8 w-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                        </div>

                        <form method="POST" action="{{ route('colonies.enquire', $colony->id) }}" onsubmit="handleInlineLeadSubmit(event, this)">
                            @csrf
                            <input type="hidden" name="intent" value="site_visit">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-bold">
                                <div>
                                    <label class="block text-slate-700 mb-1">Your Full Name <span class="text-rose-500">*</span></label>
                                    <input type="text" name="name" required placeholder="e.g. Rahul Sharma" value="{{ Auth::user()?->name }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-slate-700 mb-1">10-Digit Mobile Number <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 font-bold">+91</span>
                                        <input type="tel" name="phone" required pattern="[6-9][0-9]{9}" maxlength="10" placeholder="9826012345" value="{{ Auth::user()?->phone }}" class="w-full pl-12 rounded-xl border-slate-200 text-xs font-semibold py-2 focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-slate-700 mb-1">Preferred Unit / Configuration</label>
                                    <select name="preferred_unit" class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Any Available Plot / House</option>
                                        @if(is_array($colony->unit_configurations))
                                            @foreach($colony->unit_configurations as $uc)
                                                <option value="{{ $uc['name'] }}">{{ $uc['name'] }} ({{ $uc['dimension'] ?: ($uc['size'] ? $uc['size'] . ' sqft' : '') }})</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-slate-700 mb-1">Optional Message</label>
                                    <input type="text" name="message" placeholder="e.g. Looking for East facing plot..." class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div class="sm:col-span-2 pt-1">
                                    <button type="submit" class="w-full rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold py-2.5 text-xs shadow-md transition flex items-center justify-center gap-2">
                                        <i class="fab fa-whatsapp text-emerald-400 text-sm"></i>
                                        <span>Submit Inquiry & Connect on WhatsApp</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>


        <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
            <h3 class="text-lg font-extrabold text-slate-900 mb-3">About {{ $colony->name }}</h3>
            <div class="prose prose-sm text-slate-600 max-w-none leading-relaxed">
                {!! nl2br(e($colony->overview ?: 'Experience the finest living standards in ' . $colony->name . ', strategically situated in ' . $colony->city . '. Offering top-notch campus security, well-planned roads, green parks, and immediate connectivity to key highways and educational institutions.')) !!}
            </div>

            @if(is_array($colony->highlights) && count($colony->highlights) > 0)
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Key Highlights</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($colony->highlights as $hl)
                            <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-800">
                                <i class="fas fa-check text-emerald-600 text-[10px]"></i> {{ $hl }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- 9. Location & Google Map Embed -->
        <section class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Location & Connectivity</h3>
                    <p class="text-xs text-slate-500">{{ $colony->address }}, {{ $colony->city }}</p>
                </div>

                @if($colony->latitude && $colony->longitude)
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $colony->latitude }},{{ $colony->longitude }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 px-3.5 py-2 text-xs font-bold text-slate-700 transition">
                        <i class="fas fa-diamond-turn-right text-indigo-600"></i> Get Directions
                    </a>
                @endif
            </div>

            @if($colony->google_map_embed_url)
                <div class="w-full h-80 rounded-2xl overflow-hidden border border-slate-200">
                    <iframe src="{{ $colony->google_map_embed_url }}" class="w-full h-full" frameborder="0" allowfullscreen="" loading="lazy"></iframe>
                </div>
            @elseif($colony->latitude && $colony->longitude)
                <div class="w-full h-80 rounded-2xl overflow-hidden border border-slate-200">
                    <iframe src="https://maps.google.com/maps?q={{ $colony->latitude }},{{ $colony->longitude }}&hl=en&z=14&output=embed" class="w-full h-full" frameborder="0" allowfullscreen="" loading="lazy"></iframe>
                </div>
            @endif
        </section>

        <!-- 10. Similar Colonies Nearby -->
        @if($similarColonies->count() > 0)
            <section class="pt-4">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Other Prominent Projects in {{ $colony->city }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($similarColonies as $sim)
                        <a href="{{ route('colonies.show', $sim->slug) }}" class="p-3.5 rounded-2xl border border-slate-200 bg-white hover:shadow-md transition block group">
                            <div class="h-32 rounded-xl overflow-hidden bg-slate-100 mb-3">
                                <img src="{{ $sim->cover_image_url }}" alt="{{ $sim->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                            <h4 class="font-extrabold text-slate-900 text-xs truncate group-hover:text-emerald-600">{{ $sim->name }}</h4>
                            <p class="text-[11px] text-slate-500 truncate">{{ $sim->city }} • {{ $sim->type_label }}</p>
                            <span class="text-xs font-black text-slate-900 mt-1 block">{{ $sim->formatted_price_range }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    <!-- Sticky Bottom Bar on Mobile -->
    <div class="sticky-bottom-bar lg:hidden p-3 px-4 flex items-center justify-between gap-3">
        <div>
            <span class="text-[10px] text-slate-500 font-bold block">{{ $colony->price_prefix ?: 'Price' }}</span>
            <span class="text-sm font-black text-slate-900">{{ $colony->formatted_price_range }}</span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openBrochureModal('brochure_mobile')" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2.5 text-xs font-extrabold text-white shadow-md">
                <i class="fas fa-file-pdf"></i> Naksha
            </button>
            <a href="{{ $colony->whatsapp_link }}" target="_blank" class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-emerald-500 text-white text-lg shadow-md">
                <i class="fab fa-whatsapp"></i>
            </a>
            @if($colony->contact_phone)
                <a href="tel:{{ $colony->contact_phone }}" class="inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-700 text-base shadow-sm">
                    <i class="fas fa-phone"></i>
                </a>
            @endif
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: Fullscreen Master Layout (Naksha Zoom) -->
<!-- ========================================================================= -->
<div id="masterLayoutModal" class="fixed inset-0 z-[2500] hidden items-center justify-center bg-slate-950/90 backdrop-blur-md p-2 sm:p-4">
    <div class="relative w-full h-full max-w-6xl max-h-[92vh] flex flex-col bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 shadow-2xl">
        <!-- Header -->
        <div class="p-4 bg-slate-900/90 border-b border-slate-800 flex items-center justify-between text-white shrink-0">
            <div>
                <h3 class="font-black text-sm sm:text-base">{{ $colony->name }} - Master Layout Naksha</h3>
                <p class="text-[11px] text-slate-400">Pinch or scroll to inspect roads and plot numbering</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openBrochureModal('hd_naksha')" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white transition">
                    <i class="fas fa-download text-[10px]"></i> Download HD
                </button>
                <button type="button" onclick="closeMasterLayoutModal()" class="h-8 w-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 flex items-center justify-center text-sm">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Naksha Viewer Area -->
        <div class="flex-1 overflow-auto p-2 sm:p-4 flex items-center justify-center bg-slate-950/50">
            <img id="modalNakshaImg" src="{{ $colony->master_layout_url }}" alt="Master Layout" class="max-w-full max-h-full object-contain cursor-grab">
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: Lead Engine (Download Brochure / Layout / WhatsApp Quote) -->
<!-- ========================================================================= -->
<div id="brochureModal" class="fixed inset-0 z-[2600] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4">
    <div class="relative w-full max-w-md bg-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-200">
        <button type="button" onclick="closeBrochureModal()" class="absolute top-5 right-5 h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-sm">
            <i class="fas fa-xmark"></i>
        </button>

        <div class="text-center mb-6">
            <div class="h-12 w-12 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-3">
                <i class="fas fa-file-pdf"></i>
            </div>
            <h3 class="text-lg font-extrabold text-slate-900" id="brochureModalTitle">Download {{ $colony->name }} Brochure</h3>
            <p class="text-xs text-slate-500 mt-1">Enter your details to instantly unlock the official Naksha & Brochure PDF.</p>
        </div>

        <form id="colonyLeadForm" method="POST" action="{{ route('colonies.enquire', $colony->id) }}" onsubmit="handleLeadSubmit(event)">
            @csrf
            <input type="hidden" name="intent" id="leadIntent" value="brochure">
            <input type="hidden" name="preferred_unit" id="leadPreferredUnit" value="">

            <div class="space-y-3.5 text-left text-xs font-bold">
                <div>
                    <label class="block text-slate-700 mb-1">Your Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="leadName" required placeholder="e.g. Rahul Sharma" value="{{ Auth::user()?->name }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2.5 focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">10-Digit Mobile Number <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 font-bold">+91</span>
                        <input type="tel" name="phone" id="leadPhone" required pattern="[6-9][0-9]{9}" maxlength="10" placeholder="9826012345" value="{{ Auth::user()?->phone }}" class="w-full pl-12 rounded-xl border-slate-200 text-xs font-semibold py-2.5 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Email (Optional)</label>
                    <input type="email" name="email" id="leadEmail" placeholder="e.g. rahul@gmail.com" value="{{ Auth::user()?->email }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2.5 focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Interested Configuration</label>
                    <input type="text" name="preferred_unit_display" id="leadUnitDisplay" placeholder="e.g. 1000 Sqft Plot, 2BHK Duplex..." class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2.5 focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div class="pt-2">
                    <button type="submit" id="leadSubmitBtn" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3 text-xs shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fab fa-whatsapp text-sm"></i>
                        <span>Get Instant Details on WhatsApp</span>
                    </button>
                    <p class="text-[10px] text-center text-slate-400 mt-2">
                        <i class="fas fa-lock mr-1"></i> We respect your privacy. No spam guaranteed.
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- Simple Lightbox for Gallery Photos -->
<!-- ========================================================================= -->
<div id="imageLightboxModal" class="fixed inset-0 z-[2700] hidden items-center justify-center bg-black/90 p-4" onclick="closeImageLightbox()">
    <button type="button" class="absolute top-4 right-4 text-white text-2xl" onclick="closeImageLightbox()">
        <i class="fas fa-times"></i>
    </button>
    <img id="lightboxImg" src="" class="max-w-full max-h-[90vh] object-contain rounded-xl">
</div>

@push('scripts')
<script>
function openMasterLayoutModal() {
    const modal = document.getElementById('masterLayoutModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeMasterLayoutModal() {
    const modal = document.getElementById('masterLayoutModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function openBrochureModal(intent = 'brochure', preferredUnit = '') {
    document.getElementById('leadIntent').value = intent;
    document.getElementById('leadPreferredUnit').value = preferredUnit;
    if (preferredUnit) {
        document.getElementById('leadUnitDisplay').value = preferredUnit;
    }

    const modal = document.getElementById('brochureModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeBrochureModal() {
    const modal = document.getElementById('brochureModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function openImageLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    const modal = document.getElementById('imageLightboxModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeImageLightbox() {
    const modal = document.getElementById('imageLightboxModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

async function handleLeadSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('colonyLeadForm');
    const submitBtn = document.getElementById('leadSubmitBtn');
    const origHtml = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Processing...`;

    // Copy display unit to hidden
    const displayUnit = document.getElementById('leadUnitDisplay').value;
    if (displayUnit) {
        document.getElementById('leadPreferredUnit').value = displayUnit;
    }

    try {
        const formData = new FormData(form);
        const res = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await res.json();
        if (data.success) {
            closeBrochureModal();
            // Open WhatsApp
            if (data.whatsapp_url) {
                window.open(data.whatsapp_url, '_blank');
            }
            // If brochure download requested
            if (document.getElementById('leadIntent').value.includes('brochure') || document.getElementById('leadIntent').value.includes('naksha')) {
                window.location.href = "{{ route('colonies.brochure', $colony->id) }}";
            }
        } else {
            alert(data.message || 'Error submitting enquiry.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = origHtml;
        }
    } catch (err) {
        form.submit();
    }
}

async function handleInlineLeadSubmit(e, form) {
    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Submitting...`;

    try {
        const formData = new FormData(form);
        const res = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await res.json();
        if (data.success) {
            btn.innerHTML = `<i class="fas fa-check text-emerald-400"></i> Inquiry Received!`;
            if (data.whatsapp_url) {
                window.open(data.whatsapp_url, '_blank');
            }
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = origHtml;
                form.reset();
            }, 3000);
        } else {
            alert(data.message || 'Error submitting enquiry.');
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    } catch (err) {
        form.submit();
    }
}
</script>
@endpush
@endsection
