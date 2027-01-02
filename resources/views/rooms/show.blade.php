@extends('layouts.public')

@section('title', ($room->title ?? 'Property') . ' in ' . $room->city . ' | ' . \App\Models\Setting::get('website_name', 'ApnaNest'))
@section('description', 'Looking for ' . ($room->title ?? 'a property') . ' in ' . $room->city . ($room->landmarks ? ' near ' . implode(', ', $room->landmarks) : '') . '? ' . ($room->isForSell() ? 'Sale price ' . $room->displayPrice() . '. Verified property with photos and seller contact.' : 'Rent starts at ₹' . number_format($room->rent) . '. Verified listings with photos, facilities, and owner contact.'))
@section('keywords', ($room->isForSell() ? 'property for sale in ' : 'pg in ') . $room->city . ', ' . ($room->isForSell() ? 'flat for sale ' : 'room on rent in ') . $room->city . ', ' . ($room->roomTypeLabel() !== 'N/A' ? $room->roomTypeLabel() : 'property') . ' in ' . $room->city . ($room->landmarks ? ', ' . implode(', ', $room->landmarks) : ''))
@section('og_title', ($room->title ?? 'Property') . ' in ' . $room->city . ' - ' . $room->displayPrice())
@section('og_description', Str::limit(($room->description ?? ($room->isForSell() ? 'Property for sale in ' : 'Find your perfect room in ') . $room->city) . ($room->landmarks ? '. Nearby: ' . implode(', ', $room->landmarks) : ''), 155))
@section('og_url', route('rooms.show', $room))
@section('og_image', $room->photo_url)
@section('canonical', route('rooms.show', $room))

@push('head')
{{-- Google Maps loaded via partials.google-maps-loader --}}
@php
    $publicAmenities = $room->publicAmenities();
    $propertyCategoryName = $room->propertyCategory?->name ?? 'Apartment';
    $schemaType = ($room->isCommercial() || $room->isPlot()) ? 'Place' : ($room->propertyType?->slug === 'house' ? 'SingleFamilyResidence' : 'Apartment');
    $priceValue = $room->isForSell() ? ($room->price ?? 0) : ($room->rent ?? 0);
    $priceFormatted = (string) $priceValue;
    
    $ld = [
        "@context" => "https://schema.org",
        "@type" => "RealEstateListing",
        "name" => ($room->title ?? 'Property') . ' in ' . ($room->city ?? 'India'),
        "description" => Str::limit($room->description ?? '', 250),
        "url" => route('rooms.show', $room),
        "datePosted" => $room->created_at ? $room->created_at->toIso8601String() : now()->toIso8601String(),
        "image" => array_filter([$room->photo_url ?: asset('assets/images/default-room.svg')]),
        "offers" => [
            "@type" => "Offer",
            "price" => $priceFormatted,
            "priceCurrency" => "INR",
            "businessFunction" => $room->isForSell() ? "https://schema.org/SellAction" : "https://schema.org/LeaseAction",
            "availability" => ($room->status === 'active' && $room->listing_status === 'approved') ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            "priceValidUntil" => now()->addMonths(3)->toDateString(),
        ],
        "about" => [
            "@type" => $schemaType,
            "name" => $room->title,
            "description" => Str::limit($room->description ?? '', 200),
            "numberOfRooms" => $room->roomTypeOption?->label ?? '1',
            "floorSize" => [
                "@type" => "QuantitativeValue",
                "value" => (float) ($room->area_sqft ?? 0),
                "unitCode" => "FTK"
            ],
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => $room->address ?? '',
                "addressLocality" => $room->city ?? '',
                "addressRegion" => $room->state ?? '',
                "addressCountry" => "IN"
            ]
        ]
    ];

    if (!empty($publicAmenities)) {
        $ld['about']['amenityFeature'] = array_map(function($a) {
            return ["@type" => "LocationFeatureSpecification", "name" => $a, "value" => true];
        }, $publicAmenities);
    }

    if (!empty($room->latitude) && !empty($room->longitude)) {
        $ld['about']['geo'] = [
            "@type" => "GeoCoordinates",
            "latitude" => (string) $room->latitude,
            "longitude" => (string) $room->longitude,
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}</script>
<link rel="stylesheet" href="{{ asset('css/room-show.css') }}?v={{ filemtime(public_path('css/room-show.css')) }}">
@endpush

@section('content')
<div class="room-detail-page bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen py-4 pb-24 md:pb-6">
    <div class="container mx-auto px-4 max-w-7xl">
        
        @include('rooms.partials.show.breadcrumb')

        @php
            $isSaved = Auth::check() && Auth::user()->hasInWishlist($room->id);
            $heroPhotoUrls = ($room->photos && count($room->photo_urls) > 0) ? array_values($room->photo_urls) : [];
            $heroPhotoCount = count($heroPhotoUrls);
        @endphp

        {{-- FULL-WIDTH SHOWCASE HEADER & BENTO GALLERY (Desktop: Title top -> Bento Gallery below | Mobile: Carousel top -> Title below) --}}
        <div class="apna-showcase-top mb-5">

            {{-- 1. Single H1 Title Header + Badges + Actions --}}
            <div class="apna-title-header">
                <div class="apna-title-left">
                    {{-- Mobile-only compact badges above title --}}
                    <div class="apna-m-badges md:hidden">
                        <span class="apna-m-badge is-light"><i class="fas fa-building"></i> {{ $room->roomTypeLabel() }}</span>
                        <span class="apna-m-badge is-navy"><i class="fas {{ $room->isForSell() ? 'fa-tag' : 'fa-key' }}"></i> {{ $room->isForSell() ? 'For Sale' : 'For Rent' }}</span>
                        @if($room->listing_type === 'broker')
                            <span class="apna-m-badge is-gold"><i class="fas fa-user-tie"></i> Verified Agent</span>
                        @else
                            <span class="apna-m-badge is-gold"><i class="fas fa-shield-check"></i> Zero Brokerage</span>
                        @endif
                    </div>

                    <div class="apna-desktop-title-row">
                        <h1 class="apna-hero-title">{{ $room->title }}</h1>
                        <div class="apna-hero-meta">
                            <span class="inline-flex items-center gap-1.5"><i class="fas fa-map-marker-alt"></i> {{ $room->locality ? $room->locality . ', ' : '' }}{{ $room->city }}{{ $room->state ? ', ' . $room->state : '' }}</span>
                            <span class="distance-tag hidden px-2 py-0.5 rounded-full text-[10px] font-bold" data-lat="{{ $room->latitude }}" data-lng="{{ $room->longitude }}">
                                <i class="fas fa-walking mr-1"></i><span class="distance-km">...</span> km away
                            </span>
                        </div>
                    </div>

                    {{-- Desktop compact badges below location --}}
                    <div class="apna-desktop-badges hidden md:flex items-center gap-2 flex-wrap mt-2">
                        <span class="apna-d-badge is-light"><i class="fas fa-building"></i> {{ $room->roomTypeLabel() }}</span>
                        @if($room->isForSell())
                            <span class="apna-d-badge is-navy"><i class="fas fa-tag"></i> For Sale</span>
                            @if($room->feature('price_negotiable'))
                                <span class="apna-d-badge is-teal"><i class="fas fa-handshake"></i> Negotiable</span>
                            @endif
                        @else
                            <span class="apna-d-badge is-navy"><i class="fas fa-key"></i> For Rent</span>
                        @endif
                        @if($room->is_featured)
                            <span class="apna-d-badge is-gold"><i class="fas fa-star"></i> Featured</span>
                        @endif
                        @if($room->feature('gated_community'))
                            <span class="apna-d-badge is-light"><i class="fas fa-shield-alt"></i> Gated Society</span>
                        @endif
                        @if($room->listing_type === 'broker')
                            @php
                                $bType = $room->feature('brokerage_type');
                                $bVal = $room->feature('brokerage_value') ?: $room->broker_fee;
                            @endphp
                            @if($bType === 'zero')
                                <span class="apna-d-badge is-emerald"><i class="fas fa-handshake-angle"></i> Zero Brokerage</span>
                            @elseif($bType === 'fixed' && $bVal)
                                <span class="apna-d-badge is-gold"><i class="fas fa-tag"></i> Broker Fee: ₹{{ number_format($bVal) }}</span>
                            @else
                                <span class="apna-d-badge is-gold"><i class="fas fa-user-tie"></i> Verified Agent</span>
                            @endif
                        @else
                            <span class="apna-d-badge is-emerald"><i class="fas fa-shield-check"></i> Direct Owner • Zero Brokerage</span>
                        @endif
                        @if(\App\Models\Setting::isColoniesEnabled() && $room->colony)
                            <a href="{{ route('colonies.show', $room->colony->slug) }}" class="apna-d-badge is-light hover:underline">
                                <i class="fas fa-city"></i> {{ $room->colony->name }}
                            </a>
                        @endif
                    </div>

                    {{-- Mobile-only compact icon action row (NO Brochure, NO Compare) --}}
                    <div class="apna-m-action-row md:hidden">
                        <button type="button" onclick="toggleWishlist({{ $room->id }})" class="apna-m-act-btn {{ $isSaved ? 'is-saved' : '' }}" aria-label="Save property">
                            <i class="{{ $isSaved ? 'fas text-rose-500' : 'far' }} fa-heart"></i>
                            <span>{{ $isSaved ? 'Saved' : 'Save' }}</span>
                        </button>
                        <button type="button" onclick="openShareModal()" class="apna-m-act-btn" aria-label="Share property">
                            <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                            <span>Share</span>
                        </button>
                        <a href="{{ Auth::check() ? route('complaints.create', ['room' => $room->id, 'category' => 'fake_listing']) : route('login') }}" class="apna-m-act-btn" aria-label="Report listing">
                            <i class="fas fa-flag text-rose-500"></i>
                            <span>Report</span>
                        </a>
                    </div>

                    {{-- Mobile-only Prominent Midnight Navy + Champagne Gold Pricing Card --}}
                    <div class="apna-m-price-card md:hidden">
                        <div class="apna-m-price-main">
                            <span class="apna-m-price-label">{{ $room->isForSell() ? 'Sale Price' : 'Monthly Rent' }}</span>
                            <div class="apna-m-price-val">
                                @if($room->isForSell())
                                    {{ $room->displayPrice() }}
                                @else
                                    ₹{{ number_format($room->rent) }}<small>/month</small>
                                @endif
                            </div>
                        </div>
                        <div class="apna-m-price-sub">
                            @if($room->isForSell())
                                <span>{{ $room->possessionLabel() }}</span>
                                @if($room->ratePerSqft())
                                    <strong>₹{{ number_format($room->ratePerSqft()) }}/sq.ft</strong>
                                @endif
                            @else
                                <span>Deposit: <strong>{{ $room->deposit ? '₹' . number_format($room->deposit) : 'Nil' }}</strong></span>
                                @if($room->listing_type !== 'broker')
                                    <span class="is-gold-tag">Zero Brokerage</span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Desktop Right Action Pills (NO Brochure button) --}}
                <div class="apna-top-actions apna-desktop-actions hidden md:flex items-center gap-2 shrink-0">
                    <button type="button" onclick="toggleWishlist({{ $room->id }})"
                            class="apna-d-act-btn {{ $isSaved ? 'is-saved' : '' }}"
                            id="wishlist-btn-{{ $room->id }}"
                            aria-label="Toggle wishlist for {{ $room->title }}">
                        <i id="wishlist-icon-{{ $room->id }}" class="{{ $isSaved ? 'fas text-rose-500' : 'far' }} fa-heart"></i>
                        <span id="wishlist-text-{{ $room->id }}">{{ $isSaved ? 'Saved' : 'Save' }}</span>
                    </button>

                    <button type="button"
                            data-compare-id="{{ $room->id }}"
                            data-compare-title="{{ $room->title }}"
                            data-compare-rent="{{ $room->isForSell() ? (float)$room->price : (float)$room->rent }}"
                            data-compare-image="{{ $room->photo_url ?: asset('assets/images/default-room.svg') }}"
                            data-compare-url="{{ route('rooms.show', $room->slug ?: $room->id) }}"
                            onclick="handleCompareClick(this, event)"
                            data-detail-compare-btn="{{ $room->id }}"
                            class="apna-d-act-btn apna-compare-btn hidden lg:inline-flex"
                            aria-label="Compare {{ $room->title }}">
                        <i class="fas fa-code-compare"></i>
                        <span>Compare</span>
                    </button>

                    <button type="button" onclick="openShareModal()"
                            class="apna-d-act-btn"
                            aria-label="Share {{ $room->title }}">
                        <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                        <span>Share</span>
                    </button>

                    <button type="button" onclick="navigator.clipboard?.writeText(window.location.href).then(()=>{this.querySelector('span').textContent='Copied!';setTimeout(()=>{this.querySelector('span').textContent='Copy Link';},1600);})"
                            class="apna-d-act-btn"
                            aria-label="Copy link">
                        <i class="fas fa-link"></i>
                        <span>Copy Link</span>
                    </button>

                    <a href="{{ Auth::check() ? route('complaints.create', ['room' => $room->id, 'category' => 'fake_listing']) : route('login') }}"
                       class="apna-d-act-btn is-report"
                       aria-label="Report listing">
                        <i class="fas fa-flag text-rose-500"></i>
                        <span>Report</span>
                    </a>
                </div>
            </div>

            {{-- 2. Full-Width Gallery: Bento Grid on Desktop (>=768px), Swipeable Carousel on Mobile (<=767px) --}}
            <div class="apna-hero-shell relative">
                @if($heroPhotoCount > 0)
                    <div class="apna-hero-gallery {{ $heroPhotoCount === 1 ? 'is-single' : ($heroPhotoCount === 2 ? 'is-double' : 'is-bento') }}" id="heroGalleryTrack" data-total="{{ $heroPhotoCount }}">
                        @foreach($heroPhotoUrls as $index => $photoUrl)
                            <div class="apna-hero-slide {{ $index === 0 ? 'is-main' : ($index <= 2 ? 'is-side' : 'is-extra') }} cursor-zoom-in" onclick="openLightbox({{ $index }})">
                                <img src="{{ $photoUrl }}"
                                     alt="{{ $room->title }} in {{ $room->city }} - Photo {{ $index + 1 }}"
                                     @if($index === 0) id="mainImage" loading="eager" @else loading="lazy" @endif
                                     width="800"
                                     height="600"
                                     class="w-full h-full object-cover transition-transform duration-500"
                                     decoding="async"
                                     onerror="this.onerror=null; this.src='{{ asset('assets/images/default-room.svg') }}';">
                                @if($index === 2 && $heroPhotoCount > 3)
                                    <div class="apna-bento-more hidden md:flex">
                                        <span>+{{ $heroPhotoCount - 3 }} Photos</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if($heroPhotoCount > 1)
                        <button type="button" class="apna-gallery-arrow is-prev md:hidden" onclick="slideHeroGallery(-1)" aria-label="Previous photo">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="apna-gallery-arrow is-next md:hidden" onclick="slideHeroGallery(1)" aria-label="Next photo">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    @endif

                    <span class="apna-gallery-counter" id="heroGalleryCounter" onclick="openLightbox(0)">
                        <i class="fas fa-images"></i> <span id="heroGalleryIndex">1</span> / {{ $heroPhotoCount }}
                    </span>

                    @if($room->is_featured)
                        <span class="apna-hero-featured-pill md:hidden absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                            <i class="fas fa-star"></i> Featured
                        </span>
                    @endif

                    {{-- Desktop-only Verified / Featured pills cleanly at top-left of bento --}}
                    <div class="apna-bento-pills hidden md:flex items-center gap-2">
                        @if($room->listing_status === 'approved')
                            <span class="apna-bento-pill is-verified"><i class="fas fa-circle-check"></i> Verified Listing</span>
                        @endif
                        @if($room->is_featured)
                            <span class="apna-bento-pill is-gold"><i class="fas fa-star"></i> Featured</span>
                        @endif
                    </div>

                    {{-- Compact Desktop Thumbnail Strip (only when more than 3 photos aren't already shown in bento) --}}
                    @if($heroPhotoCount > 3)
                        <div class="apna-thumb-strip hidden md:flex gap-2.5 mt-3 overflow-x-auto hide-scrollbar">
                            @foreach(array_slice($heroPhotoUrls, 0, 5) as $index => $photoUrl)
                                <div class="apna-thumb-item relative flex-shrink-0 w-24 h-16 rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-amber-400 transition-all shadow-xs"
                                     onclick="openLightbox({{ $index }})">
                                    <img src="{{ $photoUrl }}"
                                         alt="Gallery {{ $index + 1 }}"
                                         class="w-full h-full object-cover"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('assets/images/default-room.svg') }}';">
                                    @if($index === 4 && $heroPhotoCount > 5)
                                        <div class="absolute inset-0 bg-slate-900/70 text-white flex flex-col items-center justify-center text-xs font-extrabold leading-tight">
                                            <span>+{{ $heroPhotoCount - 5 }}</span>
                                            <span class="text-[9px] font-semibold opacity-85">Photos</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="h-[260px] md:h-[360px] rounded-2xl bg-slate-200 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-image text-4xl text-slate-400 mb-2"></i>
                            <p class="text-slate-600 text-sm font-medium">No Images Available</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="room-detail-grid grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- LEFT COLUMN - Main Content --}}
            <div class="lg:col-span-2 space-y-4">
                
                <div class="apna-hero-card bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm">
                    {{-- Compact & Balanced Info Grid --}}
                    <div class="p-4 sm:p-5 bg-white">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            {{-- 1. Monthly Rent --}}
                        <div class="stat-card flex items-start gap-3 p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
                                <div class="stat-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 text-sm font-black shadow-xs">
                                    <i class="fas fa-indian-rupee-sign"></i>
                                </div>
                                <div class="min-w-0">
                                    @if($room->isForSell())
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sale Price</div>
                                        <div class="text-lg font-black text-slate-900 leading-snug">
                                            {{ $room->displayPrice() }}
                                        </div>
                                        @if($room->feature('booking_token_amount'))
                                            <div class="text-[10px] font-bold text-amber-700 mt-0.5">
                                                Token: ₹{{ number_format((float)$room->feature('booking_token_amount')) }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Monthly Rent</div>
                                        <div class="text-lg font-black text-slate-900 leading-snug">
                                            ₹{{ number_format($room->rent) }}<span class="text-[11px] font-medium text-slate-400">/mo</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 2. Deposit (Rent) / Possession Status (Sell) --}}
                            <div class="stat-card flex items-start gap-3 p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
                                <div class="stat-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 text-sm font-black shadow-xs">
                                    @if($room->isForSell())
                                        <i class="fas fa-home"></i>
                                    @else
                                        <i class="fas fa-shield-halved"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    @if($room->isForSell())
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Possession</div>
                                        <div class="text-base font-extrabold text-slate-900 leading-snug">
                                            {{ $room->possessionLabel() }}
                                        </div>
                                    @else
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Deposit</div>
                                        <div class="text-base font-extrabold text-slate-900 leading-snug">
                                            {{ $room->deposit ? '₹' . number_format($room->deposit) : 'Nil / Negotiable' }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 3. Furnishing / Facing Status --}}
                            <div class="stat-card flex items-start gap-3 p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
                                <div class="stat-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-100 text-violet-700 text-sm font-black shadow-xs">
                                    @if($room->isPlot())
                                        <i class="fas fa-compass"></i>
                                    @else
                                        <i class="fas fa-couch"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        {{ $room->isPlot() ? 'Facing' : 'Furnishing' }}
                                    </div>
                                    <div class="text-sm font-bold text-slate-900 capitalize truncate leading-snug">
                                        @if($room->isPlot())
                                            {{ $room->feature('facing') ? $room->feature('facing') . ' Facing' : 'Open Facing' }}
                                        @else
                                            {{ $room->furnishingTypeLabel() }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- 4. Property Type --}}
                            <div class="stat-card flex items-start gap-3 p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
                                <div class="stat-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700 text-sm font-black shadow-xs">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Property Type</div>
                                    <div class="text-sm font-bold text-slate-900 truncate leading-snug">
                                        {{ $room->propertyType?->name ?? 'Property' }}
                                        @if($room->roomTypeLabel() !== 'N/A') · {{ $room->roomTypeLabel() }} @endif
                                    </div>
                                </div>
                            </div>

                            {{-- 5. Area (Plot Area or Built-up Area) --}}
                            <div class="stat-card flex items-start gap-3 p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
                                <div class="stat-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-100 text-teal-700 text-sm font-black shadow-xs">
                                    <i class="fas fa-ruler-combined"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        {{ $room->isPlot() ? 'Plot Dimensions' : 'Built-up Area' }}
                                    </div>
                                    <div class="text-base font-extrabold text-slate-900 leading-snug">
                                        @if($room->isPlot() && $room->feature('plot_area'))
                                            {{ $room->feature('plot_area') }} {{ strtoupper($room->feature('plot_area_unit', 'sqft')) }}
                                        @elseif($room->area_sqft)
                                            {{ number_format((float)$room->area_sqft) }} sqft
                                        @else
                                            Standard
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- 6. Ownership Title (Sell) or Preferred Tenants (Rent) --}}
                            <div class="stat-card flex items-start gap-3 p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-50 transition-colors">
                                <div class="stat-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $room->isForSell() ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700' }} text-sm font-black shadow-xs">
                                    <i class="fas {{ $room->isForSell() ? 'fa-file-contract' : 'fa-users' }}"></i>
                                </div>
                                <div class="min-w-0">
                                    @if($room->isForSell())
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Ownership Title</div>
                                        <div class="text-sm font-bold text-slate-900 capitalize truncate leading-snug">
                                            {{ $room->ownership_type ?: ($room->feature('ownership_type') ?: 'Freehold') }}
                                        </div>
                                    @else
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Available For</div>
                                        <div class="text-sm font-bold text-slate-900 capitalize truncate leading-snug">
                                            {{ $room->tenantTypeLabel() }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PROPERTY OVERVIEW & KEY SPECIFICATIONS --}}
                <div class="apna-overview-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 mb-4">
                    <h2 class="text-base font-extrabold text-slate-900 mb-3 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span class="apna-sec-icon w-7 h-7 rounded-lg flex items-center justify-center text-xs">
                                <i class="fas fa-list-check"></i>
                            </span>
                            Property Overview & Specifications
                        </span>
                        @if($room->isForSell() && $room->ratePerSqft())
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-black border border-emerald-200">
                                ₹{{ number_format($room->ratePerSqft()) }} / sq.ft
                            </span>
                        @endif
                    </h2>

                    {{-- Quick Key Highlights Row (prevents sparse empty box when few optional specs exist) --}}
                    <div class="apna-key-chips mb-3">
                        <span class="apna-key-chip"><i class="fas fa-calendar-check"></i> {{ $room->isForSell() ? $room->possessionLabel() : ($room->feature('available_from') ? 'Available ' . date('d M', strtotime($room->feature('available_from'))) : 'Ready to Move') }}</span>
                        @if(!$room->isPlot())
                            <span class="apna-key-chip"><i class="fas fa-couch"></i> {{ $room->furnishingTypeLabel() }}</span>
                        @endif
                        @if(!$room->isForSell() && $room->tenantTypeLabel())
                            <span class="apna-key-chip"><i class="fas fa-users"></i> {{ $room->tenantTypeLabel() }}</span>
                        @endif
                        <span class="apna-key-chip"><i class="fas fa-paw"></i> {{ $room->feature('pet_friendly') ? 'Pets Allowed' : 'No Pets' }}</span>
                    </div>

                    <div class="apna-spec-grid grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 text-xs">
                        {{-- Carpet & Super Built-up Area --}}
                        @if($room->feature('carpet_area'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Carpet Area</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ number_format($room->feature('carpet_area')) }} sqft</span>
                            </div>
                        @endif

                        @if($room->feature('super_builtup_area'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Super Built-up</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ number_format($room->feature('super_builtup_area')) }} sqft</span>
                            </div>
                        @endif

                        @if($room->feature('plot_area'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Plot Dimensions</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('plot_area') }} {{ strtoupper($room->feature('plot_area_unit', 'sqft')) }}</span>
                            </div>
                        @endif

                        {{-- Bathrooms & Balconies (Residential / Commercial only, not Plot) --}}
                        @if(!$room->isPlot())
                            @if($room->feature('bathrooms', $room->bathrooms))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Bathrooms</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('bathrooms', $room->bathrooms) }} Baths</span>
                                </div>
                            @endif

                            @if($room->feature('balconies', $room->balconies))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Balconies</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('balconies', $room->balconies) }} Balconies</span>
                                </div>
                            @endif

                            {{-- Floor Number / Total Floors --}}
                            @if($room->feature('floor_no') !== null || $room->feature('total_floors') !== null)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Floor</span>
                                    <span class="font-extrabold text-slate-900 text-sm">
                                        {{ $room->feature('floor_no') !== null ? ($room->feature('floor_no') == 0 ? 'Ground' : $room->feature('floor_no') . 'th') : '—' }}
                                        @if($room->feature('total_floors')) of {{ $room->feature('total_floors') }} Floors @endif
                                    </span>
                                </div>
                            @endif
                        @endif

                        {{-- Facing / Vastu --}}
                        @if($room->feature('facing'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Facing / Vastu</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('facing') }} Facing</span>
                            </div>
                        @endif

                        {{-- Gated Community / Boundary Wall --}}
                        @if($room->feature('gated_community'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Security</span>
                                <span class="font-extrabold text-slate-900 text-sm">Gated Society / Boundary</span>
                            </div>
                        @endif

                        {{-- Parking --}}
                        @if($room->feature('parking_type'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Parking</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('parking_type') }}</span>
                            </div>
                        @endif

                        {{-- Water Supply --}}
                        @if($room->feature('water_supply'))
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Water Supply</span>
                                <span class="font-extrabold text-slate-900 text-sm truncate">{{ $room->feature('water_supply') }}</span>
                            </div>
                        @endif

                        {{-- Dynamic Property-Type-Specific Fields (from config/property_fields.php) --}}
                        @php
                            $pfShowSlug = strtolower((string) ($room->propertyType?->slug ?? ''));
                            $pfShowSection = config("property_fields.sections.{$pfShowSlug}", []);
                            $pfAlreadyShown = ['carpet_area', 'super_builtup_area', 'plot_area', 'plot_area_unit', 'bathrooms', 'balconies', 'floor_no', 'total_floors', 'facing', 'gated_community', 'parking_type', 'water_supply'];
                        @endphp
                        @foreach(($pfShowSection['fields'] ?? []) as $pfField)
                            @php
                                $pfKey = $pfField['key'];
                                if (in_array($pfKey, $pfAlreadyShown, true)) continue;
                                $pfVal = $room->feature($pfKey);
                                if ($pfVal === null || $pfVal === '' || $pfVal === []) continue;
                                if (($pfField['type'] ?? '') === 'boolean_select') {
                                    $pfDisplay = $pfVal ? 'Yes' : 'No';
                                } else {
                                    $pfDisplay = is_array($pfVal) ? implode(', ', $pfVal) : (string) $pfVal;
                                }
                            @endphp
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">{{ $pfField['label'] }}</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $pfDisplay }}</span>
                            </div>
                        @endforeach

                        {{-- Possession Date / Age / Sell Specific Attributes --}}
                        @if($room->isForSell())
                            @if($room->feature('booking_token_amount'))
                                <div class="p-3 rounded-xl bg-amber-50/80 border border-amber-200">
                                    <span class="text-amber-800 block font-bold uppercase text-[10px]">Booking / Token</span>
                                    <span class="font-black text-amber-950 text-sm">₹{{ number_format((float)$room->feature('booking_token_amount')) }}</span>
                                </div>
                            @endif
                            @if($room->feature('property_age'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Property Age</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('property_age') }}</span>
                                </div>
                            @endif

                            @if($room->feature('possession_date'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Possession Time</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('possession_date') }}</span>
                                </div>
                            @endif

                            @if($room->feature('ownership_type') ?: $room->ownership_type)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Ownership Title</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('ownership_type') ?: $room->ownership_type }}</span>
                                </div>
                            @endif

                            @if($room->feature('price_negotiable'))
                                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80">
                                    <span class="text-emerald-600 block font-medium uppercase text-[10px]">Price Negotiation</span>
                                    <span class="font-extrabold text-emerald-900 text-sm">Negotiable</span>
                                </div>
                            @endif

                            @if($room->feature('is_bank_loan_approved') || $room->feature('bank_loan_available'))
                                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80">
                                    <span class="text-emerald-600 block font-medium uppercase text-[10px]">Bank Loan</span>
                                    <span class="font-extrabold text-emerald-900 text-sm">Up to {{ $room->feature('max_loan_pct', 80) }}% Available</span>
                                </div>
                            @endif

                            @if($room->feature('existing_loan_status'))
                                <div class="p-3 rounded-xl {{ $room->feature('existing_loan_status') === 'active_loan' ? 'bg-amber-50/70 border-amber-200/80' : 'bg-emerald-50/70 border-emerald-200/80' }} border">
                                    <span class="{{ $room->feature('existing_loan_status') === 'active_loan' ? 'text-amber-700' : 'text-emerald-600' }} block font-medium uppercase text-[10px]">Mortgage Status</span>
                                    <span class="font-extrabold {{ $room->feature('existing_loan_status') === 'active_loan' ? 'text-amber-950' : 'text-emerald-900' }} text-sm">
                                        {{ $room->feature('existing_loan_status') === 'active_loan' ? 'Active Bank Loan' : '100% Clear Title' }}
                                    </span>
                                </div>
                            @endif

                            @if($room->feature('rera_id'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60 col-span-2">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">RERA Registered ID</span>
                                    <span class="font-extrabold text-slate-900 text-sm font-mono">{{ $room->feature('rera_id') }}</span>
                                </div>
                            @endif
                        @else
                            {{-- Rent Specific Attributes --}}
                            @if($room->feature('available_from'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Available From</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ date('d M, Y', strtotime($room->feature('available_from'))) }}</span>
                                </div>
                            @endif

                            @if($room->feature('maintenance_charges'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Maintenance</span>
                                    <span class="font-extrabold text-slate-900 text-sm">₹{{ number_format($room->feature('maintenance_charges')) }}/mo ({{ $room->feature('maintenance_type', 'extra') }})</span>
                                </div>
                            @endif

                            @if($room->feature('lockin_period_months'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Lock-in Period</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('lockin_period_months') }} Months</span>
                                </div>
                            @endif

                            @if($room->feature('notice_period_days'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Notice Period</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('notice_period_days') }} Days</span>
                                </div>
                            @endif

                            @if($room->feature('food_preference'))
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-slate-400 block font-medium uppercase text-[10px]">Food Preference</span>
                                    <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('food_preference') }}</span>
                                </div>
                            @endif

                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60 hidden">
                                <span class="text-slate-400 block font-medium uppercase text-[10px]">Pet Friendly</span>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $room->feature('pet_friendly') ? 'Yes (Pets Allowed)' : 'No Pets' }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Commercial Highlights (strictly for commercial property types only) --}}
                    @if($room->isCommercial())
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <h3 class="text-xs font-black uppercase tracking-wider text-amber-900 mb-3 flex items-center gap-1.5">
                                <i class="fas fa-briefcase text-amber-600"></i> Commercial Property Highlights
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                @if($room->feature('commercial_type'))
                                    <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-900 border border-amber-200 font-bold text-xs">
                                        <i class="fas fa-store mr-1 text-amber-600"></i> {{ $room->feature('commercial_type') }}
                                    </span>
                                @endif
                                @if($room->feature('is_main_road_facing'))
                                    <span class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-900 border border-indigo-200 font-bold text-xs">
                                        <i class="fas fa-road mr-1 text-indigo-600"></i> Main Road Facing
                                    </span>
                                @endif
                                @if($room->feature('is_corner_property'))
                                    <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-900 border border-emerald-200 font-bold text-xs">
                                        <i class="fas fa-arrows-up-down-left-right mr-1 text-emerald-600"></i> Corner Property (2 Sides Open)
                                    </span>
                                @endif
                                @if($room->feature('frontage_width_ft'))
                                    <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-800 font-bold text-xs">
                                        Frontage: {{ $room->feature('frontage_width_ft') }} Ft
                                    </span>
                                @endif
                                @if($room->feature('washroom_type'))
                                    <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-800 font-bold text-xs">
                                        {{ $room->feature('washroom_type') }}
                                    </span>
                                @endif
                                @if($room->feature('power_backup'))
                                    <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-800 font-bold text-xs">
                                        Backup: {{ $room->feature('power_backup') }}
                                    </span>
                                @endif
                            </div>

                            @if($room->feature('suitable_for') && is_array($room->feature('suitable_for')) && count($room->feature('suitable_for')) > 0)
                                <div class="mt-3">
                                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Suitable For:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($room->feature('suitable_for') as $suit)
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold">
                                                {{ $suit }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- 1st Ad Slot: Above Description/Facilities --}}
                <div class="mb-4">
                     @include('partials.adsense-slot', ['placement' => 'room_content'])
                </div>

                @if(\App\Models\Setting::isColoniesEnabled() && $room->colony_id && $room->colony)
                    <div class="bg-gradient-to-r from-indigo-50/90 via-sky-50/70 to-white rounded-2xl p-5 border border-indigo-200/80 shadow-xs mb-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-xl shrink-0 shadow-sm">
                                    <i class="fas fa-city"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-700 bg-indigo-100/80 px-2 py-0.5 rounded-md">
                                            Part of Gated Township / Society
                                        </span>
                                        @if($room->colony->is_verified)
                                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md">
                                                <i class="fas fa-check-circle"></i> Verified Colony
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-black text-slate-900 mt-1">{{ $room->colony->name }}</h3>
                                    <p class="text-xs text-slate-600 mt-0.5">
                                        <i class="fas fa-map-marker-alt text-indigo-500 mr-1"></i>{{ $room->colony->locality ?? $room->colony->city }}, {{ $room->colony->city }}
                                        @if($room->colony->total_units)
                                            • {{ $room->colony->total_units }} Units Master Plan
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('colonies.show', $room->colony->slug) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md transition shrink-0">
                                <i class="fas fa-map"></i>
                                <span>Explore Society & Layout</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endif

                {{-- COMBINED AMENITIES & DESCRIPTION --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                    @if($room->description)
                        @php $isLongDesc = strlen(strip_tags((string)$room->description)) > 180; @endphp
                        <div class="mb-5">
                            <h2 class="text-base font-extrabold text-slate-900 mb-2 flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-align-left"></i>
                                </span>
                                Property Description
                            </h2>
                            <p id="apnaDescText" class="apna-desc-text text-slate-600 text-sm leading-relaxed {{ $isLongDesc ? 'is-clamped' : '' }}">{{ $room->description }}</p>
                            @if($isLongDesc)
                                <button type="button" id="apnaDescToggle" onclick="toggleRoomDescription()" class="apna-desc-toggle md:hidden mt-2 text-xs font-extrabold cursor-pointer">
                                    Read more <i class="fas fa-chevron-down text-[10px] ml-0.5"></i>
                                </button>
                            @endif
                        </div>
                    @endif
                     
                    @if(!empty($publicAmenities))
                        <div class="{{ $room->description ? 'border-t border-slate-100 pt-5' : '' }}">
                            <h2 class="text-base font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-check-double"></i>
                                </span>
                                Amenities & Facilities
                            </h2>
                            <div class="apna-amenity-icon-grid">
                                @foreach($publicAmenities as $amenity)
                                    @php
                                        $amLower = strtolower($amenity);
                                        $amIcon = match (true) {
                                            str_contains($amLower, 'wifi') || str_contains($amLower, 'internet') => 'fa-wifi',
                                            str_contains($amLower, 'air') || str_contains($amLower, ' ac') || $amLower === 'ac' => 'fa-snowflake',
                                            str_contains($amLower, 'parking') || str_contains($amLower, 'car') || str_contains($amLower, 'bike') => 'fa-car',
                                            str_contains($amLower, 'lift') || str_contains($amLower, 'elevator') => 'fa-elevator',
                                            str_contains($amLower, 'power') || str_contains($amLower, 'backup') || str_contains($amLower, 'generator') => 'fa-bolt',
                                            str_contains($amLower, 'security') || str_contains($amLower, 'guard') => 'fa-shield-halved',
                                            str_contains($amLower, 'cctv') || str_contains($amLower, 'camera') => 'fa-video',
                                            str_contains($amLower, 'water') => 'fa-droplet',
                                            str_contains($amLower, 'gym') || str_contains($amLower, 'fitness') => 'fa-dumbbell',
                                            str_contains($amLower, 'pool') || str_contains($amLower, 'swim') => 'fa-person-swimming',
                                            str_contains($amLower, 'gas') => 'fa-fire-flame-simple',
                                            str_contains($amLower, 'park') || str_contains($amLower, 'garden') => 'fa-tree',
                                            str_contains($amLower, 'laundry') || str_contains($amLower, 'wash') => 'fa-shirt',
                                            default => 'fa-circle-check',
                                        };
                                    @endphp
                                    <div class="apna-amenity-tile">
                                        <span class="apna-amenity-circle"><i class="fas {{ $amIcon }}"></i></span>
                                        <span class="apna-amenity-label">{{ $amenity }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- BANK LOAN & TITLE CLARITY (For Sale Properties) --}}
                @include('rooms.partials.show.loan-clarity')

                {{-- GATED TOWNSHIP / COLONY SHOWCASE CARD --}}
                @if(\App\Models\Setting::isColoniesEnabled() && $room->colony)
                <div class="bg-gradient-to-br from-emerald-950 via-slate-900 to-emerald-900 rounded-3xl p-6 text-white shadow-xl border border-emerald-500/30 overflow-hidden relative">
                    <div class="absolute top-0 right-0 -mt-8 -mr-8 w-44 h-44 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-black tracking-wide">
                                <i class="fas fa-map-marked-alt text-emerald-400"></i> Part of Gated Township / Society
                            </span>
                            @if($room->colony->rera_approved)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-white/10 text-emerald-300 text-[11px] font-bold border border-white/15">
                                    <i class="fas fa-check-circle text-emerald-400"></i> RERA: {{ $room->colony->rera_number ?: 'Approved' }}
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                            <div class="md:col-span-8">
                                <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white mb-1">
                                    {{ $room->colony->name }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-300 font-medium leading-relaxed mb-3">
                                    {{ $room->colony->tagline ?: ($room->colony->name . ' is an approved gated community in ' . $room->colony->city . ' featuring wide roads, 24/7 security and dedicated society amenities.') }}
                                </p>

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs font-semibold text-slate-200 mb-4">
                                    @if($room->colony->total_plots || $room->colony->total_acres)
                                        <div class="p-2 rounded-xl bg-white/10 border border-white/10">
                                            <span class="text-[10px] text-emerald-300 font-bold block uppercase">Campus Size</span>
                                            <span>{{ $room->colony->total_acres ? $room->colony->total_acres . ' Acres' : $room->colony->total_plots . ' Plots' }}</span>
                                        </div>
                                    @endif
                                    @if($room->colony->road_width_ft)
                                        <div class="p-2 rounded-xl bg-white/10 border border-white/10">
                                            <span class="text-[10px] text-emerald-300 font-bold block uppercase">Road Width</span>
                                            <span>{{ $room->colony->road_width_ft }} Ft Wide</span>
                                        </div>
                                    @endif
                                    <div class="p-2 rounded-xl bg-white/10 border border-white/10">
                                        <span class="text-[10px] text-emerald-300 font-bold block uppercase">Title & Law</span>
                                        <span>{{ $room->colony->tncp_approved ? 'T&CP Sanctioned' : 'Clear Title' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="md:col-span-4 flex flex-col gap-2.5">
                                <a href="{{ route('colonies.show', $room->colony->slug) }}" class="w-full py-3 px-4 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs text-center transition-all shadow-lg hover:shadow-emerald-500/25 flex items-center justify-center gap-2">
                                    <i class="fas fa-map-location-dot"></i>
                                    <span>Explore Full Naksha & Units</span>
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>

                                @if($room->colony->whatsapp_link)
                                    <a href="{{ $room->colony->whatsapp_link }}" target="_blank" rel="noopener" class="w-full py-2.5 px-4 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs text-center transition border border-white/20 flex items-center justify-center gap-2">
                                        <i class="fab fa-whatsapp text-emerald-400"></i>
                                        <span>Chat with Colonizer</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif


                {{-- NEARBY LANDMARKS Section --}}
                @if($room->landmarks && count($room->landmarks) > 0)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                    <h2 class="text-base font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                            <i class="fas fa-location-dot"></i>
                        </span>
                        Nearby Landmarks & Connectivity
                    </h2>
                    <div class="grid grid-cols-1 {{ count($room->landmarks) === 3 ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-2.5">
                        @foreach($room->landmarks as $landmark)
                        <div class="bg-slate-50 hover:bg-slate-100/80 text-slate-800 px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-3 border border-slate-200/70 transition-colors">
                             <div class="w-7 h-7 bg-white rounded-lg flex items-center justify-center shadow-2xs text-emerald-600 shrink-0">
                                <i class="fas fa-map-pin text-xs"></i>
                             </div>
                             <span class="truncate">{{ $landmark }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- VIDEO (if exists) --}}
                @if($room->video || $room->video_url)
                <div class="bg-white rounded-xl p-4 shadow-xl">
                    <h2 class="text-lg font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-video text-pink-600"></i>
                        Video Tour
                    </h2>
                    @if($room->video)
                        <video src="{{ asset('storage/'.$room->video) }}" controls class="w-full rounded-lg" style="max-height: 400px;"></video>
                    @elseif($room->video_url)
                        @php
                            $videoId = null;
                            $isYouTube = false;
                            if (str_contains($room->video_url, 'youtube.com/watch?v=')) {
                                $videoId = explode('v=', $room->video_url)[1];
                                $videoId = explode('&', $videoId)[0]; // Handle additional parameters
                                $isYouTube = true;
                            } elseif (str_contains($room->video_url, 'youtu.be/')) {
                                $videoId = explode('youtu.be/', $room->video_url)[1];
                                $isYouTube = true;
                            }
                        @endphp
                        @if($isYouTube && $videoId)
                            <!-- =================================================================
                            <!-- IMPORTANT: Lite YouTube Embed (No Third-Party Cookies)      
                            <!-- =================================================================
                            -->
                            <div class="video-container">
                                <div class="youtube-lite-embed" data-video-id="{{ $videoId }}">
                                    <img class="youtube-thumbnail" src="{{ route('youtube.proxy', ['videoId' => $videoId]) }}" alt="YouTube video thumbnail for {{ $room->title }}">
                                    <div class="youtube-play-button">
                                        <i class="fas fa-play"></i>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- Fallback for Vimeo or other video types --}}
                            @php
                                $embedUrl = $room->video_url;
                                if (str_contains($embedUrl, 'vimeo.com/')) {
                                    $embedUrl = str_replace('vimeo.com/', 'player.vimeo.com/video/', $embedUrl);
                                }
                            @endphp
                            <div class="aspect-video w-full rounded-lg overflow-hidden shadow-inner bg-gray-100">
                                <iframe src="{{ $embedUrl }}"
                                        class="w-full h-full"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                </iframe>
                            </div>
                        @endif
                    @endif
                </div>
                @endif
            </div>

            {{-- RIGHT COLUMN - Compact Sidebar --}}
            <div class="lg:col-span-1">
                <div class="apna-sidebar-stack sticky top-[96px] flex flex-col gap-4">

                    @if(!$room->isForSell() && ($room->rent ?? 0) > 0)
                        @php
                            $costRent = (float) $room->rent;
                            $costDeposit = (float) ($room->deposit ?? 0);
                            $costTotal = $costRent + $costDeposit;
                        @endphp
                        <div class="apna-cost-card lg:order-2">
                            <div class="apna-cost-head">
                                <span><i class="fas fa-receipt"></i> Move-in Cost Estimate</span>
                                <span class="apna-cost-tag">Transparent</span>
                            </div>
                            <div class="apna-cost-rows">
                                <div class="apna-cost-row">
                                    <span>Monthly Rent</span>
                                    <strong>&#8377;{{ number_format($costRent) }}</strong>
                                </div>
                                <div class="apna-cost-row">
                                    <span>Security Deposit</span>
                                    <strong>&#8377;{{ number_format($costDeposit) }}</strong>
                                </div>
                                <div class="apna-cost-row">
                                    <span>Brokerage Fee</span>
                                    <strong class="is-free">&#8377;0 <small>(Direct)</small></strong>
                                </div>
                                <div class="apna-cost-total">
                                    <span>Estimated Move-in</span>
                                    <strong>&#8377;{{ number_format($costTotal) }}</strong>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- 2nd Ad Slot: Top of Sidebar --}}
                    <div class="lg:order-3">
                         @include('partials.adsense-slot', ['placement' => 'room_sidebar'])
                    </div>
                    
                    {{-- COMPACT CONTACT CARD --}}
                    <div id="unlock-card-mobile" class="apna-contact-card lg:order-1 bg-white rounded-2xl shadow-lg border border-slate-200/80 overflow-hidden">
                        <div class="p-4 text-white" style="background-color: var(--primary);">
                            <h2 class="font-bold flex items-center gap-2">
                                <i class="fas fa-user-circle text-lg"></i>
                                {{ $room->listing_type === 'broker' ? 'Contact Verified Broker' : 'Contact Direct Owner' }}
                            </h2>
                        </div>
                         
                        <div class="p-4">
                            @php
                                $ownerPhoneRaw = trim((string) ($room->owner?->phone ?? ''));
                                $ownerPhoneDigits = preg_replace('/\D+/', '', $ownerPhoneRaw);
                                $localPhoneDigits = strlen($ownerPhoneDigits) === 12 && str_starts_with($ownerPhoneDigits, '91')
                                    ? substr($ownerPhoneDigits, 2)
                                    : $ownerPhoneDigits;
                                $hasOwnerPhone = strlen($localPhoneDigits) >= 6;
                                $maskedOwnerPhone = $hasOwnerPhone
                                    ? substr($localPhoneDigits, 0, 2) . str_repeat('*', max(4, strlen($localPhoneDigits) - 4)) . substr($localPhoneDigits, -2)
                                    : '98******42';

                                // WhatsApp expects standard international number (e.g. 919876543210 for India)
                                $waPhone = $localPhoneDigits;
                                if (strlen($waPhone) === 10) {
                                    $waPhone = '91' . $waPhone;
                                } elseif (strlen($waPhone) === 11 && str_starts_with($waPhone, '0')) {
                                    $waPhone = '91' . substr($waPhone, 1);
                                }
                                $ownerDisplayName = $room->owner?->name ?: ($room->listing_type === 'broker' ? 'Property Agent' : 'Home Owner');
                                $siteName = \App\Models\Setting::get('website_name', 'RoomRental');
                                if ($room->isForSell()) {
                                    $waPreMessage = "Hello {$ownerDisplayName} ji! Maine aapka property '{$room->title}' {$siteName} par dekha hai. Kya price negotiate ho sakta hai? Mujhe details chahiye: " . route('rooms.show', $room->id);
                                } else {
                                    $waPreMessage = "Hello {$ownerDisplayName} ji! Maine aapka room '{$room->title}' {$siteName} par dekha hai. Kya yeh room abhi available hai? Mujhe visit karni hai: " . route('rooms.show', $room->id);
                                }
                                $waLink = "https://wa.me/{$waPhone}?text=" . rawurlencode($waPreMessage);
                            @endphp
                            @if($isUnlocked)
                                <div class="bg-emerald-50/80 border border-emerald-200 rounded-2xl p-4 mb-3 shadow-xs">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-extrabold text-[10px] uppercase tracking-wider shadow-xs">
                                            <i class="fas fa-unlock-keyhole text-[10px]"></i> {{ $room->listing_type === 'broker' ? 'Broker Unlocked' : 'Owner Unlocked' }}
                                        </span>
                                        <span class="text-[11px] font-extrabold text-emerald-700 flex items-center gap-1">
                                            <i class="fas fa-circle-check text-emerald-600"></i> Verified Listing
                                        </span>
                                    </div>

                                    <div class="space-y-2.5 text-sm">
                                        @if($hasOwnerPhone)
                                            {{-- Display Phone Box --}}
                                            <div class="rounded-xl border border-emerald-200/80 bg-white p-3.5 text-center shadow-2xs">
                                                <p class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400">
                                                    {{ $room->listing_type === 'broker' ? 'Broker Contact Number' : 'Owner Contact Number' }}
                                                </p>
                                                <a href="tel:{{ $localPhoneDigits }}" class="mt-1 block text-2xl font-black tracking-wide text-slate-900 hover:text-emerald-700 transition">
                                                    {{ $ownerPhoneRaw }}
                                                </a>
                                                <p class="text-xs text-slate-600 mt-1 font-semibold flex items-center justify-center gap-1">
                                                    <i class="fas fa-user-circle text-slate-400"></i> {{ $ownerDisplayName }}
                                                </p>
                                            </div>

                                            {{-- Direct WhatsApp Connect Button with Pre-filled Message --}}
                                            <a href="{{ $waLink }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="btn-whatsapp-connect group">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="btn-wa-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/20 text-white text-xl">
                                                        <i class="fa-brands fa-whatsapp"></i>
                                                    </span>
                                                    <div class="text-left leading-tight">
                                                        <span class="block text-sm font-black text-white">Chat on WhatsApp</span>
                                                        <span class="block text-[10px] text-white/90 font-semibold btn-wa-subtitle">Fast reply · Direct visit chat</span>
                                                    </div>
                                                </div>
                                                <i class="fas fa-arrow-right text-xs text-white group-hover:translate-x-1 transition-transform"></i>
                                            </a>

                                            {{-- Direct Phone Call Button --}}
                                            <a href="tel:{{ $localPhoneDigits }}"
                                               class="btn-call-direct">
                                                <i class="fas fa-phone-alt text-xs"></i>
                                                <span>Call Directly</span>
                                            </a>
                                        @else
                                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-center text-xs font-semibold text-amber-800">
                                                <i class="fas fa-circle-exclamation mr-1"></i>Phone number not provided by owner
                                            </div>
                                        @endif

                                        @if($room->listing_type === 'broker')
                                        <div class="mt-3 p-3 bg-amber-50/70 border border-amber-200/80 rounded-xl shadow-2xs">
                                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-amber-600 text-white text-[10px]"><i class="fas fa-id-badge"></i></span>
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-bold text-amber-950 truncate">{{ $room->owner?->agency_name ?: ($room->owner?->name . ' (Agent)') }}</p>
                                                        @if($room->owner?->broker_license)
                                                            <p class="text-[10px] text-amber-700 font-semibold">Lic: {{ $room->owner->broker_license }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                @if($room->owner && \App\Models\Setting::isBrokerModuleEnabled())
                                                <a href="{{ route('agency.show', $room->owner) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-800 hover:text-amber-950 hover:underline shrink-0">
                                                    <span>Profile</span>
                                                    <i class="fas fa-arrow-right text-[9px]"></i>
                                                </a>
                                                @endif
                                            </div>
                                            <div class="pt-1.5 border-t border-amber-200/60 text-[11px] text-amber-900 leading-tight">
                                                <span class="font-bold">Brokerage Terms:</span>
                                                @php
                                                    $cardBType = $room->feature('brokerage_type');
                                                    $cardBVal = $room->feature('brokerage_value') ?: $room->broker_fee;
                                                @endphp
                                                @if($cardBType === 'zero')
                                                    <span class="font-bold text-emerald-700">Zero Brokerage from Seeker</span>
                                                @elseif($cardBType === 'fixed' && $cardBVal)
                                                    <span class="font-bold text-slate-800">Fixed ₹{{ number_format((float)$cardBVal) }}</span>
                                                @else
                                                    <span class="font-bold text-slate-800">Standard Indian Real Estate Terms (15-30 days / 1-2%)</span>
                                                @endif
                                                <span class="text-[10px] text-amber-700 block mt-0.5">(Payable only after successful deal closing)</span>
                                            </div>
                                            @if($room->owner && \App\Models\Setting::isBrokerModuleEnabled())
                                            <div class="mt-2.5 pt-2 border-t border-amber-200/60">
                                                <a href="{{ route('agency.show', $room->owner) }}" class="flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg bg-amber-100/90 hover:bg-amber-200/90 text-amber-950 text-xs font-bold transition-colors">
                                                    <i class="fas fa-building text-amber-700"></i>
                                                    <span>View Agency & All Listings</span>
                                                </a>
                                            </div>
                                            @endif
                                        </div>
                                        @else
                                        <div class="mt-3 p-3 bg-[#FAF9F6] border border-[#E6E2D8] rounded-none">
                                            <div class="flex items-center gap-2.5">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-none bg-[#14181F] text-[#C8A45D] text-xs"><i class="fas fa-shield-halved"></i></span>
                                                @if($room->listed_by === 'admin' || !\App\Models\Setting::isOwnerModuleEnabled())
                                                <div>
                                                    <p class="text-xs font-bold text-[#14181F]">Verified Team Listing</p>
                                                    <p class="text-[10.5px] text-[#5A626E] font-medium">Checked &amp; managed by {{ \App\Models\Setting::get('website_name', 'ApnaNest') }} team</p>
                                                </div>
                                                @else
                                                <div>
                                                    <p class="text-xs font-bold text-[#14181F]">Direct Owner Listing</p>
                                                    <p class="text-[10.5px] text-[#5A626E] font-medium">100% Zero Brokerage &bull; Deal directly with homeowner</p>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endif

                                        @if($room->owner?->email)
                                        <div class="pt-2 border-t border-slate-200/60 text-center">
                                            <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Email Reference</p>
                                            <p class="font-medium text-slate-700 text-xs truncate mt-0.5">{{ $room->owner->email }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="mb-3.5 rounded-2xl border border-slate-200/90 bg-slate-50/80 px-4 py-3.5 text-center">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        {{ $room->listing_type === 'broker' ? 'Agent / Broker Mobile Number' : 'Owner Mobile Number' }}
                                    </p>
                                    <p class="mt-1 text-2xl font-black tracking-[.18em] text-slate-800">{{ $maskedOwnerPhone }}</p>
                                    @if(\App\Models\Setting::isContactUnlockEnabled())
                                        <p class="mt-1 text-xs text-slate-500 font-medium"><i class="fas fa-lock mr-1 text-slate-400"></i>Unlock to view complete number & WhatsApp</p>
                                    @else
                                        <p class="apna-paused-note mt-2"><i class="fas fa-circle-info"></i> Direct contact unlock is currently paused by admin.</p>
                                    @endif
                                </div>
                                @if(\App\Models\Setting::isContactUnlockEnabled())
                                @auth
                                    @php
                                        $activeSubscription = \App\Models\Subscription::where('user_id', Auth::id())->where('status', 'active')->whereHas('plan', fn ($q) => $q->where('type', 'user')->where('is_active', true))->with('plan')->first();
                                        $subscriptionRemaining = 0;
                                        if ($activeSubscription && $activeSubscription->plan && $activeSubscription->plan->type === 'user') {
                                            $usedContacts = $activeSubscription->usages()->where('usage_type', 'contact')->count();
                                            $subscriptionRemaining = max(0, ($activeSubscription->plan->contacts_limit ?? 0) - $usedContacts);
                                        }
                                    @endphp
                                     
                                    @if($subscriptionRemaining > 0)
                                        <div class="bg-emerald-50 border border-emerald-200 p-2.5 rounded-xl mb-3 text-xs text-emerald-800 flex items-center justify-center gap-1.5 font-bold">
                                            <i class="fas fa-crown text-emerald-600"></i> {{ $subscriptionRemaining }} contacts remaining in active plan
                                        </div>
                                    @endif

                                    @if(!filter_var(\App\Models\Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN))
                                        <div class="bg-emerald-50 border border-emerald-100 p-2.5 rounded-xl mb-3 text-xs text-emerald-800 flex items-center gap-2">
                                            <i class="fas fa-unlock text-emerald-600"></i>
                                            <span>Contact unlock is currently <strong>free</strong>.</span>
                                        </div>
                                        <button onclick="unlockContact({{ $room->id }})"
                                                class="w-full text-white font-extrabold py-3 px-4 rounded-xl shadow-md hover:shadow-lg transition text-sm flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700">
                                            <i class="fas fa-unlock"></i> Unlock Contact Free
                                        </button>
                                    @elseif(auth()->user()->free_unlocks > 0)
                                        <div class="bg-emerald-50 border border-emerald-100 p-2.5 rounded-xl mb-3 text-xs text-emerald-800 flex items-center gap-2">
                                            <i class="fas fa-gift text-emerald-600"></i>
                                            <span>You have <strong>{{ auth()->user()->free_unlocks }}</strong> free unlock credit{{ auth()->user()->free_unlocks > 1 ? 's' : '' }}!</span>
                                        </div>
                                        <button onclick="unlockContact({{ $room->id }})"
                                                class="w-full text-white font-extrabold py-3 px-4 rounded-xl shadow-md hover:shadow-lg transition text-sm flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 cursor-pointer">
                                            <i class="fas fa-unlock"></i> Unlock with Free Credit
                                        </button>
                                    @else
                                        <div class="flex items-center justify-between mb-3 px-1 text-xs">
                                            <span class="text-slate-500 font-medium">One-time fee:</span>
                                            <span class="font-black text-slate-900 text-sm">₹{{ \App\Models\Setting::get('unlock_fee', 49) }}</span>
                                        </div>
                                        <button onclick="unlockContact({{ $room->id }})"
                                                class="w-full text-white font-extrabold py-3 px-4 rounded-xl shadow-md hover:shadow-lg transition text-sm flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 cursor-pointer">
                                            <i class="fas fa-unlock"></i> Unlock Contact Now
                                        </button>
                                    @endif
                                    @if(\App\Models\Setting::isSubscriptionEnabled())
                                    <a href="{{ route('plans') }}" class="block mt-2.5 text-center text-xs text-emerald-700 font-semibold hover:underline">
                                        <i class="fas fa-crown mr-1"></i>View Multi-Contact Passes & Plans
                                    </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="block w-full text-white text-center font-extrabold py-3 px-4 rounded-xl shadow-md hover:shadow-lg transition text-sm bg-emerald-600 hover:bg-emerald-700">
                                        <i class="fas fa-arrow-right-to-bracket mr-2"></i>Login to Unlock Contact
                                    </a>
                                @endauth
                                @endif
                            @endif

                            @if(\App\Models\Setting::isPropertyEnquiryEnabled() && (!auth()->check() || (auth()->id() !== $room->user_id && auth()->id() !== $room->broker_id)))
                                <div class="mt-3.5 pt-3.5 border-t border-slate-100 flex flex-col gap-2">
                                    <button type="button" onclick="openLeadModal('site_visit')"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border-2 border-indigo-600 text-indigo-700 bg-indigo-50/60 hover:bg-indigo-600 hover:text-white font-bold text-xs transition duration-200 shadow-sm cursor-pointer">
                                        <i class="fas fa-calendar-check text-sm"></i>
                                        <span>Schedule Free Site Visit</span>
                                    </button>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" onclick="openLeadModal('offer_price')"
                                                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition shadow-sm cursor-pointer">
                                            <i class="fas fa-hand-holding-dollar text-emerald-600"></i>
                                            <span>Make Offer</span>
                                        </button>
                                        <button type="button" onclick="openLeadModal('general')"
                                                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition shadow-sm cursor-pointer">
                                            <i class="fas fa-paper-plane text-blue-600"></i>
                                            <span>Send Enquiry</span>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            <div class="border-t border-slate-100 pt-3 mt-3 flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-slate-400 text-[11px] block">{{ $room->listing_type === 'broker' ? 'Property Agent' : 'Listed By' }}</span>
                                    <span class="font-bold text-slate-800">
                                        @if($room->listing_type === 'broker')
                                            {{ $room->owner?->agency_name ?: ($room->owner?->name ?? 'Verified Agent') }}
                                        @else
                                            {{ $room->owner?->name ?? 'Property Owner' }}
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ Auth::check() ? route('complaints.create', ['room' => $room->id]) : route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 hover:text-rose-700 transition">
                                    <i class="fas fa-flag text-[11px]"></i> Report listing
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- COMPACT LOCATION --}}
                    @if($isUnlocked || ($isOwner ?? false))
                        @if($room->address || ($room->latitude && $room->longitude))
                        <div class="lg:order-4 bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                            <h2 class="text-base font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-map-location-dot"></i>
                                </span>
                                Property Location
                            </h2>
                            @if($room->address || $room->hide_exact_address)
                                <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3 mb-3 relative overflow-hidden">
                                    <div class="distance-tag hidden absolute top-0 right-0 bg-slate-900 text-white px-2.5 py-0.5 rounded-bl-lg text-[10px] font-bold shadow-xs" data-lat="{{ $room->latitude }}" data-lng="{{ $room->longitude }}">
                                        <i class="fas fa-location-arrow mr-1 text-emerald-400"></i><span class="distance-km">...</span> km away
                                    </div>
                                    @php
                                        $displayAddr = ($room->hide_exact_address && !($isOwner ?? false)) ? $room->displayAddress() : ($room->address . ', ' . $room->city);
                                    @endphp
                                    @if($room->latitude && $room->longitude && !$room->hide_exact_address)
                                        <a href="https://www.google.com/maps?q={{ $room->latitude }},{{ $room->longitude }}"
                                           target="_blank"
                                           class="text-slate-800 font-semibold flex items-center gap-2 hover:text-emerald-700 transition group text-sm">
                                            <i class="fas fa-location-dot text-emerald-600"></i>
                                            <span class="group-hover:underline">{{ $displayAddr }}@if($room->feature('pincode')) - {{ $room->feature('pincode') }}@endif</span>
                                            <i class="fas fa-arrow-up-right-from-square text-xs text-slate-400 group-hover:text-emerald-700"></i>
                                        </a>
                                    @else
                                        <p class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                                            <i class="fas fa-location-dot text-emerald-600"></i>
                                            <span>{{ $displayAddr }}@if($room->feature('pincode') && !$room->hide_exact_address) - {{ $room->feature('pincode') }}@endif</span>
                                        </p>
                                    @endif
                                    @if($room->hide_exact_address && !($isOwner ?? false))
                                        <div class="mt-2.5 pt-2 border-t border-slate-200/60 flex items-center gap-1.5 text-[11px] font-bold text-emerald-700">
                                            <i class="fas fa-shield-halved text-emerald-600"></i>
                                            <span>Anti-Bypass Privacy Protected: Exact flat & building number shared on verified visit request.</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            @if($room->latitude && $room->longitude && !$room->hide_exact_address)
                                <div id="roomMap" class="rounded-xl overflow-hidden shadow-xs border border-slate-200" style="height: 220px;"></div>
                            @elseif($room->address || $room->city)
                                <iframe
                                    class="rounded-xl overflow-hidden shadow-xs border border-slate-200"
                                    style="height:220px;width:100%;"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    src="https://www.google.com/maps?q={{ urlencode(trim(($room->hide_exact_address && !($isOwner ?? false) ? $room->displayAddress() : ($room->address ? $room->address . ', ' : '')) . ($room->city ?? '') . ', ' . ($room->state ?? '') . ', ' . ($room->country ?? 'India'))) }}&output=embed">
                                </iframe>
                            @endif
                        </div>
                        @endif
                    @else
                        <div class="apna-loc-locked-card lg:order-4 rounded-2xl overflow-hidden relative flex items-center justify-center">
                            <div class="apna-loc-locked-bg" aria-hidden="true"></div>
                            <div class="relative z-10 p-6 text-center w-full">
                                <div class="apna-loc-locked-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <h3 class="apna-loc-locked-title">Exact Location Locked</h3>
                                <p class="apna-loc-locked-sub">
                                    Unlock to view exact address, street name &amp; live navigation.
                                </p>
                                @if(\App\Models\Setting::isContactUnlockEnabled())
                                    <button type="button" onclick="unlockContact({{ $room->id }})" class="apna-gold-cta-btn">
                                        <i class="fas fa-unlock-alt"></i> Unlock Exact Address
                                    </button>
                                @else
                                    <span class="apna-loc-locked-note"><i class="fas fa-circle-info"></i> Shared after enquiry / visit request</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- COMPACT FEATURED CARD --}}
                    @auth
                        @if(Auth::id() === $room->user_id && !$room->is_featured)
                        <div class="feature-this-card rounded-none p-5">
                            <div class="flex items-center gap-2.5 mb-2">
                                <i class="feature-this-icon fas fa-rocket text-base"></i>
                                <h3 class="feature-this-title font-bold text-sm uppercase tracking-wider">Feature This</h3>
                            </div>
                            <p class="feature-this-desc text-xs mb-4">10x visibility for ₹{{ \App\Models\Setting::get('featured_fee', 99) }}</p>
                            <button onclick="makeFeatured({{ $room->id }})"
                                    class="feature-this-btn w-full font-bold py-2.5 px-4 rounded-none transition text-xs uppercase tracking-wider cursor-pointer">
                                <i class="fas fa-star mr-2"></i>Make Featured
                            </button>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        {{-- FULL-WIDTH COMMUTE & TRAVEL TIME CALCULATOR (Balances both columns, zero empty void) --}}
        <div class="apna-commute-band mt-6">
            @include('rooms.partials.show.commute-calculator')
        </div>
    </div>
</div>

@include('rooms.partials.show.related-rooms')
@include('rooms.partials.recently-viewed')
@include('rooms.partials.share-card-modal')

@include('rooms.partials.show.modals')

{{-- MOBILE STICKY BOTTOM CONTACT DOCK --}}
<div class="apna-mobile-sticky-dock md:hidden fixed left-0 right-0 z-[999] bg-white/98 backdrop-blur-md border-t px-3.5 py-2.5 flex items-center justify-between gap-2.5">
    {{-- Left: Price info --}}
    <div class="min-w-0 flex-1">
        @if($room->isForSell())
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 leading-none">Sale Price</div>
            <div class="text-base font-black text-slate-900 leading-tight truncate mt-0.5">₹{{ $room->displayPrice() }}</div>
            @if($room->ratePerSqft())
                <div class="text-[10px] font-bold text-emerald-600 leading-none">₹{{ number_format($room->ratePerSqft()) }}/sq.ft</div>
            @endif
        @else
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 leading-none">Monthly Rent</div>
            <div class="text-base font-black text-slate-900 leading-tight truncate mt-0.5">
                ₹{{ number_format($room->rent) }}<span class="text-[10px] font-semibold text-slate-400">/mo</span>
            </div>
            <div class="text-[10px] font-semibold text-slate-500 truncate leading-none">
                Deposit: {{ $room->deposit ? '₹' . number_format($room->deposit) : 'Nil' }}
            </div>
        @endif
    </div>

    {{-- Right: Actions --}}
    <div class="flex items-center gap-2 shrink-0">
        @if($isUnlocked && $hasOwnerPhone)
            {{-- WhatsApp Direct --}}
            <a href="{{ $waLink }}" target="_blank" rel="noopener"
               class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm text-lg transition active:scale-95"
               aria-label="WhatsApp chat with owner">
                <i class="fa-brands fa-whatsapp"></i>
            </a>

            {{-- Call Directly --}}
            <a href="tel:{{ $localPhoneDigits }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-black shadow-md transition active:scale-95"
               style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                <i class="fas fa-phone-alt text-[11px]"></i>
                <span>Call Now</span>
            </a>
        @elseif($isUnlocked)
            {{-- Already Unlocked (Owner / Admin / Verified Unlock) — No phone number on file --}}
            <button type="button" onclick="openShareModal()"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border text-lg transition active:scale-95 cursor-pointer"
                    style="background: var(--bg-primary, #F6F3EC); border-color: var(--border-subtle, #E4DDD0); color: var(--dark-primary, #0F1D32);"
                    title="Share property on WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </button>

            <span class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-extrabold shadow-xs"
                  style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                <i class="fas fa-circle-check text-[11px]"></i>
                <span>{{ $isOwner ? 'Owner Unlocked' : 'Unlocked' }}</span>
            </span>
        @else
            {{-- Share / WhatsApp Preview --}}
            <button type="button" onclick="openShareModal()"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border text-lg transition active:scale-95 cursor-pointer"
                    style="background: var(--bg-primary, #F6F3EC); border-color: var(--border-subtle, #E4DDD0); color: var(--dark-primary, #0F1D32);"
                    title="Share property on WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </button>

            {{-- Mobile Report Button --}}
            <a href="{{ Auth::check() ? route('complaints.create', ['room' => $room->id, 'category' => 'property_unavailable']) : route('login') }}"
               class="flex h-10 w-10 items-center justify-center rounded-xl border text-sm transition"
               style="background: #FFFFFF; border-color: var(--border-subtle, #E4DDD0); color: var(--text-secondary, #5A626E);"
               title="Report Fake / Already Rented">
                <i class="fas fa-flag"></i>
            </a>

            {{-- Unlock Contact Button (shown ONLY when locked) --}}
            <button type="button" onclick="unlockContact({{ $room->id }})"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-black shadow-md transition active:scale-95 cursor-pointer"
                    style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                <i class="fas fa-unlock text-[11px]"></i>
                <span>{{ filter_var(\App\Models\Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN) ? 'Unlock Contact' : 'View Contact' }}</span>
            </button>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Record view in Recently Viewed History
    try {
        let recent = JSON.parse(localStorage.getItem('recently_viewed_rooms') || '[]');
        recent = recent.filter(r => String(r.id) !== String({{ $room->id }}));
        const photoUrl = @json($room->photo_url ?: asset('assets/images/default-room.svg'));
        recent.unshift({
            id: {{ $room->id }},
            title: @json($room->title),
            slug: @json($room->slug),
            rent: {{ (float) ($room->isForSell() ? ($room->price ?? 0) : ($room->rent ?? 0)) }},
            price: {{ (float) ($room->price ?? 0) }},
            display_price: @json($room->displayPrice()),
            is_sell: {{ $room->isForSell() ? 'true' : 'false' }},
            is_for_sell: {{ $room->isForSell() ? 'true' : 'false' }},
            city: @json($room->city),
            image: photoUrl,
            photo: photoUrl,
            property_type: @json($room->propertyType?->name ?? ($room->roomTypeOption?->label ?? 'Property')),
            room_type: @json($room->roomTypeOption?->label ?? 'Room'),
            url: @json(route('rooms.show', $room->slug ?: $room->id)),
            viewed_at: Date.now()
        });
        if (recent.length > 8) recent = recent.slice(0, 8);
        localStorage.setItem('recently_viewed_rooms', JSON.stringify(recent));
    } catch (e) {}

    // Render recently viewed on page
    if (typeof renderRecentlyViewed === 'function') {
        renderRecentlyViewed({{ $room->id }});
    }

    window.trackRoomNestEvent?.('ViewContent', {
        content_type: 'room',
        content_ids: [@json((string) $room->id)],
        content_name: @json($room->title),
        city: @json($room->city),
        value: {{ (float) ($room->isForSell() ? ($room->price ?? 0) : ($room->rent ?? 0)) }},
        currency: 'INR'
    });
});
</script>
<script>
    let currentLightboxIndex = 0;
    const lightboxImages = {!! json_encode($room->photo_urls) !!};

    function updateLightboxUI() {
        const counter = document.getElementById('lightboxCounter');
        const prevBtn = document.getElementById('lightboxPrevBtn');
        const nextBtn = document.getElementById('lightboxNextBtn');
        const total = lightboxImages.length;
        if (counter) {
            counter.textContent = `${currentLightboxIndex + 1} / ${total}`;
        }
        const showNav = total > 1;
        if (prevBtn) prevBtn.style.display = showNav ? 'flex' : 'none';
        if (nextBtn) nextBtn.style.display = showNav ? 'flex' : 'none';
    }

    function openLightbox(index) {
        if (!lightboxImages.length) return;
        currentLightboxIndex = Math.max(0, Math.min(index, lightboxImages.length - 1));
        const modal = document.getElementById('lightboxModal');
        const img = document.getElementById('lightboxImage');
        img.src = lightboxImages[currentLightboxIndex];
        img.style.opacity = '1';
        updateLightboxUI();
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        setTimeout(() => {
            img.classList.remove('scale-95');
            img.classList.add('scale-100');
        }, 10);
    }

    function closeLightbox() {
        const modal = document.getElementById('lightboxModal');
        if (!modal || modal.classList.contains('hidden')) return;
        const img = document.getElementById('lightboxImage');
        img.classList.add('scale-95');
        img.classList.remove('scale-100');

        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 200);
    }

    function navigateLightbox(direction) {
        if (lightboxImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex + direction + lightboxImages.length) % lightboxImages.length;
        const img = document.getElementById('lightboxImage');
        img.style.opacity = '0';
        updateLightboxUI();
        setTimeout(() => {
            img.src = lightboxImages[currentLightboxIndex];
            img.style.opacity = '1';
        }, 150);
    }

    // Keyboard controls (only while lightbox is open)
    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('lightboxModal');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navigateLightbox(-1);
        if (e.key === 'ArrowRight') navigateLightbox(1);
    });

    // Swipeable mobile hero gallery controls
    function slideHeroGallery(dir) {
        const track = document.getElementById('heroGalleryTrack');
        if (!track) return;
        const w = track.clientWidth || 1;
        const total = parseInt(track.dataset.total || '1', 10);
        let idx = Math.round(track.scrollLeft / w) + dir;
        if (idx < 0) idx = total - 1;
        if (idx >= total) idx = 0;
        track.scrollTo({ left: idx * w, behavior: 'smooth' });
    }
    (function initHeroGalleryCounter() {
        const track = document.getElementById('heroGalleryTrack');
        const idxEl = document.getElementById('heroGalleryIndex');
        if (!track || !idxEl) return;
        let raf;
        track.addEventListener('scroll', () => {
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(() => {
                const w = track.clientWidth || 1;
                const total = parseInt(track.dataset.total || '1', 10);
                const cur = Math.min(total, Math.max(1, Math.round(track.scrollLeft / w) + 1));
                idxEl.textContent = String(cur);
            });
        }, { passive: true });
    })();

    // Description read more / read less on mobile
    function toggleRoomDescription() {
        const p = document.getElementById('apnaDescText');
        const btn = document.getElementById('apnaDescToggle');
        if (!p || !btn) return;
        const clamped = p.classList.toggle('is-clamped');
        btn.innerHTML = clamped
            ? 'Read more <i class="fas fa-chevron-down text-[10px] ml-0.5"></i>'
            : 'Read less <i class="fas fa-chevron-up text-[10px] ml-0.5"></i>';
    }
</script>
<!-- =================================================================
<!-- IMPORTANT: CSS and JS for Lite YouTube Embed                        
<!-- =================================================================
-->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const liteEmbeds = document.querySelectorAll('.youtube-lite-embed');

    liteEmbeds.forEach(embed => {
        embed.addEventListener('click', function() {
            const videoId = this.dataset.videoId;
            
            // Create the iframe element
            const iframe = document.createElement('iframe');
            iframe.setAttribute('width', '100%');
            iframe.setAttribute('height', '100%');
            iframe.setAttribute('src', `https://www.youtube.com/embed/${videoId}?autoplay=1`);
            iframe.setAttribute('frameborder', '0');
            iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
            iframe.setAttribute('allowfullscreen', '');

            // Replace the placeholder div with the iframe
            this.parentNode.replaceChild(iframe, this);
        });
    });
});
</script>

<script>
const razorpayKey = '{{ \App\Models\Setting::get("razorpay_key", "") }}';

let currentActionDetails = null;

function openPaymentSelectionModal(amount, actionType, roomId) {
    document.getElementById('payAmount').textContent = '₹' + amount;
    currentActionDetails = { amount, actionType, roomId };
    document.getElementById('paymentSelectionModal').classList.remove('hidden');
}

function closePaymentSelectionModal() {
    document.getElementById('paymentSelectionModal').classList.add('hidden');
    currentActionDetails = null;
}

async function confirmPaymentSelection(method) {
    if (!currentActionDetails) return;
    
    const { amount, actionType, roomId } = currentActionDetails;
    closePaymentSelectionModal();

    if (actionType === 'unlock') {
        await executeUnlock(roomId, method);
    } else if (actionType === 'feature') {
        await executeFeature(roomId, method);
    }
}

async function toggleWishlist(roomId) {
    @guest
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Login Required',
                text: 'Please log in to save this property to your wishlist.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                confirmButtonText: 'Log In Now',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("login") }}';
                }
            });
        } else {
            if (confirm('Please log in to save this property. Would you like to log in now?')) {
                window.location.href = '{{ route("login") }}';
            }
        }
        return;
    @endguest

    const btn = document.getElementById(`wishlist-btn-${roomId}`);
    const icon = document.getElementById(`wishlist-icon-${roomId}`) || (btn ? btn.querySelector('i') : null);
    const text = document.getElementById(`wishlist-text-${roomId}`) || (btn ? btn.querySelector('span') : null);

    try {
        if (btn) btn.disabled = true;
        const response = await fetch(`{{ url('/wishlist/toggle') }}/${roomId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            const err = await response.json().catch(() => ({}));
            throw new Error(err.message || 'Failed to toggle wishlist');
        }

        const data = await response.json();

        if (data.success) {
            if (data.status === 'added') {
                if (icon) {
                    icon.className = 'fas fa-heart text-sm text-rose-500';
                }
                if (text) {
                    text.textContent = 'Saved';
                }
                if (btn) {
                    btn.classList.add('border-rose-200', 'bg-rose-50', 'text-rose-600');
                    btn.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');
                    btn.setAttribute('title', 'Remove from wishlist');
                }
                if (typeof toastr !== 'undefined') {
                    toastr.success('Saved to your wishlist!');
                } else if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Saved to wishlist!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            } else {
                if (icon) {
                    icon.className = 'far fa-heart text-sm text-slate-400';
                }
                if (text) {
                    text.textContent = 'Save';
                }
                if (btn) {
                    btn.classList.remove('border-rose-200', 'bg-rose-50', 'text-rose-600');
                    btn.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
                    btn.setAttribute('title', 'Save to wishlist');
                }
                if (typeof toastr !== 'undefined') {
                    toastr.info('Removed from wishlist');
                } else if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: 'Removed from wishlist',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            }
        }
    } catch (error) {
        console.error('Wishlist toggle error:', error);
        if (typeof toastr !== 'undefined') {
            toastr.error(error.message || 'Error updating wishlist');
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Could not update wishlist'
            });
        }
    } finally {
        if (btn) btn.disabled = false;
    }
}

function unlockContact(roomId) {
    const feeEnabled = @json(filter_var(\App\Models\Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN));
    const fee = feeEnabled ? {{ \App\Models\Setting::get('unlock_fee', 49) }} : 0;
    
    @if(Auth::check())
        @php
            $hasFreeOption = !filter_var(\App\Models\Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN)
                || (Auth::user()->free_unlocks ?? 0) > 0
                || ($subscriptionRemaining ?? 0) > 0;
        @endphp
        const hasFreeOption = @json($hasFreeOption);
        if (!feeEnabled || hasFreeOption) {
            executeUnlock(roomId, 'free');
        } else {
            openPaymentSelectionModal(fee, 'unlock', roomId);
        }
    @else
        window.location.href = '{{ route("login") }}';
    @endif
}

async function executeUnlock(roomId, paymentMethod) {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        
        // Add payment_method to URL params or Body? Body is better for POST
        const response = await fetch(`{{ route('unlock.contact', ':id') }}`.replace(':id', roomId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ payment_method: paymentMethod }),
            credentials: 'same-origin'
        });
        
        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('CSRF token mismatch. Please refresh the page and try again.');
            }
            const errorData = await response.json().catch(() => ({ message: 'Failed to unlock contact' }));
            throw new Error(errorData.message || 'Failed to unlock contact');
        }
        
        const data = await response.json();
        
        if (data.success) {
            if (data.already_unlocked || data.wallet_used || data.free_credit_used) {
                if (data.subscription_used) {
                    toastr.success(`Contact unlocked using subscription! ${data.remaining_contacts} contacts remaining.`, 'Success');
                } else if (data.free_credit_used) {
                    toastr.success(`Contact unlocked using free credit! ${data.remaining_credits} credits remaining.`, 'Success');
                } else if (data.wallet_used) {
                    toastr.success(`Contact unlocked using wallet! New Balance: ₹${data.new_balance}`, 'Success');
                } else if (data.is_owner) {
                    toastr.info('You are the owner of this room', 'Info');
                } else {
                    toastr.success('Contact details unlocked', 'Success');
                }
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                await initiatePayment(data.payment_id, data.amount, 'unlock', roomId);
            }
        } else {
            toastr.error(data.message || 'Failed to unlock', 'Error');
        }
    } catch (error) {
        console.error('Error:', error);
        toastr.error(error.message || 'Something went wrong', 'Error');
    }
}

function makeFeatured(roomId) {
    const fee = {{ \App\Models\Setting::get('featured_fee', 99) }};
    openPaymentSelectionModal(fee, 'feature', roomId);
}

async function executeFeature(roomId, paymentMethod) {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const userRole = '{{ Auth::check() ? Auth::user()->role : "" }}';
        const featuredUrl = userRole === 'broker' ? '{{ route("agent.rooms.featured", ":id") }}' : '{{ route("owner.rooms.featured", ":id") }}';
        
        const response = await fetch(featuredUrl.replace(':id', roomId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ payment_method: paymentMethod }),
            credentials: 'same-origin'
        });
        
        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('CSRF token mismatch. Please refresh the page and try again.');
            }
            const errorData = await response.json().catch(() => ({ message: 'Failed to make featured' }));
            throw new Error(errorData.message || 'Failed to make featured');
        }
        
        const data = await response.json();
        
        if (data.success) {
            if (data.free_feature || data.wallet_used) {
                toastr.success(data.message || 'Room featured successfully!', 'Success');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                await initiatePayment(data.payment_id, data.amount, 'featured', roomId);
            }
        } else {
            toastr.error(data.message || 'Failed', 'Error');
        }
    } catch (error) {
        console.error('Error:', error);
        toastr.error(error.message || 'Something went wrong', 'Error');
    }
}

async function initiatePayment(paymentId, amount, type, referenceId) {
    try {
        if (type === 'unlock') {
            window.trackRoomNestEvent?.('InitiateCheckout', {
                content_type: 'room',
                content_ids: [String(referenceId)],
                value: Number(amount || 0),
                currency: 'INR'
            });
        }
        // Lazy load Razorpay SDK
        await loadRazorpaySDK();
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        
        // Check if Razorpay key is set
        if (!razorpayKey || razorpayKey === '' || razorpayKey === 'null') {
            toastr.error('Razorpay key not configured. Please add it in Business Settings.', 'Error');
            return;
        }
        
        // Create order
        const orderResponse = await fetch('{{ route("razorpay.createOrder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ payment_id: paymentId }),
            credentials: 'same-origin'
        });
        
        if (!orderResponse.ok) {
            const errorData = await orderResponse.json().catch(() => ({ message: 'Failed to create order' }));
            throw new Error(errorData.message || 'Failed to create order');
        }
        
        const orderData = await orderResponse.json();
        
        if (!orderData.success || !orderData.order_id) {
            throw new Error(orderData.message || 'Failed to create order');
        }
        
        const options = {
            key: razorpayKey,
            amount: orderData.amount * 100,
            currency: 'INR',
            name: '{{ \App\Models\Setting::get('website_name', 'RoomRental') }}',
            description: type === 'unlock' ? 'Unlock Contact Details' : 'Feature Room',
            order_id: orderData.order_id,
            handler: async function(response) {
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                    
                    // Verify payment
                    const verifyResponse = await fetch('{{ route("razorpay.verify") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            ...response,
                            payment_id: paymentId,
                            type: type,
                            reference_id: referenceId
                        }),
                        credentials: 'same-origin'
                    });
                    
                    if (!verifyResponse.ok) {
                        const errorData = await verifyResponse.json().catch(() => ({ message: 'Payment verification failed' }));
                        throw new Error(errorData.message || 'Payment verification failed');
                    }
                    
                    const verifyData = await verifyResponse.json();
                    
                    if (verifyData.status === 'success') {
                        if (type === 'unlock') {
                            const conversion = verifyData.conversion_data || {};
                            window.trackRoomNestEvent?.('Purchase', {
                                content_type: 'room',
                                content_ids: [String(referenceId)],
                                value: Number(conversion.amount || amount || 0),
                                currency: 'INR'
                            });
                        }
                        toastr.success('Payment successful! Contact details unlocked.', 'Success');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error(verifyData.message || 'Payment verification failed', 'Error');
                    }
                } catch (error) {
                    console.error('Verification error:', error);
                    toastr.error(error.message || 'Payment verification failed', 'Error');
                }
            },
            prefill: {
                name: '{{ Auth::user()->name ?? "" }}',
                email: '{{ Auth::user()->email ?? "" }}'
            },
            theme: {
                color: '#2563eb'
            }
        };
        
        const razorpay = new Razorpay(options);
        
        razorpay.on('payment.failed', function(response) {
            toastr.error('Payment failed: ' + (response.error.description || 'Unknown error'), 'Payment Failed');
        });
        
        razorpay.open();
        
    } catch (error) {
        console.error('Payment error:', error);
        toastr.error('Payment initialization failed: ' + error.message, 'Error');
    }
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}

// Change Main Image
function changeMainImage(imageSrc, imageId = 'mainImage') {
    const imgElement = document.getElementById(imageId);
    if (imgElement) {
        imgElement.src = imageSrc;
    }
}
</script>

<!-- Google Maps Integration -->
@include('partials.google-maps-loader')
<script>
const roomLat = {{ $room->latitude ?? 'null' }};
const roomLng = {{ $room->longitude ?? 'null' }};
</script>
@if($room->latitude && $room->longitude)
<script>
function initRoomGoogleMap() {
    const mapEl = document.getElementById('roomMap');
    const lockedEl = document.getElementById('lockedMap');
    const coords = { lat: {{ $room->latitude }}, lng: {{ $room->longitude }} };

    if (!window.ApnaGoogleMaps) return;

    window.ApnaGoogleMaps.load().then((gmaps) => {
        if (mapEl && !mapEl.__apnaGoogleMap) {
            const map = new gmaps.Map(mapEl, {
                center: coords,
                zoom: 15,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
            });
            const marker = new gmaps.Marker({
                position: coords,
                map: map,
                title: @json($room->title),
            });
            const infoWindow = new gmaps.InfoWindow({
                content: `
                    <div style="padding:6px;max-width:220px;font-family:inherit;">
                        <h3 style="font-weight:800;color:#0f172a;font-size:13px;margin:0 0 4px;">{{ e($room->title) }}</h3>
                        <p style="font-size:11px;color:#475569;margin:0 0 8px;">{{ e($room->city) }}</p>
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $room->latitude }},{{ $room->longitude }}" target="_blank" rel="noopener" style="display:inline-block;background:#0f172a;color:#fbbf24;font-size:11px;font-weight:700;padding:6px 10px;border-radius:6px;text-decoration:none;">Get Directions</a>
                    </div>
                `
            });
            marker.addListener('click', () => infoWindow.open(map, marker));
            infoWindow.open(map, marker);
            mapEl.__apnaGoogleMap = map;
        }

        if (lockedEl && !lockedEl.__apnaGoogleMap) {
            const lMap = new gmaps.Map(lockedEl, {
                center: coords,
                zoom: 14,
                disableDefaultUI: true,
                gestureHandling: 'none',
                draggable: false,
                scrollwheel: false,
            });
            new gmaps.Circle({
                strokeColor: '#0f172a',
                strokeOpacity: 0.4,
                strokeWeight: 1,
                fillColor: '#fbbf24',
                fillOpacity: 0.18,
                map: lMap,
                center: coords,
                radius: 350,
            });
            lockedEl.__apnaGoogleMap = lMap;
        }
    }).catch(() => {
        if (mapEl) window.ApnaGoogleMaps.renderUnavailable(mapEl);
        if (lockedEl) window.ApnaGoogleMaps.renderUnavailable(lockedEl, 'Location preview requires Google Maps.');
    });
}

    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('roomMap') || document.getElementById('lockedMap')) {
            initRoomGoogleMap();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        detectUserLocation((coords) => {
            const tags = document.querySelectorAll('.distance-tag');
            tags.forEach(tag => {
                const rLat = parseFloat(tag.dataset.lat);
                const rLng = parseFloat(tag.dataset.lng);
                if (rLat && rLng) {
                    const d = calculateDistance(coords.lat, coords.lng, rLat, rLng);
                    if (d) {
                        const s = tag.querySelector('.distance-km');
                        if (s) s.textContent = d;
                        tag.classList.remove('hidden');
                    }
                }
            });
        });
    });
</script>
@endif
@if(app()->environment('production') && \App\Models\Setting::get('google_ads_enabled') == '1')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roomViewLabel = '{{ \App\Models\Setting::get("google_ads_room_view_label") }}';
            if (roomViewLabel && typeof trackAdsConversion === 'function') {
                trackAdsConversion(roomViewLabel, 0, 'INR');
            }
        });
    </script>
@endif
@endpush
@endsection
