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
                <span class="text-slate-900 font-extrabold">Edit #{{ $colony->id }}</span>
            </div>
            <h1 class="mt-1 text-2xl font-black text-slate-950">Edit Colony: {{ $colony->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Updated at {{ $colony->updated_at->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-4 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                <i class="fas fa-arrow-up-right-from-square"></i> Preview Live
            </a>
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
        <div class="form-section-card" id="sec-basic">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                    <i class="fas fa-info-circle"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">1. Basic Information</h2>
                    <p class="text-[11px] text-slate-500">Colony name, slug, developer details and project type.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony / Township Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="colony_name" value="{{ old('name', $colony->name) }}" required placeholder="e.g. Shree Ram Enclave" autocomplete="off" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    
                    <!-- Live Duplicate Detection Warning Box -->
                    <div id="duplicateAlertBox" class="hidden mt-2 p-3 rounded-xl bg-amber-50 border border-amber-200">
                        <div class="flex items-center justify-between text-amber-800 text-xs font-bold mb-1.5">
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-triangle-exclamation text-amber-600"></i>
                                <span>Possible Duplicate Colony Found:</span>
                            </span>
                        </div>
                        <div id="duplicateList" class="space-y-1.5 text-[11px]"></div>
                    </div>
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer Logo</label>
                    @if($colony->developer_logo)
                        <div class="mb-2 h-10 w-24 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 flex items-center justify-center p-1">
                            <img src="{{ $colony->developer_logo_url }}" alt="Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    @endif
                    <input type="file" name="developer_logo" accept="image/*" class="w-full rounded-xl border border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $colony->tagline) }}" placeholder="e.g. Premium RERA Approved Gated Township" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="active" {{ old('status', $colony->status) == 'active' ? 'selected' : '' }}>Active (Publicly Live)</option>
                        <option value="draft" {{ old('status', $colony->status) == 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                        <option value="sold_out" {{ old('status', $colony->status) == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                        <option value="inactive" {{ old('status', $colony->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="flex items-center gap-6 pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $colony->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-700">VIP Spotlight (Homepage featured badge)</span>
                    </label>

                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', $colony->is_verified) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-xs font-bold text-emerald-800"><i class="fas fa-circle-check text-emerald-600"></i> Platform Verified</span>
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
                    <h2 class="text-sm font-extrabold text-slate-900">2. Location & Address</h2>
                    <p class="text-[11px] text-slate-500">City, locality, sub-locality, and map coordinates.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- City Dropdown -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">City <span class="text-rose-500">*</span></label>
                    <select name="city_id" id="citySelect" class="w-full rounded-xl border-slate-200 text-xs font-bold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select City</option>
                        @foreach($cities as $c)
                            <option value="{{ $c->id }}" data-name="{{ $c->name }}" data-state="{{ $c->state }}"
                                {{ (old('city_id', $colony->city_id) == $c->id || old('city', $colony->city) == $c->name) ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->state ?? 'MP' }})
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="city" id="cityNameInput" value="{{ old('city', $colony->city) }}">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Locality / Corridor</label>
                    <input type="text" name="locality" value="{{ old('locality', $colony->locality) }}" placeholder="e.g. AB Bypass Road" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sub-locality / Ward / Sector</label>
                    <input type="text" name="sub_locality" value="{{ old('sub_locality', $colony->sub_locality) }}" placeholder="e.g. Scheme 140" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Address / Road <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address', $colony->address) }}" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">PIN Code</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $colony->pincode) }}" maxlength="10" placeholder="e.g. 452016" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Landmark</label>
                    <input type="text" name="landmark" value="{{ old('landmark', $colony->landmark) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" id="stateInput" value="{{ old('state', $colony->state) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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
                            <input type="radio" name="gated_campus" value="1" {{ old('gated_campus', $colony->gated_campus ?? 1) == 1 ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span>Yes, Gated Society</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-slate-700">
                            <input type="radio" name="gated_campus" value="0" {{ old('gated_campus', $colony->gated_campus ?? 1) == 0 ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span>Open Colony / Non-Gated</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Road Construction Type</label>
                    <select name="road_type" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="RCC Concrete Road" {{ old('road_type', $colony->road_type) == 'RCC Concrete Road' ? 'selected' : '' }}>RCC Concrete Road (Heavy Duty)</option>
                        <option value="Tar / Damar Road" {{ old('road_type', $colony->road_type) == 'Tar / Damar Road' ? 'selected' : '' }}>Tar / Asphalt (Damar) Road</option>
                        <option value="Paver Blocks Road" {{ old('road_type', $colony->road_type) == 'Paver Blocks Road' ? 'selected' : '' }}>Interlocking Paver Blocks</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Entrance Road Width (Feet)</label>
                    <input type="number" name="road_width_ft" value="{{ old('road_width_ft', $colony->road_width_ft) }}" placeholder="e.g. 60 or 80" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Internal Road Width (Feet)</label>
                    <input type="number" name="internal_road_width_ft" value="{{ old('internal_road_width_ft', $colony->internal_road_width_ft) }}" placeholder="e.g. 30 or 40" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Water Supply Source</label>
                    <input type="text" name="water_supply" value="{{ old('water_supply', $colony->water_supply) }}" placeholder="e.g. Narmada Line + 24/7 Borewell" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Electricity Infrastructure</label>
                    <select name="electricity_type" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="Underground Cabling" {{ old('electricity_type', $colony->electricity_type) == 'Underground Cabling' ? 'selected' : '' }}>Underground Cabling (Premium)</option>
                        <option value="Overhead Transformer & Poles" {{ old('electricity_type', $colony->electricity_type) == 'Overhead Transformer & Poles' ? 'selected' : '' }}>Overhead Transformer & Poles</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Drainage & Sewage System</label>
                    <select name="drainage_type" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="Underground Drainage Connected" {{ old('drainage_type', $colony->drainage_type) == 'Underground Drainage Connected' ? 'selected' : '' }}>Underground Drainage Connected</option>
                        <option value="Septic Tank with Soak Pit" {{ old('drainage_type', $colony->drainage_type) == 'Septic Tank with Soak Pit' ? 'selected' : '' }}>Septic Tank with Soak Pit</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Maintenance Charges</label>
                    <input type="text" name="maintenance_charges" value="{{ old('maintenance_charges', $colony->maintenance_charges) }}" placeholder="e.g. ₹1.5/sqft or ₹1,200/month" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Established / Launch Year</label>
                    <input type="number" name="launch_year" value="{{ old('launch_year', $colony->launch_year) }}" placeholder="e.g. 2022" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 4. Legal Approvals & Bank Finance -->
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
                        <input type="checkbox" name="rera_approved" value="1" {{ old('rera_approved', $colony->rera_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-xs font-bold text-slate-800">RERA Approved Project</span>
                    </label>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer bg-slate-50 hover:bg-slate-100 p-3 rounded-xl border border-slate-200 transition">
                        <input type="checkbox" name="tncp_approved" value="1" {{ old('tncp_approved', $colony->tncp_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-xs font-bold text-slate-800">T&CP Sanctioned Layout</span>
                    </label>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer bg-slate-50 hover:bg-slate-100 p-3 rounded-xl border border-slate-200 transition">
                        <input type="checkbox" name="bank_approved" value="1" {{ old('bank_approved', $colony->bank_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-xs font-bold text-slate-800">Bank Loan Pre-Approved</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">RERA Registration Number</label>
                        <input type="text" name="rera_number" value="{{ old('rera_number', $colony->rera_number) }}" placeholder="e.g. P-IND-24-1234" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Approved Banks (e.g. SBI, HDFC, ICICI, LIC Housing Finance)</label>
                        <input type="text" name="approved_banks" value="{{ old('approved_banks', $colony->approved_banks) }}" placeholder="e.g. SBI, HDFC Bank, ICICI Bank, LIC Housing Finance" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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
                    <h2 class="text-sm font-extrabold text-slate-900">5. Pricing & Scale Overview</h2>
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
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', $colony->price_prefix ?? 'Starting from') }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Price / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_min" value="{{ old('price_per_sqft_min', $colony->price_per_sqft_min) }}" placeholder="e.g. 2200" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_max" value="{{ old('price_per_sqft_max', $colony->price_per_sqft_max) }}" placeholder="e.g. 3500" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Status / Date</label>
                    <input type="text" name="possession_date" value="{{ old('possession_date', $colony->possession_date) }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 6. Dynamic Unit Configurations -->
        <div class="form-section-card" id="sec-cuttings">
            <div class="form-section-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 text-sm">
                        <i class="fas fa-cubes"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">6. Unit Configurations & Plot Cuttings</h2>
                        <p class="text-[11px] text-slate-500">Manage plot sizes, floor areas, dimensions, and prices.</p>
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

        <!-- 7. Nearby Places & Connectivity Dynamic Rows -->
        <div class="form-section-card" id="sec-connectivity">
            <div class="form-section-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-50 text-purple-600 text-sm">
                        <i class="fas fa-route"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">7. Nearby Places & Location Connectivity</h2>
                        <p class="text-[11px] text-slate-500">Schools, hospitals, metro stations, highways, and shopping centers.</p>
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
                        @php
                            $places = is_array($colony->nearby_places) && count($colony->nearby_places) > 0
                                ? $colony->nearby_places
                                : [
                                    ['category' => 'School / College', 'name' => 'Delhi Public School (DPS)', 'distance' => '500 Meters (2 Mins)'],
                                ];
                        @endphp

                        @foreach($places as $idx => $p)
                            <tr class="nearby-row">
                                <td class="px-3 py-2">
                                    <select name="nearby_places[{{ $idx }}][category]" class="rounded-lg border-slate-200 text-xs py-1">
                                        <option value="School / College" {{ ($p['category'] ?? '') == 'School / College' ? 'selected' : '' }}>School / College</option>
                                        <option value="Hospital" {{ ($p['category'] ?? '') == 'Hospital' ? 'selected' : '' }}>Hospital</option>
                                        <option value="Metro Station" {{ ($p['category'] ?? '') == 'Metro Station' ? 'selected' : '' }}>Metro Station</option>
                                        <option value="Highway / Ring Road" {{ ($p['category'] ?? '') == 'Highway / Ring Road' ? 'selected' : '' }}>Highway / Ring Road</option>
                                        <option value="Shopping Mall" {{ ($p['category'] ?? '') == 'Shopping Mall' ? 'selected' : '' }}>Shopping Mall</option>
                                        <option value="Railway Station" {{ ($p['category'] ?? '') == 'Railway Station' ? 'selected' : '' }}>Railway Station</option>
                                        <option value="Airport" {{ ($p['category'] ?? '') == 'Airport' ? 'selected' : '' }}>Airport</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="nearby_places[{{ $idx }}][name]" value="{{ $p['name'] ?? '' }}" placeholder="e.g. Bombay Hospital" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="nearby_places[{{ $idx }}][distance]" value="{{ $p['distance'] ?? '' }}" placeholder="e.g. 1.5 km (4 mins)" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                                </td>
                                <td class="px-2 py-2 text-center">
                                    <button type="button" class="remove-nearby-row text-slate-400 hover:text-rose-600 p-1">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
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
                    <h2 class="text-sm font-extrabold text-slate-900">8. Media, Layout Naksha & Documents</h2>
                    <p class="text-[11px] text-slate-500">Update images, master layout naksha blueprint, and PDF brochure.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Cover Image -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Main Cover Image (Grand Entrance Banner)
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
                        Sample House & Campus Gallery (Multiple Photos)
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
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Floor Plan Images
                    </label>
                    <input type="file" name="floor_plan_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <!-- PDF Brochure -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Official Project Brochure (PDF Document)
                    </label>
                    @if($colony->brochure_file)
                        <div class="mb-2 flex items-center gap-2 text-xs font-bold text-slate-700">
                            <i class="fas fa-file-pdf text-rose-600 text-lg"></i>
                            <a href="{{ $colony->brochure_url }}" target="_blank" class="text-indigo-600 hover:underline">Download Current Brochure</a>
                        </div>
                    @endif
                    <input type="file" name="brochure_file" accept="application/pdf" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                </div>

                <!-- Video Tour -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Drone Video Tour / YouTube Link
                    </label>
                    <input type="text" name="video_tour_url" value="{{ old('video_tour_url', $colony->video_tour_url ?? $colony->video_url) }}" placeholder="e.g. https://www.youtube.com/watch?v=..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 9. Overview, Amenities & Highlights -->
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Overview & Description</label>
                    <textarea name="overview" rows="4" placeholder="Explain the project location, connectivity, investment potential, and neighborhood..." class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500">{{ old('overview', $colony->overview ?? $colony->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Highlights (Comma separated)</label>
                    @php
                        $highlightsVal = is_array($colony->highlights) ? implode(', ', $colony->highlights) : ($colony->highlights ?? '');
                    @endphp
                    <input type="text" name="highlights" value="{{ old('highlights', $highlightsVal) }}" placeholder="Comma separated highlights..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-slate-700">Amenities Checklist</label>
                        <a href="{{ route('admin.room-options.index') }}" target="_blank" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-sliders mr-1"></i> Manage Amenities & Icons
                        </a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                        @php
                            $selectedAmenities = (array) old('amenities', $colony->amenities ?? []);
                        @endphp
                        @foreach($amenityOptions as $opt)
                            <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer text-xs font-medium text-slate-700">
                                <input type="checkbox" name="amenities[]" value="{{ $opt->label }}" {{ in_array($opt->label, $selectedAmenities) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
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

        <!-- 10. Contact Details & Multiple Brokers -->
        <div class="form-section-card" id="sec-partners">
            <div class="form-section-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-50 text-purple-600 text-sm">
                    <i class="fas fa-headset"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Lead Contact & Authorized Channel Partners (Brokers)</h2>
                    <p class="text-[11px] text-slate-500">Direct sales contact and multiple registered channel partners authorized for this colony.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sales Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $colony->contact_person) }}" placeholder="e.g. Sales Desk / Manager" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Calling Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $colony->contact_phone ?? $colony->developer_phone) }}" placeholder="e.g. 9826012345" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number (For 1-Click Leads)</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $colony->contact_whatsapp ?? $colony->developer_whatsapp) }}" placeholder="e.g. 9826012345" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <span class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2">
                    <i class="fas fa-users-gear text-indigo-600 mr-1"></i> Attach Multiple Authorized Brokers / Channel Partners:
                </span>
                @if(isset($availableBrokers) && $availableBrokers->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($availableBrokers as $ab)
                            @php
                                $isAssigned = in_array($ab->id, (array)old('broker_ids', $assignedBrokerIds ?? []));
                                $pivotDesignation = $colony->brokers->firstWhere('id', $ab->id)?->pivot->designation ?? 'Authorized Channel Partner';
                            @endphp
                            <label class="flex items-start gap-3 p-3 rounded-xl border {{ $isAssigned ? 'border-indigo-500 bg-indigo-50/20' : 'border-slate-200 bg-white' }} hover:border-indigo-300 transition cursor-pointer">
                                <input type="checkbox" name="broker_ids[]" value="{{ $ab->id }}" {{ $isAssigned ? 'checked' : '' }} class="mt-1 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-extrabold text-slate-900 truncate">{{ $ab->agency_name ?: ($ab->name . ' Properties') }}</p>
                                    <p class="text-[11px] text-slate-500 font-semibold">{{ $ab->name }} • {{ $ab->city ?? 'Indore' }}</p>
                                    @if($ab->broker_license)
                                        <p class="text-[10px] text-slate-400 mt-0.5"><i class="fas fa-id-badge mr-1"></i>{{ $ab->broker_license }}</p>
                                    @endif
                                    <div class="mt-2">
                                        <input type="text" name="broker_designation[{{ $ab->id }}]" value="{{ old("broker_designation.{$ab->id}", $pivotDesignation) }}" placeholder="Designation" class="w-full text-[11px] font-semibold py-1 px-2 rounded-lg border border-slate-200 bg-white focus:border-indigo-500">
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
                <i class="fas fa-check"></i> Save & Update Colony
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
    }

    // 2. Unit Configurations Dynamic Rows
    let unitIdx = {{ count($configs) }};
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
                    alert('At least one configuration row must remain.');
                }
            }
        });
    }

    // 3. Nearby Places & Connectivity Dynamic Rows
    let nearbyIdx = {{ count($places) }};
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
            url.searchParams.append('exclude_id', '{{ $colony->id }}');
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
