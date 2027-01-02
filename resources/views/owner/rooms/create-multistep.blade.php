@extends('layouts.owner')

@php
    $isEditMode = !empty($isEditMode) && isset($editingRoom);
@endphp

@section('title', $isEditMode ? 'Edit Property - Multi Step' : 'Post Property - Multi Step')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/leaflet.css') }}?v=1.9.4">
<link rel="stylesheet" href="{{ asset('css/owner-rooms-editor-styles.css') }}?v={{ filemtime(public_path('css/owner-rooms-editor-styles.css')) }}">
<style>
#ownerLocationMap {
    height: 380px !important;
    min-height: 380px !important;
    width: 100% !important;
    display: block !important;
    position: relative !important;
    z-index: 1 !important;
    border-radius: 12px !important;
    border: 1px solid var(--border-subtle, #e4ddd0);
}
.leaflet-container {
    height: 100% !important;
    width: 100% !important;
}
</style>
@endpush

@section('owner-content')
<div class="owner-multistep-shell w-full space-y-5 p-4 sm:p-5 lg:p-6">
    {{-- Header --}}
    <div class="owner-portfolio-header flex flex-wrap items-center justify-between gap-4 mb-2">
        <div>
            <p class="owner-portfolio-eyebrow"><i class="fas {{ $isEditMode ? 'fa-pen-to-square' : 'fa-plus-circle' }}"></i> {{ $isEditMode ? 'Edit Listing Wizard' : 'New Listing Wizard' }}</p>
            <h1 class="text-2xl font-black tracking-tight" style="color: var(--dark-primary, #0F1D32);">{{ $isEditMode ? 'Edit Property Listing' : 'Post Your Property' }}</h1>
            <p class="text-sm mt-1" id="formSubtitle" style="color: var(--text-secondary, #5A626E);">{{ $isEditMode ? 'Update your property details across 6 simple steps.' : 'List your residential, commercial, or plot property in 6 simple steps.' }}</p>
        </div>
        @if($isEditMode)
            <a href="{{ $redirectRoute ?? route('owner.rooms') }}" class="owner-multistep-ghost hidden sm:inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold">
                <i class="fas fa-arrow-left" style="color: var(--accent-gold, #D4AF6A);"></i> Back to Properties
            </a>
        @else
            <a href="{{ $draftsIndex ?? route('owner.rooms.drafts') }}" class="owner-multistep-ghost hidden sm:inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold">
                <i class="fas fa-folder-open" style="color: var(--accent-gold, #D4AF6A);"></i> My Drafts
            </a>
        @endif
    </div>

    {{-- Resume Draft Banner --}}
    <div id="resumeBanner" class="hidden mb-4 p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <i class="fas fa-clock-rotate-left"></i>
            </div>
            <div>
                <p class="font-bold text-amber-900 text-sm">You have a saved draft</p>
                <p class="text-xs text-amber-700"><span id="resumeTitle"></span> • Step <span id="resumeStep"></span> • Saved <span id="resumeTime"></span></p>
            </div>
        </div>
        <div class="flex gap-2 shrink-0">
            <button type="button" id="resumeDraftBtn" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-bold hover:bg-amber-700 cursor-pointer">Resume</button>
            <button type="button" id="discardDraftBtn" class="px-3 py-1.5 rounded-lg bg-white text-amber-900 border border-amber-200 text-xs font-bold hover:bg-amber-50 cursor-pointer">Discard</button>
        </div>
    </div>

    {{-- Stepper --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-4 sticky top-0 z-20">
        <div class="flex items-center justify-between gap-1 overflow-x-auto" id="stepper">
            @for ($i = 1; $i <= 6; $i++)
                <button type="button" class="step-btn flex flex-col items-center gap-1 min-w-[70px] flex-1 py-1 transition-all" data-step="{{ $i }}">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold border-2 border-slate-200 bg-white text-slate-400 step-circle transition-all">
                        {{ $i }}
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-400 step-label">
                        @switch($i)
                            @case(1) Basic @break
                            @case(2) Location @break
                            @case(3) Specs @break
                            @case(4) Amenities @break
                            @case(5) Pricing @break
                            @case(6) Review @break
                        @endswitch
                    </span>
                </button>
                @if ($i < 6)
                    <div class="step-connector flex-1 h-0.5 bg-slate-200 rounded-full -mt-5 transition-colors" data-connector="{{ $i }}"></div>
                @endif
            @endfor
        </div>
    </div>

    {{-- Auto-save indicator --}}
    <div class="flex items-center justify-between mb-3 text-xs">
        <div class="flex items-center gap-2 text-slate-500">
            <span id="saveSpinner" class="hidden"><i class="fas fa-circle-notch fa-spin text-emerald-600"></i></span>
            <span id="saveStatus">{{ $isEditMode ? 'Editing existing listing — click Save Changes on Step 6' : 'All changes saved' }}</span>
        </div>
        <div class="text-slate-400 font-bold">
            Step <span id="currentStepLabel">1</span> of 6
        </div>
    </div>

    {{-- Listing Quality / Health Score Meter --}}
    @include('partials.listing-health-meter')

    {{-- Form --}}
    <form id="multiStepForm" method="POST" action="{{ $storeRoute ?? route('owner.rooms.store') }}" enctype="multipart/form-data" novalidate class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-7">
        @csrf
        @if($isEditMode)
            @method('PUT')
        @endif
        <input type="hidden" name="draft_id" id="draft_id" value="">
        <input type="hidden" name="listing_type" value="{{ $isEditMode ? ($editingRoom->listing_type ?: 'owner') : 'owner' }}">

        {{-- ========== STEP 1: BASIC DETAILS ========== --}}
        <div class="step-pane" data-step="1">
            <h2 class="text-lg font-black text-slate-900 mb-1">Basic Property Information</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5">Select whether you want to Rent or Sell, and choose property category.</p>

            <div class="space-y-5">
                @php
                    $formRentEnabled = \App\Models\Setting::isRentEnabled();
                    $formSellEnabled = \App\Models\Setting::isSellEnabled();
                @endphp

                @if($formRentEnabled && $formSellEnabled)
                {{-- Purpose Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Listing Purpose *</label>
                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <label class="purpose-card relative flex items-center gap-3 p-4 rounded-2xl border-2 border-emerald-600 bg-emerald-50/40 cursor-pointer transition select-none" data-purpose="rent">
                            <input type="radio" name="purpose" value="rent" checked class="purpose-radio sr-only">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                <i class="fas fa-key text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="block font-black text-slate-900 text-sm">Rent Out</span>
                                <span class="block text-[11px] text-slate-500 font-medium truncate">Earn recurring monthly rent</span>
                            </div>
                            <div class="absolute top-3 right-3 text-emerald-600 purpose-check">
                                <i class="fas fa-circle-check text-lg"></i>
                            </div>
                        </label>

                        <label class="purpose-card relative flex items-center gap-3 p-4 rounded-2xl border-2 border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition select-none" data-purpose="sell">
                            <input type="radio" name="purpose" value="sell" class="purpose-radio sr-only">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-tags text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="block font-black text-slate-900 text-sm">Sell Property</span>
                                <span class="block text-[11px] text-slate-500 font-medium truncate">Direct sale to genuine buyers</span>
                            </div>
                            <div class="absolute top-3 right-3 text-slate-300 purpose-check hidden">
                                <i class="fas fa-circle-check text-lg"></i>
                            </div>
                        </label>
                    </div>
                </div>
                @elseif($formRentEnabled)
                    <input type="hidden" name="purpose" value="rent">
                @elseif($formSellEnabled)
                    <input type="hidden" name="purpose" value="sell">
                @endif

                {{-- Property Title --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Property Title *</label>
                    <input type="text" name="title" id="titleInput" maxlength="120" placeholder="e.g. Luxurious 2BHK Semi-Furnished Apartment in Indiranagar"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-medium">
                </div>

                {{-- 4 Main Property Category Cards (Backed by centralized PropertyType::groupedForCurrentModules) --}}
                @php
                    $ownerCategoryGroups = \App\Models\PropertyType::groupedForCurrentModules($propertyTypes);
                @endphp
                <div class="space-y-3" id="ownerCategoryCardsWrap">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">What type of property do you want to rent out? *</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" id="ownerMainCatGrid">
                        @foreach($ownerCategoryGroups as $catKey => $cat)
                            <button type="button"
                                    class="owner-main-cat-card text-left p-3.5 rounded-2xl border-2 border-slate-200 bg-white hover:border-amber-400 transition cursor-pointer flex flex-col gap-1.5"
                                    data-main-cat="{{ $catKey }}"
                                    data-type-ids="{{ $cat['types']->pluck('id')->implode(',') }}">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm" style="background: #FFF7E6; color: #B88A38; border: 1px solid rgba(212,175,106,0.35);">
                                    <i class="fas {{ $cat['icon'] }}"></i>
                                </span>
                                <span class="text-sm font-extrabold text-slate-900 leading-tight">{{ $cat['label'] }}</span>
                                <span class="text-[10.5px] text-slate-500 leading-snug">{{ $cat['subtitle'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    {{-- Sub-type Pills (shown when a main category has 2+ underlying DB types, e.g. Room/PG or Commercial Space) --}}
                    <div id="ownerSubTypeWrap" class="hidden pt-1">
                        <span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-2">Choose exact property type:</span>
                        <div id="ownerSubTypePills" class="flex flex-wrap gap-2"></div>
                    </div>
                </div>

                {{-- Property Type (synced behind the 4 cards) & Sub-Category --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="hidden">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Property Type *</label>
                        <select name="property_type_id" id="propertyTypeSelect" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                            <option value="">-- Select Property Type --</option>
                            @foreach($propertyTypes as $pt)
                                <option value="{{ $pt->id }}" data-slug="{{ $pt->slug }}" data-main-cat="{{ $pt->main_category }}">{{ $pt->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Sub-Category / Format (Optional)</label>
                        <select name="property_category_id" id="propertyCategorySelect" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                            <option value="">-- Select Category --</option>
                        </select>
                    </div>
                </div>
                <script>
                (function initOwnerMainCategoryCards() {
                    const grid = document.getElementById('ownerMainCatGrid');
                    const subWrap = document.getElementById('ownerSubTypeWrap');
                    const subPills = document.getElementById('ownerSubTypePills');
                    const select = document.getElementById('propertyTypeSelect');
                    if (!grid || !select) return;

                    const getOptionsForCat = (catKey) =>
                        Array.from(select.options).filter(o => o.value && o.dataset.mainCat === catKey);

                    function styleCards(activeCatKey) {
                        grid.querySelectorAll('.owner-main-cat-card').forEach(btn => {
                            const active = btn.dataset.mainCat === activeCatKey;
                            btn.style.borderColor = active ? '#0F1D32' : '#E5E7EB';
                            btn.style.background = active ? '#FFFCF6' : '#FFFFFF';
                            btn.style.boxShadow = active ? '0 0 0 1px #D4AF6A' : 'none';
                        });
                    }

                    function renderSubPills(catKey, selectedId) {
                        const opts = getOptionsForCat(catKey);
                        if (opts.length <= 1) {
                            subWrap.classList.add('hidden');
                            subPills.innerHTML = '';
                            return;
                        }
                        subWrap.classList.remove('hidden');
                        subPills.innerHTML = '';
                        opts.forEach(opt => {
                            const isActive = String(opt.value) === String(selectedId);
                            const pill = document.createElement('button');
                            pill.type = 'button';
                            pill.textContent = opt.textContent;
                            pill.className = 'px-4 py-2 rounded-full text-xs font-extrabold border cursor-pointer transition';
                            pill.style.cssText = isActive
                                ? 'background:#0F1D32;color:#D4AF6A;border-color:#0F1D32;'
                                : 'background:#FFFFFF;color:#1E293B;border-color:#CBD5E1;';
                            pill.addEventListener('click', () => {
                                select.value = opt.value;
                                select.dispatchEvent(new Event('change', { bubbles: true }));
                                renderSubPills(catKey, opt.value);
                            });
                            subPills.appendChild(pill);
                        });
                    }

                    function syncCardsFromSelect() {
                        const selOpt = select.options[select.selectedIndex];
                        const catKey = selOpt && selOpt.value ? (selOpt.dataset.mainCat || '') : '';
                        styleCards(catKey);
                        if (catKey) renderSubPills(catKey, selOpt.value);
                        else { subWrap.classList.add('hidden'); subPills.innerHTML = ''; }
                    }

                    grid.querySelectorAll('.owner-main-cat-card').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const catKey = btn.dataset.mainCat;
                            const opts = getOptionsForCat(catKey);
                            styleCards(catKey);
                            if (opts.length === 1) {
                                subWrap.classList.add('hidden');
                                subPills.innerHTML = '';
                                select.value = opts[0].value;
                                select.dispatchEvent(new Event('change', { bubbles: true }));
                            } else if (opts.length > 1) {
                                const curOpt = opts.find(o => o.value === select.value) || opts[0];
                                select.value = curOpt.value;
                                select.dispatchEvent(new Event('change', { bubbles: true }));
                                renderSubPills(catKey, curOpt.value);
                            }
                        });
                    });

                    select.addEventListener('change', syncCardsFromSelect);
                    setTimeout(syncCardsFromSelect, 120);
                })();
                </script>

                {{-- Description --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Property Description (Optional)</label>
                    <textarea name="description" id="descriptionInput" rows="4" maxlength="2000" placeholder="Provide details like ventilation, road connectivity, water availability, nearby hotspots..."
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm"></textarea>
                    <p class="text-[10px] text-slate-400 mt-1 text-right"><span id="descCount">0</span>/2000</p>
                </div>
            </div>
        </div>

        {{-- ========== STEP 2: LOCATION ========== --}}
        <div class="step-pane hidden" data-step="2">
            <h2 class="text-lg font-black text-slate-900 mb-1">Property Location</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5">Accurate location helps verified buyers and tenants reach you.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Complete Address *</label>
                    <input type="text" name="address" id="location_address" placeholder="Flat/Shop no., Building name, Street, Landmark"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm">
                </div>
                @if(\App\Models\Setting::isColoniesEnabled() && isset($colonies) && $colonies->count() > 0)
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide flex items-center justify-between">
                        <span>Gated Society / Township / Colony (Optional)</span>
                        <span class="text-[10px] text-emerald-700 font-extrabold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full"><i class="fas fa-map-marked-alt mr-1"></i>Society Grouping</span>
                    </label>
                    @php
                        $targetColonyId = old('colony_id', request('colony_id'));
                    @endphp
                    <select name="colony_id" id="colonySelect" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                        <option value="">-- None / Standalone Building --</option>
                        @foreach($colonies as $col)
                            <option value="{{ $col->id }}" data-city="{{ $col->city }}" data-state="{{ $col->state }}" {{ $targetColonyId == $col->id ? 'selected' : '' }}>
                                {{ $col->name }} ({{ $col->city }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">Select if your property is inside a gated township or society to feature it in the society showcase.</p>
                </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">City *</label>
                        <input type="text" name="city" id="cityInput" placeholder="e.g. Pune, Delhi"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">State</label>
                        <input type="text" name="state" id="stateInput" placeholder="e.g. Madhya Pradesh"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Country</label>
                        <input type="text" name="country" id="countryInput" value="India" placeholder="India"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Pincode (Optional)</label>
                        <input type="text" name="pincode" pattern="[0-9]{6}" placeholder="6-digit pincode"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Popular Landmark / Locality</label>
                    <input type="text" name="landmark" placeholder="e.g. Near Metro Station Gate 2, Behind Phoenix Mall"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm">
                </div>

                {{-- Interactive Map Location Picker --}}
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 uppercase tracking-wide">
                                <i class="fas fa-map-location-dot text-emerald-600 mr-1"></i> Pin Exact Location on Map
                            </label>
                            <p class="text-[11px] text-slate-500">Search address, click on map or drag the marker to set GPS coordinates</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="ownerLocateMeBtn" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer shadow-2xs">
                                <i class="fas fa-crosshairs text-emerald-600"></i> My Location
                            </button>
                            <span id="ownerMapPinBadge" class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg hidden">
                                <i class="fas fa-check-circle mr-1"></i> Pin Set
                            </span>
                        </div>
                    </div>

                    {{-- Search on Map --}}
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="text" id="ownerMapSearchInput" placeholder="Search area, locality, colony, landmark or city on map..." class="w-full h-10 rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs font-medium">
                            <i class="fas fa-search absolute left-3 top-3 text-slate-400 text-xs"></i>
                        </div>
                        <button type="button" id="ownerMapSearchBtn" class="px-4 h-10 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-emerald-600 transition cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                            Search Pin
                        </button>
                    </div>

                    {{-- Map Container --}}
                    <div id="ownerLocationMap" style="height: 380px; min-height: 380px; width: 100%; display: block; position: relative; z-index: 1;" class="w-full rounded-2xl border border-slate-200 overflow-hidden bg-slate-100 shadow-inner"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Latitude</label>
                        <input type="text" name="latitude" id="latitude" placeholder="Latitude coordinates (optional)"
                            class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Longitude</label>
                        <input type="text" name="longitude" id="longitude" placeholder="Longitude coordinates (optional)"
                            class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-sm font-mono">
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 3: SPECIFICATIONS & DIMENSIONS ========== --}}
        <div class="step-pane hidden" data-step="3">
            <h2 class="text-lg font-black text-slate-900 mb-1">Property Specifications</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5">Fields automatically adapt based on your selected Property Type.</p>

            <div class="space-y-5">
                <div class="max-w-xs">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Total / Built-up Area (sq ft)</label>
                    <input type="number" name="area_sqft" min="0" placeholder="e.g. 950"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                </div>

                {{-- Dynamic 9-Type Specifications (Flat, House, Room, PG, Office, Shop, Showroom, Warehouse, Plot/Land) --}}
                @include('rooms.partials.dynamic-type-specs', [
                    'room' => $isEditMode ? $editingRoom : null,
                    'prefix' => 'owner_specs',
                    'variant' => 'owner',
                ])

                {{-- RENT ONLY: Available From Date --}}
                <div id="rentAvailableDateGroup">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Available From Date (Optional)</label>
                    <input type="date" name="available_from" value="{{ date('Y-m-d') }}" @if(empty($isEditMode)) min="{{ date('Y-m-d') }}" @endif
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                    <p class="text-[11px] text-slate-400 mt-1">Date from which the property is ready for tenant move-in.</p>
                </div>

                {{-- SELL ONLY: Possession Status & Legal Credentials (Moved from Step 5 to Step 3) --}}
                <div id="sellSpecsGroup" class="hidden space-y-4 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200">
                    <div class="flex items-center gap-2 text-emerald-900 font-bold text-sm">
                        <i class="fas fa-shield-check"></i> Possession Status & Ownership Details (Sale Only)
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Possession Status *</label>
                            <select name="possession_status" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                                <option value="ready_to_move">Ready to Move</option>
                                <option value="under_construction">Under Construction</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Possession Date / Target</label>
                            <input type="text" name="possession_date" placeholder="e.g. Immediate / Dec 2026"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Property Age</label>
                            <select name="property_age" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                                <option value="Brand New">Brand New / Under Construction</option>
                                <option value="0-1 Year">0 to 1 Year Old</option>
                                <option value="1-5 Years">1 to 5 Years Old</option>
                                <option value="5-10 Years">5 to 10 Years Old</option>
                                <option value="10+ Years">10+ Years Old</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Ownership Title</label>
                            <select name="ownership_type" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                                <option value="Freehold">Freehold Title</option>
                                <option value="Leasehold">Leasehold</option>
                                <option value="Co-operative Society">Co-operative Society</option>
                                <option value="Power of Attorney">Power of Attorney (POA)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">RERA Registered ID (optional)</label>
                            <input type="text" name="rera_id" placeholder="e.g. P52100012345"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Bank Loan Approved?</label>
                            <select name="is_bank_loan_approved" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                                <option value="1">Yes (Loan Available)</option>
                                <option value="0">No / Pending Approval</option>
                            </select>
                        </div>
                    </div>

                    {{-- Bank Loan & Existing Mortgage Details --}}
                    <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                        <div class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-building-columns text-emerald-600"></i>
                            <span>Bank Loan, Down Payment & Title Mortgage</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Active Loan on Property?</label>
                                <select name="existing_loan_status" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                    <option value="no_loan">No Loan (100% Clear Title)</option>
                                    <option value="active_loan">Active Loan Running</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Min Down Payment %</label>
                                <input type="number" name="min_down_payment_pct" min="5" max="50" value="20" placeholder="e.g. 20"
                                    class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Max Bank Loan %</label>
                                <input type="number" name="max_loan_pct" min="50" max="95" value="80" placeholder="e.g. 80"
                                    class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved Banks</label>
                                <input type="text" name="approved_banks" value="SBI, HDFC, ICICI, Axis Bank" placeholder="e.g. SBI, HDFC, ICICI"
                                    class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 4: AMENITIES & RULES ========== --}}
        <div class="step-pane hidden" data-step="4">
            <h2 class="text-lg font-black text-slate-900 mb-1" id="step4Title">Amenities & Tenant Preferences</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5" id="step4Subtitle">Select facilities provided and preferred occupant guidelines.</p>

            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Amenities & Features</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach($amenities as $amenity)
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/40 cursor-pointer transition text-xs font-semibold text-slate-700">
                                <input type="checkbox" name="amenities[]" value="{{ $amenity }}" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 shrink-0">
                                <span>{{ $amenity }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Furnishing status: applies to residential flats/villas (both rent & sell) --}}
                <div id="furnishingContainer">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Furnishing Status (Optional)</label>
                    <select name="furnishing_type" id="furnishingSelect" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                        @if(isset($furnishingOptions) && $furnishingOptions->isNotEmpty())
                            @foreach($furnishingOptions as $opt)
                                <option value="{{ $opt->id }}" {{ in_array($opt->key, ['semi-furnished', 'semi_furnished']) ? 'selected' : '' }}>{{ $opt->label }}</option>
                            @endforeach
                        @else
                            <option value="Semi Furnished" selected>Semi Furnished</option>
                            <option value="Fully Furnished">Fully Furnished</option>
                            <option value="Unfurnished">Unfurnished</option>
                        @endif
                    </select>
                </div>

                {{-- Tenant guidelines (Applies ONLY to Rent; hidden when Purpose = Sell) --}}
                <div id="rentalPreferencesGroup" class="space-y-4 p-4 rounded-2xl bg-emerald-50/30 border border-emerald-100">
                    <div class="text-xs font-bold text-emerald-900 uppercase tracking-wide flex items-center gap-1.5">
                        <i class="fas fa-users text-emerald-600"></i> Tenant & Occupancy Guidelines (For Rent Only)
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Preferred Occupants / Tenants</label>
                            <select name="tenant_type" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                                @if(isset($tenantOptions) && $tenantOptions->isNotEmpty())
                                    @foreach($tenantOptions as $opt)
                                        <option value="{{ $opt->id }}" {{ $opt->key === 'any' ? 'selected' : '' }}>{{ $opt->label }}</option>
                                    @endforeach
                                @else
                                    <option value="Anyone" selected>Anyone (Family, Bachelor, Company)</option>
                                    <option value="Family">Family Only</option>
                                    <option value="Bachelor">Bachelor Only</option>
                                    <option value="Girls">Girls / Females Only</option>
                                    <option value="Boys">Boys Only</option>
                                    <option value="Company / Corporate">Company / Corporate Lease</option>
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Food Preference</label>
                            <select name="food_preference" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                                <option value="No Preference">No Food Restriction (All Allowed)</option>
                                <option value="Vegetarian Only">Pure Vegetarian Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Pet Friendly?</label>
                            <select name="pet_friendly" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                                <option value="1">Yes (Pets Allowed)</option>
                                <option value="0" selected>No Pets Allowed</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 5: PRICING & MEDIA ========== --}}
        <div class="step-pane hidden" data-step="5">
            <h2 class="text-lg font-black text-slate-900 mb-1">Pricing & Media</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5">Set your pricing terms and upload high quality photos.</p>

            <div class="space-y-5">
                {{-- RENT PRICING SECTION --}}
                <div id="rentPricingGroup" class="space-y-4">
                    <div class="text-xs font-bold text-emerald-900 uppercase tracking-wide flex items-center gap-1.5">
                        <i class="fas fa-indian-rupee-sign text-emerald-600"></i> Monthly Rental Terms
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Monthly Rent (₹) *</label>
                            <input type="number" name="rent" id="rentInput" min="0" placeholder="e.g. 18000"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-black text-emerald-700">
                            <p id="rentFormattedBadge" class="text-xs font-bold text-emerald-600 mt-1 hidden"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Security Deposit (₹)</label>
                            <input type="number" name="deposit" min="0" placeholder="e.g. 36000"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Maintenance (₹/mo)</label>
                            <input type="number" name="maintenance_charges" min="0" placeholder="e.g. 1500"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Maintenance Status</label>
                            <select name="maintenance_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                                <option value="extra">Extra (Not in Rent)</option>
                                <option value="included">Included in Monthly Rent</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Lock-in Period (Months)</label>
                            <input type="number" name="lockin_period_months" min="0" placeholder="e.g. 6"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Notice Period (Days)</label>
                            <input type="number" name="notice_period_days" min="0" placeholder="e.g. 30"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                        </div>
                    </div>
                </div>

                {{-- SELL PRICING SECTION (Cleaned up - Possession/Legal specs moved to Step 3) --}}
                <div id="sellPricingGroup" class="hidden space-y-4 p-4 rounded-2xl bg-emerald-50/40 border border-emerald-200">
                    <div class="flex items-center gap-2 text-emerald-900 font-bold text-sm">
                        <i class="fas fa-hand-holding-dollar"></i> Expected Sale Pricing
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Expected Sale Price (₹) *</label>
                            <input type="number" name="price" id="priceInput" min="0" placeholder="e.g. 4500000"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-black text-emerald-700">
                            <p id="priceFormattedBadge" class="text-xs font-bold text-emerald-700 mt-1 hidden"></p>
                            <p class="text-[11px] text-slate-500 mt-1">Enter total expected price (e.g. 4500000 for ₹45 Lakhs)</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Price Negotiable?</label>
                            <select name="price_negotiable" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                                <option value="1">Yes (Slightly Negotiable)</option>
                                <option value="0">Fixed Price (Non-Negotiable)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Booking / Token (₹)</label>
                            <input type="number" name="booking_token_amount" id="tokenInput" min="0" placeholder="e.g. 51000"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500/20 transition text-sm font-semibold">
                            <p id="tokenFormattedBadge" class="text-xs font-bold text-emerald-700 mt-1 hidden"></p>
                        </div>
                    </div>
                </div>

                {{-- Direct Owner Guarantee Badge --}}
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-base shrink-0 shadow-sm">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div>
                            <p class="font-black text-slate-900 text-sm">Direct Owner Listing</p>
                            <p class="text-xs text-slate-600 font-medium">100% Zero Brokerage for Tenants & Buyers • Connect directly without middlemen</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-black rounded-full uppercase tracking-wider shrink-0">0% Brokerage</span>
                    <input type="hidden" name="listing_type" value="owner">
                </div>

                {{-- Photos Upload --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Property Photos * (At least 1 photo)</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center bg-slate-50 hover:bg-slate-100 hover:border-emerald-400 transition cursor-pointer" id="photoDropZone">
                        <input type="file" name="photos[]" id="photoInput" accept="image/*" multiple class="hidden">
                        <div class="w-12 h-12 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                            <i class="fas fa-cloud-arrow-up text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Click to browse or drag photos here</p>
                        <p class="text-xs text-slate-500 mt-1">High quality photos attract 3x more inquiries. First photo becomes the cover.</p>
                    </div>
                    @if(!empty($isEditMode))
                        <input type="hidden" name="existing_photos_submitted" value="1">
                        <div id="existingPhotosInputs"></div>
                    @endif
                    <div id="photoPreview" class="grid grid-cols-3 sm:grid-cols-5 gap-3 mt-3"></div>
                </div>

                {{-- Video URL --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">YouTube / Walkthrough Video URL (optional)</label>
                        <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..."
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Upload Short Video (optional, MP4/MOV max 20MB)</label>
                        <input type="file" name="video" accept="video/mp4,video/quicktime,video/x-msvideo,video/x-ms-wmv"
                            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-sm font-medium">
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== STEP 6: REVIEW ========== --}}
        <div class="step-pane hidden" data-step="6">
            @php
                $isBrokerWizard = Auth::user()->role === 'broker';
                $feeEnabled = $isBrokerWizard
                    ? \App\Models\BrokerSetting::isEnabled('broker_listing_charges_enabled', false)
                    : filter_var(\App\Models\Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
                $feeAmount = $isBrokerWizard
                    ? (float) \App\Models\BrokerSetting::get('broker_listing_fee', 199)
                    : (float) \App\Models\Setting::get('listing_fee', 199);
                $featuredFeeAmount = (float) \App\Models\Setting::get('featured_fee', 99);
                $paymentsOn = \App\Models\Setting::isEnabled('payments_enabled', true);
            @endphp
            <h2 class="text-lg font-black mb-1" style="color: var(--dark-primary, #0F1D32);">{{ $isEditMode ? 'Review & Save Changes' : 'Review & Publish Listing' }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5">{{ $isEditMode ? 'Review all updated details before saving your listing.' : 'Review all entered details and submission pricing before publishing.' }}</p>

            <div id="reviewSummary" class="space-y-4">
                <div class="rounded-xl p-4 text-sm text-center" style="background: var(--bg-primary, #F6F3EC); border: 1px solid var(--border-subtle, #E4DDD0); color: var(--text-secondary, #5A626E);">
                    <i class="fas fa-info-circle mr-1" style="color: var(--accent-gold, #D4AF6A);"></i> Summary will render dynamically.
                </div>
            </div>

            @if($isEditMode)
            <div class="mt-6 rounded-xl p-4 border flex items-start gap-3" style="background: var(--bg-primary, #F6F3EC); border-color: var(--border-subtle, #E4DDD0); border-left: 4px solid var(--accent-gold, #D4AF6A);">
                <span class="w-9 h-9 rounded-lg shrink-0 flex items-center justify-center" style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                    <i class="fas fa-circle-info text-sm"></i>
                </span>
                <div>
                    <p class="text-xs font-extrabold" style="color: var(--dark-primary, #0F1D32);">Updating Existing Property</p>
                    <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Current Status: <strong>{{ ucfirst($editingRoom->status) }}</strong> ({{ ucfirst($editingRoom->listing_status ?? 'approved') }}). Keep, remove (×), or add new photos anytime.</p>
                </div>
            </div>
            @else
            {{-- Dynamic Submission Fee & Verification Card --}}
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl p-4 border" style="background: #FFFFFF; border-color: var(--border-subtle, #E4DDD0); border-top: 3px solid var(--accent-gold, #D4AF6A);">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider" style="color: var(--dark-primary, #0F1D32);">
                            <i class="fas fa-receipt mr-1.5" style="color: var(--accent-gold, #D4AF6A);"></i> Listing Fee Status
                        </span>
                        @if($feeEnabled && $feeAmount > 0)
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold" style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">Paid</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold" style="background: #edf5f0; color: #215c3e; border: 1px solid #cfe3d7;">Free</span>
                        @endif
                    </div>
                    @if($feeEnabled && $feeAmount > 0)
                        <p class="text-lg font-black" style="color: var(--dark-primary, #0F1D32);">&#8377;{{ number_format($feeAmount) }} <span class="text-xs font-semibold text-slate-500">per listing</span></p>
                        <p class="text-[11px] text-slate-500 mt-1">Payable after submission (or covered by an active plan credit, if available).</p>
                    @else
                        <p class="text-lg font-black" style="color: #215c3e;">&#8377;0 <span class="text-xs font-semibold text-slate-500">No listing charge</span></p>
                        <p class="text-[11px] text-slate-500 mt-1">Listing fees are currently OFF — you can submit this property for free.</p>
                    @endif
                    @if($paymentsOn && $featuredFeeAmount > 0)
                        <p class="text-[11px] text-slate-500 mt-2 pt-2 border-t" style="border-color: var(--border-subtle, #E4DDD0);">
                            Optional Featured Promotion: <strong style="color: var(--dark-primary, #0F1D32);">&#8377;{{ number_format($featuredFeeAmount) }}</strong>
                        </p>
                    @endif
                </div>

                <div class="rounded-xl p-4 border flex items-start gap-3" style="background: var(--bg-primary, #F6F3EC); border-color: var(--border-subtle, #E4DDD0);">
                    <span class="w-9 h-9 rounded-lg shrink-0 flex items-center justify-center" style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                        <i class="fas fa-shield-halved text-sm"></i>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold" style="color: var(--dark-primary, #0F1D32);">Moderation &amp; Quality Check</p>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Your listing goes to <strong>Pending Review</strong> first. Once approved by our Admin team, it becomes live to property seekers.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- ========== NAVIGATION ========== --}}
        <div class="flex items-center justify-between mt-8 pt-5 border-t border-slate-200">
            <button type="button" id="prevBtn" class="hidden px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50 transition inline-flex items-center gap-2 cursor-pointer">
                <i class="fas fa-arrow-left text-xs"></i> Back
            </button>

            <button type="button" id="saveDraftBtn" class="{{ $isEditMode ? 'hidden' : '' }} px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50 transition inline-flex items-center gap-2 cursor-pointer">
                <i class="fas fa-save text-xs"></i> Save Draft
            </button>

            <div class="flex gap-2">
                <button type="button" id="nextBtn" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 transition inline-flex items-center gap-2 shadow-md cursor-pointer">
                    Next <i class="fas fa-arrow-right text-xs"></i>
                </button>
                <button type="submit" id="publishBtn" class="hidden px-6 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 transition inline-flex items-center gap-2 shadow-md cursor-pointer">
                    <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-rocket' }} text-xs"></i>
                    <span>{{ $isEditMode ? 'Save Changes' : (($feeEnabled && $feeAmount > 0) ? 'Publish · ₹' . number_format($feeAmount) : 'Publish Free') }}</span>
                </button>
            </div>
        </div>
    </form>
</div>

<style>
.step-pane { animation: fadeIn 0.25s ease; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
.step-circle.active { background: var(--dark-primary, #0F1D32) !important; color: var(--accent-gold, #D4AF6A) !important; border-color: var(--accent-gold, #D4AF6A) !important; }
.step-circle.completed { background: var(--accent-gold, #D4AF6A) !important; color: var(--dark-primary, #0F1D32) !important; border-color: var(--accent-gold, #D4AF6A) !important; }
.step-label.active { color: var(--dark-primary, #0F1D32) !important; }
.step-label.completed { color: var(--dark-primary, #0F1D32) !important; }
.step-connector.completed { background: var(--accent-gold, #D4AF6A) !important; }
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
window.PROPERTY_CATALOG = @json($propertyTypes);

(function() {
    'use strict';
    const IS_EDIT_MODE = @json($isEditMode);
    const EDIT_ROOM_DATA = @json($editFormData ?? null);
    const EXISTING_PHOTOS = @json($existingPhotos ?? []);
    const REDIRECT_URL = @json($redirectRoute ?? route('owner.rooms'));

    const TOTAL_STEPS = 6;
    let currentStep = 1;
    let draftId = null;
    let isAutoSaving = false;
    let autoSaveTimer = null;
    let isPublishing = false;

    const form = document.getElementById('multiStepForm');
    const draftIdInput = document.getElementById('draft_id');

    function $(id) { return document.getElementById(id); }
    function getListingPurpose() {
        return document.querySelector('input[name="purpose"]:checked')?.value || document.querySelector('input[name="purpose"]')?.value || '{{ $formRentEnabled ? "rent" : ($formSellEnabled ? "sell" : "rent") }}';
    }

    // --- Dynamic Purpose Switching (Rent vs Sell) ---
    function setListingPurpose(purpose) {
        const isSell = (purpose === 'sell');

        // Check the radio
        const radio = form.querySelector(`input[name="purpose"][value="${purpose}"]`);
        if (radio) radio.checked = true;

        // Card Styling
        document.querySelectorAll('.purpose-card').forEach(card => {
            const r = card.querySelector('input[name="purpose"]');
            const iconWrap = card.querySelector('div:first-of-type');
            const checkIcon = card.querySelector('.purpose-check');

            if (r && r.value === purpose) {
                if (purpose === 'sell') {
                    card.classList.add('border-violet-600', 'bg-violet-50/40');
                    card.classList.remove('border-slate-200', 'bg-white', 'border-emerald-600', 'bg-emerald-50/40');
                    iconWrap.classList.add('bg-violet-600', 'text-white');
                    iconWrap.classList.remove('bg-slate-100', 'text-slate-600', 'bg-emerald-600');
                    if (checkIcon) {
                        checkIcon.classList.remove('hidden', 'text-emerald-600');
                        checkIcon.classList.add('text-violet-600');
                    }
                } else {
                    card.classList.add('border-emerald-600', 'bg-emerald-50/40');
                    card.classList.remove('border-slate-200', 'bg-white', 'border-violet-600', 'bg-violet-50/40');
                    iconWrap.classList.add('bg-emerald-600', 'text-white');
                    iconWrap.classList.remove('bg-slate-100', 'text-slate-600', 'bg-violet-600');
                    if (checkIcon) {
                        checkIcon.classList.remove('hidden', 'text-violet-600');
                        checkIcon.classList.add('text-emerald-600');
                    }
                }
            } else {
                card.classList.remove('border-emerald-600', 'bg-emerald-50/40', 'border-violet-600', 'bg-violet-50/40');
                card.classList.add('border-slate-200', 'bg-white');
                iconWrap.classList.remove('bg-emerald-600', 'bg-violet-600', 'text-white');
                iconWrap.classList.add('bg-slate-100', 'text-slate-600');
                if (checkIcon) checkIcon.classList.add('hidden');
            }
        });

        // Dynamic Subtitle & Placeholders
        const formSubtitle = $('formSubtitle');
        if (formSubtitle) {
            formSubtitle.textContent = isSell
                ? 'List your residential, commercial, or plot property for Sale in 6 simple steps.'
                : 'List your rental property in 6 simple steps to find genuine tenants.';
        }

        const titleInput = $('titleInput');
        if (titleInput && (!titleInput.value || titleInput.value.trim() === '')) {
            titleInput.placeholder = isSell
                ? 'e.g. Luxurious 3BHK Flat with Covered Parking in Baner'
                : 'e.g. Luxurious 2BHK Semi-Furnished Apartment in Indiranagar';
        }

        const descInput = $('descriptionInput');
        if (descInput && (!descInput.value || descInput.value.trim() === '')) {
            descInput.placeholder = isSell
                ? 'Describe construction quality, clear legal title, society amenities, road width, nearby hotspots...'
                : 'Provide details like ventilation, road connectivity, water availability, nearby hotspots...';
        }

        // Step 3: Toggle Rent Available Date vs Sell Possession/Ownership Specs
        const rentAvailableDateGroup = $('rentAvailableDateGroup');
        const sellSpecsGroup = $('sellSpecsGroup');
        if (rentAvailableDateGroup) rentAvailableDateGroup.classList.toggle('hidden', isSell);
        if (sellSpecsGroup) sellSpecsGroup.classList.toggle('hidden', !isSell);

        // Step 4: Toggle Tenant Guidelines (Rent Only)
        const rentalPreferences = $('rentalPreferencesGroup');
        if (rentalPreferences) rentalPreferences.classList.toggle('hidden', isSell);

        const step4Title = $('step4Title');
        const step4Subtitle = $('step4Subtitle');
        if (step4Title && step4Subtitle) {
            if (isSell) {
                step4Title.textContent = 'Society & Property Amenities';
                step4Subtitle.textContent = 'Select society features, security, and amenities available for buyers.';
            } else {
                step4Title.textContent = 'Amenities & Tenant Preferences';
                step4Subtitle.textContent = 'Select facilities provided and preferred occupant guidelines.';
            }
        }

        // Step 5: Toggle Pricing Sections
        const rentPricing = $('rentPricingGroup');
        const sellPricing = $('sellPricingGroup');
        if (rentPricing) rentPricing.classList.toggle('hidden', isSell);
        if (sellPricing) sellPricing.classList.toggle('hidden', !isSell);

        // Re-sync Property Type details
        syncPropertyTypes();
    }

    document.querySelectorAll('.purpose-card').forEach(card => {
        card.addEventListener('click', () => {
            const radio = card.querySelector('input[name="purpose"]');
            if (radio) {
                setListingPurpose(radio.value);
            }
        });
    });

    // --- Property Type & Category Filtering ---
    const typeSelect = $('propertyTypeSelect');
    const categorySelect = $('propertyCategorySelect');

    function syncPropertyTypes(selectedCategoryId = null) {
        const typeId = parseInt(typeSelect.value, 10);
        categorySelect.innerHTML = '<option value="">-- Select Category --</option>';

        const selectedType = (window.PROPERTY_CATALOG || []).find(t => t.id === typeId);
        const slug = selectedType ? (selectedType.slug || '').toLowerCase() : '';

        if (selectedType && selectedType.categories && selectedType.categories.length > 0) {
            selectedType.categories.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat.id;
                opt.textContent = cat.name;
                if (selectedCategoryId && parseInt(selectedCategoryId, 10) === cat.id) {
                    opt.selected = true;
                }
                categorySelect.appendChild(opt);
            });
        }

        const groupType = selectedType ? (selectedType.group_type || '').toLowerCase() : '';
        const isCommercial = groupType === 'commercial';
        const isPlot = groupType === 'land';
        const selectedPurpose = getListingPurpose();
        const isSell = (selectedPurpose === 'sell');

        // Specification Groups in Step 3 (Exact 9-type dynamic schema)
        if (typeof window.syncDynamicPropertyTypeSpecs === 'function') {
            window.syncDynamicPropertyTypeSpecs('owner_specs_wrapper', slug);
        }

        // Furnishing in Step 4: Hide for Plot!
        if ($('furnishingContainer')) {
            $('furnishingContainer').classList.toggle('hidden', isPlot);
        }

        // Tenant Guidelines in Step 4: Hide if Plot or Sell!
        if ($('rentalPreferencesGroup')) {
            $('rentalPreferencesGroup').classList.toggle('hidden', isSell || isPlot);
        }
    }

    typeSelect.addEventListener('change', () => syncPropertyTypes());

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

    function bindLiveCurrencyBadge(inputId, badgeId, suffix = '') {
        const input = $(inputId);
        const badge = $(badgeId);
        if (!input || !badge) return;
        const update = () => {
            const text = formatIndianCurrency(input.value);
            if (text) {
                badge.textContent = text + (suffix ? ' ' + suffix : '');
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        };
        input.addEventListener('input', update);
        update();
    }

    bindLiveCurrencyBadge('rentInput', 'rentFormattedBadge', '/ month');
    bindLiveCurrencyBadge('priceInput', 'priceFormattedBadge', 'Total Price');
    bindLiveCurrencyBadge('tokenInput', 'tokenFormattedBadge', 'Token Amount');

    const listingSelect = $('listingTypeSelect');
    if (listingSelect) {
        listingSelect.addEventListener('change', () => {
            const feeField = $('brokerFeeField');
            if (feeField) feeField.classList.toggle('hidden', listingSelect.value !== 'broker');
        });
    }
    // --- Stepper Navigation ---
    function showStep(step) {
        document.querySelectorAll('.step-pane').forEach(p => p.classList.add('hidden'));
        document.querySelector(`.step-pane[data-step="${step}"]`).classList.remove('hidden');

        document.querySelectorAll('.step-btn').forEach((btn, idx) => {
            const num = idx + 1;
            const circle = btn.querySelector('.step-circle');
            const label = btn.querySelector('.step-label');
            circle.classList.remove('active', 'completed');
            label.classList.remove('active', 'completed');
            if (num < step) { 
                circle.classList.add('completed'); 
                label.classList.add('completed'); 
                circle.innerHTML = '<i class="fas fa-check text-[10px]"></i>'; 
            }
            else if (num === step) { 
                circle.classList.add('active'); 
                label.classList.add('active'); 
                circle.innerHTML = num; 
            }
            else { 
                circle.innerHTML = num; 
            }
        });

        for (let i = 1; i < TOTAL_STEPS; i++) {
            const conn = document.querySelector(`.step-connector[data-connector="${i}"]`);
            if (conn) conn.classList.toggle('completed', i < step);
        }

        $('prevBtn').classList.toggle('hidden', step === 1);
        $('nextBtn').classList.toggle('hidden', step === TOTAL_STEPS);
        $('publishBtn').classList.toggle('hidden', step !== TOTAL_STEPS);
        $('currentStepLabel').textContent = step;

        if (step === 2) {
            setTimeout(initOwnerStep2Map, 50);
            setTimeout(() => {
                if (ownerLocationMap) ownerLocationMap.invalidateSize(true);
            }, 250);
        }

        if (step === TOTAL_STEPS) renderReview();

        document.querySelector('.step-pane:not(.hidden)').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function collectStepData(step) {
        const fd = new FormData(form);
        const data = {};
        for (const [key, value] of fd.entries()) {
            if (key === '_token' || key === 'draft_id' || key.startsWith('photos')) continue;
            if (key.endsWith('[]')) {
                const clean = key.slice(0, -2);
                if (!data[clean]) data[clean] = [];
                data[clean].push(value);
            } else {
                data[key] = value;
            }
        }
        return data;
    }

    function setSaveStatus(text, spinning = false) {
        $('saveStatus').textContent = text;
        $('saveSpinner').classList.toggle('hidden', !spinning);
    }

    async function saveDraft(step) {
        if (IS_EDIT_MODE) return;
        if (isAutoSaving) return;
        isAutoSaving = true;
        setSaveStatus('Saving...', true);
        try {
            const data = collectStepData(step);
            const fd = new FormData();
            fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            fd.append('step', step);
            fd.append('data', JSON.stringify(data));
            fd.append('title', data.title || '');
            if (draftId) fd.append('draft_id', draftId);

            const res = await fetch('{{ route("owner.rooms.drafts.save") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd,
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (json.success) {
                draftId = json.draft.id;
                draftIdInput.value = draftId;
                localStorage.setItem('room_draft_id', draftId);
                const time = new Date(json.draft.last_saved_at).toLocaleTimeString();
                setSaveStatus('All changes saved at ' + time, false);
            } else {
                setSaveStatus('Save failed', false);
            }
        } catch (err) {
            setSaveStatus('Network error. Kept locally.', false);
            saveLocalOnly(step);
        } finally {
            isAutoSaving = false;
        }
    }

    function saveLocalOnly(step) {
        const data = collectStepData(step);
        localStorage.setItem('room_draft_data', JSON.stringify({ step, data, ts: Date.now() }));
    }

    function loadLocalBackup() {
        try {
            const raw = localStorage.getItem('room_draft_data');
            return raw ? JSON.parse(raw) : null;
        } catch { return null; }
    }

    function applyDataToForm(data) {
        if (!data) return;
        Object.keys(data).forEach(key => {
            const inputs = form.querySelectorAll(`[name="${key}"], [name="${key}[]"]`);
            const val = data[key];
            if (!inputs.length) return;
            if (Array.isArray(val)) {
                inputs.forEach(input => {
                    if (input.type === 'checkbox' || input.type === 'radio') {
                        input.checked = val.includes(input.value);
                    }
                });
            } else {
                const input = inputs[0];
                if (input && input.type !== 'checkbox' && input.type !== 'radio') {
                    input.value = val;
                } else if (input) {
                    input.checked = (input.value === val);
                }
            }
        });
        
        // Restore Purpose & Type
        const purpose = data.purpose || 'rent';
        setListingPurpose(purpose);
        if (data.property_type_id) {
            syncPropertyTypes(data.property_category_id);
        }
    }

    async function checkExistingDraft() {
        if (IS_EDIT_MODE) return;
        try {
            const res = await fetch('{{ route("owner.rooms.drafts.latest") }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (json.success && json.draft) {
                const d = json.draft;
                $('resumeTitle').textContent = d.title || 'Untitled';
                $('resumeStep').textContent = d.step + ' (' + d.step_name + ')';
                $('resumeTime').textContent = new Date(d.last_saved_at).toLocaleString();
                $('resumeBanner').classList.remove('hidden');

                $('resumeDraftBtn').onclick = async () => {
                    const r = await fetch('{{ route("owner.rooms.drafts.load", ["id" => "__ID__"]) }}'.replace('__ID__', d.id), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    const j = await r.json();
                    if (j.success) {
                        draftId = j.draft.id;
                        draftIdInput.value = draftId;
                        applyDataToForm(j.draft.data);
                        currentStep = j.draft.step;
                        showStep(currentStep);
                        $('resumeBanner').classList.add('hidden');
                        setSaveStatus('Draft resumed from ' + new Date(j.draft.last_saved_at).toLocaleString());
                    }
                };
                $('discardDraftBtn').onclick = async () => {
                    if (!confirm('Discard this draft?')) return;
                    await fetch('{{ route("owner.rooms.drafts.destroy", ["id" => "__ID__"]) }}'.replace('__ID__', d.id), {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    localStorage.removeItem('room_draft_id');
                    localStorage.removeItem('room_draft_data');
                    $('resumeBanner').classList.add('hidden');
                };
            }
        } catch (e) {
            const local = loadLocalBackup();
            if (local && local.data) {
                if (confirm('We found a locally-saved draft. Restore it?')) {
                    applyDataToForm(local.data);
                    currentStep = local.step || 1;
                    showStep(currentStep);
                }
            }
        }
    }

    function renderReview() {
        const data = collectStepData(TOTAL_STEPS);
        const isSell = (data.purpose === 'sell');
        const rows = [
            ['Listing Purpose', isSell ? '<span class="px-2.5 py-1 rounded-lg bg-purple-100 text-purple-800 font-black text-xs">FOR SALE</span>' : '<span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-black text-xs">FOR RENT</span>'],
            ['Property Title', data.title],
            ['City & Locality', (data.city || '') + (data.landmark ? ' (Near ' + data.landmark + ')' : '')],
        ];

        if (isSell) {
            rows.push(['Expected Sale Price', '₹' + (data.price ? Number(data.price).toLocaleString('en-IN') : '—')]);
            if (data.booking_token_amount) rows.push(['Booking / Token', '₹' + Number(data.booking_token_amount).toLocaleString('en-IN')]);
            rows.push(['Price Negotiable', data.price_negotiable == '1' ? 'Yes (Negotiable)' : 'Fixed Price']);
            rows.push(['Possession Status', data.possession_status === 'ready_to_move' ? 'Ready to Move' : (data.possession_status === 'under_construction' ? 'Under Construction' : '—')]);
            if (data.possession_date) rows.push(['Possession Target', data.possession_date]);
            if (data.property_age) rows.push(['Property Age', data.property_age]);
            rows.push(['Ownership Title', data.ownership_type || 'Freehold']);
            if (data.rera_id) rows.push(['RERA Registered ID', data.rera_id]);
            rows.push(['Bank Loan Available', data.is_bank_loan_approved == '1' ? 'Yes' : 'No / Pending']);
        } else {
            rows.push(['Monthly Rent', '₹' + (data.rent ? Number(data.rent).toLocaleString('en-IN') + '/month' : '—')]);
            rows.push(['Security Deposit', '₹' + (data.deposit ? Number(data.deposit).toLocaleString('en-IN') : '0')]);
            if (data.available_from) rows.push(['Available From', data.available_from]);
            if (data.maintenance_charges) rows.push(['Maintenance', '₹' + data.maintenance_charges + ' (' + (data.maintenance_type || 'extra') + ')']);
            rows.push(['Preferred Occupants', data.tenant_type || 'Anyone']);
            if (data.food_preference) rows.push(['Food Preference', data.food_preference]);
            if (data.lockin_period_months) rows.push(['Lock-in Period', data.lockin_period_months + ' Months']);
            if (data.notice_period_days) rows.push(['Notice Period', data.notice_period_days + ' Days']);
        }
        rows.push(['Listing Authority', 'Direct Owner (0% Brokerage)']);

        if (data.carpet_area) rows.push(['Carpet Area', data.carpet_area + ' sq ft']);
        if (data.plot_area) rows.push(['Plot Area', data.plot_area + ' ' + (data.plot_area_unit || 'sqft')]);
        if (data.furnishing_type) rows.push(['Furnishing Status', data.furnishing_type]);

        let html = '<div class="bg-slate-50 rounded-2xl p-5 space-y-3">';
        rows.forEach(([k, v]) => {
            html += `<div class="flex items-center justify-between border-b border-slate-200/60 pb-2 text-sm"><span class="text-slate-500 font-medium">${k}</span><span class="text-slate-900 font-bold">${v || '—'}</span></div>`;
        });
        html += '</div>';
        $('reviewSummary').innerHTML = html;
    }

    function validateAllSteps() {
        const purpose = getListingPurpose();
        const isSell = (purpose === 'sell');
        const typeId = parseInt(typeSelect.value, 10);
        const selectedType = (window.PROPERTY_CATALOG || []).find(t => t.id === typeId);
        const slug = selectedType ? (selectedType.slug || '').toLowerCase() : '';
        const groupType = selectedType ? (selectedType.group_type || '').toLowerCase() : '';
        const isPlot = groupType === 'land';
        const isCommercial = groupType === 'commercial';

        const requiredFields = [
            { step: 1, name: 'title',            label: 'Property Title' },
            { step: 1, name: 'property_type_id', label: 'Property Type' },
            { step: 2, name: 'address',          label: 'Complete Address' },
            { step: 2, name: 'city',             label: 'City' },
        ];

        // Specific requirements based on purpose (minimal essential fields only)
        if (isSell) {
            requiredFields.push({ step: 5, name: 'price', label: 'Expected Sale Price', minNumber: 1 });
        } else {
            requiredFields.push({ step: 5, name: 'rent', label: 'Monthly Rent', minNumber: 1 });
        }

        return runRequiredChecks(requiredFields, null);
    }

    function runRequiredChecks(requiredFields, onlyStep = null) {
        const errors = [];
        requiredFields.forEach(f => {
            if (onlyStep !== null && f.step !== onlyStep) return;
            const el = form.querySelector(`[name="${f.name}"]`);
            if (!el) return;
            const val = (el.value || '').toString().trim();
            if (!val) {
                errors.push(`Step ${f.step}: ${f.label} is required`);
                el.classList.add('ring-2', 'ring-rose-400', 'border-rose-400');
            } else if (f.minlength && val.length < f.minlength) {
                errors.push(`Step ${f.step}: ${f.label} must be at least ${f.minlength} characters`);
                el.classList.add('ring-2', 'ring-rose-400', 'border-rose-400');
            } else if (f.pattern && !f.pattern.test(val)) {
                errors.push(`Step ${f.step}: ${f.label} is invalid`);
                el.classList.add('ring-2', 'ring-rose-400', 'border-rose-400');
            } else if (f.minNumber !== undefined && Number(val) < f.minNumber) {
                errors.push(`Step ${f.step}: ${f.label} must be greater than 0`);
                el.classList.add('ring-2', 'ring-rose-400', 'border-rose-400');
            } else {
                el.classList.remove('ring-2', 'ring-rose-400', 'border-rose-400');
            }
        });

        if (onlyStep === null || onlyStep === 5) {
            const totalPhotos = keptExistingPhotos.length + newPhotoFiles.length;
            if (totalPhotos === 0) {
                const draftPhotosJson = !IS_EDIT_MODE ? localStorage.getItem('room_draft_photos') : null;
                if (!draftPhotosJson) {
                    errors.push('Step 5: At least one property photo is required');
                }
            }
        }
        return errors;
    }

    function getStepErrors(step) {
        const isSell = getListingPurpose() === 'sell';

        const requiredFields = [
            { step: 1, name: 'title',            label: 'Property Title' },
            { step: 1, name: 'property_type_id', label: 'Property Type' },
            { step: 2, name: 'address',          label: 'Complete Address' },
            { step: 2, name: 'city',             label: 'City' },
        ];
        if (isSell) {
            requiredFields.push({ step: 5, name: 'price', label: 'Expected Sale Price', minNumber: 1 });
        } else {
            requiredFields.push({ step: 5, name: 'rent', label: 'Monthly Rent', minNumber: 1 });
        }
        return runRequiredChecks(requiredFields, step);
    }

    function showStepInlineErrors(errors) {
        let box = document.getElementById('stepValidationBanner');
        if (!box) {
            box = document.createElement('div');
            box.id = 'stepValidationBanner';
            box.className = 'mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1';
            const stepPane = document.querySelector(`.step-pane[data-step="${currentStep}"]`);
            if (stepPane) stepPane.prepend(box);
        } else {
            const stepPane = document.querySelector(`.step-pane[data-step="${currentStep}"]`);
            if (stepPane && box.parentNode !== stepPane) stepPane.prepend(box);
        }
        box.innerHTML = `<div class="font-extrabold mb-1"><i class="fas fa-circle-exclamation mr-1"></i>Please fill required fields:</div>` +
            errors.map(err => `<div>• ${err.replace(/^Step \d+:\s*/, '')}</div>`).join('');
        box.classList.remove('hidden');
        if (typeof toastr !== 'undefined') toastr.error(errors[0].replace(/^Step \d+:\s*/, ''));
    }

    function clearStepInlineErrors() {
        const box = document.getElementById('stepValidationBanner');
        if (box) box.classList.add('hidden');
    }

    // Clear red border live as user fills field
    form.addEventListener('input', (e) => {
        if (e.target && e.target.classList) e.target.classList.remove('ring-2', 'ring-rose-400', 'border-rose-400');
    });
    form.addEventListener('change', (e) => {
        if (e.target && e.target.classList) e.target.classList.remove('ring-2', 'ring-rose-400', 'border-rose-400');
    });

    function focusStep(step) {
        currentStep = step;
        showStep(step);
        const pane = document.querySelector(`.step-pane[data-step="${step}"]`);
        if (pane) {
            const firstError = pane.querySelector('.ring-rose-400');
            if (firstError) {
                setTimeout(() => firstError.focus(), 200);
            }
        }
    }

    $('nextBtn').addEventListener('click', async () => {
        const stepErrors = getStepErrors(currentStep);
        if (stepErrors.length > 0) {
            showStepInlineErrors(stepErrors);
            const pane = document.querySelector(`.step-pane[data-step="${currentStep}"]`);
            const firstErr = pane ? pane.querySelector('.ring-rose-400') : null;
            if (firstErr) firstErr.focus();
            return;
        }
        clearStepInlineErrors();
        await saveDraft(currentStep);
        if (currentStep < TOTAL_STEPS) {
            currentStep++;
            showStep(currentStep);
        }
    });

    $('prevBtn').addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

    $('saveDraftBtn').addEventListener('click', async () => {
        await saveDraft(currentStep);
        toastr && toastr.success('Draft saved!', 'Success');
    });

    document.querySelectorAll('.step-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = parseInt(btn.dataset.step, 10);
            if (IS_EDIT_MODE || target <= currentStep) {
                clearStepInlineErrors();
                currentStep = target;
                showStep(target);
                return;
            }
            const stepErrors = getStepErrors(currentStep);
            if (stepErrors.length > 0) {
                showStepInlineErrors(stepErrors);
                return;
            }
            clearStepInlineErrors();
            currentStep = target;
            showStep(target);
        });
    });

    form.addEventListener('input', () => {
        if (IS_EDIT_MODE) return;
        setSaveStatus('Unsaved changes...', false);
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => saveDraft(currentStep), 30000);
    });

    form.addEventListener('submit', async (e) => {
        if (isPublishing) return;
        e.preventDefault();

        const errors = validateAllSteps();
        if (errors.length > 0) {
            toastr && toastr.error(errors[0] + (errors.length > 1 ? ` (+${errors.length - 1} more)` : ''), 'Missing Information');
            const firstErrorEl = form.querySelector('.ring-rose-400');
            if (firstErrorEl) {
                const stepPane = firstErrorEl.closest('.step-pane');
                if (stepPane) {
                    focusStep(parseInt(stepPane.dataset.step, 10));
                }
            }
            return;
        }

        isPublishing = true;
        const origPublishHtml = $('publishBtn').innerHTML;
        $('publishBtn').disabled = true;
        $('publishBtn').innerHTML = IS_EDIT_MODE
            ? '<i class="fas fa-circle-notch fa-spin"></i> Saving...'
            : '<i class="fas fa-circle-notch fa-spin"></i> Publishing...';
        if (!IS_EDIT_MODE) await saveDraft(currentStep);

        const fd = new FormData(form);
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: fd,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin'
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && (data.success || data.room_id)) {
                if (!IS_EDIT_MODE) {
                    localStorage.removeItem('room_draft_id');
                    localStorage.removeItem('room_draft_data');
                }
                const msg = data.message || (IS_EDIT_MODE ? 'Property updated successfully!' : 'Property published successfully!');
                if (!IS_EDIT_MODE && (data.payment_required || data.payment_id)) {
                    toastr && toastr.info(msg + ' Redirecting to payment...', 'Success');
                    setTimeout(() => {
                        window.location.href = '{{ url("owner/rooms") }}/' + (data.room_id || '') + '/payment';
                    }, 1200);
                } else {
                    toastr && toastr.success(msg, 'Success');
                    setTimeout(() => {
                        window.location.href = data.redirect_url || REDIRECT_URL;
                    }, 1200);
                }
            } else {
                const errList = data.errors ? Object.values(data.errors).flat().join(' | ') : '';
                toastr && toastr.error(errList || data.message || 'Could not save. Please check required fields.', 'Error');
                isPublishing = false;
                $('publishBtn').disabled = false;
                $('publishBtn').innerHTML = origPublishHtml;
            }
        } catch (err) {
            toastr && toastr.error('Network error. Please try again.', 'Error');
            isPublishing = false;
            $('publishBtn').disabled = false;
            $('publishBtn').innerHTML = origPublishHtml;
        }
    });

    const desc = form.querySelector('[name="description"]');
    if (desc) {
        desc.addEventListener('input', () => { $('descCount').textContent = desc.value.length; });
    }

    const photoInput = $('photoInput');
    const photoDrop = $('photoDropZone');
    const photoPreview = $('photoPreview');
    const existingPhotosInputs = $('existingPhotosInputs');

    // Live state: keep existing saved photos + append new selected photos (with × remove on both)
    let keptExistingPhotos = (Array.isArray(EXISTING_PHOTOS) ? EXISTING_PHOTOS : []).map(item => {
        if (typeof item === 'string') return { path: '', url: item };
        return { path: item.path || '', url: item.url || '' };
    }).filter(item => item.url);
    let newPhotoFiles = [];

    function syncFileInput() {
        try {
            const dt = new DataTransfer();
            newPhotoFiles.forEach(file => dt.items.add(file));
            photoInput.files = dt.files;
        } catch (err) {
            // Fallback for very old browsers without DataTransfer constructor
        }
    }

    function syncExistingHiddenInputs() {
        if (!existingPhotosInputs) return;
        existingPhotosInputs.innerHTML = '';
        keptExistingPhotos.forEach(item => {
            if (!item.path) return;
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'existing_photos[]';
            inp.value = item.path;
            existingPhotosInputs.appendChild(inp);
        });
    }

    function appendNewFiles(fileList) {
        if (!fileList || !fileList.length) return;
        const maxTotal = 10;
        Array.from(fileList).forEach(file => {
            if (!file.type || !file.type.startsWith('image/')) return;
            if (keptExistingPhotos.length + newPhotoFiles.length >= maxTotal) {
                return;
            }
            newPhotoFiles.push(file);
        });
        syncFileInput();
        renderAllPhotos();
    }

    function renderAllPhotos() {
        if (!photoPreview) return;
        syncExistingHiddenInputs();
        photoPreview.innerHTML = '';

        let globalIndex = 0;

        // 1. Render kept existing saved photos (with × remove button)
        keptExistingPhotos.forEach((item, idx) => {
            const isCover = globalIndex === 0;
            globalIndex++;
            const div = document.createElement('div');
            div.className = 'relative aspect-square rounded-xl overflow-hidden border border-slate-200 shadow-sm bg-slate-100';
            div.innerHTML = `
                <img src="${item.url}" class="w-full h-full object-cover" alt="Saved photo ${idx + 1}">
                ${isCover ? '<span style="position:absolute;top:6px;left:6px;z-index:10;background:#0F1D32;color:#D4AF6A;font-size:9px;font-weight:900;padding:2px 6px;border-radius:5px;">COVER</span>' : ''}
                <button type="button" data-remove-existing="${idx}" aria-label="Remove photo" title="Remove photo"
                        style="position:absolute;top:6px;right:6px;z-index:20;width:24px;height:24px;border-radius:9999px;background:#e11d48;color:#ffffff;display:flex;align-items:center;justify-content:center;border:2px solid #ffffff;box-shadow:0 2px 8px rgba(0,0,0,0.28);cursor:pointer;font-size:11px;line-height:1;">
                    <i class="fas fa-times"></i>
                </button>
            `;
            photoPreview.appendChild(div);
        });

        // 2. Render newly added photos (with × remove button + NEW badge)
        newPhotoFiles.forEach((file, idx) => {
            const isCover = globalIndex === 0;
            globalIndex++;
            const div = document.createElement('div');
            div.className = 'relative aspect-square rounded-xl overflow-hidden border-2 border-emerald-400/70 shadow-sm bg-slate-100';
            const img = document.createElement('img');
            img.className = 'w-full h-full object-cover';
            img.alt = `New photo ${idx + 1}`;
            const reader = new FileReader();
            reader.onload = (e) => { img.src = e.target.result; };
            reader.readAsDataURL(file);
            div.appendChild(img);

            if (isCover) {
                const badge = document.createElement('span');
                badge.className = 'absolute top-1.5 left-1.5 bg-emerald-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow';
                badge.textContent = 'COVER';
                div.appendChild(badge);
            } else {
                const badge = document.createElement('span');
                badge.className = 'absolute top-1.5 left-1.5 bg-emerald-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow';
                badge.textContent = 'NEW';
                div.appendChild(badge);
            }

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('data-remove-new', String(idx));
            btn.setAttribute('aria-label', 'Remove new photo');
            btn.setAttribute('title', 'Remove new photo');
            btn.style.cssText = 'position:absolute;top:6px;right:6px;z-index:20;width:24px;height:24px;border-radius:9999px;background:#e11d48;color:#ffffff;display:flex;align-items:center;justify-content:center;border:2px solid #ffffff;box-shadow:0 2px 8px rgba(0,0,0,0.28);cursor:pointer;font-size:11px;line-height:1;';
            btn.innerHTML = '<i class="fas fa-times"></i>';
            div.appendChild(btn);

            photoPreview.appendChild(div);
        });
    }

    photoPreview.addEventListener('click', (e) => {
        const remExisting = e.target.closest('[data-remove-existing]');
        if (remExisting) {
            e.preventDefault();
            e.stopPropagation();
            const idx = parseInt(remExisting.getAttribute('data-remove-existing'), 10);
            if (!isNaN(idx)) {
                keptExistingPhotos.splice(idx, 1);
                renderAllPhotos();
            }
            return;
        }
        const remNew = e.target.closest('[data-remove-new]');
        if (remNew) {
            e.preventDefault();
            e.stopPropagation();
            const idx = parseInt(remNew.getAttribute('data-remove-new'), 10);
            if (!isNaN(idx)) {
                newPhotoFiles.splice(idx, 1);
                syncFileInput();
                renderAllPhotos();
            }
        }
    });

    photoDrop.addEventListener('click', () => photoInput.click());
    photoDrop.addEventListener('dragover', (e) => { e.preventDefault(); photoDrop.classList.add('border-emerald-500'); });
    photoDrop.addEventListener('dragleave', () => photoDrop.classList.remove('border-emerald-500'));
    photoDrop.addEventListener('drop', (e) => {
        e.preventDefault();
        photoDrop.classList.remove('border-emerald-500');
        appendNewFiles(e.dataTransfer.files);
    });
    photoInput.addEventListener('change', (e) => {
        const chosen = Array.from(e.target.files || []);
        if (chosen.length) {
            appendNewFiles(chosen);
        }
    });

    // Interactive Map Picker (Step 2)
    let ownerLocationMap = null;
    let ownerLocationMarker = null;

    function initOwnerStep2Map() {
        const mapEl = $('ownerLocationMap');
        if (!mapEl) return;

        mapEl.style.height = '380px';
        mapEl.style.minHeight = '380px';
        mapEl.style.display = 'block';

        if (typeof L === 'undefined') {
            setTimeout(initOwnerStep2Map, 150);
            return;
        }

        const latInput = $('latitude');
        const lngInput = $('longitude');
        const badge = $('ownerMapPinBadge');

        let initialLat = parseFloat(latInput?.value) || 22.7196;
        let initialLng = parseFloat(lngInput?.value) || 75.8577;
        const hasExistingCoords = Boolean(latInput?.value && lngInput?.value);

        if (ownerLocationMap) {
            setTimeout(() => {
                ownerLocationMap.invalidateSize(true);
            }, 100);
            return;
        }

        ownerLocationMap = L.map('ownerLocationMap', {
            attributionControl: true
        }).setView([initialLat, initialLng], hasExistingCoords ? 15 : 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(ownerLocationMap);

        ownerLocationMarker = L.marker([initialLat, initialLng], { draggable: true }).addTo(ownerLocationMap);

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

        ownerLocationMarker.on('dragend', () => {
            const pos = ownerLocationMarker.getLatLng();
            updateCoords(pos.lat, pos.lng);
        });

        ownerLocationMap.on('click', (e) => {
            ownerLocationMarker.setLatLng(e.latlng);
            updateCoords(e.latlng.lat, e.latlng.lng);
        });

        // Search address / area on Map
        const doSearch = () => {
            const q = $('ownerMapSearchInput')?.value.trim();
            if (!q) return;
            const btn = $('ownerMapSearchBtn');
            const orig = btn ? btn.innerHTML : '';
            if (btn) btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        ownerLocationMap.setView([lat, lon], 15);
                        ownerLocationMarker.setLatLng([lat, lon]);
                        updateCoords(lat, lon);
                        toastr && toastr.success('Location found and pinned on map!');
                    } else {
                        toastr && toastr.warning('Location not found. Try entering city name with area.');
                    }
                })
                .catch(() => toastr && toastr.error('Search failed. Please click directly on the map.'))
                .finally(() => {
                    if (btn) btn.innerHTML = orig;
                });
        };

        $('ownerMapSearchBtn')?.addEventListener('click', doSearch);
        $('ownerMapSearchInput')?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') { e.preventDefault(); doSearch(); }
        });

        // Current Location (GPS)
        $('ownerLocateMeBtn')?.addEventListener('click', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    ownerLocationMap.setView([lat, lng], 16);
                    ownerLocationMarker.setLatLng([lat, lng]);
                    updateCoords(lat, lng);
                    toastr && toastr.success('Current GPS location pinned!');
                }, () => {
                    toastr && toastr.warning('Could not retrieve location. Please allow browser GPS access.');
                });
            } else {
                toastr && toastr.warning('Geolocation is not supported by your browser.');
            }
        });

        // Manual edit sync
        const syncInputs = () => {
            const lat = parseFloat(latInput?.value);
            const lng = parseFloat(lngInput?.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                ownerLocationMarker.setLatLng([lat, lng]);
                ownerLocationMap.setView([lat, lng], 15);
                if (badge) {
                    badge.classList.remove('hidden');
                    badge.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Pin: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                }
            }
        };
        latInput?.addEventListener('change', syncInputs);
        lngInput?.addEventListener('change', syncInputs);

        setTimeout(() => {
            if (ownerLocationMap) ownerLocationMap.invalidateSize(true);
        }, 150);
        setTimeout(() => {
            if (ownerLocationMap) ownerLocationMap.invalidateSize(true);
        }, 400);
    }

    // Dynamic Colony - City synchronization
    const colonySelect = $('colonySelect');
    const cityInput = $('cityInput');
    const stateInput = $('stateInput');

    if (colonySelect && cityInput) {
        colonySelect.addEventListener('change', () => {
            const opt = colonySelect.selectedOptions[0];
            if (opt && opt.dataset.city && !cityInput.value.trim()) {
                cityInput.value = opt.dataset.city;
                if (opt.dataset.state && stateInput && !stateInput.value.trim()) {
                    stateInput.value = opt.dataset.state;
                }
            }
        });

        const filterColoniesByCity = () => {
            const searchCity = (cityInput.value || '').trim().toLowerCase();
            if (!searchCity) {
                Array.from(colonySelect.options).forEach(o => o.style.display = '');
                return;
            }
            Array.from(colonySelect.options).forEach(o => {
                if (!o.value) { o.style.display = ''; return; }
                const optCity = (o.dataset.city || '').toLowerCase();
                o.style.display = optCity.includes(searchCity) ? '' : 'none';
            });
        };

        cityInput.addEventListener('input', filterColoniesByCity);
        cityInput.addEventListener('change', filterColoniesByCity);
        if (cityInput.value.trim()) {
            filterColoniesByCity();
        }
    }

    const initialPurpose = getListingPurpose();
    setListingPurpose(initialPurpose);
    showStep(1);
    if (IS_EDIT_MODE && EDIT_ROOM_DATA) {
        applyDataToForm(EDIT_ROOM_DATA);
        if (desc) $('descCount').textContent = desc.value.length;
        renderAllPhotos();
        showStep(1);
    } else {
        checkExistingDraft();
    }
})();
</script>
@endsection
