@extends('layouts.colony-owner')

@section('title', 'Register New Colony / Township - Colony Owner Workspace')

@push('styles')
<style>
    .colony-owner-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04);
    }
    .colony-owner-form-header {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        margin-bottom: 1.375rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .co-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.375rem;
    }
    .co-field {
        width: 100%;
        height: 2.625rem;
        padding: 0 0.875rem;
        font-size: 0.8125rem;
        font-weight: 500;
        color: #0f172a;
        background: #f8fafc;
        transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .co-field:focus,
    .co-textarea:focus {
        outline: none;
        border-color: var(--owner-primary);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(var(--owner-primary-rgb), .12);
    }
    .co-textarea {
        width: 100%;
        padding: 0.75rem 0.875rem;
        font-size: 0.8125rem;
        font-weight: 500;
        color: #0f172a;
        background: #f8fafc;
        line-height: 1.55;
        transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .co-upload-tile {
        display: block;
        border: 1.5px dashed #cbd5e1;
        border-radius: 0.875rem;
        background: #f8fafc;
        padding: 1rem;
        transition: border-color .15s ease, background .15s ease;
    }
    .co-upload-tile:hover {
        border-color: rgba(var(--owner-primary-rgb), .45);
        background: rgba(var(--owner-primary-rgb), .02);
    }
    .co-stepper-nav {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 0.5rem;
    }
    @media (max-width: 1023px) {
        .co-stepper-nav {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 0.25rem;
        }
        .co-stepper-nav .co-step-btn {
            flex: 0 0 auto;
            min-width: 120px;
        }
    }
    .co-step-btn {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        transition: all .15s ease;
        cursor: pointer;
    }
    .co-step-btn:hover {
        border-color: rgba(var(--owner-primary-rgb), .35);
        background: rgba(var(--owner-primary-rgb), .05);
        color: var(--owner-primary);
    }
    .co-step-btn.is-active {
        border-color: var(--owner-primary);
        background: var(--owner-primary);
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(var(--owner-primary-rgb), .2);
    }
    .co-step-btn.is-active .co-step-num {
        background: rgba(255, 255, 255, .22);
        color: #ffffff;
    }
    .co-step-btn.has-error {
        border-color: #f43f5e;
        background: #fff1f2;
        color: #be123c;
    }
    .co-amenity-pill:has(input:checked) {
        border-color: var(--owner-primary);
        background: rgba(var(--owner-primary-rgb), .06);
        color: var(--owner-primary);
    }
</style>
@endpush

@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">

    <!-- Header -->
    <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="owner-theme-text text-[10px] font-extrabold uppercase tracking-[.18em]">
                <a href="{{ route('colony-owner.colonies.index') }}" class="hover:underline">My Colonies</a> / New Submission
            </p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Register New Colony / Township</h1>
            <p class="mt-1 text-sm text-slate-500">Fill in the colony details step-by-step and submit for Admin verification.</p>
        </div>

        <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            <i class="fas fa-arrow-left text-[11px]"></i>
            <span>Back to Colonies</span>
        </a>
    </header>

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs font-semibold text-rose-800">
            <p class="font-bold flex items-center gap-2 text-sm"><i class="fas fa-circle-exclamation"></i> Please fix the following errors:</p>
            <ul class="list-disc list-inside mt-2 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('colony-owner.colonies.store') }}" enctype="multipart/form-data" id="coCreateColonyForm" novalidate class="space-y-5">
        @csrf

        {{-- Interactive Free-Jump 7-Step Wizard Bar --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm space-y-3" aria-label="Colony registration steps">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span id="coStepBadge" class="owner-theme-soft rounded-full px-3 py-1 text-[11px] font-extrabold">Step 1 of 7</span>
                    <span id="coStepTitle" class="text-xs font-extrabold text-slate-700">Profile &amp; Type</span>
                    <span class="hidden sm:inline text-[11px] text-slate-400">· Click any step to jump directly</span>
                </div>
                <button type="button" id="coToggleAllSteps" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-slate-600 hover:bg-slate-100 transition">
                    <i class="fas fa-layer-group text-[10px]"></i>
                    <span>Show All Steps</span>
                </button>
            </div>

            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div id="coStepProgress" class="owner-theme-bg h-full rounded-full transition-all duration-300" style="width: 14.28%;"></div>
            </div>

            <div class="co-stepper-nav" id="coStepperNav">
                @foreach([
                    ['1', 'Profile'],
                    ['2', 'Location'],
                    ['3', 'Pricing'],
                    ['4', 'Units'],
                    ['5', 'Media'],
                    ['6', 'Amenities'],
                    ['7', 'Contact'],
                ] as $idx => [$num, $label])
                    <button type="button" data-co-step-btn="{{ $idx }}" class="co-step-btn flex items-center gap-2 rounded-xl px-2.5 py-2 text-left text-[11px] font-bold {{ $idx === 0 ? 'is-active' : '' }}">
                        <span class="co-step-num flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-[10px] font-extrabold text-slate-600">{{ $num }}</span>
                        <span class="truncate">{{ $label }}</span>
                    </button>
                @endforeach
            </div>
        </section>

        <!-- 1. Basic Information -->
        <div class="colony-owner-form-card" data-co-step-panel="0" data-step-title="Profile & Type">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-info-circle"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Colony Profile & Type</h2>
                    <p class="text-[11px] text-slate-500">Colony name, developer brand, and type of township development.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony / Township Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="colony_owner_colony_name" value="{{ old('name') }}" required placeholder="e.g. Royal City Phase 2, Silicon Greens, Emerald Park" autocomplete="off" class="co-field rounded-xl border-slate-200">
                    
                    <!-- Live Duplicate Detection Warning Box -->
                    <div id="duplicateAlertBox" class="hidden mt-2 p-3 rounded-xl bg-amber-50 border border-amber-200">
                        <div class="flex items-center justify-between text-amber-800 text-xs font-bold mb-1.5">
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-triangle-exclamation text-amber-600"></i>
                                <span>Possible Duplicate / Existing Colony Found:</span>
                            </span>
                            <span class="text-[10px] text-amber-600 font-normal">Please verify before submitting</span>
                        </div>
                        <div id="duplicateList" class="space-y-1.5 text-[11px]"></div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Type <span class="text-rose-500">*</span></label>
                    <select name="project_type" required class="co-field rounded-xl border-slate-200">
                        @foreach($projectTypes as $projectType)
                            <option value="{{ $projectType['key'] }}" {{ old('project_type') === $projectType['key'] ? 'selected' : '' }}>{{ $projectType['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer / Colonizer Name</label>
                    <input type="text" name="developer_name" value="{{ old('developer_name', $owner->name) }}" placeholder="e.g. Royal Buildcon, Shreeram Colonizers" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer Logo <span class="text-slate-400 font-normal">(PNG/JPG, max 2MB)</span></label>
                    <input type="file" name="developer_logo" accept="image/*" class="w-full rounded-xl border border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="tagline" value="{{ old('tagline') }}" placeholder="e.g. Ultra-Luxury Gated Township on 4-Lane Highway" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">RERA Registration Number (Optional)</label>
                    <input type="text" name="rera_number" value="{{ old('rera_number') }}" placeholder="e.g. P-IND-24-1234" class="co-field rounded-xl border-slate-200">
                </div>

                <div class="flex items-center gap-6 pt-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="rera_approved" value="1" {{ old('rera_approved') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-700">RERA Approved Colony</span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <div class="rounded-xl bg-indigo-50/80 border border-indigo-100 p-3 text-xs text-indigo-900 flex items-start gap-2.5">
                        <i class="fas fa-shield-halved text-indigo-600 mt-0.5"></i>
                        <div>
                            <strong class="font-extrabold text-indigo-950">Marketplace Verification Policy:</strong>
                            <p class="text-[11px] text-indigo-800 mt-0.5">
                                After submission, your colony showcase will be reviewed by our admin team to verify project authenticity and avoid duplicates. Once approved, it will be published live with direct WhatsApp lead routing to your profile.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Location Details -->
        <div class="colony-owner-form-card hidden" data-co-step-panel="1" data-step-title="Location & Neighborhood">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-rose-600 text-sm">
                    <i class="fas fa-location-dot"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Location & Neighborhood</h2>
                    <p class="text-[11px] text-slate-500">Address, city, nearby landmark, and map location.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">City <span class="text-rose-500">*</span></label>
                    <input type="text" name="city" id="colony_owner_city_input" list="cities_list" value="{{ old('city') }}" required placeholder="e.g. Indore, Bhopal, Ujjain" class="co-field rounded-xl border-slate-200">
                    <datalist id="cities_list">
                        @foreach($cities as $c)
                            <option value="{{ $c->name }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', 'Madhya Pradesh') }}" placeholder="e.g. Madhya Pradesh" class="co-field rounded-xl border-slate-200">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Address / Location Road <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" required placeholder="e.g. Super Corridor, Near Symbiosis University" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Landmark</label>
                    <input type="text" name="landmark" value="{{ old('landmark') }}" placeholder="e.g. 2 min drive from Metro Station" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Embed URL</label>
                    <input type="text" name="google_map_embed_url" value="{{ old('google_map_embed_url') }}" placeholder="https://www.google.com/maps/embed?..." class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Latitude (Optional)</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude') }}" placeholder="e.g. 22.7196" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Longitude (Optional)</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude') }}" placeholder="e.g. 75.8577" class="co-field rounded-xl border-slate-200">
                </div>
            </div>
        </div>

        <!-- 3. Pricing, Scale & Dimensions -->
        <div class="colony-owner-form-card hidden" data-co-step-panel="2" data-step-title="Scale, Sizing & Pricing">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 text-sm">
                    <i class="fas fa-indian-rupee-sign"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Scale, Sizing & Pricing Overview</h2>
                    <p class="text-[11px] text-slate-500">Price ranges, per sq.ft rates, road dimensions and campus size.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Price (₹)</label>
                    <input type="number" step="any" name="min_price" value="{{ old('min_price') }}" placeholder="e.g. 2000000 (20 Lakh)" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price (₹)</label>
                    <input type="number" step="any" name="max_price" value="{{ old('max_price') }}" placeholder="e.g. 7500000 (75 Lakh)" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Price Prefix</label>
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', 'Starting from') }}" placeholder="Starting from" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Rate / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_min" value="{{ old('price_per_sqft_min') }}" placeholder="e.g. 2200" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Rate / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_max" value="{{ old('price_per_sqft_max') }}" placeholder="e.g. 3500" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Campus Area (Acres)</label>
                    <input type="number" step="any" name="total_acres" value="{{ old('total_acres') }}" placeholder="e.g. 15" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Plots / Units</label>
                    <input type="number" name="total_plots" value="{{ old('total_plots') }}" placeholder="e.g. 120" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Available Plots / Units</label>
                    <input type="number" name="available_plots" value="{{ old('available_plots') }}" placeholder="e.g. 35" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Road Width (Feet)</label>
                    <input type="number" name="road_width_ft" value="{{ old('road_width_ft', 40) }}" placeholder="e.g. 40 or 60" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Min Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_min_size" value="{{ old('plot_min_size', 800) }}" placeholder="e.g. 800" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Max Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_max_size" value="{{ old('plot_max_size', 2400) }}" placeholder="e.g. 2400" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Status</label>
                    <input type="text" name="possession_date" value="{{ old('possession_date', 'Immediate Possession') }}" placeholder="e.g. Immediate / Ready for Construction" class="co-field rounded-xl border-slate-200">
                </div>
            </div>
        </div>

        <!-- 4. Dynamic Unit Configurations -->
        <div class="colony-owner-form-card hidden" data-co-step-panel="3" data-step-title="Unit Configurations">
            <div class="colony-owner-form-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600 text-sm">
                        <i class="fas fa-cubes"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Unit Configurations (Plots / Duplex Options)</h2>
                        <p class="text-[11px] text-slate-500">Add plot sizes or villa models so buyers can see exact options and request instant quotes.</p>
                    </div>
                </div>
                <button type="button" id="addUnitRowBtn" class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                    <i class="fas fa-plus text-[10px]"></i> Add Unit Row
                </button>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full min-w-[820px] text-left border-collapse text-xs" id="unitConfigsTable">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-extrabold uppercase text-slate-500">
                            <th class="px-3 py-2.5">Category</th>
                            <th class="px-3 py-2.5">Config Name</th>
                            <th class="px-3 py-2.5">Dimension</th>
                            <th class="px-3 py-2.5">Area (Sq.ft)</th>
                            <th class="px-3 py-2.5">Price (₹ or Text)</th>
                            <th class="px-3 py-2.5">Facing</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-2 py-2.5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="unitConfigsBody" class="divide-y divide-slate-100">
                        <tr class="unit-row">
                            <td class="px-3 py-2">
                                <select name="unit_configurations[0][type]" class="rounded-lg border-slate-200 text-xs py-1">
                                    <option value="Plot">Plot</option>
                                    <option value="Duplex House">Duplex House</option>
                                    <option value="Row House">Row House</option>
                                    <option value="Villa">Villa</option>
                                    <option value="Apartment">Apartment</option>
                                    <option value="Commercial Shop">Commercial Shop</option>
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[0][name]" value="800 Sqft Residential Plot" placeholder="e.g. 800 Sq.ft Plot" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[0][dimension]" value="20 x 40" placeholder="20 x 40" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[0][size]" value="800" placeholder="800" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[0][price]" value="₹24 Lakh" placeholder="₹24 Lakh" class="rounded-lg border-slate-200 text-xs py-1 w-28">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[0][facing]" value="East / West" placeholder="East" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                            </td>
                            <td class="px-3 py-2">
                                <select name="unit_configurations[0][status]" class="rounded-lg border-slate-200 text-xs py-1">
                                    <option value="Available">Available</option>
                                    <option value="Few Units Left">Few Left</option>
                                    <option value="Sold Out">Sold Out</option>
                                </select>
                            </td>
                            <td class="px-2 py-2 text-center">
                                <button type="button" class="remove-unit-row text-slate-400 hover:text-rose-600 p-1">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </td>
                        </tr>

                        <tr class="unit-row">
                            <td class="px-3 py-2">
                                <select name="unit_configurations[1][type]" class="rounded-lg border-slate-200 text-xs py-1">
                                    <option value="Plot">Plot</option>
                                    <option value="Duplex House">Duplex House</option>
                                    <option value="Row House">Row House</option>
                                    <option value="Villa">Villa</option>
                                    <option value="Apartment">Apartment</option>
                                    <option value="Commercial Shop">Commercial Shop</option>
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[1][name]" value="1000 Sqft Corner Plot" placeholder="e.g. 1000 Sq.ft Plot" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[1][dimension]" value="20 x 50" placeholder="20 x 50" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[1][size]" value="1000" placeholder="1000" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[1][price]" value="₹30 Lakh" placeholder="₹30 Lakh" class="rounded-lg border-slate-200 text-xs py-1 w-28">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="unit_configurations[1][facing]" value="Corner / North" placeholder="North" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                            </td>
                            <td class="px-3 py-2">
                                <select name="unit_configurations[1][status]" class="rounded-lg border-slate-200 text-xs py-1">
                                    <option value="Available">Available</option>
                                    <option value="Few Units Left">Few Left</option>
                                    <option value="Sold Out">Sold Out</option>
                                </select>
                            </td>
                            <td class="px-2 py-2 text-center">
                                <button type="button" class="remove-unit-row text-slate-400 hover:text-rose-600 p-1">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. Media, Master Layout Naksha & Brochure -->
        <div class="colony-owner-form-card hidden" data-co-step-panel="4" data-step-title="Naksha, Photos & Brochure">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-600 text-sm">
                    <i class="fas fa-images"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Colony Naksha, Photos & Brochure</h2>
                    <p class="text-[11px] text-slate-500">Upload high-resolution master layout map, cover image, and sample house gallery.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Cover Image -->
                <div class="co-upload-tile">
                    <label class="co-label flex items-center gap-1.5">
                        <i class="fas fa-image owner-theme-text"></i>
                        <span>Main Cover Image (Banner) <span class="text-rose-500">*</span></span>
                    </label>
                    <input type="file" name="cover_image" accept="image/*" class="co-file-input block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white file:text-slate-700 hover:file:bg-slate-100">
                    <p class="co-file-status text-[10px] text-slate-400 mt-1.5">Grand entrance gate, aerial shot or panoramic view (JPG/PNG, max 4MB).</p>
                </div>

                <!-- Master Layout Naksha -->
                <div class="co-upload-tile">
                    <label class="co-label flex items-center gap-1.5">
                        <i class="fas fa-map text-emerald-600"></i>
                        <span>Master Layout (Naksha / Blueprint)</span>
                    </label>
                    <input type="file" name="master_layout_image" accept="image/*" class="co-file-input block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white file:text-slate-700 hover:file:bg-slate-100">
                    <p class="co-file-status text-[10px] text-slate-400 mt-1.5">High-resolution colony map showing plot numbers, roads &amp; parks.</p>
                </div>

                <!-- Sample House Gallery -->
                <div class="co-upload-tile">
                    <label class="co-label flex items-center gap-1.5">
                        <i class="fas fa-images text-sky-600"></i>
                        <span>Campus Gallery (Multiple Images)</span>
                    </label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="co-file-input block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white file:text-slate-700 hover:file:bg-slate-100">
                    <p class="co-file-status text-[10px] text-slate-400 mt-1.5">Sample duplex, model villa, street views, park, clubhouse.</p>
                </div>

                <!-- Floor Plans -->
                <div class="co-upload-tile">
                    <label class="co-label flex items-center gap-1.5">
                        <i class="fas fa-compass-drafting text-amber-600"></i>
                        <span>Floor Plan Images (Multiple Images)</span>
                    </label>
                    <input type="file" name="floor_plan_images[]" multiple accept="image/*" class="co-file-input block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white file:text-slate-700 hover:file:bg-slate-100">
                    <p class="co-file-status text-[10px] text-slate-400 mt-1.5">Architectural 2D/3D floor layouts for house models.</p>
                </div>

                <!-- PDF Brochure -->
                <div class="co-upload-tile">
                    <label class="co-label flex items-center gap-1.5">
                        <i class="fas fa-file-pdf text-rose-600"></i>
                        <span>Colony Brochure (PDF Document)</span>
                    </label>
                    <input type="file" name="brochure_file" accept="application/pdf" class="co-file-input block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-white file:text-slate-700 hover:file:bg-slate-100">
                    <p class="co-file-status text-[10px] text-slate-400 mt-1.5">Buyers download this brochure after submitting their enquiry.</p>
                </div>

                <!-- Video Tour -->
                <div class="co-upload-tile">
                    <label class="co-label flex items-center gap-1.5">
                        <i class="fab fa-youtube text-rose-600"></i>
                        <span>Drone Video Tour / YouTube Link</span>
                    </label>
                    <input type="text" name="video_tour_url" value="{{ old('video_tour_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="co-field rounded-xl border-slate-200">
                    <p class="text-[10px] text-slate-400 mt-1.5">Optional walkthrough or drone video link.</p>
                </div>
            </div>
        </div>

        <!-- 6. Colony Overview & Amenities -->
        <div class="colony-owner-form-card hidden" data-co-step-panel="5" data-step-title="Amenities & Overview">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-teal-50 text-teal-600 text-sm">
                    <i class="fas fa-tree"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Amenities & Overview</h2>
                    <p class="text-[11px] text-slate-500">Detailed writeup and features of the township.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Overview & Description</label>
                    <textarea name="overview" rows="4" placeholder="Explain the colony location, connectivity, investment potential, and neighborhood..." class="co-textarea rounded-xl border-slate-200">{{ old('overview') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Highlights (Comma separated)</label>
                    <input type="text" name="highlights" value="{{ old('highlights', 'RERA Approved, 100% Legal Registry, 40 Ft Wide Concrete Roads, Underground Electricity, 24/7 Security Guard') }}" placeholder="Comma separated highlights..." class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Amenities Checklist</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                        @foreach($amenityOptions as $opt)
                            <label class="co-amenity-pill flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer text-xs font-semibold text-slate-700 transition">
                                <input type="checkbox" name="amenities[]" value="{{ $opt->label }}" {{ in_array($opt->label, (array)old('amenities', [])) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                @if($opt->icon)
                                    <i class="fas {{ $opt->icon }} text-slate-400 text-xs shrink-0"></i>
                                @endif
                                <span>{{ $opt->label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Contact Details for Direct WhatsApp Leads -->
        <div class="colony-owner-form-card hidden" data-co-step-panel="6" data-step-title="Lead Contact & WhatsApp">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-50 text-purple-600 text-sm">
                    <i class="fab fa-whatsapp"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Your Lead Contact & WhatsApp Routing</h2>
                    <p class="text-[11px] text-slate-500">When buyers view your colony page, their inquiries and brochure downloads will route directly to this phone and WhatsApp number.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sales Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $owner->name) }}" placeholder="e.g. {{ $owner->name }}" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Calling Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $owner->phone) }}" placeholder="e.g. {{ $owner->phone }}" class="co-field rounded-xl border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number (For Instant Leads)</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $owner->whatsapp_no ?? $owner->phone) }}" placeholder="e.g. {{ $owner->whatsapp_no ?? $owner->phone }}" class="co-field rounded-xl border-slate-200">
                </div>
            </div>
        </div>

        <!-- Sticky Step Navigation & Submit Bar -->
        <div class="sticky bottom-3 z-20 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white/95 p-3.5 shadow-lg backdrop-blur">
            <div class="flex items-center gap-2">
                <button type="button" id="coPrevStepBtn" class="hidden inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    <i class="fas fa-arrow-left text-[10px]"></i> Previous
                </button>
                <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-500 hover:bg-slate-50 transition">
                    Cancel
                </a>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="coNextStepBtn" class="owner-theme-bg inline-flex h-10 items-center justify-center gap-1.5 rounded-xl px-5 text-xs font-extrabold shadow-sm transition">
                    <span>Next Step</span> <i class="fas fa-arrow-right text-[10px]"></i>
                </button>
                <button type="submit" id="coSubmitColonyBtn" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-6 text-xs font-extrabold text-white shadow-sm transition">
                    <i class="fas fa-paper-plane text-[11px]"></i> Submit for Verification
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIdx = 2;
    const tbody = document.getElementById('unitConfigsBody');
    const addBtn = document.getElementById('addUnitRowBtn');

    addBtn.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.className = 'unit-row';
        tr.innerHTML = `
            <td class="px-3 py-2">
                <select name="unit_configurations[${rowIdx}][type]" class="rounded-lg border-slate-200 text-xs py-1">
                    <option value="Plot">Plot</option>
                    <option value="Duplex House">Duplex House</option>
                    <option value="Row House">Row House</option>
                    <option value="Villa">Villa</option>
                    <option value="Apartment">Apartment</option>
                    <option value="Commercial Shop">Commercial Shop</option>
                </select>
            </td>
            <td class="px-3 py-2">
                <input type="text" name="unit_configurations[${rowIdx}][name]" placeholder="e.g. 1500 Sqft Duplex" class="rounded-lg border-slate-200 text-xs py-1 w-full">
            </td>
            <td class="px-3 py-2">
                <input type="text" name="unit_configurations[${rowIdx}][dimension]" placeholder="30 x 50" class="rounded-lg border-slate-200 text-xs py-1 w-24">
            </td>
            <td class="px-3 py-2">
                <input type="text" name="unit_configurations[${rowIdx}][size]" placeholder="1500" class="rounded-lg border-slate-200 text-xs py-1 w-24">
            </td>
            <td class="px-3 py-2">
                <input type="text" name="unit_configurations[${rowIdx}][price]" placeholder="₹45 Lakh" class="rounded-lg border-slate-200 text-xs py-1 w-28">
            </td>
            <td class="px-3 py-2">
                <input type="text" name="unit_configurations[${rowIdx}][facing]" placeholder="East" class="rounded-lg border-slate-200 text-xs py-1 w-24">
            </td>
            <td class="px-3 py-2">
                <select name="unit_configurations[${rowIdx}][status]" class="rounded-lg border-slate-200 text-xs py-1">
                    <option value="Available">Available</option>
                    <option value="Few Units Left">Few Left</option>
                    <option value="Sold Out">Sold Out</option>
                </select>
            </td>
            <td class="px-2 py-2 text-center">
                <button type="button" class="remove-unit-row text-slate-400 hover:text-rose-600 p-1">
                    <i class="fas fa-trash text-xs"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        rowIdx++;
    });

    tbody.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-unit-row');
        if (btn) {
            const rows = tbody.querySelectorAll('.unit-row');
            if (rows.length > 1) {
                btn.closest('.unit-row').remove();
            } else {
                alert('At least one unit configuration row is recommended.');
            }
        }
    });

    // ─── Free-Jump 7-Step Wizard Controller ───
    const wizardForm = document.getElementById('coCreateColonyForm');
    const stepPanels = Array.from(document.querySelectorAll('[data-co-step-panel]'));
    const stepButtons = Array.from(document.querySelectorAll('[data-co-step-btn]'));
    const stepBadge = document.getElementById('coStepBadge');
    const stepTitle = document.getElementById('coStepTitle');
    const stepProgress = document.getElementById('coStepProgress');
    const prevBtn = document.getElementById('coPrevStepBtn');
    const nextBtn = document.getElementById('coNextStepBtn');
    const toggleAllBtn = document.getElementById('coToggleAllSteps');
    const totalSteps = stepPanels.length;
    let currentStep = 0;
    let showAll = false;

    function goToStep(index, shouldScroll = true) {
        currentStep = Math.max(0, Math.min(totalSteps - 1, index));
        showAll = false;
        if (toggleAllBtn) {
            toggleAllBtn.querySelector('span').textContent = 'Show All Steps';
        }

        stepPanels.forEach((panel, i) => {
            panel.classList.toggle('hidden', i !== currentStep);
        });
        stepButtons.forEach((btn, i) => {
            btn.classList.toggle('is-active', i === currentStep);
        });

        const activePanel = stepPanels[currentStep];
        if (stepBadge) stepBadge.textContent = `Step ${currentStep + 1} of ${totalSteps}`;
        if (stepTitle && activePanel) stepTitle.textContent = activePanel.dataset.stepTitle || '';
        if (stepProgress) stepProgress.style.width = `${((currentStep + 1) / totalSteps) * 100}%`;

        if (prevBtn) prevBtn.classList.toggle('hidden', currentStep === 0);
        if (nextBtn) nextBtn.classList.toggle('hidden', currentStep === totalSteps - 1);

        if (shouldScroll && activePanel) {
            document.getElementById('coStepperNav')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    stepButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            goToStep(parseInt(btn.dataset.coStepBtn, 10));
        });
    });

    prevBtn?.addEventListener('click', () => goToStep(currentStep - 1));
    nextBtn?.addEventListener('click', () => goToStep(currentStep + 1));

    toggleAllBtn?.addEventListener('click', () => {
        showAll = !showAll;
        stepPanels.forEach(panel => panel.classList.toggle('hidden', !showAll && Number(panel.dataset.coStepPanel) !== currentStep));
        toggleAllBtn.querySelector('span').textContent = showAll ? 'Step-by-Step View' : 'Show All Steps';
        if (prevBtn) prevBtn.classList.toggle('hidden', showAll || currentStep === 0);
        if (nextBtn) nextBtn.classList.toggle('hidden', showAll || currentStep === totalSteps - 1);
    });

    // Validate across all steps on submit and auto-jump to first invalid field
    wizardForm?.addEventListener('submit', (e) => {
        stepButtons.forEach(b => b.classList.remove('has-error'));
        const invalidFields = Array.from(wizardForm.querySelectorAll('input, select, textarea')).filter(el => !el.disabled && !el.checkValidity());
        if (invalidFields.length > 0) {
            e.preventDefault();
            const firstInvalid = invalidFields[0];
            const parentPanel = firstInvalid.closest('[data-co-step-panel]');
            invalidFields.forEach(el => {
                const p = el.closest('[data-co-step-panel]');
                if (p) stepButtons[Number(p.dataset.coStepPanel)]?.classList.add('has-error');
            });
            if (parentPanel) {
                goToStep(Number(parentPanel.dataset.coStepPanel), false);
            }
            setTimeout(() => {
                firstInvalid.focus();
                firstInvalid.reportValidity();
            }, 50);
        }
    });

    goToStep(0, false);

    // Live file selection feedback on upload tiles
    document.querySelectorAll('.co-file-input').forEach(input => {
        input.addEventListener('change', () => {
            const status = input.closest('.co-upload-tile')?.querySelector('.co-file-status');
            if (!status) return;
            if (input.files && input.files.length > 0) {
                const names = Array.from(input.files).map(f => f.name).join(', ');
                status.textContent = `Selected (${input.files.length}): ${names}`;
                status.classList.remove('text-slate-400');
                status.classList.add('text-emerald-700', 'font-semibold');
            }
        });
    });

    // Live Debounced Duplicate Colony Detection
    const nameInput = document.getElementById('colony_owner_colony_name');
    const cityInput = document.getElementById('colony_owner_city_input');
    const duplicateBox = document.getElementById('duplicateAlertBox');
    const duplicateList = document.getElementById('duplicateList');

    let debounceTimer = null;
    function checkDuplicateColony() {
        clearTimeout(debounceTimer);
        const name = nameInput ? nameInput.value.trim() : '';
        if (name.length < 3) {
            if (duplicateBox) duplicateBox.classList.add('hidden');
            return;
        }

        debounceTimer = setTimeout(() => {
            const city = cityInput ? cityInput.value.trim() : '';
            const url = new URL("{{ route('colony-owner.colonies.check-duplicate') }}", window.location.origin);
            url.searchParams.append('name', name);
            if (city) url.searchParams.append('city', city);

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => {
                    if (Array.isArray(data.duplicates) && data.duplicates.length > 0) {
                        duplicateList.innerHTML = data.duplicates.map(d => `
                            <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-amber-200">
                                <div>
                                    <strong class="font-extrabold text-slate-800">${d.name}</strong>
                                    <span class="text-slate-500 text-[10px] ml-1">(${d.locality || d.city || 'Indore'})</span>
                                    ${d.is_verified ? '<span class="ml-1 text-[9px] bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded font-bold">Verified</span>' : '<span class="ml-1 text-[9px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">Unverified</span>'}
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="text-[10px] text-slate-500">${d.properties_count} Properties</span>
                                    <a href="${d.url}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-extrabold text-[10px] flex items-center gap-1">
                                        View <i class="fas fa-external-link-alt text-[8px]"></i>
                                    </a>
                                </div>
                            </div>
                        `).join('');
                        duplicateBox.classList.remove('hidden');
                    } else {
                        duplicateBox.classList.add('hidden');
                    }
                })
                .catch(() => {});
        }, 350);
    }

    if (nameInput) {
        nameInput.addEventListener('input', checkDuplicateColony);
    }
    if (cityInput) {
        cityInput.addEventListener('input', checkDuplicateColony);
        cityInput.addEventListener('change', checkDuplicateColony);
    }
});
</script>
@endpush
@endsection
