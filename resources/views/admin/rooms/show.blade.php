@extends('layouts.admin')

@section('title', 'Property Details: ' . $room->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@if($room->latitude && $room->longitude)
{{-- Google Maps loaded via partials.google-maps-loader --}}
@endif
<style>
.gallery-thumb.active, .gallery-thumb:hover {
    border-color: #4f46e5 !important;
}
.spec-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.spec-box-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
}
</style>
@endpush

@section('admin-content')
@php
    $photos = collect($room->photo_urls ?? [])->filter()->values();
    $mainPhoto = $photos->first() ?: asset('assets/images/default-room.svg');
    $approvalClass = match($room->listing_status) {
        'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'rejected' => 'bg-red-50 text-red-700 border-red-100',
        default => 'bg-amber-50 text-amber-700 border-amber-100',
    };
    $moderationClass = $room->moderation_status === 'normal'
        ? 'bg-slate-100 text-slate-700 border-slate-200'
        : 'bg-red-50 text-red-700 border-red-100';
    $currentAmenities = is_array($room->amenities) ? $room->amenities : (json_decode($room->amenities, true) ?? []);
    $currentLandmarks = is_array($room->landmarks) ? $room->landmarks : (json_decode($room->landmarks, true) ?? []);

    $formatIndianCurrency = function($num) {
        if (empty($num) || !is_numeric($num)) return null;
        $num = (float)$num;
        if ($num >= 10000000) {
            return '₹ ' . rtrim(rtrim(number_format($num / 10000000, 2), '0'), '.') . ' Crore';
        }
        if ($num >= 100000) {
            return '₹ ' . rtrim(rtrim(number_format($num / 100000, 2), '0'), '.') . ' Lakh';
        }
        return '₹ ' . number_format($num);
    };

    $priceFormatted = $room->isForSell()
        ? ($formatIndianCurrency($room->price) ?: '₹ ' . number_format((float)($room->price ?: $room->rent)))
        : '₹ ' . number_format((float)$room->rent) . ' / mo';

    $tokenFormatted = $formatIndianCurrency($room->feature('booking_token_amount'));
@endphp

<div class="space-y-5 p-5 lg:p-6">
    {{-- Header --}}
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('admin.all-rooms') }}" class="admin-theme-text text-xs font-bold inline-flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> All Listings
            </a>
            <p class="admin-theme-text mt-3 text-[10px] font-extrabold uppercase tracking-[.2em]">Property Management Overview</p>
            <div class="flex items-center gap-3 mt-1 flex-wrap">
                <h1 class="text-2xl font-black text-slate-950">{{ $room->title }}</h1>
                @if($room->isForSell())
                    <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-purple-100 text-purple-800 border border-purple-200">
                        <i class="fas fa-tag mr-1"></i> For Sale
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                        <i class="fas fa-key mr-1"></i> For Rent
                    </span>
                @endif
                @if($room->is_featured)
                    <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-amber-100 text-amber-800 border border-amber-200">
                        <i class="fas fa-star mr-1"></i> Featured
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">Property ID #{{ $room->id }} · {{ $room->city }} · Added {{ $room->created_at->format('d M Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('rooms.show', $room) }}" target="_blank" class="rounded-xl border bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-2xs inline-flex items-center gap-1.5">
                <i class="fas fa-up-right-from-square"></i> Public Preview
            </a>
            <x-admin.action-icon variant="edit" :href="route('admin.rooms.edit', $room)" title="Edit property" />
        </div>
    </header>

    {{-- Main 2-Column Grid --}}
    <div class="admin-room-show-grid">
        <main class="min-w-0 space-y-6">

            {{-- 1. PHOTO GALLERY (All photos with click-to-preview thumbnail switcher) --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-950 flex items-center gap-2">
                            <i class="fas fa-images text-indigo-600"></i> Property Media Showcase
                        </h2>
                        <p class="text-xs text-slate-500">Total {{ $photos->count() }} photo(s) uploaded for this listing</p>
                    </div>
                    @if($photos->count() > 0)
                        <span class="text-xs font-bold bg-slate-100 text-slate-700 px-3 py-1 rounded-lg">
                            Cover + {{ $photos->count() - 1 }} Gallery Items
                        </span>
                    @endif
                </div>

                {{-- Primary Display Frame --}}
                <div class="relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 aspect-video max-h-[420px] flex items-center justify-center">
                    <img id="activeMainPhoto" class="w-full h-full object-contain" src="{{ $mainPhoto }}" alt="{{ $room->title }}" loading="eager">
                </div>

                {{-- Thumbnails Row (All Photos) --}}
                @if($photos->count() > 1)
                    <div class="flex gap-2.5 overflow-x-auto pb-2 pt-1" id="photoThumbnailsStrip">
                        @foreach($photos as $idx => $photo)
                            <button type="button" class="gallery-thumb shrink-0 rounded-xl overflow-hidden border-2 transition cursor-pointer {{ $idx === 0 ? 'active ring-2 ring-indigo-600 border-indigo-600' : 'border-slate-200' }}" onclick="switchMainPhoto('{{ $photo }}', this)">
                                <img src="{{ $photo }}" alt="Thumbnail {{ $idx + 1 }}" class="h-16 w-24 object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Video Walkthrough Section --}}
                @if($room->video || $room->video_url)
                    <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if($room->video)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                                        <i class="fas fa-video"></i>
                                    </span>
                                    <div>
                                        <span class="block text-xs font-bold text-slate-800">Stored Video File</span>
                                        <span class="block text-[10px] text-slate-500">Self-hosted MP4/MOV tour</span>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $room->video) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-bold text-xs hover:bg-indigo-700 transition">
                                    <i class="fas fa-play mr-1"></i> View Video
                                </a>
                            </div>
                        @endif

                        @if($room->video_url)
                            <div class="p-3 rounded-xl bg-red-50/60 border border-red-200 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-9 h-9 rounded-lg bg-red-100 text-red-700 flex items-center justify-center font-bold shrink-0">
                                        <i class="fab fa-youtube text-base"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="block text-xs font-bold text-slate-800">YouTube / Vimeo Tour</span>
                                        <span class="block text-[10px] text-slate-500 truncate">{{ $room->video_url }}</span>
                                    </div>
                                </div>
                                <a href="{{ $room->video_url }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-red-600 text-white font-bold text-xs hover:bg-red-700 transition shrink-0">
                                    <i class="fas fa-arrow-up-right-from-square mr-1"></i> Open Tour
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </section>

            {{-- 2. KEY METRICS & KPI STRIP --}}
            <section class="admin-room-kpis admin-kpis">
                @if($room->isForSell())
                    <div class="admin-room-kpi">
                        <span>Purpose</span>
                        <strong class="text-purple-700"><i class="fas fa-tags mr-1"></i>For Sale</strong>
                    </div>
                    <div class="admin-room-kpi">
                        <span>Sale Price</span>
                        <strong class="text-purple-900">{{ $priceFormatted }}</strong>
                    </div>
                    @if($room->feature('booking_token_amount'))
                        <div class="admin-room-kpi">
                            <span>Token Amount</span>
                            <strong class="text-amber-700">{{ $tokenFormatted ?: '₹ ' . number_format((float)$room->feature('booking_token_amount')) }}</strong>
                        </div>
                    @endif
                    <div class="admin-room-kpi">
                        <span>Possession</span>
                        <strong>{{ $room->possessionLabel() }}</strong>
                    </div>
                @else
                    <div class="admin-room-kpi">
                        <span>Purpose</span>
                        <strong class="text-emerald-700"><i class="fas fa-key mr-1"></i>For Rent</strong>
                    </div>
                    <div class="admin-room-kpi">
                        <span>Monthly Rent</span>
                        <strong class="text-emerald-900">&#8377;{{ number_format((float) $room->rent) }} / mo</strong>
                    </div>
                    <div class="admin-room-kpi">
                        <span>Deposit</span>
                        <strong>&#8377;{{ number_format((float) $room->deposit) }}</strong>
                    </div>
                @endif

                <div class="admin-room-kpi">
                    <span>Built-up Area</span>
                    <strong>{{ $room->area_sqft ? number_format((float) $room->area_sqft) . ' sq ft' : '—' }}</strong>
                </div>

                <div class="admin-room-kpi">
                    <span>Furnishing</span>
                    <strong>{{ $room->furnishingTypeLabel() }}</strong>
                </div>

                <div class="admin-room-kpi">
                    <span>Public Status</span>
                    <strong>{{ ucfirst($room->status) }}</strong>
                </div>
            </section>

            {{-- 3. STEP 1 & 3: ARCHITECTURAL SPECIFICATIONS & PROPERTY ATTRIBUTES --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-sm">
                            <i class="fas fa-ruler-combined"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-950">Dimensions & Specifications (Step 3)</h2>
                            <p class="text-xs text-slate-500">Detailed floor layout, areas, vastu orientation and capacities</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-teal-700 bg-teal-50 border border-teal-200 px-3 py-1 rounded-lg">
                        {{ $room->propertyType?->name ?? 'Property' }} · {{ $room->propertyCategory?->name ?? 'Residential' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    {{-- Super Built-up Area --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-indigo-50 text-indigo-600">
                            <i class="fas fa-expand"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Super Built-up</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->feature('super_builtup_area') ? number_format((float)$room->feature('super_builtup_area')) . ' sq ft' : ($room->area_sqft ? number_format((float)$room->area_sqft) . ' sq ft' : 'Not specified') }}
                            </strong>
                        </div>
                    </div>

                    {{-- Carpet Area --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-sky-50 text-sky-600">
                            <i class="fas fa-vector-square"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Carpet Area</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->feature('carpet_area') ? number_format((float)$room->feature('carpet_area')) . ' sq ft' : 'Not specified' }}
                            </strong>
                        </div>
                    </div>

                    {{-- Built-up Area --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-teal-50 text-teal-600">
                            <i class="fas fa-chart-area"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Built-up Area</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->area_sqft ? number_format((float)$room->area_sqft) . ' sq ft' : 'Not specified' }}
                            </strong>
                        </div>
                    </div>

                    {{-- Bathrooms --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-amber-50 text-amber-600">
                            <i class="fas fa-bath"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Bathrooms</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->feature('bathrooms', $room->bathrooms) ?? 1 }} Bathroom(s)
                            </strong>
                        </div>
                    </div>

                    {{-- Balconies --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-emerald-50 text-emerald-600">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Balconies</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->feature('balconies', $room->balconies) ?? 1 }} Balcony/Balconies
                            </strong>
                        </div>
                    </div>

                    {{-- Facing / Vastu --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-purple-50 text-purple-600">
                            <i class="fas fa-compass"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Property Facing</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->feature('facing') ? $room->feature('facing') . ' Facing' : 'Not specified' }}
                            </strong>
                        </div>
                    </div>

                    {{-- Floor Details --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-blue-50 text-blue-600">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Floor Level</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                Floor {{ $room->feature('floor_no') ?? '—' }} of {{ $room->feature('total_floors') ?? '—' }} Floors
                            </strong>
                        </div>
                    </div>

                    {{-- Furnishing Status --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-rose-50 text-rose-600">
                            <i class="fas fa-couch"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Furnishing</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                {{ $room->furnishingTypeLabel() }}
                            </strong>
                        </div>
                    </div>

                    {{-- Parking / Water Details --}}
                    <div class="spec-box">
                        <div class="spec-box-icon bg-slate-100 text-slate-600">
                            <i class="fas fa-square-parking"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Parking / Water</span>
                            <strong class="block text-xs font-extrabold text-slate-900 mt-0.5 truncate">
                                {{ $room->feature('parking_type') ?: ($room->feature('water_supply') ?: 'Standard') }}
                            </strong>
                        </div>
                    </div>
                </div>

                {{-- Property Description --}}
                <div class="pt-3 border-t border-slate-100">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-2">Description</h3>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm leading-6 text-slate-700 whitespace-pre-line font-medium">
                        {{ $room->description ?: 'No detailed description provided.' }}
                    </div>
                </div>
            </section>

            {{-- 4. STEP 5: PRICING BREAKDOWN & BROKERAGE POLICY --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center font-bold text-sm">
                            <i class="fas fa-indian-rupee-sign"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-950">Commercial Terms & Brokerage Policy (Step 5)</h2>
                            <p class="text-xs text-slate-500">Financial breakdown, ownership deeds, and agent commission policy</p>
                        </div>
                    </div>
                </div>

                @if($room->isForSell())
                    {{-- SELL ATTRIBUTES GRID --}}
                    <div class="p-4 rounded-xl bg-purple-50/50 border border-purple-200 space-y-3">
                        <div class="text-xs font-black text-purple-950 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-tag text-purple-600"></i> Sale Commercials & Legal Deeds
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Total Sale Price</span>
                                <span class="block text-sm font-black text-purple-900 mt-0.5">
                                    {{ $formatIndianCurrency($room->price) ?: '₹ ' . number_format((float)$room->price) }}
                                </span>
                                <span class="block text-[10px] text-slate-400 font-medium">(₹ {{ number_format((float)$room->price) }})</span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Booking / Token Amount</span>
                                <span class="block text-sm font-black text-amber-700 mt-0.5">
                                    {{ $tokenFormatted ?: ($room->feature('booking_token_amount') ? '₹ ' . number_format((float)$room->feature('booking_token_amount')) : 'Not specified') }}
                                </span>
                                @if($room->feature('booking_token_amount'))
                                    <span class="block text-[10px] text-slate-400 font-medium">(₹ {{ number_format((float)$room->feature('booking_token_amount')) }})</span>
                                @endif
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Possession</span>
                                <span class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                    {{ $room->possessionLabel() }}
                                </span>
                                @if($room->feature('possession_date'))
                                    <span class="block text-[10px] text-slate-500 font-medium">Ready: {{ $room->feature('possession_date') }}</span>
                                @endif
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Property Age</span>
                                <span class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                    {{ $room->feature('property_age') ?: 'Under 1 year' }}
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Ownership Title</span>
                                <span class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                    {{ $room->ownership_type ?: ($room->feature('ownership_type') ?: 'Freehold') }}
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">RERA Registration</span>
                                <span class="block text-xs font-bold font-mono text-slate-800 mt-0.5 truncate">
                                    {{ $room->feature('rera_id') ?: 'Not registered' }}
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Bank Loan</span>
                                <span class="inline-flex items-center gap-1 text-xs font-bold mt-0.5 {{ $room->feature('is_bank_loan_approved', 1) ? 'text-emerald-700' : 'text-slate-500' }}">
                                    <i class="fas fa-{{ $room->feature('is_bank_loan_approved', 1) ? 'check-circle' : 'circle-xmark' }}"></i>
                                    {{ $room->feature('is_bank_loan_approved', 1) ? 'Approved' : 'Pending' }}
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-purple-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Price Negotiation</span>
                                <span class="inline-flex items-center gap-1 text-xs font-bold mt-0.5 {{ $room->feature('price_negotiable') ? 'text-indigo-700' : 'text-slate-600' }}">
                                    <i class="fas fa-{{ $room->feature('price_negotiable') ? 'handshake' : 'lock' }}"></i>
                                    {{ $room->feature('price_negotiable') ? 'Negotiable' : 'Fixed Price' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- RENT ATTRIBUTES GRID --}}
                    <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-200 space-y-3">
                        <div class="text-xs font-black text-emerald-950 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-key text-emerald-600"></i> Rental Commercials & Availability
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="p-3 rounded-lg bg-white border border-emerald-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Monthly Rent</span>
                                <span class="block text-sm font-black text-emerald-900 mt-0.5">
                                    &#8377;{{ number_format((float)$room->rent) }} / mo
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-emerald-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Security Deposit</span>
                                <span class="block text-sm font-black text-emerald-900 mt-0.5">
                                    &#8377;{{ number_format((float)$room->deposit) }}
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-emerald-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Preferred Tenant</span>
                                <span class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                    {{ $room->tenantTypeLabel() }}
                                </span>
                            </div>

                            <div class="p-3 rounded-lg bg-white border border-emerald-100">
                                <span class="block text-[10px] font-bold uppercase text-slate-400">Available From</span>
                                <span class="block text-xs font-extrabold text-slate-900 mt-0.5">
                                    {{ $room->availability_from ? \Carbon\Carbon::parse($room->availability_from)->format('d M Y') : ($room->feature('available_from') ? \Carbon\Carbon::parse($room->feature('available_from'))->format('d M Y') : 'Immediate') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- BROKERAGE & LISTING SOURCE TERMS --}}
                <div class="p-4 rounded-xl {{ $room->listing_type === 'broker' ? 'bg-amber-50/60 border border-amber-200' : 'bg-emerald-50/50 border border-emerald-200' }} flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl {{ $room->listing_type === 'broker' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }} flex items-center justify-center font-bold text-base">
                            <i class="fas fa-{{ $room->listing_type === 'broker' ? 'user-tie' : 'shield-check' }}"></i>
                        </span>
                        <div>
                            <span class="block text-xs font-black {{ $room->listing_type === 'broker' ? 'text-amber-950' : 'text-emerald-950' }}">
                                {{ $room->listing_type === 'broker' ? 'Verified Broker / Real Estate Agent Listing' : 'Direct Owner Listing (100% Zero Brokerage)' }}
                            </span>
                            <span class="block text-[11px] text-slate-500">
                                @if($room->listing_type === 'broker')
                                    Commission Policy: 
                                    @if($room->feature('brokerage_type') === 'zero')
                                        <strong>Zero Brokerage from Seeker / Buyer (0%)</strong>
                                    @elseif($room->feature('brokerage_type') === 'fixed')
                                        <strong>Fixed Fee: &#8377;{{ number_format((float)($room->feature('brokerage_value') ?: $room->broker_fee)) }}</strong>
                                    @else
                                        <strong>Standard Indian Market Terms (15–30 Days Rent / 1–2% of Sale)</strong>
                                    @endif
                                @else
                                    Tenants & buyers contact the direct owner without paying any brokerage fees.
                                @endif
                            </span>
                        </div>
                    </div>

                    @if($room->listing_type === 'broker' && $room->broker_fee > 0)
                        <div class="text-right">
                            <span class="block text-[10px] font-bold uppercase text-amber-700">Brokerage Fee</span>
                            <span class="block text-sm font-black text-amber-900">&#8377;{{ number_format((float)$room->broker_fee) }}</span>
                        </div>
                    @endif
                </div>
            </section>

            {{-- 5. STEP 4: AMENITIES & FACILITIES --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">
                            <i class="fas fa-check-double"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-950">Amenities & Lifestyle Facilities (Step 4)</h2>
                            <p class="text-xs text-slate-500">Total {{ count($currentAmenities) }} amenities verified for this property</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                    @forelse($currentAmenities as $amenity)
                        <div class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs font-bold text-slate-800">
                            <i class="fas fa-circle-check text-emerald-600 text-sm shrink-0"></i>
                            <span class="truncate">{{ $amenity }}</span>
                        </div>
                    @empty
                        <p class="col-span-full text-xs text-slate-500 py-3">No amenities selected for this property.</p>
                    @endforelse
                </div>
            </section>

            {{-- 6. STEP 2: LOCATION, GPS & NEARBY LANDMARKS --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center font-bold text-sm">
                            <i class="fas fa-location-dot"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-950">Location & Nearby Landmarks (Step 2)</h2>
                            <p class="text-xs text-slate-500">{{ $room->address ? $room->address . ', ' . $room->city : 'Map preview and saved coordinates.' }}</p>
                        </div>
                    </div>
                    @if($room->latitude && $room->longitude)
                        <a href="https://www.google.com/maps?q={{ $room->latitude }},{{ $room->longitude }}" target="_blank" class="rounded-xl border bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition inline-flex items-center gap-1 shadow-2xs">
                            <i class="fas fa-up-right-from-square text-indigo-600"></i> Open in Google Maps
                        </a>
                    @elseif($room->address || $room->city)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(trim(($room->address ? $room->address . ', ' : '') . ($room->city ?? ''))) }}" target="_blank" class="rounded-xl border bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition inline-flex items-center gap-1 shadow-2xs">
                            <i class="fas fa-magnifying-glass-location text-indigo-600"></i> Search on Maps
                        </a>
                    @endif
                </div>

                {{-- Address Table Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">Street Address</span>
                        <strong class="block text-slate-800 font-bold mt-0.5">{{ $room->address ?: 'Not provided' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">City / State</span>
                        <strong class="block text-slate-800 font-bold mt-0.5">{{ $room->city }}{{ $room->state ? ', ' . $room->state : '' }}</strong>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">Pincode / Country</span>
                        <strong class="block text-slate-800 font-bold mt-0.5">{{ $room->feature('pincode') ?: ($room->country ?? 'India') }}</strong>
                    </div>
                </div>

                {{-- Interactive Map View --}}
                @if($room->latitude && $room->longitude)
                    <div id="adminRoomMap"></div>
                    <div class="flex items-center justify-between text-xs px-2 text-slate-500">
                        <span><i class="fas fa-satellite-dish mr-1 text-indigo-600"></i> GPS: {{ $room->latitude }}, {{ $room->longitude }}</span>
                        <span class="text-emerald-700 font-bold"><i class="fas fa-check-circle mr-1"></i> Exact Location Pin Verified</span>
                    </div>
                @elseif($room->address || $room->city)
                    <iframe
                        class="admin-address-map"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.google.com/maps?q={{ urlencode(trim(($room->address ? $room->address . ', ' : '') . ($room->city ?? '') . ', ' . ($room->state ?? '') . ', ' . ($room->country ?? 'India'))) }}&output=embed">
                    </iframe>
                    <p class="rounded-xl bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                        <i class="fas fa-circle-info mr-1"></i> Map preview loaded using street address. Add precise GPS coordinates in Edit mode for an exact marker.
                    </p>
                @endif

                {{-- Landmarks Chips --}}
                @if(!empty($currentLandmarks))
                    <div class="pt-2">
                        <span class="block text-[10px] font-bold uppercase text-slate-400 mb-2">Nearby Transit & Landmarks</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($currentLandmarks as $landmark)
                                <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 inline-flex items-center gap-1.5">
                                    <i class="fas fa-train-subway text-indigo-600 text-xs"></i>
                                    {{ $landmark }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        </main>

        {{-- SIDEBAR: REVIEW, INTEGRITY & ADMINISTRATIVE ACTIONS --}}
        <aside class="admin-room-aside space-y-5">
            {{-- Reported Moderation Alert Box --}}
            @if($room->moderation_status === 'reported')
                <section class="rounded-2xl border-2 border-red-300 bg-red-50/90 p-5 shadow-sm space-y-3">
                    <div class="flex items-center gap-2 text-red-800">
                        <i class="fas fa-flag text-base text-red-600 animate-pulse"></i>
                        <h2 class="text-sm font-black uppercase tracking-wider">Listing Reported by Users</h2>
                    </div>
                    @if($room->moderation_note)
                        <div class="p-3 rounded-xl bg-white border border-red-200 text-xs font-mono text-slate-700 max-h-40 overflow-y-auto whitespace-pre-line">
{{ $room->moderation_note }}
                        </div>
                    @endif
                    <div class="space-y-2 pt-2">
                        <form method="POST" action="{{ route('admin.rooms.moderation-action', $room) }}">
                            @csrf
                            <input type="hidden" name="action" value="dismiss_report">
                            <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-1.5 transition shadow-xs">
                                <i class="fas fa-check-circle"></i> Dismiss Flag (Mark Safe)
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.rooms.moderation-action', $room) }}">
                            @csrf
                            <input type="hidden" name="action" value="suspend_listing">
                            <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs flex items-center justify-center gap-1.5 transition shadow-xs">
                                <i class="fas fa-pause-circle"></i> Suspend Listing
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.rooms.moderation-action', $room) }}">
                            @csrf
                            <input type="hidden" name="action" value="warn_host">
                            <button type="submit" class="w-full py-2.5 px-3 rounded-xl border border-red-300 bg-white text-red-700 hover:bg-red-50 font-bold text-xs flex items-center justify-center gap-1.5 transition">
                                <i class="fas fa-bell"></i> Send Warning to Host
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            {{-- Review Status Box --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <h2 class="text-sm font-extrabold text-slate-950 flex items-center justify-between">
                    <span>Listing Review Status</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $approvalClass }} uppercase">{{ $room->listing_status }}</span>
                </h2>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
                        <span class="font-bold">Room ID</span>
                        <strong class="font-mono">#{{ $room->id }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border px-3 py-2 {{ $approvalClass }}">
                        <span class="font-bold">Approval</span>
                        <strong class="uppercase">{{ $room->listing_status }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border px-3 py-2 {{ $moderationClass }}">
                        <span class="font-bold">Moderation</span>
                        <strong class="uppercase">{{ $room->moderation_status }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
                        <span class="font-bold">Public Status</span>
                        <strong class="uppercase">{{ $room->status }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
                        <span class="font-bold">Listing Fee</span>
                        <strong class="uppercase {{ $room->listing_fee_paid ? 'text-emerald-700 font-bold' : 'text-slate-500' }}">
                            {{ $room->listing_fee_paid ? 'Paid' : 'Unpaid' }}
                        </strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
                        <span class="font-bold">Featured Listing</span>
                        <strong class="uppercase {{ $room->is_featured ? 'text-amber-700 font-bold' : 'text-slate-500' }}">
                            {{ $room->is_featured ? 'Yes' : 'No' }}
                        </strong>
                    </div>
                </div>
            </section>

            {{-- Anti-Fraud & Integrity Audit --}}
            @php
                $fraudCheck = $room->detectDirectContactInfo();
                $duplicateRooms = $room->getSuspectedDuplicates(3);
            @endphp
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-extrabold text-slate-950 flex items-center gap-1.5">
                        <i class="fas fa-shield-halved text-indigo-600 text-xs"></i>
                        Integrity & Anti-Fraud Audit
                    </h2>
                    @if($fraudCheck['flagged'] || $duplicateRooms->isNotEmpty())
                        <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[9px] font-extrabold text-rose-700">Warning</span>
                    @else
                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-extrabold text-emerald-700">Clean</span>
                    @endif
                </div>

                <div class="space-y-2 text-xs">
                    {{-- Direct Contact Check --}}
                    @if($fraudCheck['flagged'])
                        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-3 text-rose-900">
                            <strong class="flex items-center gap-1.5 text-xs font-bold text-rose-700">
                                <i class="fas fa-triangle-exclamation"></i> Direct Contact Bypass Detected
                            </strong>
                            <p class="mt-1 text-[11px] text-rose-800 leading-tight">
                                Phone number or bypass phrase detected in description:
                            </p>
                            <div class="mt-1.5 flex flex-wrap gap-1">
                                @foreach($fraudCheck['matches'] as $match)
                                    <span class="rounded bg-rose-200/80 px-1.5 py-0.5 font-mono text-[10px] font-bold text-rose-950">{{ $match }}</span>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
                            <span>Phone Bypass Check</span>
                            <strong class="text-emerald-700 font-bold"><i class="fas fa-check-circle mr-1"></i>Passed</strong>
                        </div>
                    @endif

                    {{-- Duplicate Check --}}
                    @if($duplicateRooms->isNotEmpty())
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3 text-amber-900">
                            <strong class="flex items-center gap-1.5 text-xs font-bold text-amber-800">
                                <i class="fas fa-copy"></i> Suspected Duplicate Listing
                            </strong>
                            <p class="mt-1 text-[11px] text-amber-800 leading-tight">
                                Similar property found in the same locality:
                            </p>
                            <ul class="mt-2 space-y-1">
                                @foreach($duplicateRooms as $dup)
                                    <li>
                                        <a href="{{ route('admin.rooms.show', $dup->slug ?: $dup->id) }}" target="_blank" class="flex items-center justify-between rounded-lg bg-white/80 border border-amber-200 p-1.5 text-[11px] font-bold text-amber-950 hover:bg-white transition">
                                            <span class="truncate max-w-[150px]">#{{ $dup->id }} - {{ $dup->title }}</span>
                                            <span class="text-indigo-600"><i class="fas fa-external-link-alt text-[9px]"></i> View</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
                            <span>Duplicate Check</span>
                            <strong class="text-emerald-700 font-bold"><i class="fas fa-check-circle mr-1"></i>Unique</strong>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Assigned Account Holder (Owner vs Broker) --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-4">
                <h2 class="text-sm font-extrabold text-slate-950">
                    {{ $room->listing_type === 'broker' ? 'Assigned Broker / Agency' : 'Assigned Property Owner' }}
                </h2>
                <div class="flex items-center gap-3">
                    <div class="admin-theme-soft flex h-11 w-11 items-center justify-center rounded-xl text-sm font-extrabold">
                        {{ strtoupper(substr($room->owner?->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <a href="{{ $room->owner ? route('admin.owners.detail', $room->owner) : '#' }}" class="admin-theme-text block truncate text-sm font-extrabold">
                            {{ $room->owner?->agency_name ?: ($room->owner?->name ?? 'Unknown user') }}
                        </a>
                        <p class="truncate text-xs text-slate-500">{{ $room->owner?->email ?? 'Email unavailable' }}</p>
                    </div>
                </div>

                <dl class="space-y-2.5 text-xs pt-2 border-t border-slate-100">
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-400">Account Role</dt>
                        <dd class="font-bold uppercase">
                            <span class="px-2 py-0.5 rounded text-[10px] {{ $room->owner?->role === 'broker' ? 'bg-amber-100 text-amber-900 font-black' : 'bg-emerald-100 text-emerald-900 font-black' }}">
                                {{ $room->owner?->role ?? 'Owner' }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-400">User ID</dt>
                        <dd class="font-bold text-slate-700">#{{ $room->user_id }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-400">Phone</dt>
                        <dd class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span>{{ $room->owner?->phone ?? 'Not provided' }}</span>
                            @if($room->owner?->phone)
                                <x-admin.whatsapp-btn :phone="$room->owner->phone" :name="$room->owner->name" context="Property Listing #{{ $room->id }} ('{{ $room->title }}')" size="xs" />
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-400">KYC Status</dt>
                        <dd class="font-bold text-slate-700">{{ ucfirst(str_replace('_', ' ', $room->owner?->verification_status ?? 'unknown')) }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-400">Created At</dt>
                        <dd class="font-bold text-slate-700">{{ $room->created_at->format('d M Y') }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-400">Last Updated</dt>
                        <dd class="font-bold text-slate-700">{{ $room->updated_at->format('d M Y, h:i A') }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Quick Actions --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-3">
                <h2 class="text-sm font-extrabold text-slate-950">Administrative Actions</h2>
                <div class="space-y-2">
                    @if($room->listing_status !== 'approved')
                        <form method="POST" action="{{ route('admin.rooms.approve', $room) }}" class="admin-room-json-form">
                            @csrf
                            <button class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 transition py-3 text-sm font-bold text-white shadow-xs cursor-pointer">
                                <i class="fas fa-check mr-2"></i> Approve Listing
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admin.rooms.edit', $room) }}" class="flex items-center justify-center gap-2 w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 transition py-3 text-sm font-bold text-white shadow-xs">
                        <i class="fas fa-pen-to-square"></i> Edit Property Details
                    </a>

                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="admin-confirm" data-confirm-title="Delete this property listing?" data-confirm-text="This listing and its related data will be permanently removed." data-confirm-button="Yes, delete listing">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center justify-center gap-2 w-full rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 transition py-2.5 text-xs font-bold text-red-600">
                            <i class="fas fa-trash"></i> Delete Property
                        </button>
                    </form>
                </div>
            </section>

            {{-- Rejection Section --}}
            @if($room->listing_status !== 'rejected')
                <section class="rounded-2xl border bg-white p-5 shadow-sm space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-950">Reject Listing</h2>
                    <form method="POST" action="{{ route('admin.rooms.reject', $room) }}" class="admin-room-json-form space-y-3">
                        @csrf
                        <div class="max-h-52 space-y-2 overflow-y-auto pr-1">
                            @foreach($rejectionReasons as $reason)
                                <label class="flex cursor-pointer items-start gap-2 rounded-xl border border-slate-200 p-3 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                                    <input type="checkbox" name="reasons[]" value="{{ $reason->id }}" class="mt-0.5 rounded text-red-600">
                                    <span>{{ $reason->reason }}</span>
                                </label>
                            @endforeach
                        </div>
                        <textarea name="customReason" rows="3" class="w-full rounded-xl border-slate-200 text-sm p-3" placeholder="Optional custom reason"></textarea>
                        <button class="w-full rounded-xl bg-red-600 hover:bg-red-700 transition py-3 text-sm font-bold text-white shadow-xs cursor-pointer">
                            <i class="fas fa-ban mr-2"></i> Reject Listing
                        </button>
                    </form>
                </section>
            @endif
        </aside>
    </div>
</div>
@endsection

@push('scripts')
{{-- Google Maps Init --}}
@if($room->latitude && $room->longitude)
@include('partials.google-maps-loader')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('adminRoomMap');
    if (!mapElement || !window.ApnaGoogleMaps) return;

    const coords = { lat: {{ $room->latitude }}, lng: {{ $room->longitude }} };
    const roomTitle = @json($room->title);
    const roomCity = @json($room->city ?? '');

    window.ApnaGoogleMaps.load().then((gmaps) => {
        const map = new gmaps.Map(mapElement, {
            center: coords,
            zoom: 15,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: true,
        });
        const marker = new gmaps.Marker({
            position: coords,
            map: map,
            title: roomTitle,
        });
        const infoWindow = new gmaps.InfoWindow({
            content: `
                <div style="padding:6px;max-width:220px;">
                    <h3 style="margin:0 0 4px;font-weight:800;color:#0f172a;font-size:13px;">${roomTitle.replace(/</g,'&lt;')}</h3>
                    <p style="margin:0 0 8px;font-size:11px;color:#475569;">${roomCity.replace(/</g,'&lt;')}</p>
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $room->latitude }},{{ $room->longitude }}" target="_blank" rel="noopener" style="display:inline-block;border-radius:6px;background:#0f172a;padding:6px 10px;font-size:10px;font-weight:700;color:#fbbf24;text-decoration:none;">
                        Get Directions
                    </a>
                </div>
            `
        });
        marker.addListener('click', () => infoWindow.open(map, marker));
        infoWindow.open(map, marker);
    }).catch(() => {
        window.ApnaGoogleMaps.renderUnavailable(mapElement);
    });
});
</script>
@endif

{{-- Interactive Gallery Switcher --}}
<script>
function switchMainPhoto(src, btn) {
    const main = document.getElementById('activeMainPhoto');
    if (main) main.src = src;
    document.querySelectorAll('.gallery-thumb').forEach(b => {
        b.classList.remove('active', 'ring-2', 'ring-indigo-600', 'border-indigo-600');
        b.classList.add('border-slate-200');
    });
    if (btn) {
        btn.classList.add('active', 'ring-2', 'ring-indigo-600', 'border-indigo-600');
        btn.classList.remove('border-slate-200');
    }
}

{{-- JSON Form handlers --}}
document.querySelectorAll('.admin-room-json-form').forEach(form => {
    form.addEventListener('submit', async event => {
        event.preventDefault();
        const button = form.querySelector('button[type="submit"], button:not([type])');
        const original = button?.innerHTML;
        if (button) {
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
                body: new FormData(form)
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Request failed');
            toastr.success(data.message || 'Listing updated.', 'Success');
            setTimeout(() => window.location.reload(), 900);
        } catch (error) {
            toastr.error(error.message, 'Error');
            if (button) {
                button.disabled = false;
                button.innerHTML = original;
            }
        }
    });
});
</script>
@endpush
