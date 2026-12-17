@extends('layouts.public')

@section('title', $colony->meta_title ?: ($colony->name . ', ' . $colony->city . ' - Plots, Houses & Master Layout | ' . \App\Models\Setting::get('website_name', config('app.name', 'Property Marketplace'))))
@section('description', $colony->meta_description ?: ($colony->name . ' in ' . $colony->city . '. ' . ($colony->tagline ?: 'Explore plots, sample houses, master layout naksha, pricing, and amenities.')))
@section('og_title', $colony->name . ' - ' . ($colony->tagline ?: 'Gated Township & Plots in ' . $colony->city))
@section('og_description', $colony->tagline ?: ($colony->name . ' offers plots & villas starting from ' . $colony->formatted_price_range . '. View layout naksha, brochure & details.'))
@section('og_image', $colony->cover_image_url ?: ($colony->master_layout_url ?: asset('images/default-colony.jpg')))
@section('canonical', route('colonies.show', $colony->slug))

@push('head')
@php
    $colonyLd = [
        "@context" => "https://schema.org",
        "@type" => "Place",
        "name" => $colony->name,
        "description" => $colony->description ?: ($colony->name . ' in ' . $colony->city),
        "url" => route('colonies.show', $colony->slug),
        "image" => array_filter([$colony->cover_image_url, $colony->master_layout_url]),
        "address" => [
            "@type" => "PostalAddress",
            "streetAddress" => $colony->address ?: ($colony->landmark ?: $colony->name),
            "addressLocality" => $colony->locality ?: $colony->city,
            "addressRegion" => $colony->state ?: '',
            "postalCode" => $colony->pincode ?: '',
            "addressCountry" => "IN"
        ]
    ];
    if ($colony->latitude && $colony->longitude) {
        $colonyLd['geo'] = [
            "@type" => "GeoCoordinates",
            "latitude" => (float) $colony->latitude,
            "longitude" => (float) $colony->longitude,
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($colonyLd, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    /* ========================================================= */
    /* Bulletproof Responsive Proportions matching Reference UI */
    /* ========================================================= */
    .colony-wrapper {
        background-color: #f8fafc;
        color: #0f172a;
        padding-top: 1rem;
        padding-bottom: 5rem;
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
    }
    .colony-container {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    .c-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
    }
    
    /* 1. Hero Grid */
    .hero-grid {
        display: grid;
        grid-template-columns: 360px 1fr 280px;
        gap: 1.25rem;
        align-items: stretch;
    }
    @media (max-width: 1200px) {
        .hero-grid {
            grid-template-columns: 320px 1fr 260px;
        }
    }
    @media (max-width: 1024px) {
        .hero-grid {
            grid-template-columns: 1fr 1fr;
        }
        .hero-right-card {
            grid-column: span 2;
        }
    }
    @media (max-width: 768px) {
        .hero-grid {
            grid-template-columns: 1fr;
        }
        .hero-right-card {
            grid-column: span 1;
        }
    }

    /* 2. Specs Strip */
    .specs-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 0.85rem;
        margin-top: 1.25rem;
    }
    @media (max-width: 1100px) {
        .specs-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 640px) {
        .specs-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* 3. Main Split (Inventory Left + Master Plan Right) */
    .main-split-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 1.25rem;
        margin-top: 1.25rem;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .main-split-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Inventory Cards Grid */
    .inventory-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.85rem;
    }
    @media (max-width: 1250px) {
        .inventory-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 640px) {
        .inventory-cards-grid {
            grid-template-columns: 1fr;
        }
    }

    /* 4. Middle 4 Cards */
    .middle-four-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-top: 1.25rem;
    }
    @media (max-width: 1150px) {
        .middle-four-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 640px) {
        .middle-four-grid {
            grid-template-columns: 1fr;
        }
    }

    /* 5. Bottom 3 Cards */
    .bottom-three-grid {
        display: grid;
        grid-template-columns: 320px 1fr 340px;
        gap: 1.25rem;
        margin-top: 1.25rem;
        align-items: start;
    }
    @media (max-width: 1100px) {
        .bottom-three-grid {
            grid-template-columns: 1fr 1fr;
        }
        .bottom-faq-card {
            grid-column: span 2;
        }
    }
    @media (max-width: 768px) {
        .bottom-three-grid {
            grid-template-columns: 1fr;
        }
        .bottom-faq-card {
            grid-column: span 1;
        }
    }

    /* Pulse Play */
    .pulse-ring-btn {
        animation: pulse-ring 2s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 14px rgba(255, 255, 255, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
    }
    
    .custom-colony-pin {
        background: transparent;
        border: none;
    }

    .sticky-bottom-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 999;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-top: 1px solid #e2e8f0;
        box-shadow: 0 -8px 24px rgba(15, 23, 42, 0.08);
    }
</style>
@endpush

@section('content')
@php
    $brokerModuleEnabled = \App\Models\Setting::isBrokerModuleEnabled();

    // Dynamic Video Embed URL
    $hasVideo = !empty($colony->video_url);
    $videoEmbedUrl = '';
    if ($hasVideo) {
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $colony->video_url, $matches)) {
            $videoEmbedUrl = "https://www.youtube.com/embed/{$matches[1]}?autoplay=1";
        } else {
            $videoEmbedUrl = $colony->video_url;
        }
    }

    // Dynamic Coordinates and Google Maps direction URL
    $lat = $colony->latitude;
    $lng = $colony->longitude;
    if (!$lat || !$lng) {
        $cityModel = $colony->cityRelation;
        $lat = $cityModel?->latitude ?: 22.7196;
        $lng = $cityModel?->longitude ?: 75.8577;
    }
    $dirUrl = "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}";

    // Dynamic Gallery Images Resolution
    $galleryList = is_array($colony->gallery_images) ? $colony->gallery_images : [];
    $galleryUrls = [];
    foreach ($galleryList as $gImg) {
        $gPath = ltrim($gImg, '/');
        $galleryUrls[] = str_starts_with($gPath, 'http') ? $gPath : asset('storage/' . str_replace('storage/', '', $gPath));
    }
    if (empty($galleryUrls)) {
        if ($colony->master_layout_url) {
            $galleryUrls[] = $colony->master_layout_url;
        }
        $galleryUrls[] = $colony->cover_image_url;
    }

    // Dynamic Starting Price Display
    $minPriceStr = $colony->price_starting_from ? $colony->formatIndianPrice($colony->price_starting_from) : ($colony->formatted_price_range ?: 'Price on Request');

    // Dynamic Unit Configurations & Filter Tabs
    $unitConfigs = is_array($colony->unit_configurations) ? $colony->unit_configurations : [];
    $filterTypes = collect($unitConfigs)->pluck('type')->filter()->unique()->values();
    if ($filterTypes->isEmpty()) {
        $filterTypes = collect([$colony->type_label]);
    }

    // Dynamic Amenities from Colony or active database options
    $amenitiesList = is_array($colony->amenities) ? array_values(array_filter($colony->amenities)) : [];
    if (empty($amenitiesList)) {
        $amenitiesList = \App\Models\RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->take(10)->pluck('label')->toArray();
    }

    // Developer Display
    $developerDisplayName = $colony->developer_name ?: ($colony->user?->name ?: 'Prominent Developer');
@endphp

<div class="colony-wrapper">
    <div class="colony-container">

        <!-- ========================================================================= -->
        <!-- Breadcrumb Bar -->
        <!-- ========================================================================= -->
        <nav class="flex items-center justify-between text-xs text-slate-500 font-medium pb-3">
            <div class="flex items-center gap-1.5 overflow-x-auto whitespace-nowrap">
                <a href="{{ route('home') }}" class="hover:text-slate-900 transition">Home</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('colonies.index') }}" class="hover:text-slate-900 transition">Colonies</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('colonies.index', ['city' => $colony->city]) }}" class="hover:text-slate-900 transition">{{ $colony->city }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-slate-900 font-bold truncate max-w-xs sm:max-w-md">{{ $colony->name }}</span>
            </div>

            <div class="hidden sm:flex items-center gap-3">
                <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" class="inline-flex items-center gap-1.5 text-xs text-slate-600 hover:text-slate-900 font-bold transition">
                    <i class="fas fa-share-nodes text-slate-400"></i> Share
                </button>
            </div>
        </nav>

        <!-- ========================================================================= -->
        <!-- 1. Top Hero Section (3-Column Layout Matching Screenshot) -->
        <!-- ========================================================================= -->
        <div class="hero-grid">
            
            <!-- Left: Project Gate / Video Preview Card -->
            <div class="c-card overflow-hidden relative group min-h-[260px] flex items-center justify-center bg-slate-900">
                <img src="{{ $colony->cover_image_url }}" alt="{{ $colony->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 filter brightness-90">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/35 to-transparent"></div>

                @if($hasVideo)
                    <!-- Circular Play Button -->
                    <button type="button" onclick="openVideoModal('{{ $videoEmbedUrl }}')" class="relative z-10 flex flex-col items-center gap-2 group-hover:scale-110 transition duration-300">
                        <div class="h-14 w-14 rounded-full bg-white/95 text-emerald-600 flex items-center justify-center text-xl shadow-2xl pulse-ring-btn pl-1">
                            <i class="fas fa-play"></i>
                        </div>
                        <span class="text-white text-xs font-black tracking-wide bg-slate-900/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            Watch Project Video
                        </span>
                    </button>
                @else
                    <!-- Photo Gallery Button -->
                    <button type="button" onclick="openImageLightbox('{{ $colony->cover_image_url }}')" class="relative z-10 flex flex-col items-center gap-2 group-hover:scale-110 transition duration-300">
                        <div class="h-14 w-14 rounded-full bg-white/95 text-indigo-600 flex items-center justify-center text-xl shadow-2xl pulse-ring-btn">
                            <i class="fas fa-images"></i>
                        </div>
                        <span class="text-white text-xs font-black tracking-wide bg-slate-900/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            View Photos & Layout
                        </span>
                    </button>
                @endif

                <div class="absolute bottom-3 left-3 text-white z-10 text-[11px] font-bold flex items-center gap-1.5 bg-slate-900/85 backdrop-blur-sm px-2.5 py-1 rounded-lg border border-white/10">
                    <i class="fas fa-camera text-emerald-400"></i> {{ $colony->name }}
                </div>
            </div>

            <!-- Middle: Identity, Price & 3 CTAs -->
            <div class="c-card p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <!-- Badges -->
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            {{ $colony->type_label }}
                        </span>
                        @if($colony->rera_approved)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">
                                <i class="fas fa-shield-halved text-[9px]"></i> RERA {{ $colony->rera_number ? '(' . $colony->rera_number . ')' : 'Approved' }}
                            </span>
                        @endif
                        @if($colony->tncp_approved)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-teal-50 text-teal-700 border border-teal-200">
                                <i class="fas fa-certificate text-[9px]"></i> T&CP
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2.5 leading-tight">
                        {{ $colony->name }}
                    </h1>

                    <!-- Location -->
                    <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1.5">
                        <i class="fas fa-location-dot text-rose-500 text-xs"></i>
                        <span>{{ $colony->address ?: $colony->locality }}, {{ $colony->city }}</span>
                    </div>

                    <!-- Price -->
                    <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-baseline gap-2">
                        <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                            {{ $colony->formatted_price_range }}
                        </span>
                        <span class="text-xs text-slate-400 font-semibold">
                            (Depending on Plot / Unit Type)
                        </span>
                    </div>
                </div>

                <!-- 3 Action Buttons in 1 row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-2.5 mt-5">
                    <!-- 1. Download Brochure -->
                    <button type="button" onclick="openBrochureModal('brochure')" class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs py-2.5 px-3 rounded-xl shadow-sm transition">
                        <i class="fas fa-download text-[11px]"></i>
                        <span>Download Brochure</span>
                    </button>

                    <!-- 2. WhatsApp -->
                    <a href="{{ $colony->whatsapp_link }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-300 font-extrabold text-xs py-2.5 px-3 rounded-xl shadow-sm transition">
                        <i class="fab fa-whatsapp text-emerald-600 text-sm"></i>
                        <span>WhatsApp</span>
                    </a>

                    <!-- 3. Book Site Visit -->
                    <button type="button" onclick="openBrochureModal('site_visit')" class="inline-flex items-center justify-center gap-1.5 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs py-2.5 px-3 rounded-xl shadow-sm transition">
                        <i class="fas fa-calendar-check text-[11px]"></i>
                        <span>Book Site Visit</span>
                    </button>
                </div>
            </div>

            <!-- Right: Theme / Green Tomorrow Card -->
            <div class="c-card hero-right-card p-6 flex flex-col justify-center relative overflow-hidden" style="background: linear-gradient(135deg, #f0fdf4 0%, #e6fffa 100%); border-color: #bbf7d0;">
                <div class="h-10 w-10 rounded-2xl bg-emerald-100/90 text-emerald-700 flex items-center justify-center text-lg mb-3 shadow-sm shrink-0">
                    <i class="fas fa-leaf"></i>
                </div>
                <h2 class="text-base font-black text-slate-900 tracking-tight leading-snug">
                    Modern Living<br>
                    <span class="text-emerald-700">Green Tomorrow</span>
                </h2>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed" style="word-break: normal;">
                    {{ $colony->tagline ?: ($colony->description ? \Illuminate\Support\Str::limit(strip_tags($colony->description), 120) : 'A premium plotted development with modern amenities, lush green spaces and a peaceful environment.') }}
                </p>

                <!-- Decorative blur circle -->
                <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-emerald-200/40 rounded-full blur-2xl pointer-events-none"></div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- 2. Quick Specifications Strip (6 Metric Cards - 100% Dynamic from DB) -->
        <!-- ========================================================================= -->
        <div class="specs-grid">
            <!-- 1. Project Area -->
            <div class="c-card p-3.5 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0">
                    <i class="fas fa-vector-square"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block leading-tight">Project Area</span>
                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 block mt-0.5 truncate">
                        @if($colony->total_acres)
                            {{ $colony->total_acres }} Acres
                        @elseif($colony->total_area)
                            {{ is_numeric($colony->total_area) ? $colony->total_area . ' Acres' : $colony->total_area }}
                        @else
                            Campus Layout
                        @endif
                    </strong>
                </div>
            </div>

            <!-- 2. Total Units -->
            <div class="c-card p-3.5 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base shrink-0">
                    <i class="fas fa-city"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block leading-tight">Total Units</span>
                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 block mt-0.5 truncate">
                        {{ $colony->total_units ? $colony->total_units . ' Units' : ($colony->available_units ? $colony->available_units . ' Units' : 'Gated Campus') }}
                    </strong>
                </div>
            </div>

            <!-- 3. Plot Sizes -->
            <div class="c-card p-3.5 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base shrink-0">
                    <i class="fas fa-ruler-combined"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block leading-tight">Plot Sizes</span>
                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 block mt-0.5 truncate">
                        @if($colony->plot_min_size && $colony->plot_max_size)
                            {{ (int)$colony->plot_min_size }} - {{ (int)$colony->plot_max_size }} Sq.Ft.
                        @elseif($colony->plot_min_size)
                            {{ (int)$colony->plot_min_size }} Sq.Ft. Onwards
                        @else
                            Multiple Sizes
                        @endif
                    </strong>
                </div>
            </div>

            <!-- 4. Configurations -->
            <div class="c-card p-3.5 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base shrink-0">
                    <i class="fas fa-house-chimney"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block leading-tight">Configurations</span>
                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 block mt-0.5 truncate">
                        @php
                            $cfgSummary = collect($unitConfigs)->pluck('type')->unique()->take(2)->implode(' & ');
                        @endphp
                        {{ $cfgSummary ?: $colony->type_label }}
                    </strong>
                </div>
            </div>

            <!-- 5. Possession -->
            <div class="c-card p-3.5 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base shrink-0">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block leading-tight">Possession</span>
                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 block mt-0.5 truncate">
                        {{ $colony->possession_date ?: ($colony->possession_status ? ucfirst(str_replace('_', ' ', $colony->possession_status)) : 'Ready to Move') }}
                    </strong>
                </div>
            </div>

            <!-- 6. Road Width -->
            <div class="c-card p-3.5 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base shrink-0">
                    <i class="fas fa-road"></i>
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block leading-tight">Road Width</span>
                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 block mt-0.5 truncate">
                        {{ $colony->road_width_ft ? $colony->road_width_ft . ' Ft. Wide' : 'Wide Internal Roads' }}
                    </strong>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 3. Main Split: Filters + Inventory (Left) vs Master Plan (Right) -->
        <!-- ========================================================================= -->
        <div class="main-split-grid">
            
            <!-- Left Column: Intent Selector & Dynamic Inventory Cards -->
            <div class="space-y-4">
                
                <!-- "What are you looking for?" Card -->
                <div class="c-card p-5 sm:p-6">
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900">What are you looking for?</h2>
                        <p class="text-xs text-slate-500 mt-0.5">This project offers multiple options. Choose what you're interested in.</p>
                    </div>

                    <!-- Dynamic Filter Tabs -->
                    <div class="flex flex-wrap gap-2.5 mt-4" id="intentTabs">
                        <button type="button" onclick="filterInventory('all', this)" class="intent-btn flex items-center justify-center gap-2 py-2.5 px-4 rounded-2xl border text-xs font-bold transition bg-emerald-600 text-white border-emerald-600 shadow-sm">
                            <i class="fas fa-border-all"></i>
                            <span>All Options</span>
                        </button>

                        @foreach($filterTypes as $ft)
                            @php
                                $ftIcon = 'fa-layer-group';
                                $low = strtolower($ft);
                                if (str_contains($low, 'house') || str_contains($low, 'villa') || str_contains($low, 'duplex')) $ftIcon = 'fa-house';
                                elseif (str_contains($low, 'shop') || str_contains($low, 'commercial')) $ftIcon = 'fa-store';
                                elseif (str_contains($low, 'construction')) $ftIcon = 'fa-trowel-bricks';
                            @endphp
                            <button type="button" onclick="filterInventory('{{ $ft }}', this)" class="intent-btn flex items-center justify-center gap-2 py-2.5 px-4 rounded-2xl border text-xs font-bold transition bg-white hover:bg-slate-50 text-slate-700 border-slate-200">
                                <i class="fas {{ $ftIcon }}"></i>
                                <span>{{ $ft }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- "Inventory Overview" (100% Dynamic from DB unit_configurations) -->
                <div class="c-card p-5 sm:p-6">
                    <div class="mb-4">
                        <h2 class="text-base sm:text-lg font-black text-slate-900">Inventory Overview</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Choose from a range of options as per your need.</p>
                    </div>

                    <div class="inventory-cards-grid" id="inventoryCardsContainer">
                        @if(count($unitConfigs) > 0)
                            @foreach($unitConfigs as $idx => $unit)
                                @php
                                    $uType = $unit['type'] ?? 'Plot';
                                    $uName = $unit['name'] ?? ($uType . ' ' . ($unit['size'] ?? '') . ' Sq.ft');
                                    $uDim = $unit['dimension'] ?? '';
                                    $uSize = !empty($unit['size']) ? $unit['size'] . ' Sq.Ft.' : $uDim;
                                    $uPrice = !empty($unit['price']) ? $unit['price'] : $colony->formatted_price_range;
                                    $uStatus = $unit['status'] ?? 'Available';
                                    $uFacing = $unit['facing'] ?? '';

                                    // Dynamic styling based on category
                                    $lowType = strtolower($uType);
                                    if (str_contains($lowType, 'plot')) {
                                        $cardStyle = 'background: #f0fdf4; border-color: #bbf7d0;';
                                        $iconBg = 'bg-emerald-600';
                                        $badgeStyle = 'background: #dcfce7; color: #15803d;';
                                        $btnStyle = 'bg-emerald-600 hover:bg-emerald-700 text-white';
                                        $iconCls = 'fa-layer-group';
                                    } elseif (str_contains($lowType, 'villa') || str_contains($lowType, 'house') || str_contains($lowType, 'duplex')) {
                                        $cardStyle = 'background: #faf5ff; border-color: #e9d5ff;';
                                        $iconBg = 'bg-purple-600';
                                        $badgeStyle = 'background: #f3e8ff; color: #7e22ce;';
                                        $btnStyle = 'bg-purple-600 hover:bg-purple-700 text-white';
                                        $iconCls = 'fa-house';
                                    } elseif (str_contains($lowType, 'commercial') || str_contains($lowType, 'shop')) {
                                        $cardStyle = 'background: #fffbeb; border-color: #fde68a;';
                                        $iconBg = 'bg-amber-600';
                                        $badgeStyle = 'background: #fef3c7; color: #b45309;';
                                        $btnStyle = 'bg-amber-600 hover:bg-amber-700 text-white';
                                        $iconCls = 'fa-store';
                                    } else {
                                        $cardStyle = 'background: #f0f9ff; border-color: #bae6fd;';
                                        $iconBg = 'bg-sky-600';
                                        $badgeStyle = 'background: #e0f2fe; color: #0369a1;';
                                        $btnStyle = 'bg-sky-600 hover:bg-sky-700 text-white';
                                        $iconCls = 'fa-trowel-bricks';
                                    }
                                @endphp

                                <div class="inventory-card rounded-2xl p-4 border flex flex-col justify-between hover:shadow-md transition" data-unit-type="{{ $uType }}" style="{{ $cardStyle }}">
                                    <div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="h-7 w-7 rounded-lg {{ $iconBg }} text-white flex items-center justify-center text-xs shrink-0">
                                                <i class="fas {{ $iconCls }}"></i>
                                            </div>
                                            <h3 class="text-xs font-black text-slate-900 truncate" title="{{ $uName }}">{{ $uName }}</h3>
                                        </div>
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-md mb-2" style="{{ $badgeStyle }}">
                                            <i class="fas fa-check-circle text-[9px]"></i> {{ $uStatus }}
                                        </span>
                                        <div class="text-[11px] text-slate-600 font-semibold space-y-0.5">
                                            <p>{{ $uSize }}{{ $uDim && $uSize !== $uDim ? ' (' . $uDim . ')' : '' }}</p>
                                            @if($uFacing)
                                                <p class="text-[10px] text-slate-500"><i class="fas fa-compass mr-1"></i> {{ $uFacing }}</p>
                                            @endif
                                            <p class="text-xs font-extrabold text-slate-900 pt-0.5">{{ $uPrice }}</p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="openBrochureModal('enquiry', '{{ addslashes($uName) }}')" class="w-full mt-3 py-1.5 rounded-xl {{ $btnStyle }} text-[11px] font-extrabold text-center transition flex items-center justify-center gap-1 shadow-sm">
                                        <span>View Available</span> <i class="fas fa-arrow-right text-[9px]"></i>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <!-- Graceful fallback if no unit_configurations entered by admin -->
                            <div class="inventory-card rounded-2xl p-4 border flex flex-col justify-between hover:shadow-md transition col-span-full sm:col-span-2" style="background: #f0fdf4; border-color: #bbf7d0;">
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="h-7 w-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs shrink-0">
                                            <i class="fas fa-layer-group"></i>
                                        </div>
                                        <h3 class="text-xs font-black text-slate-900">{{ $colony->name }} Plotted Units</h3>
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md mb-2">
                                        <i class="fas fa-check-circle text-[9px]"></i> {{ $colony->available_units ? $colony->available_units . ' Available' : 'Booking Open' }}
                                    </span>
                                    <div class="text-[11px] text-slate-600 font-semibold space-y-0.5">
                                        <p>{{ $colony->plot_min_size ? (int)$colony->plot_min_size . ' - ' . (int)$colony->plot_max_size : 'Multiple Sizes' }} Sq.Ft.</p>
                                        <p class="text-xs font-extrabold text-slate-900">{{ $colony->formatted_price_range }}</p>
                                    </div>
                                </div>
                                <button type="button" onclick="openBrochureModal('enquiry', '{{ addslashes($colony->name) }} Plot')" class="w-full mt-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-extrabold text-center transition flex items-center justify-center gap-1 shadow-sm">
                                    <span>Enquire Availability</span> <i class="fas fa-arrow-right text-[9px]"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Right Column: Master Plan / Site Layout (Dynamic Image & Facilities) -->
            <div class="c-card p-5 sm:p-6 flex flex-col justify-between h-full">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-base sm:text-lg font-black text-slate-900">Master Plan / Site Layout</h2>
                        @if($colony->master_layout_url)
                            <button type="button" onclick="openMasterLayoutModal()" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                                <i class="fas fa-expand"></i> Expand
                            </button>
                        @endif
                    </div>

                    <!-- Layout Image Container with North Marker & Hover Zoom -->
                    @if($colony->master_layout_url)
                        <div class="relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 group cursor-pointer" onclick="openMasterLayoutModal()" style="height: 250px;">
                            <img src="{{ $colony->master_layout_url }}" alt="{{ $colony->name }} Master Layout" class="w-full h-full object-contain group-hover:scale-105 transition duration-500">
                            
                            <!-- North Arrow -->
                            <div class="absolute top-2.5 right-2.5 bg-white/95 backdrop-blur-sm px-2 py-1 rounded-lg text-[10px] font-black shadow-sm text-slate-800 border border-slate-200 flex items-center gap-1">
                                <i class="fas fa-compass text-rose-500"></i> N
                            </div>

                            <!-- Hover Prompt -->
                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-extrabold text-xs">
                                <span class="bg-slate-900/85 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-white/20 flex items-center gap-1.5">
                                    <i class="fas fa-magnifying-glass-plus"></i> Click to Zoom Fullscreen
                                </span>
                            </div>
                        </div>
                    @else
                        <!-- Graceful Fallback if no master naksha uploaded -->
                        <div class="relative rounded-2xl overflow-hidden border border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center text-center p-6" style="height: 250px;">
                            <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-2">
                                <i class="fas fa-map-location-dot"></i>
                            </div>
                            <h4 class="text-xs font-black text-slate-800">Master Naksha Available on Request</h4>
                            <p class="text-[11px] text-slate-500 mt-1 max-w-xs">Contact colonizer to get the latest plot numbering layout PDF directly on WhatsApp.</p>
                            <a href="{{ $colony->whatsapp_link }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-100/70 hover:bg-emerald-100 px-3.5 py-1.5 rounded-xl transition">
                                <i class="fab fa-whatsapp"></i> Request on WhatsApp
                            </a>
                        </div>
                    @endif

                    <!-- Legend & Facility Tags -->
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="grid grid-cols-2 gap-2 text-[11px] font-bold text-slate-700">
                            @if($colony->project_type === 'plotted_development' || empty($colony->project_type))
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500 shrink-0"></span>
                                    <span>Residential Plots</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-purple-500 shrink-0"></span>
                                    <span>Corner / Prime Plots</span>
                                </div>
                            @elseif($colony->project_type === 'built_houses')
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-purple-500 shrink-0"></span>
                                    <span>Villas & Duplex</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500 shrink-0"></span>
                                    <span>Row Houses</span>
                                </div>
                            @elseif($colony->project_type === 'multistorey_apartments')
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500 shrink-0"></span>
                                    <span>Apartment Towers</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-purple-500 shrink-0"></span>
                                    <span>High-Rise Units</span>
                                </div>
                            @else
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500 shrink-0"></span>
                                    <span>Residential Plots</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-purple-500 shrink-0"></span>
                                    <span>Villas & Flats</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-500 shrink-0"></span>
                                <span>Commercial Zone</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                                <span>Green Parks & Campus</span>
                            </div>
                        </div>

                        <!-- Dynamic Facilities from Amenities -->
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500 font-semibold">
                            @foreach(array_slice($amenitiesList, 0, 5) as $fam)
                                <span><i class="fas {{ \App\Models\RoomOption::getIcon('colony_amenity', $fam) }} text-emerald-600 mr-1"></i> {{ $fam }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                @if($colony->master_layout_url)
                    <button type="button" onclick="openMasterLayoutModal()" class="w-full mt-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
                        <span>View Interactive Layout</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </button>
                @else
                    <a href="{{ $colony->whatsapp_link }}" target="_blank" class="w-full mt-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
                        <i class="fab fa-whatsapp"></i>
                        <span>Get Layout on WhatsApp</span>
                    </a>
                @endif
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- 4. Middle 4-Card Grid (Gallery, Amenities, Approvals, Connectivity) -->
        <!-- ========================================================================= -->
        <div class="middle-four-grid">
            
            <!-- Box 1: Project Gallery & Video (Dynamic) -->
            <div class="c-card p-5 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-3">Project Gallery & Video</h3>
                    
                    <!-- Main Thumbnail -->
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 mb-2 group cursor-pointer" onclick="{{ $hasVideo ? "openVideoModal('{$videoEmbedUrl}')" : "openImageLightbox('{$galleryUrls[0]}')" }}" style="height: 130px;">
                        <img src="{{ $galleryUrls[0] ?? $colony->cover_image_url }}" alt="Gallery main" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @if($hasVideo)
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <div class="h-9 w-9 rounded-full bg-white/90 text-emerald-600 flex items-center justify-center text-xs shadow-lg pl-0.5">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                            <span class="absolute bottom-2 left-2 text-[10px] font-bold text-white bg-black/60 px-2 py-0.5 rounded-md">
                                Project Video
                            </span>
                        @endif
                    </div>

                    <!-- Sub-thumbnails -->
                    <div class="grid grid-cols-4 gap-1.5">
                        @foreach(array_slice($galleryUrls, 0, 4) as $idx => $thumb)
                            <div class="relative h-14 rounded-lg overflow-hidden border border-slate-200 cursor-pointer group" onclick="openImageLightbox('{{ $thumb }}')">
                                <img src="{{ $thumb }}" alt="thumb" class="w-full h-full object-cover group-hover:scale-110 transition">
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="button" onclick="openImageLightbox('{{ $galleryUrls[0] }}')" class="text-left text-xs font-extrabold text-emerald-600 hover:text-emerald-700 mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span>View All Photos & Videos</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </button>
            </div>

            <!-- Box 2: Amenities (100% Dynamic from DB amenities array) -->
            <div class="c-card p-5 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-3">Amenities</h3>
                    <div class="grid grid-cols-4 gap-1.5 text-center">
                        @foreach(array_slice($amenitiesList, 0, 12) as $amItem)
                            <div class="p-1.5 rounded-xl bg-slate-50 border border-slate-100 hover:border-emerald-200 transition" title="{{ $amItem }}">
                                <i class="fas {{ \App\Models\RoomOption::getIcon('colony_amenity', $amItem) }} text-emerald-600 text-xs"></i>
                                <span class="text-[9px] font-bold text-slate-700 block mt-0.5 leading-tight line-clamp-1">{{ $amItem }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-[10px] text-slate-400 font-bold mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span>100% Gated Township Amenities</span>
                    <i class="fas fa-circle-check text-emerald-500"></i>
                </div>
            </div>

            <!-- Box 3: Project Approvals & Legal (100% Dynamic from DB) -->
            <div class="c-card p-5 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-3">Project Approvals & Legal</h3>
                    <div class="space-y-1.5">
                        <!-- RERA -->
                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-extrabold text-slate-900 block leading-tight">RERA Registered</span>
                                <span class="text-[9px] text-slate-500 block">
                                    {{ $colony->rera_approved ? ($colony->rera_number ?: 'Approved Status') : 'Registration Applied' }}
                                </span>
                            </div>
                            <i class="fas fa-check-circle {{ $colony->rera_approved ? 'text-emerald-500' : 'text-slate-400' }} text-sm shrink-0"></i>
                        </div>

                        <!-- Layout Approval -->
                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-extrabold text-slate-900 block leading-tight">Layout Approval</span>
                                <span class="text-[9px] text-slate-500 block">
                                    {{ $colony->tncp_approved ? 'T&CP Approved' : 'Sanctioned Colony Layout' }}
                                </span>
                            </div>
                            <i class="fas fa-check-circle {{ $colony->tncp_approved ? 'text-emerald-500' : 'text-slate-400' }} text-sm shrink-0"></i>
                        </div>

                        <!-- Development Authority -->
                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-extrabold text-slate-900 block leading-tight">Development Authority</span>
                                <span class="text-[9px] text-slate-500 block">{{ $colony->city }} Municipal Authority</span>
                            </div>
                            <i class="fas fa-check-circle text-emerald-500 text-sm shrink-0"></i>
                        </div>

                        <!-- Bank Finance -->
                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-extrabold text-slate-900 block leading-tight">Bank Finance</span>
                                <span class="text-[9px] text-slate-500 block">
                                    {{ $colony->bank_approved ? ($colony->approved_banks ?: 'SBI, HDFC Available') : 'Bank Loan Assistance' }}
                                </span>
                            </div>
                            <i class="fas fa-check-circle {{ $colony->bank_approved ? 'text-emerald-500' : 'text-slate-400' }} text-sm shrink-0"></i>
                        </div>

                        <!-- Possession -->
                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-extrabold text-slate-900 block leading-tight">Possession</span>
                                <span class="text-[9px] text-slate-500 block">
                                    {{ $colony->possession_date ?: ($colony->possession_status ? ucfirst(str_replace('_', ' ', $colony->possession_status)) : 'Ready to Move / Ongoing') }}
                                </span>
                            </div>
                            <i class="fas fa-check-circle text-emerald-500 text-sm shrink-0"></i>
                        </div>
                    </div>
                </div>

                <div class="text-[10px] text-emerald-700 font-bold mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span>100% Legal & Clean Registry</span>
                    <i class="fas fa-shield-check text-emerald-600"></i>
                </div>
            </div>

            <!-- Box 4: Location & Connectivity (Leaflet Map + Dynamic Distances) -->
            <div class="c-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-extrabold text-slate-900">Location & Connectivity</h3>
                        <a href="{{ $dirUrl }}" target="_blank" class="text-[10px] font-extrabold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                            <i class="fas fa-diamond-turn-right"></i> Directions
                        </a>
                    </div>
                    
                    <!-- Leaflet Map Container -->
                    <div class="relative w-full rounded-xl overflow-hidden border border-slate-200 mb-2.5 bg-slate-100" style="height: 120px;">
                        <div id="colonyMap" class="w-full h-full" style="z-index: 1;"></div>
                    </div>

                    <!-- Nearby Distances List based on Colony Data -->
                    <div class="space-y-1.5 text-[11px] font-semibold text-slate-600">
                        @php
                            $nearbyItems = is_array($colony->nearby_places) ? $colony->nearby_places : [];
                        @endphp
                        @if(!empty($nearbyItems))
                            @foreach(array_slice($nearbyItems, 0, 5) as $np)
                                @php
                                    $cat = strtolower($np['category'] ?? '');
                                    $npIcon = match(true) {
                                        str_contains($cat, 'school') || str_contains($cat, 'college') => 'fa-graduation-cap text-indigo-500',
                                        str_contains($cat, 'hospital') => 'fa-hospital text-rose-500',
                                        str_contains($cat, 'metro') => 'fa-train-subway text-blue-500',
                                        str_contains($cat, 'railway') || str_contains($cat, 'station') => 'fa-train text-purple-500',
                                        str_contains($cat, 'airport') => 'fa-plane-departure text-sky-500',
                                        str_contains($cat, 'highway') || str_contains($cat, 'road') => 'fa-road text-amber-500',
                                        str_contains($cat, 'mall') || str_contains($cat, 'market') => 'fa-bag-shopping text-emerald-500',
                                        default => 'fa-location-dot text-slate-400',
                                    };
                                @endphp
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1.5 truncate max-w-[140px]" title="{{ $np['name'] ?? '' }}">
                                        <i class="fas {{ $npIcon }} text-[10px] shrink-0"></i>
                                        <span class="truncate">{{ $np['name'] ?? ($np['category'] ?? 'Landmark') }}</span>
                                    </span>
                                    <strong class="text-slate-900 font-extrabold shrink-0">{{ $np['distance'] ?? 'Nearby' }}</strong>
                                </div>
                            @endforeach
                        @else
                            @if($colony->landmark)
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1.5"><i class="fas fa-map-pin text-rose-500 text-[10px]"></i> Key Landmark</span>
                                    <strong class="text-slate-900 font-extrabold truncate max-w-[130px]" title="{{ $colony->landmark }}">{{ $colony->landmark }}</strong>
                                </div>
                            @endif
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-1.5"><i class="fas fa-road text-amber-500 text-[10px]"></i> Location Road</span>
                                <strong class="text-slate-900 font-extrabold truncate max-w-[130px]">{{ $colony->address ?: $colony->city }}</strong>
                            </div>
                            @if($colony->sub_locality || $colony->locality)
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1.5"><i class="fas fa-map-location-dot text-indigo-500 text-[10px]"></i> Area / Locality</span>
                                    <strong class="text-slate-900 font-extrabold truncate max-w-[130px]">{{ $colony->sub_locality ?: $colony->locality }}</strong>
                                </div>
                            @endif
                            @if($colony->pincode)
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1.5"><i class="fas fa-signs-post text-slate-400 text-[10px]"></i> PIN Code</span>
                                    <strong class="text-slate-900 font-extrabold">{{ $colony->pincode }}</strong>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                <a href="{{ $dirUrl }}" target="_blank" class="w-full mt-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-[11px] text-center transition flex items-center justify-center gap-1.5">
                    <i class="fas fa-location-arrow text-emerald-400 text-[10px]"></i>
                    <span>Get Directions</span>
                </a>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- 5. Bottom Row: Developer, Inline Enquiry, FAQs -->
        <!-- ========================================================================= -->
        <div class="bottom-three-grid">
            
            <!-- Left: About Developer / Colonizer (100% Dynamic from DB) -->
            <div class="c-card p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-3">About Developer / Colonizer</h3>
                    
                    <div class="flex items-center gap-3 mb-3">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center p-1.5 overflow-hidden shrink-0">
                            @if($colony->developer_logo_url)
                                <img src="{{ $colony->developer_logo_url }}" alt="{{ $developerDisplayName }}" class="max-w-full max-h-full object-contain">
                            @else
                                <i class="fas fa-building text-emerald-600 text-xl"></i>
                            @endif
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900 leading-tight">
                                {{ $developerDisplayName }}
                            </h4>
                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-blue-600 mt-0.5">
                                <i class="fas fa-certificate"></i> Verified Colonizer
                            </span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $colony->description ? \Illuminate\Support\Str::limit(strip_tags($colony->description), 140) : 'Building Better Tomorrows with transparent registry, state-of-the-art campus development, and timely possession.' }}
                    </p>

                    <div class="flex items-center gap-4 mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-slate-700">
                        <div>
                            <strong class="text-slate-900 block font-black">{{ $colony->city }}</strong>
                            <span class="text-[10px] text-slate-400 font-semibold">Development Hub</span>
                        </div>
                        <div class="h-6 w-px bg-slate-200"></div>
                        <div>
                            <strong class="text-slate-900 block font-black">{{ $colony->type_label }}</strong>
                            <span class="text-[10px] text-slate-400 font-semibold">Specialization</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 mt-5">
                    @if($colony->contact_phone || $colony->developer_phone)
                        <a href="tel:{{ $colony->contact_phone ?: $colony->developer_phone }}" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs flex items-center justify-center gap-2 transition">
                            <i class="fas fa-phone text-[10px]"></i>
                            <span>Call Colonizer</span>
                        </a>
                    @endif
                    <a href="{{ $colony->whatsapp_link }}" target="_blank" class="w-full py-2.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-300 font-extrabold text-xs flex items-center justify-center gap-2 transition">
                        <i class="fab fa-whatsapp text-emerald-600 text-sm"></i>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Center: Inline Enquiry Form -->
            <div class="c-card p-5 sm:p-6">
                <div>
                    <h3 class="text-base sm:text-lg font-black text-slate-900">Enquire About {{ $colony->name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Get the best offers, latest availability and brochure instantly.</p>
                </div>

                <form action="{{ route('colonies.enquire', $colony->id) }}" method="POST" onsubmit="handleInlineLeadSubmit(event, this)" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="intent" value="inline_enquiry">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required placeholder="Enter your name" value="{{ Auth::user()?->name }}" class="w-full rounded-xl border-slate-200 text-xs py-2 px-3 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Mobile Number <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400 font-bold text-xs">+91</span>
                                <input type="tel" name="phone" required pattern="[6-9][0-9]{9}" maxlength="10" placeholder="98XXXXXXXX" value="{{ Auth::user()?->phone }}" class="w-full pl-11 rounded-xl border-slate-200 text-xs py-2 px-3 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Interested In <span class="text-rose-500">*</span></label>
                            <select name="preferred_unit" class="w-full rounded-xl border-slate-200 text-xs py-2 px-3 focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                                @if(count($unitConfigs) > 0)
                                    @foreach($unitConfigs as $uc)
                                        <option value="{{ $uc['name'] ?? $uc['type'] }}">{{ $uc['name'] ?? $uc['type'] }}</option>
                                    @endforeach
                                @else
                                    <option value="{{ $colony->name }} Plot">{{ $colony->type_label }}</option>
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Budget Range</label>
                            <select name="budget" class="w-full rounded-xl border-slate-200 text-xs py-2 px-3 focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                                <option value="Under ₹25L">Under ₹25L</option>
                                <option value="₹25L - ₹40L">₹25L - ₹40L</option>
                                <option value="₹40L - ₹65L">₹40L - ₹65L</option>
                                <option value="₹65L - ₹1 Cr">₹65L - ₹1 Cr</option>
                                <option value="₹1 Cr+">₹1 Cr+</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Message (Optional)</label>
                        <input type="text" name="message" placeholder="Tell us what you are looking for..." class="w-full rounded-xl border-slate-200 text-xs py-2 px-3 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-center gap-2.5">
                        <button type="button" onclick="openBrochureModal('site_visit')" class="w-full sm:w-1/2 py-2.5 rounded-xl border border-purple-300 text-purple-700 hover:bg-purple-50 font-extrabold text-xs transition flex items-center justify-center gap-1.5">
                            <i class="fas fa-calendar-check text-[11px]"></i>
                            <span>Book Site Visit</span>
                        </button>

                        <button type="submit" class="w-full sm:w-1/2 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-1.5">
                            <span>Submit Enquiry</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Frequently Asked Questions (Dynamic for this colony) -->
            <div class="c-card bottom-faq-card p-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-extrabold text-slate-900">Frequently Asked Questions</h3>
                    <span class="text-[10px] font-bold text-emerald-600">Buyer Guide</span>
                </div>

                <div class="space-y-2.5" id="faqContainer">
                    <!-- FAQ 1 -->
                    <div class="rounded-2xl border border-slate-200 overflow-hidden">
                        <button type="button" onclick="toggleFaq(this)" class="w-full text-left p-3 text-xs font-extrabold text-slate-900 flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition">
                            <span>What unit types are available in {{ $colony->name }}?</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform"></i>
                        </button>
                        <div class="p-3 text-xs text-slate-600 leading-relaxed border-t border-slate-100 hidden bg-white">
                            {{ $colony->name }} offers {{ count($unitConfigs) > 0 ? implode(', ', $filterTypes->toArray()) : $colony->type_label }} with planned infrastructure and immediate registry.
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="rounded-2xl border border-slate-200 overflow-hidden">
                        <button type="button" onclick="toggleFaq(this)" class="w-full text-left p-3 text-xs font-extrabold text-slate-900 flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition">
                            <span>Can I construct my own house?</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform"></i>
                        </button>
                        <div class="p-3 text-xs text-slate-600 leading-relaxed border-t border-slate-100 hidden bg-white">
                            Yes, buyers have full ownership to build their custom home adhering to {{ $colony->city }} town planning setback and height guidelines.
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="rounded-2xl border border-slate-200 overflow-hidden">
                        <button type="button" onclick="toggleFaq(this)" class="w-full text-left p-3 text-xs font-extrabold text-slate-900 flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition">
                            <span>Is bank home loan available?</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform"></i>
                        </button>
                        <div class="p-3 text-xs text-slate-600 leading-relaxed border-t border-slate-100 hidden bg-white">
                            {{ $colony->bank_approved ? 'Yes, up to 75%-80% loans are approved by leading banks including ' . ($colony->approved_banks ?: 'SBI, HDFC, ICICI') . '.' : 'Yes, home loan assistance is provided through authorized bank partners.' }}
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="rounded-2xl border border-slate-200 overflow-hidden">
                        <button type="button" onclick="toggleFaq(this)" class="w-full text-left p-3 text-xs font-extrabold text-slate-900 flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition">
                            <span>What legal approvals are verified?</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform"></i>
                        </button>
                        <div class="p-3 text-xs text-slate-600 leading-relaxed border-t border-slate-100 hidden bg-white">
                            The township is verified with {{ $colony->tncp_approved ? 'T&CP sanctioned layout,' : '' }} {{ $colony->rera_approved ? 'RERA registration (' . ($colony->rera_number ?: 'Approved') . '),' : '' }} and clear title registry.
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ========================================================================= --}}
        {{-- 5.5 Authorized Channel Partners & Multiple Brokers ($colony->activeBrokers) --}}
        {{-- ========================================================================= --}}
        @if($brokerModuleEnabled && $colony->activeBrokers && $colony->activeBrokers->count() > 0)
            <div class="c-card p-6 mt-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 text-xs">
                                <i class="fas fa-handshake"></i>
                            </span>
                            <h2 class="text-base sm:text-lg font-black text-slate-900">Authorized Channel Partners & Brokers</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 ml-9">Official certified real estate advisors for site visits, inventory booking and registry assistance in {{ $colony->name }}.</p>
                    </div>
                    <span class="text-xs font-bold text-slate-400">
                        {{ $colony->activeBrokers->count() }} Authorized {{ Str::plural('Partner', $colony->activeBrokers->count()) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($colony->activeBrokers as $broker)
                        @php
                            $bAgency = $broker->agency_name ?: ($broker->name . ' Real Estate');
                            $bPhone = preg_replace('/\D+/', '', (string)($broker->phone ?? ''));
                            $bWaPhone = strlen($bPhone) === 10 ? '91' . $bPhone : $bPhone;
                            $siteBrand = \App\Models\Setting::get('website_name', config('app.name', 'Property Marketplace'));
                            $bWaMsg = "Namaste {$broker->name} ji, I saw {$colony->name} on {$siteBrand}. Please share plot inventory & price details: " . route('colonies.show', $colony->slug);
                            $bWaUrl = "https://wa.me/{$bWaPhone}?text=" . rawurlencode($bWaMsg);
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-lg transition flex flex-col justify-between group">
                            <div>
                                <div class="flex items-start gap-3 mb-3">
                                    <div class="relative w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-black text-base shrink-0 overflow-hidden shadow-xs">
                                        @if($broker->avatar)
                                            <img src="{{ asset('storage/' . $broker->avatar) }}" alt="{{ $bAgency }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($bAgency, 0, 1)) }}
                                        @endif
                                        <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 bg-emerald-500 text-white rounded-full flex items-center justify-center text-[8px] ring-2 ring-white">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-xs font-black text-slate-900 truncate group-hover:text-indigo-600 transition" title="{{ $bAgency }}">
                                            {{ $bAgency }}
                                        </h4>
                                        <p class="text-[11px] text-slate-500 font-semibold truncate">{{ $broker->name }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="inline-flex items-center gap-1 text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fas fa-certificate text-[8px]"></i> {{ $broker->pivot->designation ?? 'Authorized Partner' }}
                                            </span>
                                            @if($broker->broker_rating)
                                                <span class="text-[10px] font-black text-amber-500 flex items-center gap-0.5">
                                                    <i class="fas fa-star text-[9px]"></i> {{ number_format($broker->broker_rating, 1) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($broker->broker_license)
                                    <p class="text-[10px] text-slate-400 font-semibold mb-3">
                                        <i class="fas fa-id-badge mr-1"></i> RERA: {{ $broker->broker_license }}
                                    </p>
                                @endif
                            </div>

                            <div class="space-y-2 pt-3 border-t border-slate-100">
                                <div class="grid grid-cols-2 gap-2">
                                    @if(!empty($bPhone))
                                        <a href="{{ $bWaUrl }}" target="_blank" rel="noopener" class="py-2 px-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-extrabold text-center transition flex items-center justify-center gap-1 shadow-xs">
                                            <i class="fab fa-whatsapp text-xs"></i>
                                            <span>WhatsApp</span>
                                        </a>
                                        <a href="tel:{{ $bPhone }}" class="py-2 px-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-bold text-center transition flex items-center justify-center gap-1">
                                            <i class="fas fa-phone-alt text-[10px] text-emerald-600"></i>
                                            <span>Call</span>
                                        </a>
                                    @else
                                        <button type="button" onclick="openBrochureModal('enquiry', '', '{{ $broker->id }}', '{{ addslashes($bAgency) }}')" class="col-span-2 py-2 rounded-xl bg-indigo-600 text-white text-[11px] font-extrabold text-center">
                                            Enquire with Broker
                                        </button>
                                    @endif
                                </div>
                                @if(\App\Models\Setting::isBrokerModuleEnabled())
                                <a href="{{ route('agency.show', $broker->id) }}" class="block text-center text-[10px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline pt-0.5">
                                    View Full Agency Profile & Listings →
                                </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- 6. Live Units & Properties in this Colony ($societyRooms)                --}}
        {{-- ========================================================================= --}}
        <div class="c-card p-6 mt-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 text-sm">
                            <i class="fas fa-building-circle-check"></i>
                        </span>
                        <h2 class="text-base sm:text-lg font-black text-slate-900">Live Properties in {{ $colony->name }}</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 ml-10">Real-world verified resale plots, apartments, villas, and rentals listed by verified owners{{ $brokerModuleEnabled ? ' and channel partners' : '' }}.</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    @auth
                        @if(auth()->user()->isBroker())
                            @if(\App\Models\Setting::isBrokerModuleEnabled() && \App\Models\Setting::areNewListingsEnabled())
                            <a href="{{ route('agent.rooms.create', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-xs transition">
                                <i class="fas fa-plus"></i> List Unit Here
                            </a>
                            @endif
                        @else
                            @if(\App\Models\Setting::isOwnerModuleEnabled() && \App\Models\Setting::areNewListingsEnabled())
                            <a href="{{ route('owner.rooms.create', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-xs transition">
                                <i class="fas fa-plus"></i> List Unit Here
                            </a>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs shadow-xs transition">
                            <i class="fas fa-plus"></i> List Unit Here
                        </a>
                    @endauth
                    @if(isset($societyRooms) && $societyRooms->count() > 0)
                        <a href="{{ route('rooms.index', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-1 text-xs font-black text-slate-700 hover:text-emerald-700 bg-slate-100 hover:bg-slate-200 px-3 py-2 rounded-xl transition">
                            <span>View All ({{ $societyRoomsCount ?? $societyRooms->count() }})</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    @endif
                </div>
            </div>

            @if(isset($societyRooms) && $societyRooms->count() > 0)
                {{-- Purpose Quick Filter Tabs --}}
                <div class="flex items-center gap-2 mb-4 overflow-x-auto hide-scrollbar pb-1" id="societyRoomTabs">
                    <button type="button" onclick="filterSocietyUnits('all', this)" class="society-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-emerald-600 text-white shadow-xs">
                        All Units ({{ $societyRooms->count() }})
                    </button>
                    @if(isset($sellRooms) && $sellRooms->count() > 0)
                        <button type="button" onclick="filterSocietyUnits('sell', this)" class="society-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 hover:bg-slate-200 text-slate-700">
                            🏷️ For Sale ({{ $sellRooms->count() }})
                        </button>
                    @endif
                    @if(isset($rentRooms) && $rentRooms->count() > 0)
                        <button type="button" onclick="filterSocietyUnits('rent', this)" class="society-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 hover:bg-slate-200 text-slate-700">
                            🔑 For Rent ({{ $rentRooms->count() }})
                        </button>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4" id="societyRoomsGrid">
                    @foreach($societyRooms as $sRoom)
                        <div class="society-unit-card bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition group flex flex-col justify-between" data-purpose="{{ $sRoom->purpose ?? 'rent' }}">
                            <div>
                                <div class="relative h-40 bg-slate-100 overflow-hidden">
                                    <img src="{{ $sRoom->photo_url ?: asset('assets/images/default-room.svg') }}" alt="{{ $sRoom->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('assets/images/default-room.svg') }}';">
                                    <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1">
                                        @if($sRoom->isForSell())
                                            <span class="px-2 py-0.5 rounded-md bg-purple-600 text-white font-black text-[10px] uppercase shadow-xs">For Sale</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md bg-emerald-600 text-white font-black text-[10px] uppercase shadow-xs">For Rent</span>
                                        @endif
                                        @if($sRoom->roomTypeOption)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-900/80 backdrop-blur-xs text-white font-bold text-[10px]">{{ $sRoom->roomTypeOption->label }}</span>
                                        @endif
                                    </div>
                                    <div class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-slate-900/90 backdrop-blur-xs text-white text-xs font-black shadow-md">
                                        {{ $sRoom->isForSell() ? $sRoom->displayPrice() : '₹' . number_format($sRoom->rent) . '/mo' }}
                                    </div>
                                </div>
                                <div class="p-3.5">
                                    <h3 class="text-xs font-extrabold text-slate-900 line-clamp-1 group-hover:text-emerald-700 transition">
                                        <a href="{{ route('rooms.show', $sRoom->slug ?: $sRoom->id) }}">{{ $sRoom->title }}</a>
                                    </h3>
                                    <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-1 font-semibold">
                                        @if($sRoom->area_sqft)
                                            <span><i class="fas fa-vector-square mr-1 text-slate-400"></i>{{ number_format($sRoom->area_sqft) }} sqft</span>
                                        @endif
                                        @if($sRoom->furnishingOption)
                                            <span>• {{ $sRoom->furnishingOption->label }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="px-3.5 pb-3 pt-1 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-500">
                                    {{ $brokerModuleEnabled && $sRoom->listing_type === 'broker' ? 'Channel Partner' : 'Direct Owner' }}
                                </span>
                                <a href="{{ route('rooms.show', $sRoom->slug ?: $sRoom->id) }}" class="inline-flex items-center gap-1 text-[11px] font-black text-emerald-600 hover:text-emerald-700">
                                    <span>View Details</span>
                                    <i class="fas fa-arrow-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Helpful Empty State --}}
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl mx-auto mb-3 shadow-xs">
                        <i class="fas fa-house-chimney-medical"></i>
                    </div>
                    <h3 class="text-sm font-black text-slate-800">Be the first to list a property in {{ $colony->name }}!</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Are you a property owner or investor{{ $brokerModuleEnabled ? ' or authorized broker' : '' }} with plots or flats here? Connect your property to this township to gain verified visibility.</p>
                    <div class="mt-4">
                        @if(\App\Models\Setting::areNewListingsEnabled())
                            @auth
                                @if(auth()->user()->isBroker())
                                    <a href="{{ route('agent.rooms.create', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md transition">
                                        <i class="fas fa-plus"></i> List Your Unit in this Colony
                                    </a>
                                @else
                                    <a href="{{ route('owner.rooms.create', ['colony_id' => $colony->id]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md transition">
                                        <i class="fas fa-plus"></i> List Your Unit in this Colony
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md transition">
                                    <i class="fas fa-arrow-right-to-bracket"></i> Login to List Property in this Colony
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @push('scripts')
        <script>
        function filterSocietyUnits(purpose, btn) {
            document.querySelectorAll('.society-filter-btn').forEach(b => {
                b.classList.remove('bg-emerald-600', 'text-white', 'shadow-xs');
                b.classList.add('bg-slate-100', 'text-slate-700');
            });
            if (btn) {
                btn.classList.add('bg-emerald-600', 'text-white', 'shadow-xs');
                btn.classList.remove('bg-slate-100', 'text-slate-700');
            }
            document.querySelectorAll('.society-unit-card').forEach(card => {
                if (purpose === 'all' || card.getAttribute('data-purpose') === purpose) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        </script>
        @endpush

        {{-- ========================================================================= --}}
        {{-- 7. Similar Townships & Colonies nearby ($similarColonies)                --}}
        {{-- ========================================================================= --}}
        @if(isset($similarColonies) && $similarColonies->count() > 0)
            <div class="c-card p-6 mt-5">
                <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900">Similar Townships in {{ $colony->city }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Explore other gated residential campuses and plotted developments nearby.</p>
                    </div>
                    <a href="{{ route('colonies.index', ['city' => $colony->city]) }}" class="text-xs font-black text-emerald-700 hover:text-emerald-800">
                        View All in {{ $colony->city }} →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($similarColonies as $simCol)
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md transition group flex flex-col justify-between">
                            <div>
                                <div class="relative h-32 bg-slate-100 overflow-hidden">
                                    <img src="{{ $simCol->cover_image_url ?: asset('images/default-colony.jpg') }}" alt="{{ $simCol->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                                    @if($simCol->rera_approved)
                                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-emerald-600/90 text-white font-black text-[9px] uppercase shadow-xs">
                                            <i class="fas fa-check-circle mr-0.5"></i> RERA
                                        </span>
                                    @endif
                                </div>
                                <div class="p-3">
                                    <h3 class="text-xs font-extrabold text-slate-900 line-clamp-1 group-hover:text-emerald-700 transition">
                                        <a href="{{ route('colonies.show', $simCol->slug) }}">{{ $simCol->name }}</a>
                                    </h3>
                                    <p class="text-[10px] text-slate-500 mt-0.5 truncate">{{ $simCol->address ?: $simCol->city }}</p>
                                    <p class="text-xs font-black text-slate-900 mt-2">{{ $simCol->formatted_price_range }}</p>
                                </div>
                            </div>
                            <div class="p-3 pt-1 border-t border-slate-100">
                                <a href="{{ route('colonies.show', $simCol->slug) }}" class="w-full py-1.5 rounded-xl bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 text-center text-[11px] font-bold transition flex items-center justify-center gap-1">
                                    <span>Explore Naksha</span>
                                    <i class="fas fa-arrow-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    <!-- ========================================================================= -->
    <!-- Sticky Bottom Bar on Mobile -->
    <!-- ========================================================================= -->
    <div class="sticky-bottom-bar lg:hidden p-3 px-4 flex items-center justify-between gap-3">
        <div>
            <span class="text-[10px] text-slate-500 font-bold block leading-tight">Starting From</span>
            <span class="text-sm font-black text-slate-900">{{ $minPriceStr }}</span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openBrochureModal('brochure_mobile')" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2.5 text-xs font-extrabold text-white shadow-md">
                <i class="fas fa-file-pdf"></i> Brochure
            </button>
            <a href="{{ $colony->whatsapp_link }}" target="_blank" class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-emerald-500 text-white text-lg shadow-md">
                <i class="fab fa-whatsapp"></i>
            </a>
            @if($colony->contact_phone || $colony->developer_phone)
                <a href="tel:{{ $colony->contact_phone ?: $colony->developer_phone }}" class="inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 bg-white text-slate-700 text-base shadow-sm">
                    <i class="fas fa-phone"></i>
                </a>
            @endif
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: Fullscreen Master Layout (Naksha Zoom) -->
<!-- ========================================================================= -->
@if($colony->master_layout_url)
<div id="masterLayoutModal" class="fixed inset-0 z-[2500] hidden items-center justify-center bg-slate-900/90 backdrop-blur-md p-2 sm:p-4">
    <div class="relative w-full h-full max-w-6xl max-h-[92vh] flex flex-col bg-slate-900 rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
        <div class="p-4 bg-slate-900/95 border-b border-slate-800 flex items-center justify-between text-white shrink-0">
            <div>
                <h3 class="font-black text-sm sm:text-base">{{ $colony->name }} - Master Plan & Naksha</h3>
                <p class="text-[11px] text-slate-400">Pinch or scroll to zoom plot numbering and road measurements</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openBrochureModal('hd_naksha')" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white transition">
                    <i class="fas fa-download text-[10px]"></i> Download HD
                </button>
                <button type="button" onclick="closeMasterLayoutModal()" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 flex items-center justify-center text-sm">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-auto p-2 sm:p-4 flex items-center justify-center bg-slate-900/50">
            <img id="modalNakshaImg" src="{{ $colony->master_layout_url }}" alt="Master Layout" class="max-w-full max-h-full object-contain cursor-grab">
        </div>
    </div>
</div>
@endif

<!-- ========================================================================= -->
<!-- MODAL: Video Walkthrough -->
<!-- ========================================================================= -->
<div id="videoModal" class="fixed inset-0 z-[2600] hidden items-center justify-center bg-slate-900/90 backdrop-blur-md p-3 sm:p-6" onclick="closeVideoModal()">
    <div class="relative w-full max-w-4xl bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800 aspect-video" onclick="event.stopPropagation()">
        <button type="button" onclick="closeVideoModal()" class="absolute top-4 right-4 z-20 h-9 w-9 rounded-full bg-slate-900/80 text-white hover:bg-slate-800 flex items-center justify-center text-sm backdrop-blur-sm border border-white/20">
            <i class="fas fa-xmark"></i>
        </button>
        <iframe id="videoIframe" src="" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: Simple Lightbox for Gallery Photos -->
<!-- ========================================================================= -->
<div id="imageLightboxModal" class="fixed inset-0 z-[2700] hidden items-center justify-center bg-black/90 p-4" onclick="closeImageLightbox()">
    <button type="button" class="absolute top-4 right-4 text-white text-2xl" onclick="closeImageLightbox()">
        <i class="fas fa-xmark"></i>
    </button>
    <img id="lightboxImg" src="" class="max-w-full max-h-[90vh] object-contain rounded-2xl">
</div>

<!-- ========================================================================= -->
<!-- MODAL: Lead Engine (Download Brochure / Site Visit / WhatsApp Quote) -->
<!-- ========================================================================= -->
<div id="brochureModal" class="fixed inset-0 z-[2600] hidden items-center justify-center bg-slate-900/75 backdrop-blur-sm p-4">
    <div class="relative w-full max-w-md bg-white rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-200">
        <button type="button" onclick="closeBrochureModal()" class="absolute top-5 right-5 h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-sm">
            <i class="fas fa-xmark"></i>
        </button>

        <div class="text-center mb-5">
            <div class="h-12 w-12 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-3">
                <i class="fas fa-file-pdf"></i>
            </div>
            <h3 class="text-lg font-black text-slate-900" id="brochureModalTitle">Get {{ $colony->name }} Details</h3>
            <p class="text-xs text-slate-500 mt-1">Enter your details to instantly unlock the official Naksha, pricing & brochure PDF.</p>
        </div>

        <form id="colonyLeadForm" method="POST" action="{{ route('colonies.enquire', $colony->id) }}" onsubmit="handleLeadSubmit(event)">
            @csrf
            <input type="hidden" name="intent" id="leadIntent" value="brochure">
            <input type="hidden" name="preferred_unit" id="leadPreferredUnit" value="">
            @if($brokerModuleEnabled)<input type="hidden" name="broker_id" id="leadBrokerId" value="">@endif

            <div class="space-y-3 text-left text-xs font-bold">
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
                    <label class="block text-slate-700 mb-1">Interested Unit / Configuration</label>
                    <input type="text" name="preferred_unit_display" id="leadUnitDisplay" placeholder="e.g. Plot, Villa, Commercial..." class="w-full rounded-xl border-slate-200 text-xs font-semibold py-2.5 focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div class="pt-2">
                    <button type="submit" id="leadSubmitBtn" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black py-3 text-xs shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fab fa-whatsapp text-sm"></i>
                        <span>Get Instant Details on WhatsApp</span>
                    </button>
                    <p class="text-[10px] text-center text-slate-400 mt-2">
                        <i class="fas fa-lock mr-1"></i> Verified Direct Colonizer Contact. Zero spam guaranteed.
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
// Leaflet Map Initialization
document.addEventListener('DOMContentLoaded', function() {
    const colonyMapElem = document.getElementById('colonyMap');
    if (!colonyMapElem) return;

    const lat = {{ $lat }};
    const lng = {{ $lng }};

    try {
        const map = L.map('colonyMap', {
            scrollWheelZoom: false
        }).setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>'
        }).addTo(map);

        const colonyPin = L.divIcon({
            html: '<div style="background:#059669;color:#fff;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 25px -5px rgba(5,150,105,0.6);border:3px solid #fff;font-size:14px;"><i class="fas fa-location-dot"></i></div>',
            className: 'custom-colony-pin',
            iconSize: [34, 34],
            iconAnchor: [17, 17]
        });

        const popupHtml = `
            <div style="font-family:inherit;min-width:180px;padding:2px;">
                <h4 style="font-weight:800;font-size:12px;color:#0f172a;margin:0 0 2px 0;">{{ addslashes($colony->name) }}</h4>
                <p style="font-size:10px;color:#64748b;margin:0 0 6px 0;line-height:1.3;">{{ addslashes($colony->address ?: $colony->city) }}</p>
                <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}" target="_blank" style="display:inline-flex;align-items:center;gap:4px;background:#059669;color:#fff;font-size:10px;font-weight:700;padding:4px 10px;border-radius:6px;text-decoration:none;">
                    <i class="fas fa-diamond-turn-right"></i> Navigate
                </a>
            </div>
        `;

        L.marker([lat, lng], { icon: colonyPin }).addTo(map)
            .bindPopup(popupHtml);

        setTimeout(() => {
            map.invalidateSize();
        }, 300);
    } catch (e) {
        console.error("Leaflet map initialization error:", e);
    }
});

// Interactive "What are you looking for?" Filter functionality
function filterInventory(type, btn) {
    document.querySelectorAll('.intent-btn').forEach(b => {
        b.classList.remove('bg-emerald-600', 'text-white', 'border-emerald-600', 'shadow-sm');
        b.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
    });
    btn.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
    btn.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600', 'shadow-sm');

    const cards = document.querySelectorAll('.inventory-card');
    cards.forEach(card => {
        const cardType = card.getAttribute('data-unit-type');
        if (type === 'all' || !cardType || cardType === type) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Master Layout Fullscreen Modal
function openMasterLayoutModal() {
    const modal = document.getElementById('masterLayoutModal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeMasterLayoutModal() {
    const modal = document.getElementById('masterLayoutModal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

// Video Modal
function openVideoModal(url) {
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('videoIframe');
    iframe.src = url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeVideoModal() {
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('videoIframe');
    iframe.src = '';
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

// Image Lightbox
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

// Brochure / Site Visit Modal
function openBrochureModal(intent = 'brochure', preferredUnit = '', brokerId = '', brokerName = '') {
    document.getElementById('leadIntent').value = intent;
    document.getElementById('leadPreferredUnit').value = preferredUnit;
    const brokerInput = document.getElementById('leadBrokerId');
    if (brokerInput) brokerInput.value = brokerId || '';
    if (preferredUnit) {
        document.getElementById('leadUnitDisplay').value = preferredUnit;
    }

    const titleElem = document.getElementById('brochureModalTitle');
    if (brokerName) {
        titleElem.innerText = "Connect with " + brokerName;
    } else if (intent === 'site_visit') {
        titleElem.innerText = "Book a Free VIP Site Visit";
    } else if (intent === 'hd_naksha') {
        titleElem.innerText = "Download HD Master Naksha";
    } else {
        titleElem.innerText = "Get {{ addslashes($colony->name) }} Details";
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

// FAQ Accordion Toggle
function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const icon = btn.querySelector('.fa-chevron-down');
    if (answer.classList.contains('hidden')) {
        answer.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        answer.classList.add('hidden');
        icon.style.transform = '';
    }
}

// Lead form submission
async function handleLeadSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('colonyLeadForm');
    const submitBtn = document.getElementById('leadSubmitBtn');
    const origHtml = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Processing...`;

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
            if (data.whatsapp_url) {
                window.open(data.whatsapp_url, '_blank');
            }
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

// Inline Lead form submission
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
            btn.innerHTML = `<i class="fas fa-check text-emerald-300"></i> Received!`;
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
