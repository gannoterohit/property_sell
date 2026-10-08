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
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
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
    .quick-nav-pill {
        transition: all 0.2s ease;
    }
    .quick-nav-pill:hover {
        background-color: #f1f5f9;
        color: #4f46e5;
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
                <span class="text-slate-900 font-extrabold">Register Colony</span>
            </div>
            <h1 class="mt-1 text-2xl font-black text-slate-950">Register New Colony / Township</h1>
            <p class="text-xs text-slate-500 mt-0.5">Real-world production showcase with layout maps, amenities, connectivity & broker partnerships.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-arrow-left mr-1.5"></i> Back to List
            </a>
        </div>
    </header>

    <!-- Quick Navigation Bar for large forms -->
    <nav class="bg-white border border-slate-200/90 rounded-2xl p-2.5 shadow-2xs flex items-center gap-2 overflow-x-auto text-xs font-bold text-slate-600 hide-scrollbar sticky top-4 z-20">
        <a href="#sec-basic" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-info-circle mr-1 text-indigo-500"></i> 1. Basic Info</a>
        <a href="#sec-location" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-location-dot mr-1 text-rose-500"></i> 2. Location</a>
        <a href="#sec-infrastructure" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-city mr-1 text-teal-500"></i> 3. Infrastructure</a>
        <a href="#sec-legal" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-shield-halved mr-1 text-blue-500"></i> 4. Approvals</a>
        <a href="#sec-pricing" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-indian-rupee-sign mr-1 text-emerald-500"></i> 5. Pricing & Scale</a>
        <a href="#sec-cuttings" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-cubes mr-1 text-amber-500"></i> 6. Plot Cuttings</a>
        <a href="#sec-connectivity" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-route mr-1 text-purple-500"></i> 7. Connectivity</a>
        <a href="#sec-media" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-images mr-1 text-sky-500"></i> 8. Media & Naksha</a>
        <a href="#sec-partners" class="quick-nav-pill px-3 py-1.5 rounded-xl whitespace-nowrap"><i class="fas fa-handshake mr-1 text-indigo-600"></i> 9. Brokers</a>
    </nav>

    @if(isset($errors) && $errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800">
            <p class="font-bold flex items-center gap-2"><i class="fas fa-circle-exclamation"></i> Please correct the errors below:</p>
            <ul class="list-disc list-inside mt-2 space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.colonies.store') }}" enctype="multipart/form-data" id="createColonyForm">
        @csrf

        <!-- 1. Basic Information -->
        <div class="form-section-card" id="sec-basic">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-info-circle"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">1. Basic Information</h2>
                    <p class="text-[11px] text-slate-500">Colony / society identity, developer branding, and project category.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Colony / Township Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="colony_name" value="{{ old('name') }}" required 
                           placeholder="e.g. Silver Springs Township, Omaxe City 2, Treasure Fantasy" 
                           autocomplete="off"
                           class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    
                    <!-- Live Duplicate Detection Warning Box -->
                    <div id="duplicateAlertBox" class="hidden mt-2 p-3 rounded-xl bg-amber-50 border border-amber-200">
                        <div class="flex items-center justify-between text-amber-800 text-xs font-bold mb-1.5">
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-triangle-exclamation text-amber-600"></i>
                                <span>Possible Duplicate / Existing Colony Found:</span>
                            </span>
                            <span class="text-[10px] text-amber-600 font-normal">Check before creating a new duplicate record</span>
                        </div>
                        <div id="duplicateList" class="space-y-1.5 text-[11px]"></div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Category / Type <span class="text-rose-500">*</span></label>
                    <select name="project_type" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="plotted_development" {{ old('project_type') == 'plotted_development' ? 'selected' : '' }}>Plotted Development (Open Plots with Master Naksha)</option>
                        <option value="built_houses" {{ old('project_type') == 'built_houses' ? 'selected' : '' }}>Ready Built Houses (Villas, Row Houses, Duplex)</option>
                        <option value="multistorey_apartments" {{ old('project_type') == 'multistorey_apartments' ? 'selected' : '' }}>Multi-Storey Apartments (High-Rise Flats)</option>
                        <option value="mixed_township" {{ old('project_type') == 'mixed_township' ? 'selected' : '' }}>Mixed Township (Plots + Ready Villas + Commercial)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer / Colonizer Name</label>
                    <input type="text" name="developer_name" value="{{ old('developer_name') }}" placeholder="e.g. Silver Springs Developers, Omaxe Limited" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer Logo <span class="text-slate-400 font-normal">(PNG/JPG, max 2MB)</span></label>
                    <input type="file" name="developer_logo" accept="image/*" class="w-full rounded-xl border border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="tagline" value="{{ old('tagline') }}" placeholder="e.g. Indore's Premier RERA Approved Gated Township on AB Bypass" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Publicly Live)</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Hidden from public)</option>
                        <option value="sold_out" {{ old('status') == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive / Archived</option>
                    </select>
                </div>

                <div class="flex items-center gap-6 pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-700">VIP Spotlight (Homepage featured badge)</span>
                    </label>

                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', 1) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-xs font-bold text-emerald-800"><i class="fas fa-circle-check text-emerald-600"></i> Platform Verified Society</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- 2. Location & Address -->
        <div class="form-section-card" id="sec-location">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600 text-sm">
                    <i class="fas fa-location-dot"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">2. Location & Geographic Address</h2>
                    <p class="text-[11px] text-slate-500">Structured city, locality hierarchy, coordinates and map embed.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- City Dropdown connected to cities table -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">City <span class="text-rose-500">*</span></label>
                    <select name="city_id" id="citySelect" class="w-full rounded-xl border-slate-200 text-xs font-bold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select City</option>
                        @foreach($cities as $c)
                            <option value="{{ $c->id }}" data-name="{{ $c->name }}" data-state="{{ $c->state }}"
                                {{ (old('city_id') == $c->id || old('city') == $c->name) ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->state ?? 'MP' }})
                            </option>
                        @endforeach
                    </select>
                    <!-- Fallback hidden city input to preserve backward compatibility -->
                    <input type="hidden" name="city" id="cityNameInput" value="{{ old('city') }}">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Locality / Corridor</label>
                    <input type="text" name="locality" value="{{ old('locality') }}" placeholder="e.g. AB Bypass Road, Super Corridor, Vijay Nagar" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sub-locality / Ward / Sector</label>
                    <input type="text" name="sub_locality" value="{{ old('sub_locality') }}" placeholder="e.g. Scheme 140, Near TCS Square" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Complete Colony Address <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" required placeholder="e.g. Near DPS School & Best Price, AB Bypass Road, Indore" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode') }}" maxlength="10" placeholder="e.g. 452016" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Prominent Landmark</label>
                    <input type="text" name="landmark" value="{{ old('landmark') }}" placeholder="e.g. Opposite Best Price Wholesale, 500m from Bypass" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" id="stateInput" value="{{ old('state', 'Madhya Pradesh') }}" placeholder="e.g. Madhya Pradesh" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Embed URL</label>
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

        <!-- 3. Infrastructure & Society Specs -->
        <div class="form-section-card" id="sec-infrastructure">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-600 text-sm">
                    <i class="fas fa-city"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">3. Infrastructure & Society Specifications</h2>
                    <p class="text-[11px] text-slate-500">Road width, gated campus status, water, electricity and utilities.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gated Campus Security</label>
                    <div class="flex items-center gap-4 pt-2">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-slate-700">
                            <input type="radio" name="gated_campus" value="1" {{ old('gated_campus', 1) == 1 ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span>Yes, Gated Society</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-slate-700">
                            <input type="radio" name="gated_campus" value="0" {{ old('gated_campus', 1) == 0 ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span>Open Colony / Non-Gated</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Road Construction Type</label>
                    <select name="road_type" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="RCC Concrete Road" {{ old('road_type') == 'RCC Concrete Road' ? 'selected' : '' }}>RCC Concrete Road (Heavy Duty)</option>
                        <option value="Tar / Damar Road" {{ old('road_type') == 'Tar / Damar Road' ? 'selected' : '' }}>Tar / Asphalt (Damar) Road</option>
                        <option value="Paver Blocks Road" {{ old('road_type') == 'Paver Blocks Road' ? 'selected' : '' }}>Interlocking Paver Blocks</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Entrance Road Width (Feet)</label>
                    <input type="number" name="road_width_ft" value="{{ old('road_width_ft', 60) }}" placeholder="e.g. 60 or 80" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Internal Road Width (Feet)</label>
                    <input type="number" name="internal_road_width_ft" value="{{ old('internal_road_width_ft', 30) }}" placeholder="e.g. 30 or 40" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Water Supply Source</label>
                    <input type="text" name="water_supply" value="{{ old('water_supply', 'Narmada Line + 24/7 Borewell Supply') }}" placeholder="e.g. Narmada Line + 24/7 Borewell" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Electricity Infrastructure</label>
                    <select name="electricity_type" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="Underground Cabling" {{ old('electricity_type') == 'Underground Cabling' ? 'selected' : '' }}>Underground Cabling (Premium)</option>
                        <option value="Overhead Transformer & Poles" {{ old('electricity_type') == 'Overhead Transformer & Poles' ? 'selected' : '' }}>Overhead Transformer & Poles</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Drainage & Sewage System</label>
                    <select name="drainage_type" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="Underground Drainage Connected" {{ old('drainage_type') == 'Underground Drainage Connected' ? 'selected' : '' }}>Underground Drainage Connected</option>
                        <option value="Septic Tank with Soak Pit" {{ old('drainage_type') == 'Septic Tank with Soak Pit' ? 'selected' : '' }}>Septic Tank with Soak Pit</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Maintenance Charges (Optional)</label>
                    <input type="text" name="maintenance_charges" value="{{ old('maintenance_charges', '₹1.5 / sqft monthly') }}" placeholder="e.g. ₹1.5/sqft or ₹1,200/month" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Established / Launch Year</label>
                    <input type="number" name="launch_year" value="{{ old('launch_year', date('Y')) }}" placeholder="e.g. 2022" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 4. Legal & Government Approvals -->
        <div class="form-section-card" id="sec-legal">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 text-sm">
                    <i class="fas fa-shield-halved"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">4. Legal & Government Approvals</h2>
                    <p class="text-[11px] text-slate-500">RERA certification, T&CP layout permission, and bank loan approvals.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer bg-slate-50 hover:bg-slate-100 p-3 rounded-xl border border-slate-200 transition">
                        <input type="checkbox" name="rera_approved" value="1" {{ old('rera_approved', 1) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-xs font-bold text-slate-800">RERA Approved Project</span>
                    </label>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer bg-slate-50 hover:bg-slate-100 p-3 rounded-xl border border-slate-200 transition">
                        <input type="checkbox" name="tncp_approved" value="1" {{ old('tncp_approved', 1) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-xs font-bold text-slate-800">T&CP Sanctioned Layout</span>
                    </label>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer bg-slate-50 hover:bg-slate-100 p-3 rounded-xl border border-slate-200 transition">
                        <input type="checkbox" name="bank_approved" value="1" {{ old('bank_approved', 1) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-xs font-bold text-slate-800">Bank Loan Pre-Approved</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">RERA Registration Number</label>
                        <input type="text" name="rera_number" value="{{ old('rera_number') }}" placeholder="e.g. P-IND-22-1234" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pre-Approved Banks List</label>
                        <input type="text" name="approved_banks" value="{{ old('approved_banks', 'SBI, HDFC Bank, ICICI Bank, LIC Housing Finance, Bank of Baroda') }}" placeholder="e.g. SBI, HDFC Bank, ICICI Bank, LIC Housing Finance" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Scale, Sizing & Pricing Overview -->
        <div class="form-section-card" id="sec-pricing">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 text-sm">
                    <i class="fas fa-indian-rupee-sign"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">5. Scale, Sizing & Pricing Overview</h2>
                    <p class="text-[11px] text-slate-500">Starting budgets, rate per sq.ft, total plots and land area.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Starting Price (₹)</label>
                    <input type="number" step="any" name="min_price" value="{{ old('min_price') }}" placeholder="e.g. 2500000 (25 Lakh)" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price (₹)</label>
                    <input type="number" step="any" name="max_price" value="{{ old('max_price') }}" placeholder="e.g. 8500000 (85 Lakh)" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Price Prefix Label</label>
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', 'Starting from') }}" placeholder="Starting from" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Rate / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_min" value="{{ old('price_per_sqft_min') }}" placeholder="e.g. 2200" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Rate / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_max" value="{{ old('price_per_sqft_max') }}" placeholder="e.g. 3500" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Land Area (Acres)</label>
                    <input type="number" step="any" name="total_acres" value="{{ old('total_acres') }}" placeholder="e.g. 25" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Plots / Society Units</label>
                    <input type="number" name="total_plots" value="{{ old('total_plots') }}" placeholder="e.g. 150" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Available Plots / Units</label>
                    <input type="number" name="available_plots" value="{{ old('available_plots') }}" placeholder="e.g. 42" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Status / Date</label>
                    <input type="text" name="possession_date" value="{{ old('possession_date', 'Immediate Possession') }}" placeholder="e.g. Immediate Registry / Ready or Dec 2026" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 6. Dynamic Unit Configurations (Plot Sizes & Models) -->
        <div class="form-section-card" id="sec-cuttings">
            <div class="form-section-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 text-sm">
                        <i class="fas fa-cubes"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">6. Available Plot Cuttings & Sizes</h2>
                        <p class="text-[11px] text-slate-500">Plot sizes, dimensions (e.g. 20×50), facing, and pricing.</p>
                    </div>
                </div>
                <button type="button" id="addUnitRowBtn" class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                    <i class="fas fa-plus text-[10px]"></i> Add Plot Size Row
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs min-w-[850px]" id="unitConfigsTable">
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

        <!-- 7. Nearby Places & Connectivity (NEW Scalable Table) -->
        <div class="form-section-card" id="sec-connectivity">
            <div class="form-section-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-50 text-purple-600 text-sm">
                        <i class="fas fa-route"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">7. Nearby Places & Location Connectivity</h2>
                        <p class="text-[11px] text-slate-500">Highlight proximity to schools, hospitals, metro stations, highways, and shopping malls.</p>
                    </div>
                </div>
                <button type="button" id="addNearbyPlaceBtn" class="inline-flex items-center gap-1.5 rounded-lg border border-purple-200 bg-purple-50 px-3 py-1.5 text-xs font-bold text-purple-700 hover:bg-purple-100 transition">
                    <i class="fas fa-plus text-[10px]"></i> Add Landmark
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs min-w-[650px]" id="nearbyPlacesTable">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-extrabold uppercase text-slate-500">
                            <th class="px-3 py-2.5">Category</th>
                            <th class="px-3 py-2.5">Landmark / Place Name</th>
                            <th class="px-3 py-2.5">Distance / Travel Time</th>
                            <th class="px-2 py-2.5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nearbyPlacesBody" class="divide-y divide-slate-100">
                        <tr class="nearby-row">
                            <td class="px-3 py-2">
                                <select name="nearby_places[0][category]" class="rounded-lg border-slate-200 text-xs py-1">
                                    <option value="School / College">School / College</option>
                                    <option value="Hospital">Hospital</option>
                                    <option value="Metro Station">Metro Station</option>
                                    <option value="Highway / Ring Road">Highway / Ring Road</option>
                                    <option value="Shopping Mall">Shopping Mall</option>
                                    <option value="Railway Station">Railway Station</option>
                                    <option value="Airport">Airport</option>
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="nearby_places[0][name]" value="Delhi Public School (DPS)" placeholder="e.g. Delhi Public School" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="nearby_places[0][distance]" value="500 Meters (2 Mins)" placeholder="e.g. 1.5 km (4 mins)" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                            </td>
                            <td class="px-2 py-2 text-center">
                                <button type="button" class="remove-nearby-row text-slate-400 hover:text-rose-600 p-1">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </td>
                        </tr>

                        <tr class="nearby-row">
                            <td class="px-3 py-2">
                                <select name="nearby_places[1][category]" class="rounded-lg border-slate-200 text-xs py-1">
                                    <option value="Shopping Mall">Shopping Mall</option>
                                    <option value="School / College">School / College</option>
                                    <option value="Hospital">Hospital</option>
                                    <option value="Metro Station">Metro Station</option>
                                    <option value="Highway / Ring Road">Highway / Ring Road</option>
                                    <option value="Railway Station">Railway Station</option>
                                    <option value="Airport">Airport</option>
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="nearby_places[1][name]" value="Phoenix Citadel Mall" placeholder="e.g. Phoenix Citadel Mall" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text" name="nearby_places[1][distance]" value="3.5 km (8 Mins)" placeholder="e.g. 3.5 km (8 mins)" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                            </td>
                            <td class="px-2 py-2 text-center">
                                <button type="button" class="remove-nearby-row text-slate-400 hover:text-rose-600 p-1">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 8. Media, Master Layout Naksha & Brochure -->
        <div class="form-section-card" id="sec-media">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600 text-sm">
                    <i class="fas fa-images"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">8. Media, Master Layout Naksha & Documents</h2>
                    <p class="text-[11px] text-slate-500">Grand entrance cover, sanctioned layout map, gallery, and brochure PDF.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Cover Image -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Colony Cover Image / Grand Gate <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="cover_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-[10px] text-slate-400 mt-1">Colony grand entrance gate, aerial shot or panoramic view.</p>
                </div>

                <!-- Master Layout Naksha -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Official Sanctioned Master Naksha (Blueprint)
                    </label>
                    <input type="file" name="master_layout_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    <p class="text-[10px] text-slate-400 mt-1">High-resolution blueprint showing sanctioned plot numbers, park locations and road cuts.</p>
                </div>

                <!-- Sample House Gallery -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Campus & Sample House Gallery (Multiple Photos)
                    </label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    <p class="text-[10px] text-slate-400 mt-1">Clubhouse, landscaped garden, temple, model duplex exterior/interiors.</p>
                </div>

                <!-- Floor Plans -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Architectural Floor Plan Images
                    </label>
                    <input type="file" name="floor_plan_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    <p class="text-[10px] text-slate-400 mt-1">2D / 3D villa floor layouts with room dimensions.</p>
                </div>

                <!-- PDF Brochure -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Official PDF Brochure (Lead Generation)
                    </label>
                    <input type="file" name="brochure_file" accept="application/pdf" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                    <p class="text-[10px] text-slate-400 mt-1">Buyers unlock & download this brochure after submitting phone number.</p>
                </div>

                <!-- Video Tour -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Drone Walkthrough / YouTube Video Tour Link
                    </label>
                    <input type="text" name="video_tour_url" value="{{ old('video_tour_url') }}" placeholder="e.g. https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="text-[10px] text-slate-400 mt-1">Direct YouTube link for walkthrough or drone view.</p>
                </div>
            </div>
        </div>

        <!-- 9. Overview, Highlights & Amenities -->
        <div class="form-section-card">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-600 text-sm">
                    <i class="fas fa-tree"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Amenities & Overview Description</h2>
                    <p class="text-[11px] text-slate-500">Detailed writeup and campus amenities checklist.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Overview & Neighborhood Description</label>
                    <textarea name="overview" rows="4" placeholder="Explain the project location, connectivity, investment potential, and neighborhood..." class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500">{{ old('overview') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Highlights (Comma separated)</label>
                    <input type="text" name="highlights" value="{{ old('highlights', 'RERA Approved, 100% Legal Registry, 60 Ft Wide Concrete Roads, Underground Electricity, 24/7 Security Guard') }}" placeholder="Comma separated highlights..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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

        <!-- 10. Lead Contact & Multiple Broker Partners -->
        <div class="form-section-card" id="sec-partners">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-handshake"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Lead Contact & Authorized Channel Partners (Brokers)</h2>
                    <p class="text-[11px] text-slate-500">Direct sales contact and multiple registered channel partners authorized for this colony.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sales Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" placeholder="e.g. Sales Desk / Manager" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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

            <div class="pt-3 border-t border-slate-100">
                <span class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2">
                    <i class="fas fa-users-gear text-indigo-600 mr-1"></i> Attach Multiple Authorized Brokers / Channel Partners:
                </span>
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
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-3 sticky bottom-4 z-20 bg-slate-50/90 backdrop-blur-md p-3 rounded-2xl border border-slate-200">
            <a href="{{ route('admin.colonies.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl admin-theme-bg px-8 text-xs font-extrabold text-white shadow-md hover:opacity-95 transition">
                <i class="fas fa-check"></i> Save & Publish Colony
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. City & State Auto-sync
    const citySelect = document.getElementById('citySelect');
    const cityNameInput = document.getElementById('cityNameInput');
    const stateInput = document.getElementById('stateInput');

    if (citySelect) {
        citySelect.addEventListener('change', function () {
            const selectedOpt = citySelect.options[citySelect.selectedIndex];
            if (selectedOpt && selectedOpt.value) {
                const name = selectedOpt.getAttribute('data-name');
                const state = selectedOpt.getAttribute('data-state');
                if (cityNameInput) cityNameInput.value = name;
                if (state && stateInput && (!stateInput.value || stateInput.value === 'Madhya Pradesh')) {
                    stateInput.value = state;
                }
            } else {
                if (cityNameInput) cityNameInput.value = '';
            }
        });
        // Initial trigger
        if (citySelect.selectedIndex > 0) {
            citySelect.dispatchEvent(new Event('change'));
        }
    }

    // 2. Unit Configurations Dynamic Rows
    let unitIdx = 2;
    const unitTbody = document.getElementById('unitConfigsBody');
    const addUnitBtn = document.getElementById('addUnitRowBtn');

    if (addUnitBtn && unitTbody) {
        addUnitBtn.addEventListener('click', function () {
            const tr = document.createElement('tr');
            tr.className = 'unit-row';
            tr.innerHTML = `
                <td class="px-3 py-2">
                    <select name="unit_configurations[${unitIdx}][type]" class="rounded-lg border-slate-200 text-xs py-1">
                        <option value="Plot">Plot</option>
                        <option value="Duplex House">Duplex House</option>
                        <option value="Row House">Row House</option>
                        <option value="Villa">Villa</option>
                        <option value="Apartment">Apartment</option>
                        <option value="Commercial Shop">Commercial Shop</option>
                    </select>
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="unit_configurations[${unitIdx}][name]" placeholder="e.g. 1500 Sqft Plot" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="unit_configurations[${unitIdx}][dimension]" placeholder="30 x 50" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="unit_configurations[${unitIdx}][size]" placeholder="1500" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="unit_configurations[${unitIdx}][price]" placeholder="₹45 Lakh" class="rounded-lg border-slate-200 text-xs py-1 w-28">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="unit_configurations[${unitIdx}][facing]" placeholder="East" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                </td>
                <td class="px-3 py-2">
                    <select name="unit_configurations[${unitIdx}][status]" class="rounded-lg border-slate-200 text-xs py-1">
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
            unitTbody.appendChild(tr);
            unitIdx++;
        });

        unitTbody.addEventListener('click', function (e) {
            if (e.target.closest('.remove-unit-row')) {
                const tr = e.target.closest('.unit-row');
                if (unitTbody.querySelectorAll('.unit-row').length > 1) {
                    tr.remove();
                } else {
                    alert('At least one plot configuration row must remain.');
                }
            }
        });
    }

    // 3. Nearby Places & Connectivity Dynamic Rows
    let nearbyIdx = 2;
    const nearbyTbody = document.getElementById('nearbyPlacesBody');
    const addNearbyBtn = document.getElementById('addNearbyPlaceBtn');

    if (addNearbyBtn && nearbyTbody) {
        addNearbyBtn.addEventListener('click', function () {
            const tr = document.createElement('tr');
            tr.className = 'nearby-row';
            tr.innerHTML = `
                <td class="px-3 py-2">
                    <select name="nearby_places[${nearbyIdx}][category]" class="rounded-lg border-slate-200 text-xs py-1">
                        <option value="School / College">School / College</option>
                        <option value="Hospital">Hospital</option>
                        <option value="Metro Station">Metro Station</option>
                        <option value="Highway / Ring Road">Highway / Ring Road</option>
                        <option value="Shopping Mall">Shopping Mall</option>
                        <option value="Railway Station">Railway Station</option>
                        <option value="Airport">Airport</option>
                    </select>
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="nearby_places[${nearbyIdx}][name]" placeholder="e.g. Bombay Hospital" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                </td>
                <td class="px-3 py-2">
                    <input type="text" name="nearby_places[${nearbyIdx}][distance]" placeholder="e.g. 2.5 km (6 mins)" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                </td>
                <td class="px-2 py-2 text-center">
                    <button type="button" class="remove-nearby-row text-slate-400 hover:text-rose-600 p-1">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                </td>
            `;
            nearbyTbody.appendChild(tr);
            nearbyIdx++;
        });

        nearbyTbody.addEventListener('click', function (e) {
            if (e.target.closest('.remove-nearby-row')) {
                const tr = e.target.closest('.nearby-row');
                tr.remove();
            }
        });
    }

    // 4. Live Debounced Duplicate Colony Detection
    const nameInput = document.getElementById('colony_name');
    const citySelect = document.getElementById('citySelect');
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
            const cityId = citySelect ? citySelect.value : '';
            const url = new URL("{{ route('admin.colonies.check-duplicate') }}", window.location.origin);
            url.searchParams.append('name', name);
            if (cityId) url.searchParams.append('city_id', cityId);

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => {
                    if (data.found && data.duplicates.length > 0) {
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
    if (citySelect) {
        citySelect.addEventListener('change', checkDuplicateColony);
    }
});
</script>
@endpush
@endsection
