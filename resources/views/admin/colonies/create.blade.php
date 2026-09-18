@extends('layouts.admin')

@section('title', 'Add New Colony / Township')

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
                <span class="text-slate-900">Add Colony</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Register New Colony / Township</h1>
            <p class="text-xs text-slate-500 mt-0.5">Showcase complete layout, naksha, sample houses, and capture buyer leads.</p>
        </div>
        <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            <i class="fas fa-arrow-left mr-1.5"></i> Back to List
        </a>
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

    <form method="POST" action="{{ route('admin.colonies.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- 1. Basic Information -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-info-circle"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Basic Information</h2>
                    <p class="text-[11px] text-slate-500">Colony name, developer details and development type.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony / Township Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Shree Ram Enclave, Omaxe City 2, Silver Springs" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Type <span class="text-rose-500">*</span></label>
                    <select name="project_type" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="plotted_development" {{ old('project_type') == 'plotted_development' ? 'selected' : '' }}>Plotted Development (Open Plots with Naksha)</option>
                        <option value="built_houses" {{ old('project_type') == 'built_houses' ? 'selected' : '' }}>Ready Built Houses (Row Houses, Duplex, Villas)</option>
                        <option value="multistorey_apartments" {{ old('project_type') == 'multistorey_apartments' ? 'selected' : '' }}>Multi-Storey Apartments (1/2/3/4 BHK Flats)</option>
                        <option value="mixed_township" {{ old('project_type') == 'mixed_township' ? 'selected' : '' }}>Mixed Township (Plots + Ready Villas)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer / Colonizer Name</label>
                    <input type="text" name="developer_name" value="{{ old('developer_name') }}" placeholder="e.g. Shreeram Developers, Mittal Builders" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer Logo <span class="text-slate-400 font-normal">(PNG/JPG, max 2MB)</span></label>
                    <input type="file" name="developer_logo" accept="image/*" class="w-full rounded-xl border border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="tagline" value="{{ old('tagline') }}" placeholder="e.g. Premium RERA Approved Gated Township on Super Corridor" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>


                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">RERA Registration Number</label>
                    <input type="text" name="rera_number" value="{{ old('rera_number') }}" placeholder="e.g. P-IND-24-1234" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Legal Approvals & Bank Finance -->
                <div class="md:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="block text-xs font-black text-slate-800 uppercase tracking-wider mb-2.5">
                        <i class="fas fa-shield-halved text-indigo-600 mr-1"></i> Government Approvals & Bank Loan Facility
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white p-2.5 rounded-lg border border-slate-200">
                            <input type="checkbox" name="rera_approved" value="1" {{ old('rera_approved') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs font-bold text-slate-700">RERA Approved</span>
                        </label>

                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white p-2.5 rounded-lg border border-slate-200">
                            <input type="checkbox" name="tncp_approved" value="1" {{ old('tncp_approved') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs font-bold text-slate-700">T&CP Approved (Town & Country)</span>
                        </label>

                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white p-2.5 rounded-lg border border-slate-200">
                            <input type="checkbox" name="bank_approved" value="1" {{ old('bank_approved') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs font-bold text-slate-700">Bank Loan Approved (80% Loan)</span>
                        </label>
                    </div>

                    <div class="mt-3">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved Banks (e.g. SBI, HDFC, ICICI, LIC Housing Finance, PNB)</label>
                        <input type="text" name="approved_banks" value="{{ old('approved_banks', 'SBI, HDFC Bank, ICICI Bank, LIC Housing Finance, Bank of Baroda') }}" placeholder="e.g. SBI, HDFC Bank, ICICI Bank, LIC Housing Finance" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="flex items-center gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-700">Featured Spotlight (VIP badge on homepage)</span>
                    </label>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Publicly Live)</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="sold_out" {{ old('status') == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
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
                    <input type="text" name="city" list="cities_list" value="{{ old('city') }}" required placeholder="e.g. Indore, Bhopal, Ujjain" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <datalist id="cities_list">
                        @foreach($cities as $c)
                            <option value="{{ $c->name }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', 'Madhya Pradesh') }}" placeholder="e.g. Madhya Pradesh" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Address / Road <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" required placeholder="e.g. Super Corridor, Near TCS Square" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Landmark</label>
                    <input type="text" name="landmark" value="{{ old('landmark') }}" placeholder="e.g. 500m from Ring Road Metro Station" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Embed URL (or share link)</label>
                    <input type="text" name="google_map_embed_url" value="{{ old('google_map_embed_url') }}" placeholder="https://www.google.com/maps/embed?..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Latitude</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude') }}" placeholder="e.g. 22.7196" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Longitude</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude') }}" placeholder="e.g. 75.8577" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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
                    <input type="number" step="any" name="min_price" value="{{ old('min_price') }}" placeholder="e.g. 2500000 (25 Lakh)" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price (₹)</label>
                    <input type="number" step="any" name="max_price" value="{{ old('max_price') }}" placeholder="e.g. 8500000 (85 Lakh)" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Price Prefix</label>
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', 'Starting from') }}" placeholder="Starting from" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Price / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_min" value="{{ old('price_per_sqft_min') }}" placeholder="e.g. 2200" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_max" value="{{ old('price_per_sqft_max') }}" placeholder="e.g. 3500" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Acres</label>
                    <input type="number" step="any" name="total_acres" value="{{ old('total_acres') }}" placeholder="e.g. 25" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Plots / Units</label>
                    <input type="number" name="total_plots" value="{{ old('total_plots') }}" placeholder="e.g. 150" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Available Plots / Units</label>
                    <input type="number" name="available_plots" value="{{ old('available_plots') }}" placeholder="e.g. 42" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Road Width (Feet)</label>
                    <input type="number" name="road_width_ft" value="{{ old('road_width_ft', 40) }}" placeholder="e.g. 40 or 60" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Min Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_min_size" value="{{ old('plot_min_size', 800) }}" placeholder="e.g. 800" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Max Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_max_size" value="{{ old('plot_max_size', 2400) }}" placeholder="e.g. 2400" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Date</label>
                    <input type="text" name="possession_date" value="{{ old('possession_date', 'Immediate Possession') }}" placeholder="e.g. Ready / Immediate or Dec 2026" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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
                        <p class="text-[11px] text-slate-500">Define available plot dimensions or ready house floor plans (e.g. 800 sqft plot, 2BHK duplex, 3BHK villa).</p>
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
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600 text-sm">
                    <i class="fas fa-images"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Media, Layout Naksha & Brochure</h2>
                    <p class="text-[11px] text-slate-500">Upload Master Naksha, Cover banner, sample house gallery, and PDF brochure.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Cover Image -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Main Cover Image (Banner) <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="cover_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-[10px] text-slate-400 mt-1">Colony grand entrance gate, aerial shot or panoramic view.</p>
                </div>

                <!-- Master Layout Naksha -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Colony Master Layout (Naksha / Blueprint)
                    </label>
                    <input type="file" name="master_layout_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    <p class="text-[10px] text-slate-400 mt-1">High-resolution colony map showing plot numbers, roads, parks and clubhouse.</p>
                </div>

                <!-- Sample House Gallery -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Sample House & Site Gallery (Multiple Images)
                    </label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    <p class="text-[10px] text-slate-400 mt-1">Photos of sample duplex, model villa, street views, park, clubhouse.</p>
                </div>

                <!-- Floor Plans -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Floor Plan Images (Multiple Images)
                    </label>
                    <input type="file" name="floor_plan_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    <p class="text-[10px] text-slate-400 mt-1">Architectural 2D/3D floor layouts for 2BHK/3BHK house models.</p>
                </div>

                <!-- PDF Brochure -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Official Project Brochure (PDF Document)
                    </label>
                    <input type="file" name="brochure_file" accept="application/pdf" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                    <p class="text-[10px] text-slate-400 mt-1">Users unlock & download this brochure after submitting their mobile number.</p>
                </div>

                <!-- Video Tour -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Drone Video Tour / YouTube Link
                    </label>
                    <input type="text" name="video_tour_url" value="{{ old('video_tour_url') }}" placeholder="e.g. https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="text-[10px] text-slate-400 mt-1">Direct YouTube link for walkthrough or drone view.</p>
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
                    <textarea name="overview" rows="4" placeholder="Explain the project location, connectivity, investment potential, and neighborhood..." class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500">{{ old('overview') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Highlights (Comma separated)</label>
                    <input type="text" name="highlights" value="{{ old('highlights', 'RERA Approved, 100% Legal Registry, 40 Ft Wide Concrete Roads, Underground Electricity, 24/7 Security Guard') }}" placeholder="Comma separated highlights..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-slate-700">Amenities Checklist</label>
                        <a href="{{ route('admin.room-options.index') }}" target="_blank" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-sliders mr-1"></i> Manage Amenities & Icons
                        </a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                        @foreach($amenityOptions as $opt)
                            <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer text-xs font-medium text-slate-700">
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
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" placeholder="e.g. Rohit Sharma (Sales Manager)" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Calling Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" placeholder="e.g. 9826012345" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number (For 1-Click Leads)</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp') }}" placeholder="e.g. 9826012345" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 8. Authorized Channel Partners & Multiple Brokers -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-handshake"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Authorized Channel Partners & Multiple Brokers</h2>
                    <p class="text-[11px] text-slate-500">Attach verified brokers authorized to market plots and handle enquiries for this township.</p>
                </div>
            </div>

            @if(isset($availableBrokers) && $availableBrokers->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($availableBrokers as $ab)
                        <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 bg-white hover:border-indigo-300 transition cursor-pointer">
                            <input type="checkbox" name="broker_ids[]" value="{{ $ab->id }}" class="mt-1 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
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
                <i class="fas fa-check"></i> Save & Publish Colony
            </button>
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
