@extends('layouts.admin')

@section('title', 'Edit Colony - ' . $colony->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
<style>
    .form-section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }
    .form-section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
    }
</style>
@endpush

@section('admin-content')
<div class="space-y-6 p-5 lg:p-6 max-w-5xl mx-auto">
    <!-- Header -->
    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                <a href="{{ route('admin.colonies.index') }}" class="hover:text-indigo-600">Colonies</a>
                <span>/</span>
                <span class="text-slate-900">Edit #{{ $colony->id }}</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Edit Colony: {{ $colony->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Updated at {{ $colony->updated_at->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-4 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                <i class="fas fa-arrow-up-right-from-square"></i> Preview on Site
            </a>
            <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-arrow-left mr-1.5"></i> Back to List
            </a>
        </div>
    </header>

    @if(isset($errors) && $errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800">
            <p class="font-bold flex items-center gap-2"><i class="fas fa-circle-exclamation"></i> Please fix the following errors:</p>
            <ul class="list-disc list-inside mt-2 space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.colonies.update', $colony->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- 1. Basic Information -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-info-circle"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Basic Information</h2>
                    <p class="text-[11px] text-slate-500">Colony name, slug, developer details and development type.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony / Township Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $colony->name) }}" required placeholder="e.g. Shree Ram Enclave" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Custom URL Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $colony->slug) }}" placeholder="e.g. shree-ram-enclave" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="text-[10px] text-slate-400 mt-1">Live URL: <code>/colony/{{ $colony->slug }}</code></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Type <span class="text-rose-500">*</span></label>
                    <select name="project_type" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="plotted_development" {{ old('project_type', $colony->project_type) == 'plotted_development' ? 'selected' : '' }}>Plotted Development (Open Plots with Naksha)</option>
                        <option value="built_houses" {{ old('project_type', $colony->project_type) == 'built_houses' ? 'selected' : '' }}>Ready Built Houses (Row Houses, Duplex, Villas)</option>
                        <option value="multistorey_apartments" {{ old('project_type', $colony->project_type) == 'multistorey_apartments' ? 'selected' : '' }}>Multi-Storey Apartments (1/2/3/4 BHK Flats)</option>
                        <option value="mixed_township" {{ old('project_type', $colony->project_type) == 'mixed_township' ? 'selected' : '' }}>Mixed Township (Plots + Ready Villas)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer / Colonizer Name</label>
                    <input type="text" name="developer_name" value="{{ old('developer_name', $colony->developer_name) }}" placeholder="e.g. Shreeram Developers" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer Logo <span class="text-slate-400 font-normal">(PNG/JPG, max 2MB)</span></label>
                    @if($colony->developer_logo)
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ $colony->developer_logo_url }}" alt="Developer Logo" class="h-10 w-auto max-w-[120px] object-contain rounded border border-slate-200 p-1 bg-white">
                            <span class="text-[10px] text-slate-500">Current Logo</span>
                        </div>
                    @endif
                    <input type="file" name="developer_logo" accept="image/*" class="w-full rounded-xl border border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $colony->tagline) }}" placeholder="e.g. Premium RERA Approved Gated Township" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">RERA Number</label>
                    <input type="text" name="rera_number" value="{{ old('rera_number', $colony->rera_number) }}" placeholder="e.g. P-IND-24-1234" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="active" {{ old('status', $colony->status) == 'active' ? 'selected' : '' }}>Active (Publicly Live)</option>
                        <option value="draft" {{ old('status', $colony->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="sold_out" {{ old('status', $colony->status) == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                        <option value="inactive" {{ old('status', $colony->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Legal Approvals & Bank Finance -->
                <div class="md:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="block text-xs font-black text-slate-800 uppercase tracking-wider mb-2.5">
                        <i class="fas fa-shield-halved text-indigo-600 mr-1"></i> Government Approvals & Bank Loan Facility
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white p-2.5 rounded-lg border border-slate-200">
                            <input type="checkbox" name="rera_approved" value="1" {{ old('rera_approved', $colony->rera_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs font-bold text-slate-700">RERA Approved</span>
                        </label>

                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white p-2.5 rounded-lg border border-slate-200">
                            <input type="checkbox" name="tncp_approved" value="1" {{ old('tncp_approved', $colony->tncp_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs font-bold text-slate-700">T&CP Approved (Town & Country)</span>
                        </label>

                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white p-2.5 rounded-lg border border-slate-200">
                            <input type="checkbox" name="bank_approved" value="1" {{ old('bank_approved', $colony->bank_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs font-bold text-slate-700">Bank Loan Approved (80% Loan)</span>
                        </label>
                    </div>

                    <div class="mt-3">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved Banks (e.g. SBI, HDFC, ICICI, LIC Housing Finance, PNB)</label>
                        <input type="text" name="approved_banks" value="{{ old('approved_banks', $colony->approved_banks) }}" placeholder="e.g. SBI, HDFC Bank, ICICI Bank, LIC Housing Finance" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="md:col-span-2 flex items-center gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $colony->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-700">Featured Spotlight (VIP badge on homepage)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- 2. Location Details -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600 text-sm">
                    <i class="fas fa-location-dot"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Location & Coordinates</h2>
                    <p class="text-[11px] text-slate-500">Address, city, nearby landmark, and map location.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">City <span class="text-rose-500">*</span></label>
                    <input type="text" name="city" list="cities_list" value="{{ old('city', $colony->city) }}" required placeholder="e.g. Indore" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <datalist id="cities_list">
                        @foreach($cities as $c)
                            <option value="{{ $c->name }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $colony->state) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Address / Road <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address', $colony->address) }}" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Landmark</label>
                    <input type="text" name="landmark" value="{{ old('landmark', $colony->landmark) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Embed URL</label>
                    <input type="text" name="google_map_embed_url" value="{{ old('google_map_embed_url', $colony->google_map_embed_url) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Latitude</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude', $colony->latitude) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Longitude</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude', $colony->longitude) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 3. Scale, Sizing & Pricing -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 text-sm">
                    <i class="fas fa-indian-rupee-sign"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Pricing & Sizing Overview</h2>
                    <p class="text-[11px] text-slate-500">Starting budgets, rate per sq.ft, total plots and road sizes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Price (₹)</label>
                    <input type="number" step="any" name="min_price" value="{{ old('min_price', $colony->min_price) }}" placeholder="e.g. 2500000" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price (₹)</label>
                    <input type="number" step="any" name="max_price" value="{{ old('max_price', $colony->max_price) }}" placeholder="e.g. 8500000" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Price Prefix</label>
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', $colony->price_prefix) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Price / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_min" value="{{ old('price_per_sqft_min', $colony->price_per_sqft_min) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_max" value="{{ old('price_per_sqft_max', $colony->price_per_sqft_max) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Acres</label>
                    <input type="number" step="any" name="total_acres" value="{{ old('total_acres', $colony->total_acres) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Plots / Units</label>
                    <input type="number" name="total_plots" value="{{ old('total_plots', $colony->total_plots) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Available Plots / Units</label>
                    <input type="number" name="available_plots" value="{{ old('available_plots', $colony->available_plots) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Road Width (Feet)</label>
                    <input type="number" name="road_width_ft" value="{{ old('road_width_ft', $colony->road_width_ft) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Min Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_min_size" value="{{ old('plot_min_size', $colony->plot_min_size) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Max Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_max_size" value="{{ old('plot_max_size', $colony->plot_max_size) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Date</label>
                    <input type="text" name="possession_date" value="{{ old('possession_date', $colony->possession_date) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 4. Dynamic Unit Configurations -->
        <div class="form-section-card">
            <div class="form-section-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 text-sm">
                        <i class="fas fa-cubes"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Unit Configurations</h2>
                        <p class="text-[11px] text-slate-500">Manage plot sizes, floor areas, dimensions, and prices.</p>
                    </div>
                </div>
                <button type="button" id="addUnitRowBtn" class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                    <i class="fas fa-plus text-[10px]"></i> Add Unit Row
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs" id="unitConfigsTable">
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
                        @php
                            $configs = is_array($colony->unit_configurations) && count($colony->unit_configurations) > 0
                                ? $colony->unit_configurations
                                : [
                                    ['type' => 'Plot', 'name' => '800 Sqft Plot', 'dimension' => '20 x 40', 'size' => '800', 'price' => '₹24 Lakh', 'facing' => 'East', 'status' => 'Available'],
                                ];
                        @endphp

                        @foreach($configs as $i => $u)
                            <tr class="unit-row">
                                <td class="px-3 py-2">
                                    <select name="unit_configurations[{{ $i }}][type]" class="rounded-lg border-slate-200 text-xs py-1">
                                        <option value="Plot" {{ ($u['type'] ?? '') == 'Plot' ? 'selected' : '' }}>Plot</option>
                                        <option value="Duplex House" {{ ($u['type'] ?? '') == 'Duplex House' ? 'selected' : '' }}>Duplex House</option>
                                        <option value="Row House" {{ ($u['type'] ?? '') == 'Row House' ? 'selected' : '' }}>Row House</option>
                                        <option value="Villa" {{ ($u['type'] ?? '') == 'Villa' ? 'selected' : '' }}>Villa</option>
                                        <option value="Apartment" {{ ($u['type'] ?? '') == 'Apartment' ? 'selected' : '' }}>Apartment</option>
                                        <option value="Commercial Shop" {{ ($u['type'] ?? '') == 'Commercial Shop' ? 'selected' : '' }}>Commercial Shop</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $i }}][name]" value="{{ $u['name'] ?? '' }}" placeholder="e.g. 800 Sq.ft Plot" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $i }}][dimension]" value="{{ $u['dimension'] ?? '' }}" placeholder="20 x 40" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $i }}][size]" value="{{ $u['size'] ?? '' }}" placeholder="800" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $i }}][price]" value="{{ $u['price'] ?? '' }}" placeholder="₹24 Lakh" class="rounded-lg border-slate-200 text-xs py-1 w-28">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $i }}][facing]" value="{{ $u['facing'] ?? '' }}" placeholder="East" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                                </td>
                                <td class="px-3 py-2">
                                    <select name="unit_configurations[{{ $i }}][status]" class="rounded-lg border-slate-200 text-xs py-1">
                                        <option value="Available" {{ ($u['status'] ?? '') == 'Available' ? 'selected' : '' }}>Available</option>
                                        <option value="Few Units Left" {{ ($u['status'] ?? '') == 'Few Units Left' ? 'selected' : '' }}>Few Left</option>
                                        <option value="Sold Out" {{ ($u['status'] ?? '') == 'Sold Out' ? 'selected' : '' }}>Sold Out</option>
                                    </select>
                                </td>
                                <td class="px-2 py-2 text-center">
                                    <button type="button" class="remove-unit-row text-slate-400 hover:text-rose-600 p-1">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. Media, Master Layout Naksha & Brochure -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600 text-sm">
                    <i class="fas fa-images"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Media, Layout Naksha & Brochure</h2>
                    <p class="text-[11px] text-slate-500">Update images, master layout naksha blueprint, and PDF brochure.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Cover Image -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Main Cover Image (Banner)
                    </label>
                    @if($colony->cover_image)
                        <div class="mb-2 h-24 w-36 rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                            <img src="{{ $colony->cover_image_url }}" alt="Cover" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="cover_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <!-- Master Layout Naksha -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Colony Master Layout (Naksha / Blueprint)
                    </label>
                    @if($colony->master_layout_image)
                        <div class="mb-2 h-24 w-36 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 relative group">
                            <img src="{{ $colony->master_layout_url }}" alt="Master Layout" class="h-full w-full object-cover">
                            <a href="{{ $colony->master_layout_url }}" target="_blank" class="absolute inset-0 bg-black/40 text-white flex items-center justify-center text-xs font-bold opacity-0 group-hover:opacity-100 transition">
                                <i class="fas fa-search-plus mr-1"></i> View Full
                            </a>
                        </div>
                    @endif
                    <input type="file" name="master_layout_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>

                <!-- Sample House Gallery -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Sample House & Site Gallery
                    </label>
                    @if(is_array($colony->gallery_images) && count($colony->gallery_images) > 0)
                        <div class="flex flex-wrap gap-3 mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200">
                            @foreach($colony->gallery_images as $img)
                                <div class="relative group h-20 w-24 rounded-lg overflow-hidden border border-slate-300">
                                    <img src="{{ asset('storage/' . $img) }}" class="h-full w-full object-cover">
                                    <label class="absolute inset-x-0 bottom-0 bg-rose-600/90 text-white text-[9px] font-bold py-1 px-1.5 flex items-center justify-center gap-1 cursor-pointer">
                                        <input type="checkbox" name="remove_gallery_images[]" value="{{ $img }}" class="rounded text-rose-600 h-3 w-3">
                                        <span>Remove</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- Floor Plans -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Floor Plan Images
                    </label>
                    @if(is_array($colony->floor_plan_images) && count($colony->floor_plan_images) > 0)
                        <div class="flex flex-wrap gap-3 mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200">
                            @foreach($colony->floor_plan_images as $fplan)
                                <div class="relative group h-20 w-24 rounded-lg overflow-hidden border border-slate-300">
                                    <img src="{{ asset('storage/' . $fplan) }}" class="h-full w-full object-cover">
                                    <label class="absolute inset-x-0 bottom-0 bg-rose-600/90 text-white text-[9px] font-bold py-1 px-1.5 flex items-center justify-center gap-1 cursor-pointer">
                                        <input type="checkbox" name="remove_floor_plan_images[]" value="{{ $fplan }}" class="rounded text-rose-600 h-3 w-3">
                                        <span>Remove</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="floor_plan_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- PDF Brochure -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Official Project Brochure (PDF Document)
                    </label>
                    @if($colony->brochure_file)
                        <div class="mb-2 flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-600">
                                <i class="fas fa-file-pdf text-sm"></i> Brochure uploaded
                            </span>
                            <a href="{{ route('colonies.brochure', $colony->id) }}" target="_blank" class="text-[11px] font-bold text-indigo-600 underline">
                                Download / View
                            </a>
                        </div>
                    @endif
                    <input type="file" name="brochure_file" accept="application/pdf" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                </div>

                <!-- Video Tour -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Drone Video Tour / YouTube Link
                    </label>
                    <input type="text" name="video_tour_url" value="{{ old('video_tour_url', $colony->video_tour_url) }}" placeholder="e.g. https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 6. Colony Overview, Amenities & Highlights -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-600 text-sm">
                    <i class="fas fa-tree"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Amenities & Overview Description</h2>
                    <p class="text-[11px] text-slate-500">Detailed writeup and key features of the township.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Overview & Description</label>
                    <textarea name="overview" rows="4" class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500">{{ old('overview', $colony->overview) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Highlights (Comma separated)</label>
                    <input type="text" name="highlights" value="{{ old('highlights', is_array($colony->highlights) ? implode(', ', $colony->highlights) : '') }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-slate-700">Amenities Checklist</label>
                        <a href="{{ route('admin.room-options.index') }}" target="_blank" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-sliders mr-1"></i> Manage Amenities & Icons
                        </a>
                    </div>
                    @php
                        $activeAmenities = is_array($colony->amenities) ? $colony->amenities : [];
                        $knownLabels = ($amenityOptions ?? collect())->pluck('label')->toArray();
                        $customAmenities = array_diff($activeAmenities, $knownLabels);
                    @endphp
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                        @foreach(($amenityOptions ?? []) as $opt)
                            <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer text-xs font-medium text-slate-700">
                                <input type="checkbox" name="amenities[]" value="{{ $opt->label }}" {{ in_array($opt->label, (array)old('amenities', $activeAmenities)) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                @if($opt->icon)
                                    <i class="fas {{ $opt->icon }} text-slate-400 text-xs shrink-0"></i>
                                @endif
                                <span>{{ $opt->label }}</span>
                            </label>
                        @endforeach
                        @foreach($customAmenities as $customAm)
                            <label class="flex items-center gap-2 p-2 rounded-lg border border-indigo-100 bg-indigo-50/50 hover:bg-indigo-50 cursor-pointer text-xs font-medium text-indigo-800">
                                <input type="checkbox" name="amenities[]" value="{{ $customAm }}" checked class="rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500">
                                <i class="fas fa-check-circle text-indigo-500 text-xs shrink-0"></i>
                                <span>{{ $customAm }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Contact Details for Inquiries -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-50 text-purple-600 text-sm">
                    <i class="fas fa-headset"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Lead Contact & WhatsApp Routing</h2>
                    <p class="text-[11px] text-slate-500">Phone & WhatsApp number that will receive instant buyer leads.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sales Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $colony->contact_person) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Calling Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $colony->contact_phone) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number (For 1-Click Leads)</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $colony->contact_whatsapp) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 8. Authorized Channel Partners & Multiple Brokers -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i class="fas fa-handshake text-indigo-600"></i> Authorized Channel Partners & Multiple Brokers
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Attach verified brokers authorized to sell plots and manage enquiries for this township.</p>
                </div>
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                    {{ count($availableBrokers ?? []) }} Available Brokers
                </span>
            </div>

            @if(isset($availableBrokers) && $availableBrokers->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($availableBrokers as $ab)
                        @php
                            $isAssigned = in_array($ab->id, $assignedBrokerIds ?? []);
                        @endphp
                        <label class="flex items-start gap-3 p-3 rounded-xl border {{ $isAssigned ? 'border-indigo-500 bg-indigo-50/40' : 'border-slate-200 bg-white' }} hover:border-indigo-300 transition cursor-pointer">
                            <input type="checkbox" name="broker_ids[]" value="{{ $ab->id }}" {{ $isAssigned ? 'checked' : '' }} class="mt-1 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold text-slate-900 truncate">{{ $ab->agency_name ?: ($ab->name . ' Properties') }}</p>
                                <p class="text-[11px] text-slate-500 font-semibold">{{ $ab->name }} • {{ $ab->city ?? 'Indore' }}</p>
                                @if($ab->broker_license)
                                    <p class="text-[10px] text-slate-400 mt-0.5"><i class="fas fa-id-badge mr-1"></i>{{ $ab->broker_license }}</p>
                                @endif
                                <div class="mt-2">
                                    <input type="text" name="broker_designation[{{ $ab->id }}]" value="Authorized Channel Partner" placeholder="Designation" class="w-full text-[11px] font-semibold py-1 px-2 rounded-lg border border-slate-200 bg-white focus:border-indigo-500">
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 font-semibold italic">No approved brokers currently registered in the platform.</p>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-3">
            <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl admin-theme-bg px-7 text-xs font-extrabold text-white shadow-md hover:opacity-95 transition">
                <i class="fas fa-check"></i> Update Colony Details
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIdx = {{ count($configs) }};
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
                <input type="text" name="unit_configurations[${rowIdx}][name]" placeholder="e.g. 1500 Sqft Plot" class="rounded-lg border-slate-200 text-xs py-1 w-full">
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
        if (e.target.closest('.remove-unit-row')) {
            const tr = e.target.closest('.unit-row');
            if (tbody.querySelectorAll('.unit-row').length > 1) {
                tr.remove();
            } else {
                alert('At least one configuration row must remain.');
            }
        }
    });
});
</script>
@endpush
@endsection
