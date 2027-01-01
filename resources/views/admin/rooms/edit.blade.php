@extends('layouts.admin')
@section('title', 'Edit Property #' . $room->id . ' - Multi-Step Wizard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-form.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<style>
#adminLocationMap {
    height: 380px !important;
    min-height: 380px !important;
    width: 100% !important;
    display: block !important;
    position: relative !important;
    z-index: 1 !important;
    border-radius: 16px !important;
}
.leaflet-container {
    height: 100% !important;
    width: 100% !important;
}
.step-circle.active {
    background-color: var(--primary, #4f46e5);
    border-color: var(--primary, #4f46e5);
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
}
.step-circle.completed {
    background-color: #10b981;
    border-color: #10b981;
    color: #ffffff;
}
.step-connector.completed {
    background-color: #10b981;
}
.purpose-card.selected {
    border-color: var(--primary, #4f46e5);
    background-color: #eef2ff;
}
</style>
@endpush

@section('admin-content')
@php
    $currentAmenities = is_array($room->amenities) ? $room->amenities : (json_decode($room->amenities, true) ?? []);
    $currentLandmarks = is_array($room->landmarks) ? $room->landmarks : (json_decode($room->landmarks, true) ?? []);
    $availableAmenities = \App\Models\RoomOption::optionsFor('amenity')->pluck('label')->concat(collect($currentAmenities)->diff(\App\Models\RoomOption::optionsFor('amenity')->pluck('label')))->unique();
    $initialPurpose = old('purpose', $room->purpose ?? 'rent');
    $currentUser = $owners->firstWhere('id', old('owner_id', $room->user_id));
    $isBrokerUser = ($currentUser?->role === 'broker') || ($room->listing_type === 'broker');
    $hasExistingPhotos = !empty($room->photo_urls) && count($room->photo_urls) > 0;
@endphp

<div class="w-full space-y-6 p-5 lg:p-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.all-rooms') }}" class="text-xs font-bold admin-theme-text inline-flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> Back to all listings
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Edit Property #{{ $room->id }}</h1>
            <p class="text-sm text-slate-500">6-step guided wizard to update specifications, pricing, media and status.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('rooms.show', $room) }}" target="_blank" class="rounded-xl border bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-2xs inline-flex items-center gap-1.5">
                <i class="fas fa-up-right-from-square"></i> Public View
            </a>
            <x-admin.action-icon variant="view" :href="route('admin.rooms.show', $room)" title="Admin overview" />
        </div>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-extrabold text-red-700">Please correct the highlighted errors:</p>
            <ul class="mt-2 list-disc pl-5 text-xs text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Stepper Navigation Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 sticky top-4 z-20">
        <div class="flex items-center justify-between gap-1 overflow-x-auto" id="stepper">
            @for ($i = 1; $i <= 6; $i++)
                <button type="button" class="step-btn flex flex-col items-center gap-1 min-w-[75px] flex-1 py-1 transition-all cursor-pointer" data-step="{{ $i }}">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold border-2 border-slate-200 bg-white text-slate-400 step-circle transition-all {{ $i === 1 ? 'active' : '' }}" id="stepCircle_{{ $i }}">
                        {{ $i }}
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-400 step-label" id="stepLabel_{{ $i }}">
                        @switch($i)
                            @case(1) User & Role @break
                            @case(2) Location @break
                            @case(3) Specs @break
                            @case(4) Amenities @break
                            @case(5) Pricing & Media @break
                            @case(6) Review @break
                        @endswitch
                    </span>
                </button>
                @if ($i < 6)
                    <div class="step-connector flex-1 h-0.5 bg-slate-200 rounded-full -mt-5 transition-colors" data-connector="{{ $i }}" id="stepConnector_{{ $i }}"></div>
                @endif
            @endfor
        </div>
    </div>

    {{-- Multi-Step Form --}}
    <form id="adminMultiStepForm" method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        @csrf
        @method('PUT')

        {{-- ========== STEP 1: USER, PURPOSE & BASIC DETAILS ========== --}}
        <div class="step-pane" data-step="1">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base font-bold">
                    <i class="fas fa-user-gear"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Step 1: Account Holder & Basic Property Info</h2>
                    <p class="text-xs text-slate-500">Select owner or broker, purpose (Rent/Sell) and classification</p>
                </div>
            </div>

            <div class="space-y-5">
                {{-- Account Holder Selector --}}
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Listing Account Holder (Leave empty for Admin Team)
                    </label>
                    <select name="owner_id" id="adminUserSelect" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium text-slate-800" onchange="syncUserRole(this)">
                        <option value="">-- Admin Team (No Owner / Broker) --</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" data-role="{{ $owner->role }}" @selected((string) old('owner_id', $room->owner?->role === 'admin' ? '' : $room->user_id) === (string) $owner->id)>
                                [{{ strtoupper($owner->role) }}] {{ $owner->name }} ({{ $owner->email }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 mt-1">Leave empty to keep this listing under your Admin Team account.</p>
                </div>

                {{-- Purpose Cards (Rent vs Sell) --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">Listing Purpose *</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if(\App\Models\Setting::isRentEnabled())
                        <label class="purpose-card relative flex items-center gap-3 p-4 rounded-2xl border-2 {{ $initialPurpose === 'rent' ? 'border-indigo-600 bg-indigo-50/40 selected' : 'border-slate-200 bg-white' }} cursor-pointer transition select-none" id="purposeCard_rent">
                            <input type="radio" name="purpose" value="rent" @checked($initialPurpose === 'rent') class="purpose-radio sr-only" onchange="handlePurposeChange('rent')">
                            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                                <i class="fas fa-key"></i>
                            </div>
                            <div>
                                <span class="block font-black text-slate-900 text-sm">Rent Out</span>
                                <span class="block text-[11px] text-slate-500">Monthly rental with security deposit</span>
                            </div>
                            <div class="ml-auto text-indigo-600 text-lg">
                                <i class="fas fa-circle-check"></i>
                            </div>
                        </label>
                        @endif

                        @if(\App\Models\Setting::isSellEnabled())
                        <label class="purpose-card relative flex items-center gap-3 p-4 rounded-2xl border-2 {{ $initialPurpose === 'sell' ? 'border-indigo-600 bg-indigo-50/40 selected' : 'border-slate-200 bg-white' }} cursor-pointer transition select-none" id="purposeCard_sell">
                            <input type="radio" name="purpose" value="sell" @checked($initialPurpose === 'sell') class="purpose-radio sr-only" onchange="handlePurposeChange('sell')">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-tags"></i>
                            </div>
                            <div>
                                <span class="block font-black text-slate-900 text-sm">Sell Property</span>
                                <span class="block text-[11px] text-slate-500">Total sale price and ownership transfer</span>
                            </div>
                            <div class="ml-auto text-slate-300 text-lg">
                                <i class="fas fa-circle-check"></i>
                            </div>
                        </label>
                        @endif
                    </div>
                </div>

                {{-- Title & Types --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Property Title *</label>
                        <input type="text" name="title" id="adminTitleInput" value="{{ old('title', $room->title) }}" required maxlength="150" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-semibold" placeholder="e.g. Spacious 3BHK Semi-Furnished Flat in Indiranagar">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Property Type *</label>
                        <select name="property_type_id" id="propertyTypeSelect" required class="w-full h-11 rounded-xl border border-slate-200 px-3 text-sm font-medium">
                            <option value="">Select property type</option>
                            @foreach($propertyTypes as $type)
                                <option value="{{ $type->id }}" data-slug="{{ $type->slug }}" @selected(old('property_type_id', $room->property_type_id) == $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Property Category *</label>
                        <select name="property_category_id" id="propertyCategorySelect" required class="w-full h-11 rounded-xl border border-slate-200 px-3 text-sm font-medium">
                            <option value="">Select category</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Property Description *</label>
                    <textarea name="description" id="adminDescInput" rows="4" required class="w-full rounded-xl border border-slate-200 p-3.5 text-sm" placeholder="Describe the layout, flooring, orientation, and community highlights...">{{ old('description', $room->description) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ========== STEP 2: LOCATION & LANDMARKS ========== --}}
        <div class="step-pane hidden" data-step="2">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base font-bold">
                    <i class="fas fa-location-dot"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Step 2: Location & Nearby Landmarks</h2>
                    <p class="text-xs text-slate-500">Exact street address, city, coordinates, and local transit points</p>
                </div>
            </div>

            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">City *</label>
                        <input type="text" name="city" id="adminCityInput" value="{{ old('city', $room->city) }}" required class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">State</label>
                        <input type="text" name="state" value="{{ old('state', $room->state) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Country</label>
                        <input type="text" name="country" value="{{ old('country', $room->country) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Pincode</label>
                        <input type="text" name="pincode" value="{{ old('pincode', $room->feature('pincode')) }}" maxlength="12" pattern="[0-9]{6}" placeholder="6-digit pincode" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Full Street Address *</label>
                    <input type="text" name="address" id="adminAddressInput" value="{{ old('address', $room->address) }}" required class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-medium" placeholder="Flat No / Unit, Building Name, Street & Colony">
                </div>

                @if(\App\Models\Setting::isColoniesEnabled())
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                            Colony / Gated Township (Optional Society Grouping)
                        </label>
                        <select name="colony_id" class="w-full h-11 rounded-xl border border-slate-200 px-3 text-sm font-medium">
                            <option value="">-- Standalone / None --</option>
                            @foreach(\App\Models\Colony::active()->orderBy('name')->get() as $colonyOption)
                                <option value="{{ $colonyOption->id }}" @selected(old('colony_id', $room->colony_id) == $colonyOption->id)>
                                    {{ $colonyOption->name }} ({{ $colonyOption->city }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">If this flat or plot is inside a registered colony/township, link it here to showcase on the colony microsite.</p>
                    </div>
                @endif

                {{-- Interactive Map Location Picker --}}
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 uppercase tracking-wide">
                                <i class="fas fa-map-location-dot text-indigo-600 mr-1"></i> Pin Exact Location on Map
                            </label>
                            <p class="text-[11px] text-slate-500">Search address, click on map or drag the marker to update GPS coordinates</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="adminLocateMeBtn" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer shadow-2xs">
                                <i class="fas fa-crosshairs text-indigo-600"></i> My Location
                            </button>
                            <span id="adminMapPinBadge" class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg {{ ($room->latitude && $room->longitude) ? '' : 'hidden' }}">
                                <i class="fas fa-check-circle mr-1"></i> Pin: {{ $room->latitude ? number_format((float)$room->latitude, 4) : '' }}, {{ $room->longitude ? number_format((float)$room->longitude, 4) : '' }}
                            </span>
                        </div>
                    </div>

                    {{-- Search on Map --}}
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="text" id="adminMapSearchInput" placeholder="Search area, locality, colony, landmark or city on map..." class="w-full h-10 rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs font-medium">
                            <i class="fas fa-search absolute left-3 top-3 text-slate-400 text-xs"></i>
                        </div>
                        <button type="button" id="adminMapSearchBtn" class="px-4 h-10 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                            Search Pin
                        </button>
                    </div>

                    {{-- Map Container --}}
                    <div id="adminLocationMap" style="height: 380px; min-height: 380px; width: 100%; display: block; position: relative; z-index: 1;" class="w-full rounded-2xl border border-slate-200 overflow-hidden bg-slate-100 shadow-inner"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Latitude (GPS)</label>
                        <input type="number" step="any" name="latitude" id="adminLatitudeInput" value="{{ old('latitude', $room->latitude) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-mono" placeholder="e.g. 22.7196">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Longitude (GPS)</label>
                        <input type="number" step="any" name="longitude" id="adminLongitudeInput" value="{{ old('longitude', $room->longitude) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-mono" placeholder="e.g. 75.8577">
                    </div>
                </div>

                {{-- Landmarks --}}
                <div class="pt-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Nearby Landmarks</label>
                        <button type="button" id="addLandmarkBtn" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-plus mr-1"></i> Add Another
                        </button>
                    </div>
                    <div id="landmarksContainer" class="space-y-2">
                        @forelse($currentLandmarks as $idx => $landmark)
                            <div class="landmark-row flex gap-2">
                                <input type="text" name="landmarks[]" value="{{ old('landmarks.'.$idx, $landmark) }}" class="flex-1 h-11 rounded-xl border border-slate-200 px-3.5 text-sm" placeholder="e.g. Near Metro Station / Shopping Mall">
                                <button type="button" class="remove-landmark px-3.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100" onclick="removeLandmark(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        @empty
                            <div class="landmark-row flex gap-2">
                                <input type="text" name="landmarks[]" value="{{ old('landmarks.0') }}" class="flex-1 h-11 rounded-xl border border-slate-200 px-3.5 text-sm" placeholder="e.g. Near Metro Station / Shopping Mall">
                                <button type="button" class="remove-landmark px-3.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100" onclick="removeLandmark(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 3: SPECIFICATIONS & DIMENSIONS ========== --}}
        <div class="step-pane hidden" data-step="3">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base font-bold">
                    <i class="fas fa-ruler-combined"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Step 3: Property Dimensions & Specifications</h2>
                    <p class="text-xs text-slate-500">Carpet area, super built-up, facing, floor numbers and furnishing</p>
                </div>
            </div>

            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Built-up Area (sq ft)</label>
                        <input type="number" min="0" step="0.01" name="area_sqft" value="{{ old('area_sqft', $room->area_sqft) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-semibold" placeholder="e.g. 1250">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Carpet Area (sq ft)</label>
                        <input type="number" min="0" name="carpet_area" value="{{ old('carpet_area', $room->feature('carpet_area')) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-semibold" placeholder="e.g. 980">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Super Built-up (sq ft)</label>
                        <input type="number" min="0" name="super_builtup_area" value="{{ old('super_builtup_area', $room->feature('super_builtup_area')) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm font-semibold" placeholder="e.g. 1400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Furnishing Status *</label>
                        <select name="furnishing_type" required class="w-full h-11 rounded-xl border border-slate-200 px-3 text-sm font-medium">
                            @foreach(App\Models\RoomOption::optionsFor('furnishing_type', $room->furnishing_option_id) as $option)
                                <option value="{{ $option->id }}" @selected(old('furnishing_type', $room->furnishing_option_id) == $option->id)>{{ $option->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Room Config / Unit Type</label>
                        <select name="room_type" class="w-full h-11 rounded-xl border border-slate-200 px-3 text-sm font-medium">
                            <option value="">Select Unit Type</option>
                            @foreach(App\Models\RoomOption::optionsFor('room_type', $room->room_type_option_id) as $option)
                                <option value="{{ $option->id }}" @selected(old('room_type', $room->room_type_option_id) == $option->id)>{{ $option->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Bathrooms</label>
                        <input type="number" min="0" name="bathrooms" value="{{ old('bathrooms', $room->feature('bathrooms', $room->bathrooms) ?? 1) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Balconies</label>
                        <input type="number" min="0" name="balconies" value="{{ old('balconies', $room->feature('balconies', $room->balconies) ?? 1) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Property Facing / Vastu</label>
                        <select name="facing" class="w-full h-11 rounded-xl border border-slate-200 px-3 text-sm font-medium">
                            <option value="">Select Direction</option>
                            @foreach(['East', 'North', 'North-East', 'West', 'South', 'North-West', 'South-East', 'South-West'] as $dir)
                                <option value="{{ $dir }}" @selected(old('facing', $room->feature('facing')) === $dir)>{{ $dir }} Facing</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Floor Number</label>
                        <input type="number" name="floor_no" value="{{ old('floor_no', $room->feature('floor_no', 1)) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm" placeholder="e.g. 3">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Total Building Floors</label>
                        <input type="number" name="total_floors" value="{{ old('total_floors', $room->feature('total_floors', 5)) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm" placeholder="e.g. 10">
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 4: AMENITIES & FACILITIES ========== --}}
        <div class="step-pane hidden" data-step="4">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base font-bold">
                    <i class="fas fa-check-double"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Step 4: Facilities & Amenities</h2>
                    <p class="text-xs text-slate-500">Check off all lifestyle, security and infrastructure amenities</p>
                </div>
            </div>

            <div class="amenity-grid grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($availableAmenities as $amenity)
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 p-3 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity }}" @checked(in_array($amenity, old('amenities', $currentAmenities))) class="rounded text-indigo-600 h-4 w-4">
                        <span>{{ $amenity }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ========== STEP 5: PRICING, MEDIA & BROKERAGE ========== --}}
        <div class="step-pane hidden" data-step="5">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base font-bold">
                    <i class="fas fa-indian-rupee-sign"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Step 5: Pricing, Photos & Brokerage</h2>
                    <p class="text-xs text-slate-500">Enter pricing according to purpose and manage property media</p>
                </div>
            </div>

            <div class="space-y-6">
                {{-- SELL PRICING SECTION --}}
                @if(\App\Models\Setting::isSellEnabled())
                <div id="stepSellPricing" class="space-y-4 p-4 rounded-2xl bg-purple-50/60 border border-purple-200 {{ $initialPurpose === 'sell' ? '' : 'hidden' }}">
                    <div class="text-xs font-black text-purple-950 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-tag text-purple-600"></i> Sale Pricing & Ownership Attributes
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Total Sale Price (₹) *</label>
                                <span id="adminPriceBadge" class="text-xs font-bold text-purple-700"></span>
                            </div>
                            <input type="number" min="0" name="price" id="adminPriceInput" value="{{ old('price', $room->price ?? ($room->purpose === 'sell' ? $room->rent : null)) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-bold" placeholder="e.g. 6500000">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Booking / Token Amount (₹)</label>
                                <span id="adminTokenBadge" class="text-xs font-bold text-amber-700"></span>
                            </div>
                            <input type="number" min="0" name="booking_token_amount" id="adminTokenInput" value="{{ old('booking_token_amount', $room->feature('booking_token_amount')) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-bold" placeholder="e.g. 51000">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Possession Status</label>
                            <select name="possession_status" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="ready_to_move" @selected(old('possession_status', $room->possession_status) === 'ready_to_move')>Ready to Move</option>
                                <option value="under_construction" @selected(old('possession_status', $room->possession_status) === 'under_construction')>Under Construction</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Possession Date / Ready By</label>
                            <input type="text" name="possession_date" value="{{ old('possession_date', $room->feature('possession_date')) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm" placeholder="e.g. Immediate / Dec 2026">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Property Age</label>
                            <select name="property_age" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Select Age</option>
                                @foreach(['Under 1 year', '1-3 years', '3-5 years', '5-10 years', '10+ years'] as $age)
                                    <option value="{{ $age }}" @selected(old('property_age', $room->feature('property_age')) === $age)>{{ $age }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Ownership Type</label>
                            <select name="ownership_type" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                @foreach(['Freehold', 'Leasehold', 'Power of Attorney', 'Co-Operative Society'] as $own)
                                    <option value="{{ $own }}" @selected(old('ownership_type', $room->ownership_type ?: $room->feature('ownership_type')) === $own)>{{ $own }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">RERA Registration ID</label>
                            <input type="text" name="rera_id" value="{{ old('rera_id', $room->feature('rera_id')) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-mono" placeholder="e.g. PRM/KA/RERA/...">
                        </div>

                        <div class="flex items-center gap-4 pt-6">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                                <input type="checkbox" name="price_negotiable" value="1" @checked(old('price_negotiable', $room->feature('price_negotiable'))) class="rounded text-purple-600 h-4 w-4">
                                <span>Price Negotiable</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                                <input type="checkbox" name="is_bank_loan_approved" value="1" @checked(old('is_bank_loan_approved', $room->feature('is_bank_loan_approved', 1))) class="rounded text-purple-600 h-4 w-4">
                                <span>Bank Loan Approved</span>
                            </label>
                        </div>

                        {{-- Bank Loan & Title Mortgage Clarity --}}
                        <div class="col-span-full mt-2 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <div class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fas fa-building-columns text-emerald-600"></i>
                                <span>Bank Loan, Down Payment & Title Mortgage</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Active Loan on Property?</label>
                                    <select name="existing_loan_status" class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                        <option value="no_loan" @selected(old('existing_loan_status', $room->feature('existing_loan_status', 'no_loan')) === 'no_loan')>No Loan (100% Clear Title)</option>
                                        <option value="active_loan" @selected(old('existing_loan_status', $room->feature('existing_loan_status')) === 'active_loan')>Active Loan Running</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Min Down Payment %</label>
                                    <input type="number" name="min_down_payment_pct" min="5" max="50" value="{{ old('min_down_payment_pct', $room->feature('min_down_payment_pct', 20)) }}" placeholder="e.g. 20"
                                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Max Bank Loan %</label>
                                    <input type="number" name="max_loan_pct" min="50" max="95" value="{{ old('max_loan_pct', $room->feature('max_loan_pct', 80)) }}" placeholder="e.g. 80"
                                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved Banks</label>
                                    <input type="text" name="approved_banks" value="{{ old('approved_banks', $room->feature('approved_banks', 'SBI, HDFC, ICICI, Axis Bank')) }}" placeholder="e.g. SBI, HDFC, ICICI"
                                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- RENT PRICING SECTION --}}
                @if(\App\Models\Setting::isRentEnabled())
                <div id="stepRentPricing" class="space-y-4 p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 {{ $initialPurpose === 'sell' ? 'hidden' : '' }}">
                    <div class="text-xs font-black text-emerald-950 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-key text-emerald-600"></i> Monthly Rental & Security Deposit
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Monthly Rent (₹) *</label>
                                <span id="adminRentBadge" class="text-xs font-bold text-emerald-700"></span>
                            </div>
                            <input type="number" min="0" name="rent" id="adminRentInput" value="{{ old('rent', $room->rent) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-bold" placeholder="e.g. 18000">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Security Deposit (₹)</label>
                                <span id="adminDepositBadge" class="text-xs font-bold text-emerald-700"></span>
                            </div>
                            <input type="number" min="0" name="deposit" id="adminDepositInput" value="{{ old('deposit', $room->deposit) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-bold" placeholder="e.g. 36000">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Preferred Tenant</label>
                            <select name="tenant_type" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Any</option>
                                @foreach(App\Models\RoomOption::optionsFor('tenant_type', $room->tenant_option_id) as $option)
                                    <option value="{{ $option->id }}" @selected(old('tenant_type', $room->tenant_option_id) == $option->id)>{{ $option->label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Available From</label>
                            <input type="date" name="available_from" value="{{ old('available_from', $room->feature('available_from') ?: $room->availability_from) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm">
                        </div>
                    </div>

                    {{-- Additional Rental Terms & Tenant Guidelines --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-200/80">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Maintenance (₹/mo)</label>
                            <input type="number" min="0" name="maintenance_charges" value="{{ old('maintenance_charges', $room->feature('maintenance_charges')) }}" placeholder="e.g. 1500" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Maintenance Type</label>
                            <select name="maintenance_type" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="extra" @selected(old('maintenance_type', $room->feature('maintenance_type', 'extra')) === 'extra')>Extra (Not in Rent)</option>
                                <option value="included" @selected(old('maintenance_type', $room->feature('maintenance_type')) === 'included')>Included in Rent</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Lock-in Period (Months)</label>
                            <input type="number" min="0" name="lockin_period_months" value="{{ old('lockin_period_months', $room->feature('lockin_period_months')) }}" placeholder="e.g. 6" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Notice Period (Days)</label>
                            <input type="number" min="0" name="notice_period_days" value="{{ old('notice_period_days', $room->feature('notice_period_days')) }}" placeholder="e.g. 30" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Food Preference</label>
                            <select name="food_preference" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="any" @selected(old('food_preference', $room->feature('food_preference', 'any')) === 'any')>No Food Restriction (All Allowed)</option>
                                <option value="veg_only" @selected(old('food_preference', $room->feature('food_preference')) === 'veg_only')>Vegetarian Only</option>
                                <option value="non_veg_allowed" @selected(old('food_preference', $room->feature('food_preference')) === 'non_veg_allowed')>Non-Veg Allowed</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Pet Friendly?</label>
                            <select name="pet_friendly" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="0" @selected((string) old('pet_friendly', $room->feature('pet_friendly') ? '1' : '0') === '0')>No Pets Allowed</option>
                                <option value="1" @selected((string) old('pet_friendly', $room->feature('pet_friendly') ? '1' : '0') === '1')>Yes, Pets Allowed</option>
                            </select>
                        </div>
                    </div>

                    {{-- Utilities & Property Type Specific Specs (Plot / Commercial) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-200/80">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Parking Type</label>
                            <select name="parking_type" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Select Parking</option>
                                @foreach(['Covered Car + Bike', 'Covered Car Only', 'Open Car Parking', 'Bike Only', 'No Parking'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('parking_type', $room->feature('parking_type')) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Water Supply</label>
                            <select name="water_supply" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Select Water Supply</option>
                                @foreach(['24x7 Corporation + Borewell', 'Corporation / Municipal', 'Borewell Only', 'Tanker Supply'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('water_supply', $room->feature('water_supply')) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Power Backup</label>
                            <select name="power_backup" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Select Backup</option>
                                @foreach(['Full DG Backup', 'Partial / Inverter', 'No Backup'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('power_backup', $room->feature('power_backup')) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-200/80">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Plot Area (optional)</label>
                            <input type="number" min="0" name="plot_area" value="{{ old('plot_area', $room->feature('plot_area')) }}" placeholder="For Plot/Land" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Plot Area Unit</label>
                            <select name="plot_area_unit" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="sqft" @selected(old('plot_area_unit', $room->feature('plot_area_unit', 'sqft')) === 'sqft')>Sq. Ft.</option>
                                <option value="sqyd" @selected(old('plot_area_unit', $room->feature('plot_area_unit')) === 'sqyd')>Sq. Yards</option>
                                <option value="gaj" @selected(old('plot_area_unit', $room->feature('plot_area_unit')) === 'gaj')>Gaj</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Gated / Boundary Wall</label>
                            <select name="gated_community" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="0" @selected((string) old('gated_community', $room->feature('gated_community') ? '1' : '0') === '0')>No</option>
                                <option value="1" @selected((string) old('gated_community', $room->feature('gated_community') ? '1' : '0') === '1')>Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-200/80">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Commercial Type (optional)</label>
                            <select name="commercial_type" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Not Commercial</option>
                                @foreach(['Office Space', 'Retail Shop', 'Showroom', 'Warehouse / Godown', 'Co-working'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('commercial_type', $room->feature('commercial_type')) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Road Frontage (Ft)</label>
                            <input type="number" min="0" name="frontage_width_ft" value="{{ old('frontage_width_ft', $room->feature('frontage_width_ft')) }}" placeholder="e.g. 20" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Washroom Type</label>
                            <select name="washroom_type" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="">Select Washroom</option>
                                @foreach(['Private Washroom', 'Shared Washroom', 'No Washroom'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('washroom_type', $room->feature('washroom_type')) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Main Road Facing?</label>
                            <select name="is_main_road_facing" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="0" @selected((string) old('is_main_road_facing', $room->feature('is_main_road_facing') ? '1' : '0') === '0')>No</option>
                                <option value="1" @selected((string) old('is_main_road_facing', $room->feature('is_main_road_facing') ? '1' : '0') === '1')>Yes</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Corner Property?</label>
                            <select name="is_corner_property" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium">
                                <option value="0" @selected((string) old('is_corner_property', $room->feature('is_corner_property') ? '1' : '0') === '0')>No</option>
                                <option value="1" @selected((string) old('is_corner_property', $room->feature('is_corner_property') ? '1' : '0') === '1')>Yes</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Suitable For (Commercial)</label>
                            <select name="suitable_for[]" multiple class="w-full min-h-[44px] rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium">
                                @foreach(['IT Office', 'Retail Store', 'Clinic / Pharmacy', 'Coaching / Tuition', 'Cafe / Restaurant', 'Storage'] as $opt)
                                    <option value="{{ $opt }}" @selected(in_array($opt, (array) old('suitable_for', (array) $room->feature('suitable_for', []))))>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- BROKERAGE SECTION --}}
                <div id="stepBrokerageSection" class="{{ $isBrokerUser ? '' : 'hidden' }} p-4 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-3">
                    <div class="text-xs font-black text-amber-950 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-briefcase text-amber-600"></i> Brokerage & Commission Terms
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Brokerage Policy</label>
                            <select name="brokerage_type" id="adminBrokerageType" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium" onchange="updateBrokerageHint(this.value)">
                                <option value="standard" @selected(old('brokerage_type', $room->feature('brokerage_type', 'standard')) === 'standard')>Standard Market Commission (15–30 days / 1–2%)</option>
                                <option value="zero" @selected(old('brokerage_type', $room->feature('brokerage_type')) === 'zero')>Zero Brokerage from Seeker (0%)</option>
                                <option value="fixed" @selected(old('brokerage_type', $room->feature('brokerage_type')) === 'fixed')>Fixed Flat Fee (₹)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Commission Amount (₹)</label>
                            <input type="number" min="0" name="broker_fee" id="adminBrokerFeeInput" value="{{ old('broker_fee', $room->broker_fee ?? 0) }}" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-semibold">
                            <p id="adminBrokerHint" class="text-[10px] text-amber-800 mt-1 font-medium">Standard Indian market terms apply upon successful closing.</p>
                        </div>
                    </div>
                </div>

                {{-- PHOTO UPLOADS --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">Property Photos (Up to 10 photos)</label>

                    {{-- Existing Photos Display --}}
                    @if($hasExistingPhotos)
                        <div class="mb-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-slate-700">
                                    <i class="fas fa-images text-indigo-600 mr-1"></i> Current Active Photos ({{ count($room->photo_urls) }})
                                </span>
                                <span class="text-[11px] text-slate-500">Uploading new photos below will replace this set</span>
                            </div>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($room->photo_urls as $photoUrl)
                                    <img src="{{ $photoUrl }}?v={{ $room->updated_at->timestamp }}" width="400" height="300" class="h-20 w-28 rounded-xl border border-slate-200 object-cover shadow-2xs" loading="lazy" decoding="async" onerror="this.style.display='none'">
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <label for="roomPhotos" class="upload-drop flex cursor-pointer flex-col items-center justify-center rounded-2xl bg-slate-50 p-6 text-center border-2 border-dashed border-slate-200 hover:bg-slate-100 transition">
                        <i class="fas fa-cloud-arrow-up text-3xl text-indigo-600 mb-2"></i>
                        <span class="text-sm font-bold text-slate-700">Click to browse or drop new replacement images</span>
                        <span class="text-xs text-slate-400 mt-0.5">JPG, PNG or WebP · Up to 10 photos · Max 5 MB each</span>
                    </label>
                    <input id="roomPhotos" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="hidden">
                    <div id="photoPreview" class="mt-3 flex flex-wrap gap-2.5"></div>
                    <p id="photoSelection" class="mt-2 text-xs text-slate-500 font-medium">
                        {{ $hasExistingPhotos ? 'No replacement photos selected (existing photos will be kept).' : 'No photos selected yet.' }}
                    </p>
                </div>

                {{-- VIDEO UPLOAD & URL --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Replace Video Tour File (MP4/MOV)</label>
                        <input type="file" name="video" accept="video/*" class="w-full rounded-xl border border-slate-200 bg-white p-2.5 text-xs text-slate-700">
                        @if($room->video)
                            <a href="{{ asset('storage/'.$room->video) }}" target="_blank" class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-circle-play"></i> View Current Stored Video
                            </a>
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">YouTube or Vimeo Tour URL</label>
                        <input type="url" name="video_url" value="{{ old('video_url', $room->video_url) }}" class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-sm" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 6: REVIEW & PUBLISH CONTROLS ========== --}}
        <div class="step-pane hidden" data-step="6">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base font-bold">
                    <i class="fas fa-clipboard-check"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Step 6: Review & Final Publishing Controls</h2>
                    <p class="text-xs text-slate-500">Verify property modifications and update visibility & approval status</p>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Live Summary Preview Box --}}
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/90" id="reviewSummaryBox">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">Listing Snapshot</h3>
                    <div id="reviewContentGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                        {{-- Populated dynamically by JS --}}
                    </div>
                </div>

                {{-- Admin Status & Promotion Controls --}}
                <div class="p-5 rounded-2xl bg-indigo-50/50 border border-indigo-200 space-y-4">
                    <h3 class="text-xs font-black uppercase tracking-wider text-indigo-950 flex items-center gap-1.5">
                        <i class="fas fa-shield-halved text-indigo-600"></i> Publishing, Approval & Featured Status
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Approval Status</label>
                            <select name="listing_status" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-800">
                                @foreach(['pending', 'approved', 'rejected'] as $statusVal)
                                    <option value="{{ $statusVal }}" @selected(old('listing_status', $room->listing_status) === $statusVal)>
                                        {{ ucfirst($statusVal) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Public Availability</label>
                            <select name="status" class="w-full h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-800">
                                <option value="active" @selected(old('status', $room->status) === 'active')>Active (Available)</option>
                                <option value="booked" @selected(old('status', $room->status) === 'booked')>Booked / Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <label class="flex items-center justify-between p-3 rounded-xl bg-white border border-indigo-200 text-xs font-bold text-slate-800 cursor-pointer">
                            <span><i class="fas fa-star text-amber-500 mr-2"></i>Mark as Featured Property</span>
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $room->is_featured)) class="rounded text-indigo-600 h-4 w-4">
                        </label>
                        <label class="flex items-center justify-between p-3 rounded-xl bg-white border border-indigo-200 text-xs font-bold text-slate-800 cursor-pointer">
                            <span><i class="fas fa-receipt text-emerald-600 mr-2"></i>Listing Fee Paid</span>
                            <input type="checkbox" name="listing_fee_paid" value="1" @checked(old('listing_fee_paid', $room->listing_fee_paid)) class="rounded text-indigo-600 h-4 w-4">
                        </label>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-indigo-100 text-[11px] text-slate-500">
                        <span><i class="fas fa-clock mr-1"></i> Last updated: {{ $room->updated_at->format('d M Y, h:i A') }}</span>
                        <span>Property ID: #{{ $room->id }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== NAVIGATION BUTTONS ========== --}}
        <div class="flex items-center justify-between mt-8 pt-5 border-t border-slate-200">
            <button type="button" id="prevBtn" class="hidden px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50 transition items-center gap-2 cursor-pointer">
                <i class="fas fa-arrow-left text-xs"></i> Back
            </button>
            <div class="ml-auto flex items-center gap-3">
                <a href="{{ route('admin.all-rooms') }}" class="px-4 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition">
                    Cancel
                </a>
                <button type="button" id="nextBtn" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-sm hover:bg-indigo-700 transition inline-flex items-center gap-2 shadow-md cursor-pointer">
                    Next Step <i class="fas fa-arrow-right text-xs"></i>
                </button>
                <button type="submit" id="publishBtn" class="hidden px-7 py-2.5 rounded-xl bg-emerald-600 text-white font-black text-sm hover:bg-emerald-700 transition inline-flex items-center gap-2 shadow-md cursor-pointer">
                    <i class="fas fa-save text-xs"></i> Save Property Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
window.PROPERTY_CATALOG = @json($propertyTypes);
const HAS_EXISTING_PHOTOS = {{ $hasExistingPhotos ? 'true' : 'false' }};

let currentStep = 1;
const TOTAL_STEPS = 6;

// Stepper helpers
function showStep(step) {
    document.querySelectorAll('.step-pane').forEach(el => {
        el.classList.toggle('hidden', parseInt(el.getAttribute('data-step'), 10) !== step);
    });

    for (let i = 1; i <= TOTAL_STEPS; i++) {
        const circle = document.getElementById(`stepCircle_${i}`);
        const label = document.getElementById(`stepLabel_${i}`);
        const conn = document.getElementById(`stepConnector_${i}`);

        if (circle) {
            circle.classList.remove('active', 'completed');
            if (i === step) circle.classList.add('active');
            else if (i < step) circle.classList.add('completed');
        }
        if (label) {
            label.classList.toggle('text-slate-900', i === step);
            label.classList.toggle('text-indigo-600', i < step);
        }
        if (conn) {
            conn.classList.toggle('completed', i < step);
        }
    }

    document.getElementById('prevBtn').classList.toggle('hidden', step === 1);
    document.getElementById('nextBtn').classList.toggle('hidden', step === TOTAL_STEPS);
    document.getElementById('publishBtn').classList.toggle('hidden', step !== TOTAL_STEPS);

    if (step === 2) {
        setTimeout(initStep2Map, 50);
        setTimeout(() => {
            if (locationMap) locationMap.invalidateSize(true);
        }, 250);
    }

    if (step === TOTAL_STEPS) {
        renderReview();
    }
}

// Step validation
function validateCurrentStep(step) {
    if (step === 1) {
        const user = document.getElementById('adminUserSelect').value;
        const title = document.getElementById('adminTitleInput').value.trim();
        const type = document.getElementById('propertyTypeSelect').value;
        const cat = document.getElementById('propertyCategorySelect').value;
        const desc = document.getElementById('adminDescInput').value.trim();

        if (!user) { toastr.warning('Please select an account holder (Owner or Broker)'); return false; }
        if (!title) { toastr.warning('Please enter a property title'); return false; }
        if (!type) { toastr.warning('Please select a property type'); return false; }
        if (!cat) { toastr.warning('Please select a property category'); return false; }
        if (!desc) { toastr.warning('Please write a brief property description'); return false; }
    } else if (step === 2) {
        const city = document.getElementById('adminCityInput').value.trim();
        const address = document.getElementById('adminAddressInput').value.trim();
        if (!city) { toastr.warning('City is required'); return false; }
        if (!address) { toastr.warning('Street address is required'); return false; }
    } else if (step === 5) {
        const purpose = document.querySelector('input[name="purpose"]:checked')?.value || 'rent';
        if (purpose === 'sell') {
            const price = document.getElementById('adminPriceInput').value;
            if (!price || parseFloat(price) <= 0) { toastr.warning('Please enter the total sale price'); return false; }
        } else {
            const rent = document.getElementById('adminRentInput').value;
            if (!rent || parseFloat(rent) <= 0) { toastr.warning('Please enter the monthly rent'); return false; }
        }
        const photosInput = document.getElementById('roomPhotos');
        if (!HAS_EXISTING_PHOTOS && !photosInput.files.length) {
            toastr.warning('Please select at least 1 property photo');
            return false;
        }
    }
    return true;
}

document.getElementById('nextBtn').addEventListener('click', () => {
    if (validateCurrentStep(currentStep)) {
        currentStep++;
        showStep(currentStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

// Click on stepper numbers
document.querySelectorAll('.step-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const targetStep = parseInt(btn.getAttribute('data-step'), 10);
        if (targetStep < currentStep) {
            currentStep = targetStep;
            showStep(currentStep);
        } else if (targetStep > currentStep) {
            if (validateCurrentStep(currentStep)) {
                currentStep = targetStep;
                showStep(currentStep);
            }
        }
    });
});

// Purpose switch
function handlePurposeChange(val) {
    const isSell = val === 'sell';
    const rentCard = document.getElementById('purposeCard_rent');
    const sellCard = document.getElementById('purposeCard_sell');
    if (rentCard) {
        rentCard.classList.toggle('selected', !isSell);
        rentCard.classList.toggle('border-indigo-600', !isSell);
        rentCard.classList.toggle('bg-indigo-50/40', !isSell);
        rentCard.querySelector('input').checked = !isSell;
    }
    if (sellCard) {
        sellCard.classList.toggle('selected', isSell);
        sellCard.classList.toggle('border-indigo-600', isSell);
        sellCard.classList.toggle('bg-indigo-50/40', isSell);
        sellCard.querySelector('input').checked = isSell;
    }

    const rentSection = document.getElementById('stepRentPricing');
    const sellSection = document.getElementById('stepSellPricing');
    if (rentSection) rentSection.classList.toggle('hidden', isSell);
    if (sellSection) sellSection.classList.toggle('hidden', !isSell);
}

// User selection syncs broker section
function syncUserRole(selectEl) {
    const opt = selectEl.options[selectEl.selectedIndex];
    const role = opt?.getAttribute('data-role');
    const brokerSec = document.getElementById('stepBrokerageSection');
    if (brokerSec) {
        brokerSec.classList.toggle('hidden', role !== 'broker');
    }
}

function updateBrokerageHint(type) {
    const hint = document.getElementById('adminBrokerHint');
    const feeInput = document.getElementById('adminBrokerFeeInput');
    if (!hint) return;
    if (type === 'zero') {
        hint.textContent = 'Seeker / Buyer pays 0% brokerage. Deal is free for clients.';
        if (feeInput) feeInput.value = 0;
    } else if (type === 'fixed') {
        hint.textContent = 'Fixed flat fee charged from client upon agreement closing.';
        if (feeInput && feeInput.value == 0) feeInput.value = 10000;
    } else {
        hint.textContent = 'Standard Indian market terms apply (15–30 days rent or 1–2% on sale).';
    }
}

// Currency formatters
function formatIndianCurrency(val) {
    const num = parseFloat(val);
    if (isNaN(num) || num <= 0) return '';
    if (num >= 10000000) {
        const cr = (num / 10000000).toFixed(2).replace(/\.00$/, '');
        return `₹ ${cr} Crore`;
    }
    if (num >= 100000) {
        const lakh = (num / 100000).toFixed(2).replace(/\.00$/, '');
        return `₹ ${lakh} Lakh`;
    }
    if (num >= 1000) {
        return `₹ ${num.toLocaleString('en-IN')}`;
    }
    return `₹ ${num}`;
}

function bindLiveBadge(inputId, badgeId, suffix = '') {
    const el = document.getElementById(inputId);
    const bg = document.getElementById(badgeId);
    if (!el || !bg) return;
    const upd = () => {
        const txt = formatIndianCurrency(el.value);
        bg.textContent = txt ? (txt + (suffix ? ' ' + suffix : '')) : '';
    };
    el.addEventListener('input', upd);
    upd();
}

bindLiveBadge('adminRentInput', 'adminRentBadge', '/ mo');
bindLiveBadge('adminDepositInput', 'adminDepositBadge', '');
bindLiveBadge('adminPriceInput', 'adminPriceBadge', 'Total');
bindLiveBadge('adminTokenInput', 'adminTokenBadge', 'Token');

// Property Type & Category sync
const typeSelect = document.getElementById('propertyTypeSelect');
const catSelect = document.getElementById('propertyCategorySelect');

function syncCategories(selectedCatId = null) {
    const typeId = parseInt(typeSelect.value, 10);
    catSelect.innerHTML = '<option value="">Select category</option>';
    const typeObj = (window.PROPERTY_CATALOG || []).find(t => t.id === typeId);
    if (typeObj && typeObj.categories) {
        typeObj.categories.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = c.name;
            if (selectedCatId && selectedCatId == c.id) opt.selected = true;
            catSelect.appendChild(opt);
        });
    }
}
typeSelect.addEventListener('change', () => syncCategories());
if (typeSelect.value) syncCategories('{{ old('property_category_id', $room->property_category_id) }}');

// Landmarks
document.getElementById('addLandmarkBtn').addEventListener('click', () => {
    const container = document.getElementById('landmarksContainer');
    container.insertAdjacentHTML('beforeend', `
        <div class="landmark-row flex gap-2">
            <input type="text" name="landmarks[]" class="flex-1 h-11 rounded-xl border border-slate-200 px-3.5 text-sm" placeholder="e.g. Near Transit / Mall / College">
            <button type="button" class="remove-landmark px-3.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100" onclick="removeLandmark(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `);
});

function removeLandmark(btn) {
    const row = btn.closest('.landmark-row');
    const container = document.getElementById('landmarksContainer');
    if (container.querySelectorAll('.landmark-row').length > 1) {
        row.remove();
    } else {
        row.querySelector('input').value = '';
    }
}

// Photos preview
const photosInput = document.getElementById('roomPhotos');
photosInput.addEventListener('change', () => {
    const preview = document.getElementById('photoPreview');
    const label = document.getElementById('photoSelection');
    preview.innerHTML = '';
    const files = [...photosInput.files];
    if (files.length > 10) {
        photosInput.value = '';
        label.textContent = 'Maximum 10 photos allowed.';
        label.className = 'mt-2 text-xs font-bold text-red-600';
        return;
    }
    label.className = 'mt-2 text-xs text-slate-500 font-medium';
    label.textContent = files.length ? `${files.length} new replacement photo(s) selected.` : (HAS_EXISTING_PHOTOS ? 'No replacement photos selected (existing photos will be kept).' : 'No photos selected.');
    files.forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'h-20 w-28 rounded-xl border object-cover shadow-xs';
        preview.appendChild(img);
    });
});

// Step 6: Render Review
function renderReview() {
    const box = document.getElementById('reviewContentGrid');
    const purpose = document.querySelector('input[name="purpose"]:checked')?.value || 'rent';
    const isSell = purpose === 'sell';

    const userSelect = document.getElementById('adminUserSelect');
    const userName = userSelect.options[userSelect.selectedIndex]?.textContent?.trim() || 'Not assigned';
    const title = document.getElementById('adminTitleInput').value || '—';
    const city = document.getElementById('adminCityInput').value || '—';
    const address = document.getElementById('adminAddressInput').value || '—';

    let pricingText = '';
    if (isSell) {
        const price = document.getElementById('adminPriceInput').value;
        const token = document.getElementById('adminTokenInput').value;
        pricingText = `₹ ${Number(price).toLocaleString('en-IN')}`;
        if (token) pricingText += ` (Token: ₹ ${Number(token).toLocaleString('en-IN')})`;
    } else {
        const rent = document.getElementById('adminRentInput').value;
        pricingText = `₹ ${Number(rent).toLocaleString('en-IN')} / month`;
    }

    const photoInfo = photosInput.files.length 
        ? `${photosInput.files.length} new replacement photo(s)` 
        : (HAS_EXISTING_PHOTOS ? 'Retaining existing photos' : 'No photos');

    const rows = [
        ['Account Holder', userName],
        ['Purpose', isSell ? 'For Sale' : 'For Rent'],
        ['Title', title],
        ['Pricing', pricingText],
        ['City', city],
        ['Address', address],
        ['Photos Status', photoInfo]
    ];

    box.innerHTML = rows.map(([label, val]) => `
        <div class="p-3 bg-white rounded-xl border border-slate-200">
            <span class="block text-[10px] font-bold uppercase text-slate-400">${label}</span>
            <span class="block text-xs font-extrabold text-slate-900 mt-0.5 truncate">${val}</span>
        </div>
    `).join('');
}

// Interactive Map Picker (Step 2)
let locationMap = null;
let locationMarker = null;

function initStep2Map() {
    const mapEl = document.getElementById('adminLocationMap');
    if (!mapEl) return;

    mapEl.style.height = '380px';
    mapEl.style.minHeight = '380px';
    mapEl.style.display = 'block';

    if (typeof L === 'undefined') {
        setTimeout(initStep2Map, 150);
        return;
    }

    const latInput = document.getElementById('adminLatitudeInput');
    const lngInput = document.getElementById('adminLongitudeInput');
    const badge = document.getElementById('adminMapPinBadge');

    let initialLat = parseFloat(latInput?.value) || 22.7196;
    let initialLng = parseFloat(lngInput?.value) || 75.8577;
    const hasExistingCoords = Boolean(latInput?.value && lngInput?.value);

    if (locationMap) {
        setTimeout(() => {
            locationMap.invalidateSize(true);
        }, 100);
        return;
    }

    locationMap = L.map('adminLocationMap', {
        attributionControl: true
    }).setView([initialLat, initialLng], hasExistingCoords ? 15 : 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(locationMap);

    locationMarker = L.marker([initialLat, initialLng], { draggable: true }).addTo(locationMap);

    const updateCoords = (lat, lng) => {
        if (latInput) latInput.value = lat.toFixed(7);
        if (lngInput) lngInput.value = lng.toFixed(7);
        if (badge) {
            badge.classList.remove('hidden');
            badge.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Pin: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
        }
    };

    if (hasExistingCoords) {
        updateCoords(initialLat, initialLng);
    }

    locationMarker.on('dragend', () => {
        const pos = locationMarker.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    locationMap.on('click', (e) => {
        locationMarker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });

    // Search address / area on Map
    const doSearch = () => {
        const q = document.getElementById('adminMapSearchInput')?.value.trim();
        if (!q) return;
        const btn = document.getElementById('adminMapSearchBtn');
        const orig = btn ? btn.innerHTML : '';
        if (btn) btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    locationMap.setView([lat, lon], 15);
                    locationMarker.setLatLng([lat, lon]);
                    updateCoords(lat, lon);
                    toastr.success('Location found and pinned on map!');
                } else {
                    toastr.warning('Location not found. Try entering city name with area.');
                }
            })
            .catch(() => toastr.error('Search failed. Please click directly on the map.'))
            .finally(() => {
                if (btn) btn.innerHTML = orig;
            });
    };

    document.getElementById('adminMapSearchBtn')?.addEventListener('click', doSearch);
    document.getElementById('adminMapSearchInput')?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); doSearch(); }
    });

    // Current Location (GPS)
    document.getElementById('adminLocateMeBtn')?.addEventListener('click', () => {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((pos) => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                locationMap.setView([lat, lng], 16);
                locationMarker.setLatLng([lat, lng]);
                updateCoords(lat, lng);
                toastr.success('Current GPS location pinned!');
            }, () => {
                toastr.warning('Could not retrieve location. Please allow browser GPS access.');
            });
        } else {
            toastr.warning('Geolocation is not supported by your browser.');
        }
    });

    // Manual edit sync
    const syncInputs = () => {
        const lat = parseFloat(latInput?.value);
        const lng = parseFloat(lngInput?.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            locationMarker.setLatLng([lat, lng]);
            locationMap.setView([lat, lng], 15);
            if (badge) {
                badge.classList.remove('hidden');
                badge.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Pin: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
            }
        }
    };
    latInput?.addEventListener('change', syncInputs);
    lngInput?.addEventListener('change', syncInputs);

    setTimeout(() => {
        if (locationMap) locationMap.invalidateSize(true);
    }, 150);
    setTimeout(() => {
        if (locationMap) locationMap.invalidateSize(true);
    }, 400);
}

window.addEventListener('load', () => {
    if (currentStep === 2) {
        setTimeout(initStep2Map, 100);
    }
});
</script>
@endpush
