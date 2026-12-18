@extends('layouts.colony-owner')

@section('title', 'Edit Colony - ' . $colony->name . ' - Colony Owner Workspace')

@push('styles')
<style>
    .colony-owner-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
        margin-bottom: 1.5rem;
    }
    .colony-owner-form-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
    }
</style>
@endpush

@section('colony-owner-content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                <a href="{{ route('colony-owner.colonies.index') }}" class="hover:text-indigo-600">My Colonies</a>
                <span>/</span>
                <span class="text-slate-900">Edit {{ $colony->name }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Edit Colony Showcase</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Update layout details, unit configurations, naksha map and lead routing.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('colonies.show', $colony->slug) }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition">
                <i class="fas fa-arrow-up-right-from-square text-indigo-600"></i>
                <span>View Live</span>
            </a>
            <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>
    </div>

    @if($colony->status === 'rejected')
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <p class="font-extrabold">Admin requested changes</p>
            <p class="mt-1 whitespace-pre-line">{{ $colony->rejection_reason ?: 'Please review and correct the colony information.' }}</p>
            <p class="mt-2 text-xs font-semibold">Save your corrections to resubmit. The colony will return to pending review and will not go live automatically.</p>
        </div>
    @elseif($colony->status === 'pending_verification')
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            This colony is waiting for admin review. Saving changes will keep it pending until it is approved.
        </div>
    @elseif($colony->status === 'inactive')
        <div class="rounded-2xl border border-slate-200 bg-slate-100 p-4 text-sm text-slate-700">
            This colony is paused by admin. Editing it will not republish it.
        </div>
    @endif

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

    <form method="POST" action="{{ route('colony-owner.colonies.update', $colony) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- 1. Basic Information -->
        <div class="colony-owner-form-card">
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
                    <input type="text" name="name" value="{{ old('name', $colony->name) }}" required placeholder="e.g. Royal City Phase 2" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Type <span class="text-rose-500">*</span></label>
                    <select name="project_type" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($projectTypes as $projectType)
                            <option value="{{ $projectType['key'] }}" {{ old('project_type', $colony->project_type) === $projectType['key'] ? 'selected' : '' }}>{{ $projectType['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Developer / Colonizer Name</label>
                    <input type="text" name="developer_name" value="{{ old('developer_name', $colony->developer_name) }}" placeholder="e.g. Royal Buildcon" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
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

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $colony->tagline) }}" placeholder="e.g. Ultra-Luxury Gated Township on 4-Lane Highway" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">RERA Registration Number</label>
                    <input type="text" name="rera_number" value="{{ old('rera_number', $colony->rera_number) }}" placeholder="e.g. P-IND-24-1234" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="flex items-center gap-6 pt-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="rera_approved" value="1" {{ old('rera_approved', $colony->rera_approved) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-700">RERA Approved Colony</span>
                    </label>
                </div>

                @if(in_array($colony->status, ['rejected', 'pending_verification', 'inactive'], true))
                    <input type="hidden" name="status" value="{{ $colony->status === 'rejected' ? 'active' : $colony->status }}">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs font-semibold text-slate-700">
                        Showcase status: {{ ucfirst(str_replace('_', ' ', $colony->status)) }}. Saving cannot publish this colony.
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Showcase Status</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="active" {{ old('status', $colony->status) == 'active' ? 'selected' : '' }}>Active (Approved)</option>
                            <option value="draft" {{ old('status', $colony->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="sold_out" {{ old('status', $colony->status) == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                        </select>
                    </div>
                @endif
            </div>
        </div>

        <!-- 2. Location Details -->
        <div class="colony-owner-form-card">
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
                    <input type="text" name="city" list="cities_list" value="{{ old('city', $colony->city) }}" required placeholder="e.g. Indore" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                    <datalist id="cities_list">
                        @foreach($cities as $c)
                            <option value="{{ $c->name }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $colony->state ?? 'Madhya Pradesh') }}" placeholder="e.g. Madhya Pradesh" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Colony Address / Location Road <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address', $colony->address) }}" required placeholder="e.g. Super Corridor, Near Symbiosis" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Landmark</label>
                    <input type="text" name="landmark" value="{{ old('landmark', $colony->landmark) }}" placeholder="e.g. 2 min drive from Metro Station" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Embed URL</label>
                    <input type="text" name="google_map_embed_url" value="{{ old('google_map_embed_url', $colony->google_map_embed_url) }}" placeholder="https://www.google.com/maps/embed?..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Latitude (Optional)</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude', $colony->latitude) }}" placeholder="e.g. 22.7196" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Longitude (Optional)</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude', $colony->longitude) }}" placeholder="e.g. 75.8577" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 3. Pricing, Scale & Dimensions -->
        <div class="colony-owner-form-card">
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
                    <input type="number" step="any" name="min_price" value="{{ old('min_price', $colony->price_min ?? $colony->min_price) }}" placeholder="e.g. 2000000" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Price (₹)</label>
                    <input type="number" step="any" name="max_price" value="{{ old('max_price', $colony->price_max ?? $colony->max_price) }}" placeholder="e.g. 7500000" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Price Prefix</label>
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', $colony->price_prefix) }}" placeholder="Starting from" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Rate / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_min" value="{{ old('price_per_sqft_min', $colony->price_per_sqft_min) }}" placeholder="e.g. 2200" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Rate / Sq.ft (₹)</label>
                    <input type="number" step="any" name="price_per_sqft_max" value="{{ old('price_per_sqft_max', $colony->price_per_sqft_max) }}" placeholder="e.g. 3500" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Campus Area (Acres)</label>
                    <input type="number" step="any" name="total_acres" value="{{ old('total_acres', $colony->total_land_area_acres ?? $colony->total_acres) }}" placeholder="e.g. 15" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Plots / Units</label>
                    <input type="number" name="total_plots" value="{{ old('total_plots', $colony->total_units ?? $colony->total_plots) }}" placeholder="e.g. 120" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Available Plots / Units</label>
                    <input type="number" name="available_plots" value="{{ old('available_plots', $colony->available_plots) }}" placeholder="e.g. 35" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Main Road Width (Feet)</label>
                    <input type="number" name="road_width_ft" value="{{ old('road_width_ft', $colony->road_width_ft) }}" placeholder="e.g. 40 or 60" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Min Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_min_size" value="{{ old('plot_min_size', $colony->plot_min_size) }}" placeholder="e.g. 800" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plot Max Size (Sq.ft)</label>
                    <input type="number" step="any" name="plot_max_size" value="{{ old('plot_max_size', $colony->plot_max_size) }}" placeholder="e.g. 2400" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Status</label>
                    <input type="text" name="possession_date" value="{{ old('possession_date', $colony->possession_date) }}" placeholder="e.g. Immediate / Ready" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- 4. Dynamic Unit Configurations -->
        <div class="colony-owner-form-card">
            <div class="colony-owner-form-header justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600 text-sm">
                        <i class="fas fa-cubes"></i>
                    </span>
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Unit Configurations (Plots / Duplex Options)</h2>
                        <p class="text-[11px] text-slate-500">Available plot dimensions and villa options displayed in the buyer price table.</p>
                    </div>
                </div>
                <button type="button" id="addUnitRowBtn" class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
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
                            $units = old('unit_configurations', $colony->unit_configurations ?? [
                                ['type' => 'Plot', 'name' => '800 Sqft Residential Plot', 'dimension' => '20 x 40', 'size' => '800', 'price' => '₹24 Lakh', 'facing' => 'East / West', 'status' => 'Available'],
                            ]);
                        @endphp
                        @foreach($units as $idx => $u)
                            <tr class="unit-row">
                                <td class="px-3 py-2">
                                    <select name="unit_configurations[{{ $idx }}][type]" class="rounded-lg border-slate-200 text-xs py-1">
                                        <option value="Plot" {{ ($u['type'] ?? '') == 'Plot' ? 'selected' : '' }}>Plot</option>
                                        <option value="Duplex House" {{ ($u['type'] ?? '') == 'Duplex House' ? 'selected' : '' }}>Duplex House</option>
                                        <option value="Row House" {{ ($u['type'] ?? '') == 'Row House' ? 'selected' : '' }}>Row House</option>
                                        <option value="Villa" {{ ($u['type'] ?? '') == 'Villa' ? 'selected' : '' }}>Villa</option>
                                        <option value="Apartment" {{ ($u['type'] ?? '') == 'Apartment' ? 'selected' : '' }}>Apartment</option>
                                        <option value="Commercial Shop" {{ ($u['type'] ?? '') == 'Commercial Shop' ? 'selected' : '' }}>Commercial Shop</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $idx }}][name]" value="{{ $u['name'] ?? '' }}" placeholder="e.g. 800 Sq.ft Plot" class="rounded-lg border-slate-200 text-xs py-1 w-full">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $idx }}][dimension]" value="{{ $u['dimension'] ?? '' }}" placeholder="20 x 40" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $idx }}][size]" value="{{ $u['size'] ?? '' }}" placeholder="800" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $idx }}][price]" value="{{ $u['price'] ?? '' }}" placeholder="₹24 Lakh" class="rounded-lg border-slate-200 text-xs py-1 w-28">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="unit_configurations[{{ $idx }}][facing]" value="{{ $u['facing'] ?? '' }}" placeholder="East" class="rounded-lg border-slate-200 text-xs py-1 w-24">
                                </td>
                                <td class="px-3 py-2">
                                    <select name="unit_configurations[{{ $idx }}][status]" class="rounded-lg border-slate-200 text-xs py-1">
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
        <div class="colony-owner-form-card">
            <div class="colony-owner-form-header">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-600 text-sm">
                    <i class="fas fa-images"></i>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Colony Naksha, Photos & Brochure</h2>
                    <p class="text-[11px] text-slate-500">Manage master layout naksha, cover banner, sample gallery, and floor plans.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Cover Image -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Main Cover Image (Banner)
                    </label>
                    @if($colony->cover_image)
                        <div class="mb-2 h-28 w-48 rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                            <img src="{{ $colony->cover_image_url }}" alt="Cover" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="cover_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-[10px] text-slate-400 mt-1">Leave empty to keep existing cover photo.</p>
                </div>

                <!-- Master Layout Naksha -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Colony Master Layout (Naksha / Blueprint)
                    </label>
                    @if($colony->master_layout_image)
                        <div class="mb-2 h-28 w-48 rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                            <img src="{{ $colony->master_layout_url }}" alt="Master Layout" class="w-full h-full object-contain bg-white p-1">
                        </div>
                    @endif
                    <input type="file" name="master_layout_image" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    <p class="text-[10px] text-slate-400 mt-1">Leave empty to keep existing layout map.</p>
                </div>

                <!-- PDF Brochure -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Colony Brochure (PDF Document)
                    </label>
                    @if($colony->brochure_file)
                        <div class="mb-2 flex items-center gap-2 text-xs font-bold text-emerald-700">
                            <i class="fas fa-file-pdf text-rose-500"></i>
                            <a href="{{ $colony->brochure_url }}" target="_blank" class="hover:underline">View Current PDF Brochure</a>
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

                <!-- Existing Gallery Images -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Sample House & Campus Gallery
                    </label>
                    @if(is_array($colony->gallery_images) && count($colony->gallery_images) > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3 mb-3">
                            @foreach($colony->gallery_images as $gImg)
                                <div class="relative rounded-xl overflow-hidden border border-slate-200 bg-slate-50 h-24 group">
                                    <img src="{{ asset('storage/' . $gImg) }}" alt="Gallery" class="w-full h-full object-cover">
                                    <label class="absolute bottom-1 right-1 bg-rose-600/90 text-white rounded p-1 text-[10px] cursor-pointer" title="Check to delete">
                                        <input type="checkbox" name="remove_gallery_images[]" value="{{ $gImg }}" class="rounded text-rose-600">
                                        <span class="text-[9px] font-bold">Del</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    <p class="text-[10px] text-slate-400 mt-1">Upload additional images to add to the gallery.</p>
                </div>

                <!-- Existing Floor Plans -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Floor Plan Images (Architectural Layouts)
                    </label>
                    @if(is_array($colony->floor_plan_images) && count($colony->floor_plan_images) > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3 mb-3">
                            @foreach($colony->floor_plan_images as $fplan)
                                <div class="relative rounded-xl overflow-hidden border border-slate-200 bg-white h-24 p-1 group">
                                    <img src="{{ asset('storage/' . $fplan) }}" alt="Floor Plan" class="w-full h-full object-contain">
                                    <label class="absolute bottom-1 right-1 bg-rose-600/90 text-white rounded p-1 text-[10px] cursor-pointer" title="Check to delete">
                                        <input type="checkbox" name="remove_floor_plan_images[]" value="{{ $fplan }}" class="rounded text-rose-600">
                                        <span class="text-[9px] font-bold">Del</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="floor_plan_images[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>
            </div>
        </div>

        <!-- 6. Colony Overview & Amenities -->
        <div class="colony-owner-form-card">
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
                    <textarea name="overview" rows="4" placeholder="Explain the colony location, connectivity, investment potential, and neighborhood..." class="w-full rounded-xl border-slate-200 text-xs font-medium focus:border-indigo-500 focus:ring-indigo-500">{{ old('overview', $colony->description ?? $colony->overview) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Key Highlights (Comma separated)</label>
                    <input type="text" name="highlights" value="{{ old('highlights', is_array($colony->highlights) ? implode(', ', $colony->highlights) : $colony->highlights) }}" placeholder="Comma separated highlights..." class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Amenities Checklist</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                        @php
                            $activeAmenities = is_array($colony->amenities) ? $colony->amenities : [];
                            $knownLabels = ($amenityOptions ?? collect())->pluck('label')->toArray();
                            $customAmenities = array_diff($activeAmenities, $knownLabels);
                        @endphp
                        @foreach(($amenityOptions ?? []) as $opt)
                            <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-100 hover:bg-slate-50 cursor-pointer text-xs font-medium text-slate-700">
                                <input type="checkbox" name="amenities[]" value="{{ $opt->label }}" {{ in_array($opt->label, (array)old('amenities', $activeAmenities)) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                @if($opt->icon)
                                    <i class="fas {{ $opt->icon }} text-slate-400 text-xs shrink-0"></i>
                                @endif
                                <span>{{ $opt->label }}</span>
                            </label>
                        @endforeach
                        @foreach($customAmenities as $customAm)
                            <label class="flex items-center gap-2 p-2 rounded-xl border border-indigo-100 bg-indigo-50/50 hover:bg-indigo-50 cursor-pointer text-xs font-medium text-indigo-800">
                                <input type="checkbox" name="amenities[]" value="{{ $customAm }}" checked class="rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500">
                                <i class="fas fa-check-circle text-indigo-500 text-xs shrink-0"></i>
                                <span>{{ $customAm }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Contact Details for Direct WhatsApp Leads -->
        <div class="colony-owner-form-card">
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
                    <input type="text" name="contact_person" value="{{ old('contact_person', $colony->developer_contact_person ?? $colony->contact_person) }}" placeholder="e.g. {{ $owner->name }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Calling Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $colony->developer_phone ?? $colony->contact_phone) }}" placeholder="e.g. {{ $owner->phone }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number (For Instant Leads)</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $colony->developer_whatsapp ?? $colony->contact_whatsapp) }}" placeholder="e.g. {{ $owner->whatsapp_no ?? $owner->phone }}" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('colony-owner.colonies.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-7 text-xs font-extrabold text-white shadow-md transition">
                <i class="fas fa-check"></i> {{ $colony->status === 'rejected' ? 'Save & Resubmit for Review' : 'Update Colony Showcase' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIdx = {{ count($units) }};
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
});
</script>
@endpush
@endsection
