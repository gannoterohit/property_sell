@extends('layouts.owner')

@section('title', 'Edit Property - RoomRental')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/leaflet.css') }}">
<style>
.room-editor .bg-indigo-50,
.room-editor .bg-indigo-50\/30,
.room-editor .bg-indigo-50\/50 { background-color: rgba(15, 29, 50, .05) !important; }
.room-editor .bg-indigo-100 { background-color: var(--dark-primary, #0f1d32) !important; color: var(--accent-gold, #d4af6a) !important; }
.room-editor .bg-indigo-600 { background-color: var(--dark-primary, #0f1d32) !important; }
.room-editor .hover\:bg-indigo-700:hover { background-color: var(--dark-primary, #0f1d32) !important; opacity: .92; }
.room-editor .text-indigo-600,
.room-editor .text-indigo-700,
.room-editor .text-indigo-900 { color: var(--dark-primary, #0f1d32) !important; }
.room-editor .bg-indigo-100.text-indigo-600,
.room-editor .bg-indigo-100.text-indigo-700 { color: var(--accent-gold, #d4af6a) !important; }
.room-editor .border-indigo-100,
.room-editor .border-indigo-200 { border-color: var(--border-subtle, #e2e8f0) !important; }
.room-editor .border-indigo-600 { border-color: var(--dark-primary, #0f1d32) !important; }
.room-editor .focus\:ring-indigo-500:focus { --tw-ring-color: var(--accent-gold, #d4af6a) !important; }
.room-editor .group-hover\:text-indigo-500:hover,
.room-editor .group:hover .group-hover\:text-indigo-500 { color: var(--accent-gold, #d4af6a) !important; }
</style>
@endpush

@section('owner-content')
<div class="room-editor w-full space-y-5 p-4 sm:p-5 lg:p-6">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Update Property Listing</h1>
            <p class="text-sm text-slate-500 mt-1">Modify your property details to keep your listing accurate.</p>
        </div>
        <a href="{{ route('owner.rooms') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition">
            <i class="fas fa-arrow-left text-[11px]"></i> Back to Properties
        </a>
    </div>

    <div class="room-editor-content w-full">
                <!-- Status Alert -->
                <div class="bg-indigo-50 border border-indigo-100 rounded-[2rem] p-6 mb-8 flex items-start gap-4">
                    <div class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center text-indigo-600 shadow-sm shrink-0">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <p class="font-bold text-indigo-900">Property Status: {{ ucfirst($room->status) }}</p>
                        <p class="text-sm text-indigo-700">Need to update pricing or photos? You can do it here anytime.</p>
                    </div>
                </div>


                <form id="editRoomForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="owner-room-form-grid">
                        <!-- Basic Details Card -->
                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                <span class="w-8 h-8 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 text-sm">
                                    <i class="fas fa-home"></i>
                                </span>
                                Basic Details
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Property Title</label>
                                    <input type="text" name="title" required value="{{ $room->title }}" placeholder="e.g. Luxury Single Room near IIT"
                                           class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Property Type</label>
                                        <select name="property_type_id" id="property_type_id" required class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">Select property type</option>
                                            @foreach(\App\Models\PropertyType::where('status', true)->orderBy('name')->get() as $type)
                                                <option value="{{ $type->id }}" {{ $room->property_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Property Category</label>
                                        <select name="property_category_id" id="property_category_id" data-selected-category-id="{{ $room->property_category_id }}" required class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">Select category</option>
                                            @foreach(\App\Models\PropertyCategory::where('property_type_id', $room->property_type_id)->where('status', true)->orderBy('name')->get() as $category)
                                                <option value="{{ $category->id }}" {{ $room->property_category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div id="editRoomTypeGroup" class="{{ $room->isPlot() ? 'hidden' : '' }} grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Unit / Room Type</label>
                                        <select name="room_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">-- Select Type --</option>
                                            @foreach(\App\Models\RoomOption::optionsFor('room_type', $room->room_type_option_id) as $option)
                                                <option value="{{ $option->id }}" {{ $room->room_type_option_id == $option->id ? 'selected' : '' }}>{{ $option->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Furnishing</label>
                                        <select name="furnishing_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">-- Select Furnishing --</option>
                                            @foreach(\App\Models\RoomOption::optionsFor('furnishing_type', $room->furnishing_option_id) as $option)
                                                <option value="{{ $option->id }}" {{ $room->furnishing_option_id == $option->id ? 'selected' : '' }}>{{ $option->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @php
                                    $editRentEnabled = \App\Models\Setting::isRentEnabled();
                                    $editSellEnabled = \App\Models\Setting::isSellEnabled();
                                @endphp

                                @if($editRentEnabled && $editSellEnabled)
                                <div>
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-2 ml-1">Purpose</label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <label class="edit-purpose-card flex items-center gap-2.5 p-3 rounded-2xl border-2 {{ ($room->purpose ?? 'rent') !== 'sell' ? 'border-indigo-600 bg-indigo-50/50 text-indigo-900 font-black' : 'border-slate-200 bg-white text-slate-700 font-bold' }} cursor-pointer transition">
                                            <input type="radio" name="purpose" value="rent" class="edit-purpose-radio sr-only" {{ ($room->purpose ?? 'rent') !== 'sell' ? 'checked' : '' }}>
                                            <i class="fas fa-key text-indigo-600"></i>
                                            <span>For Rent</span>
                                        </label>
                                        <label class="edit-purpose-card flex items-center gap-2.5 p-3 rounded-2xl border-2 {{ ($room->purpose ?? '') === 'sell' ? 'border-emerald-600 bg-emerald-50/50 text-emerald-900 font-black' : 'border-slate-200 bg-white text-slate-700 font-bold' }} cursor-pointer transition">
                                            <input type="radio" name="purpose" value="sell" class="edit-purpose-radio sr-only" {{ ($room->purpose ?? '') === 'sell' ? 'checked' : '' }}>
                                            <i class="fas fa-tags text-emerald-600"></i>
                                            <span>For Sale</span>
                                        </label>
                                    </div>
                                </div>
                                @else
                                    <input type="hidden" name="purpose" value="{{ $room->purpose ?? ($editRentEnabled ? 'rent' : 'sell') }}">
                                @endif

                                {{-- RENT PRICING FIELDS --}}
                                @if($editRentEnabled)
                                <div id="editRentSection" class="{{ ($room->purpose ?? 'rent') === 'sell' ? 'hidden' : '' }} space-y-4 p-4 rounded-2xl bg-indigo-50/30 border border-indigo-100">
                                    <div class="text-xs font-black text-indigo-900 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-indian-rupee-sign"></i> Rental Terms
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Monthly Rent (₹)</label>
                                            <input type="number" name="rent" id="editRentInput" min="0" value="{{ $room->rent }}" placeholder="e.g. 15000"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-bold text-indigo-700">
                                            <p id="editRentBadge" class="text-xs font-bold text-indigo-600 mt-1"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Deposit (₹)</label>
                                            <input type="number" name="deposit" min="0" value="{{ $room->deposit }}" placeholder="e.g. 30000"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Maintenance (₹/mo)</label>
                                            <input type="number" name="maintenance_charges" min="0" value="{{ $room->feature('maintenance_charges', $room->maintenance) }}" placeholder="e.g. 1500"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Maintenance Type</label>
                                            <select name="maintenance_type" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                                <option value="extra" {{ $room->feature('maintenance_type') === 'extra' ? 'selected' : '' }}>Extra Charges</option>
                                                <option value="included" {{ $room->feature('maintenance_type') === 'included' ? 'selected' : '' }}>Included in Rent</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Lock-in Period (Mos)</label>
                                            <input type="number" name="lockin_period_months" min="0" value="{{ $room->feature('lockin_period_months') }}" placeholder="e.g. 6"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Notice Period (Days)</label>
                                            <input type="number" name="notice_period_days" min="0" value="{{ $room->feature('notice_period_days') }}" placeholder="e.g. 30"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Available From Date</label>
                                        <input type="date" name="available_from" value="{{ $room->feature('available_from') }}"
                                               class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                    </div>
                                </div>
                                @endif

                                {{-- SELL PRICING FIELDS --}}
                                @if($editSellEnabled)
                                <div id="editSellSection" class="{{ ($room->purpose ?? 'rent') === 'sell' ? '' : 'hidden' }} space-y-4 p-4 rounded-2xl bg-emerald-50/40 border border-emerald-100">
                                    <div class="text-xs font-black text-emerald-900 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-hand-holding-dollar"></i> Sale Pricing & Legal Details
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Sale Price (₹) *</label>
                                            <input type="number" name="price" id="editPriceInput" min="0" value="{{ $room->price }}" placeholder="e.g. 4500000"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-bold text-emerald-700">
                                            <p id="editPriceBadge" class="text-xs font-bold text-emerald-700 mt-1"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Price Negotiable?</label>
                                            <select name="price_negotiable" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="1" {{ $room->feature('price_negotiable', 1) ? 'selected' : '' }}>Yes (Negotiable)</option>
                                                <option value="0" {{ !$room->feature('price_negotiable', 1) ? 'selected' : '' }}>Fixed Price</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <div class="flex items-center justify-between mb-1 ml-1">
                                                <label class="block text-xs font-black text-gray-500 uppercase tracking-wider">Booking / Token Amount (₹)</label>
                                                <span id="editOwnerTokenBadge" class="text-xs font-bold text-amber-600"></span>
                                            </div>
                                            <input type="number" name="booking_token_amount" id="editOwnerTokenInput" min="0" value="{{ $room->feature('booking_token_amount') }}" placeholder="e.g. 51000"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Possession Status</label>
                                            <select name="possession_status" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="ready_to_move" {{ $room->possession_status === 'ready_to_move' ? 'selected' : '' }}>Ready to Move</option>
                                                <option value="under_construction" {{ $room->possession_status === 'under_construction' ? 'selected' : '' }}>Under Construction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Possession Date</label>
                                            <input type="text" name="possession_date" value="{{ $room->feature('possession_date') }}" placeholder="e.g. Immediate / Dec 2026"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                        </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Property Age</label>
                                            <select name="property_age" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="Brand New" {{ $room->feature('property_age') === 'Brand New' ? 'selected' : '' }}>Brand New</option>
                                                <option value="0-1 Year" {{ $room->feature('property_age') === '0-1 Year' ? 'selected' : '' }}>0-1 Year</option>
                                                <option value="1-5 Years" {{ $room->feature('property_age') === '1-5 Years' ? 'selected' : '' }}>1-5 Years</option>
                                                <option value="5-10 Years" {{ $room->feature('property_age') === '5-10 Years' ? 'selected' : '' }}>5-10 Years</option>
                                                <option value="10+ Years" {{ $room->feature('property_age') === '10+ Years' ? 'selected' : '' }}>10+ Years</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Ownership Type</label>
                                            <select name="ownership_type" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="Freehold" {{ ($room->feature('ownership_type') ?: $room->ownership_type) === 'Freehold' ? 'selected' : '' }}>Freehold</option>
                                                <option value="Leasehold" {{ ($room->feature('ownership_type') ?: $room->ownership_type) === 'Leasehold' ? 'selected' : '' }}>Leasehold</option>
                                                <option value="Co-operative" {{ ($room->feature('ownership_type') ?: $room->ownership_type) === 'Co-operative' ? 'selected' : '' }}>Co-operative Society</option>
                                                <option value="Power of Attorney" {{ ($room->feature('ownership_type') ?: $room->ownership_type) === 'Power of Attorney' ? 'selected' : '' }}>Power of Attorney</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">RERA Registered ID</label>
                                            <input type="text" name="rera_id" value="{{ $room->feature('rera_id') }}" placeholder="e.g. P52100012345"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Bank Loan Approved?</label>
                                            <select name="is_bank_loan_approved" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="1" {{ $room->feature('is_bank_loan_approved', 1) ? 'selected' : '' }}>Yes (Available)</option>
                                                <option value="0" {{ !$room->feature('is_bank_loan_approved', 1) ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Bank Loan & Mortgage Clarity --}}
                                    <div class="mt-4 p-4 rounded-2xl bg-white/70 border border-slate-200/80 space-y-3">
                                        <div class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                                            <i class="fas fa-building-columns text-emerald-600"></i>
                                            <span>Bank Loan, Down Payment & Title Mortgage</span>
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Active Loan on Property?</label>
                                                <select name="existing_loan_status" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                                    <option value="no_loan" {{ $room->feature('existing_loan_status', 'no_loan') === 'no_loan' ? 'selected' : '' }}>No Loan (100% Clear Title)</option>
                                                    <option value="active_loan" {{ $room->feature('existing_loan_status') === 'active_loan' ? 'selected' : '' }}>Active Loan Running</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Min Down Payment %</label>
                                                <input type="number" name="min_down_payment_pct" min="5" max="50" value="{{ $room->feature('min_down_payment_pct', 20) }}"
                                                    class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Max Bank Loan %</label>
                                                <input type="number" name="max_loan_pct" min="50" max="95" value="{{ $room->feature('max_loan_pct', 80) }}"
                                                    class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved Banks</label>
                                                <input type="text" name="approved_banks" value="{{ $room->feature('approved_banks', 'SBI, HDFC, ICICI, Axis Bank') }}"
                                                    class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-emerald-500/20">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- PLOT / LAND SPECIFICATIONS --}}
                                <div id="editPlotSpecs" class="{{ $room->isPlot() ? '' : 'hidden' }} space-y-4 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200">
                                    <div class="text-xs font-black text-emerald-900 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-layer-group"></i> Plot & Land Dimensions
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Plot Area</label>
                                            <input type="number" name="plot_area" min="0" value="{{ $room->feature('plot_area') }}" placeholder="e.g. 1500"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Measurement Unit</label>
                                            <select name="plot_area_unit" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="sqft" {{ $room->feature('plot_area_unit', 'sqft') === 'sqft' ? 'selected' : '' }}>Square Feet (Sq.Ft)</option>
                                                <option value="sqyd" {{ $room->feature('plot_area_unit') === 'sqyd' ? 'selected' : '' }}>Square Yards (Sq.Yards)</option>
                                                <option value="gaj" {{ $room->feature('plot_area_unit') === 'gaj' ? 'selected' : '' }}>Gaj</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Boundary Wall</label>
                                            <select name="gated_community" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                <option value="1" {{ $room->feature('gated_community') ? 'selected' : '' }}>Yes (Boundary Built)</option>
                                                <option value="0" {{ !$room->feature('gated_community') ? 'selected' : '' }}>No Boundary</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- RESIDENTIAL DIMENSIONS & STRUCTURE --}}
                                <div id="editResidentialSpecs" class="{{ ($room->isPlot() || $room->isCommercial()) ? 'hidden' : '' }} space-y-4">
                                    <div class="grid grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Built-up Area (sqft)</label>
                                            <input type="number" name="area_sqft" min="0" step="0.01" value="{{ $room->area_sqft }}"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Carpet Area (sqft)</label>
                                            <input type="number" name="carpet_area" min="0" value="{{ $room->feature('carpet_area') }}" placeholder="e.g. 750"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Super Builtup (sqft)</label>
                                            <input type="number" name="super_builtup_area" min="0" value="{{ $room->feature('super_builtup_area') }}" placeholder="e.g. 1000"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Bathrooms</label>
                                            <input type="number" name="bathrooms" min="0" max="20" value="{{ $room->feature('bathrooms', $room->bathrooms) }}" placeholder="e.g. 2"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Balconies</label>
                                            <input type="number" name="balconies" min="0" max="10" value="{{ $room->feature('balconies', $room->balconies) }}" placeholder="e.g. 1"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Floor No</label>
                                            <input type="number" name="floor_no" min="-2" max="150" value="{{ $room->feature('floor_no', $room->floor) }}" placeholder="e.g. 3"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Total Floors</label>
                                            <input type="number" name="total_floors" min="0" max="150" value="{{ $room->feature('total_floors', $room->total_floors) }}" placeholder="e.g. 10"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Facing / Vastu</label>
                                        <select name="facing" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">Select Facing</option>
                                            @foreach(['East', 'North', 'North-East', 'West', 'South', 'North-West', 'South-East', 'South-West'] as $face)
                                                <option value="{{ $face }}" {{ $room->feature('facing') === $face ? 'selected' : '' }}>{{ $face }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Parking Type</label>
                                        <select name="parking_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">Select Parking</option>
                                            @foreach(['Covered Car + Bike', 'Open Car Parking', 'Bike Only', 'No Parking'] as $park)
                                                <option value="{{ $park }}" {{ $room->feature('parking_type') === $park ? 'selected' : '' }}>{{ $park }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- COMMERCIAL SPECIFIC ATTRIBUTES --}}
                                <div id="editCommercialSpecs" class="{{ $room->isCommercial() ? '' : 'hidden' }} p-4 rounded-2xl bg-amber-50/50 border border-amber-200/80 space-y-4">
                                    <div class="text-xs font-black text-amber-900 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-briefcase"></i> Commercial & Shop Features
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Road Frontage (Ft)</label>
                                            <input type="number" name="frontage_width_ft" min="0" value="{{ $room->feature('frontage_width_ft') }}" placeholder="e.g. 20"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-amber-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Main Road Facing?</label>
                                            <select name="is_main_road_facing" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-amber-500 transition text-sm font-medium">
                                                <option value="1" {{ $room->feature('is_main_road_facing') ? 'selected' : '' }}>Yes</option>
                                                <option value="0" {{ !$room->feature('is_main_road_facing') ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Corner Property?</label>
                                            <select name="is_corner_property" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-amber-500 transition text-sm font-medium">
                                                <option value="0" {{ !$room->feature('is_corner_property') ? 'selected' : '' }}>No</option>
                                                <option value="1" {{ $room->feature('is_corner_property') ? 'selected' : '' }}>Yes (2 Sides Open)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Washroom Type</label>
                                            <select name="washroom_type" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-amber-500 transition text-sm font-medium">
                                                <option value="Private Washroom" {{ $room->feature('washroom_type') === 'Private Washroom' ? 'selected' : '' }}>Private Washroom</option>
                                                <option value="Shared Washroom" {{ $room->feature('washroom_type') === 'Shared Washroom' ? 'selected' : '' }}>Shared Complex Washroom</option>
                                                <option value="No Washroom" {{ $room->feature('washroom_type') === 'No Washroom' ? 'selected' : '' }}>None</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <script>
                                function syncEditPropertyTypeUI() {
                                    var typeSelect = document.getElementById('property_type_id');
                                    if (!typeSelect) return;
                                    var selectedOption = typeSelect.options[typeSelect.selectedIndex];
                                    var typeText = (selectedOption ? selectedOption.text : '').toLowerCase();

                                    var isPlot = typeText.includes('plot') || typeText.includes('land');
                                    var isCommercial = typeText.includes('shop') || typeText.includes('office') || typeText.includes('showroom') || typeText.includes('warehouse') || typeText.includes('commercial');

                                    var plotSec = document.getElementById('editPlotSpecs');
                                    var commSec = document.getElementById('editCommercialSpecs');
                                    var resSec = document.getElementById('editResidentialSpecs');
                                    var roomTypeSec = document.getElementById('editRoomTypeGroup');

                                    if (plotSec) plotSec.classList.toggle('hidden', !isPlot);
                                    if (commSec) commSec.classList.toggle('hidden', !isCommercial);
                                    if (resSec) resSec.classList.toggle('hidden', isPlot || isCommercial);
                                    if (roomTypeSec) roomTypeSec.classList.toggle('hidden', isPlot);
                                }

                                document.getElementById('property_type_id')?.addEventListener('change', syncEditPropertyTypeUI);
                                syncEditPropertyTypeUI();

                                document.querySelectorAll('.edit-purpose-radio').forEach(function(r){
                                    r.addEventListener('change', function(){
                                        var isSell = (this.value === 'sell');
                                        var rentSec = document.getElementById('editRentSection');
                                        var sellSec = document.getElementById('editSellSection');
                                        var tenantSec = document.getElementById('editTenantGroup');
                                        if (rentSec) rentSec.classList.toggle('hidden', isSell);
                                        if (sellSec) sellSec.classList.toggle('hidden', !isSell);
                                        if (tenantSec) tenantSec.classList.toggle('hidden', isSell);

                                        // Update visual card styles
                                        document.querySelectorAll('.edit-purpose-card').forEach(function(card){
                                            var input = card.querySelector('input');
                                            if (input && input.checked) {
                                                card.classList.add(input.value === 'sell' ? 'border-emerald-600' : 'border-indigo-600', input.value === 'sell' ? 'bg-emerald-50/50' : 'bg-indigo-50/50');
                                                card.classList.remove('border-slate-200', 'bg-white');
                                            } else if (input) {
                                                card.classList.remove('border-emerald-600', 'border-indigo-600', 'bg-emerald-50/50', 'bg-indigo-50/50');
                                                card.classList.add('border-slate-200', 'bg-white');
                                            }
                                        });
                                    });
                                });
                                </script>

                                @if($editRentEnabled)
                                <div id="editTenantGroup" class="{{ ($room->purpose ?? 'rent') === 'sell' ? 'hidden' : '' }}">
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Preferred Tenant</label>
                                    <select name="tenant_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        <option value="">Any Occupants</option>
                                        @foreach(App\Models\RoomOption::optionsFor('tenant_type', $room->tenant_option_id) as $option)
                                            <option value="{{ $option->id }}" {{ $room->tenant_option_id == $option->id ? 'selected' : '' }}>{{ $option->label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif

                                @if(\App\Models\Setting::isBrokerModuleEnabled())
                                <div>
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Listing Type</label>
                                    <select name="listing_type" id="listing_type" required onchange="toggleBrokerFee(this.value)" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        <option value="owner" {{ $room->listing_type == 'owner' ? 'selected' : '' }}>Direct Owner</option>
                                        <option value="broker" {{ $room->listing_type == 'broker' ? 'selected' : '' }}>Verified Broker</option>
                                    </select>
                                </div>

                                <div id="broker_fee_container" class="{{ $room->listing_type == 'broker' ? '' : 'hidden' }}">
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Broker Fee (₹)</label>
                                    <input type="number" name="broker_fee" id="broker_fee" min="0" value="{{ $room->broker_fee ?? 0 }}"
                                           class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium"
                                           {{ $room->listing_type == 'broker' ? 'required' : '' }}>
                                </div>
                                @elseif($room->listing_type === 'broker' || $room->broker_id)
                                    <div class="rounded-2xl bg-gray-50 px-4 py-3 text-sm font-medium text-gray-600">
                                        Listing settings are temporarily unavailable.
                                    </div>
                                @else
                                    <div class="rounded-2xl bg-gray-50 px-4 py-3 text-sm font-medium text-gray-600">
                                        Direct Owner listing
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Description</label>
                                    <textarea name="description" rows="3" placeholder="Describe your property, rules, etc."
                                              class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition resize-none text-sm font-medium">{{ $room->description }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Media Assets Card -->
                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                <span class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center text-green-600 text-sm">
                                    <i class="fas fa-camera"></i>
                                </span>
                                Media Assets
                            </h3>
                            
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-3 ml-1">Property Photos (Up to 5)</label>
                                    
                                    <!-- Current Photos -->
                                    @if(count($room->photo_urls) > 0)
                                    <div class="current-photo-grid mb-4">
                                        @foreach($room->photo_urls as $photoUrl)
                                            <div class="current-photo-item">
                                                <img src="{{ $photoUrl }}" alt="Current photo of {{ $room->title }}" class="w-full h-full object-cover" onerror="this.closest('.current-photo-item').style.display='none'">
                                                @if($loop->first)<span>Cover photo</span>@endif
                                            </div>
                                        @endforeach
                                    </div>
                                    @endif

                                    <div class="relative">
                                        <input type="file" name="photos[]" accept="image/*" multiple id="photosInput" class="hidden" onchange="handlePhotosUpload(event)">
                                        <label for="photosInput" class="flex flex-col items-center justify-center w-full h-32 bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl cursor-pointer hover:bg-gray-100 transition-all group">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <i class="fas fa-plus text-2xl text-gray-300 group-hover:text-indigo-400 transition-colors mb-2"></i>
                                                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Choose new photos</p>
                                                <small class="mt-1 text-[10px] font-medium normal-case tracking-normal text-gray-400">Selecting files will replace all current photos</small>
                                            </div>
                                        </label>
                                    </div>
                                    <div id="photosPreview" class="grid grid-cols-3 gap-3 mt-4 hidden"></div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4 px-1">Property Video (Optional)</label>
                                        <input type="file" name="video" accept="video/*" class="hidden" id="videoInput" onchange="handleVideoUpload(event)">
                                        <label for="videoInput" class="cursor-pointer block border-2 border-dashed border-gray-200 rounded-[2rem] p-8 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all group">
                                            <i class="fas fa-video text-3xl text-gray-300 group-hover:text-indigo-400 transition mb-3"></i>
                                            <p class="text-xs font-bold text-gray-500 group-hover:text-indigo-600 transition">Update virtual tour</p>
                                        </label>
                                        <video id="videoPreview" src="{{ $room->video ? asset('storage/'.$room->video) : '' }}" controls class="{{ $room->video ? '' : 'hidden' }} mt-4 max-h-40 mx-auto rounded-2xl w-full object-cover"></video>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4 px-1">Or YouTube Video URL</label>
                                        <input type="url" name="video_url" value="{{ $room->video_url }}" placeholder="https://www.youtube.com/watch?v=..."
                                               class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 transition font-bold text-gray-700">
                                        <p class="text-[10px] text-gray-400 mt-2 px-1">Paste a YouTube or Vimeo link to show a video tour.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                            
                        <!-- Facilities Card -->
                        <div class="owner-form-wide bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                <span class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 text-sm">
                                    <i class="fas fa-wifi"></i>
                                </span>
                                Facilities
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                @php
                                    $amenityOptions = \App\Models\RoomOption::optionsFor('amenity');
                                @endphp
                                @foreach($amenityOptions->pluck('label')->unique() as $amenity)
                                <label class="flex items-center gap-3 p-4 bg-gray-50 rounded-2xl cursor-pointer hover:bg-indigo-50 transition border border-transparent hover:border-indigo-100">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenity }}" 
                                           {{ in_array($amenity, $room->amenities ?? []) ? 'checked' : '' }}
                                           class="w-5 h-5 rounded-lg text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                    <span class="font-bold text-gray-700 text-sm">{{ $amenity }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Landmarks (SEO) Card -->
                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-black text-gray-900 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 text-sm">
                                    <i class="fas fa-university"></i>
                                </span>
                                Nearby Landmarks
                            </h3>
                            <p class="text-xs text-gray-500 mb-6 ml-10">Add colleges, malls, or tech parks nearby to improve search rankings.</p>
                            
                            <div class="space-y-4">
                                <div id="landmark-container" class="flex flex-wrap gap-2 p-4 bg-gray-50 rounded-2xl min-h-[60px]">
                                    @if($room->landmarks)
                                        @foreach($room->landmarks as $landmark)
                                        <div class="bg-indigo-100 text-indigo-700 font-bold px-4 py-2 rounded-xl flex items-center gap-2 text-sm shadow-sm border border-indigo-200">
                                            <span>{{ $landmark }}</span>
                                            <button type="button" onclick="this.parentElement.remove()" class="hover:text-red-500 transition-colors">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <input type="hidden" name="landmarks[]" value="{{ $landmark }}">
                                        </div>
                                        @endforeach
                                    @endif
                                    <input type="text" id="landmark-input" placeholder="Type and press Enter..." 
                                           class="flex-1 bg-transparent border-none focus:ring-0 text-sm font-medium min-w-[150px]">
                                </div>
                            </div>
                        </div>

                        <!-- Location Information Card -->
                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                <span class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center text-red-600 text-sm">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                Location Details
                            </h3>
                            
                            <div class="space-y-6">
                                <div class="relative group">
                                    <input type="text" id="locationSearch" placeholder="Search for area or landmark..." 
                                           class="w-full pl-12 pr-4 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                </div>

                                <div class="relative rounded-[2rem] overflow-hidden border border-gray-100 shadow-inner group">
                                    <div id="map" style="height: 380px; min-height: 380px; width: 100%; display: block; position: relative; z-index: 1;" class="w-full rounded-2xl bg-slate-100"></div>
                                    <button type="button" id="getCurrentLocationBtn" 
                                            class="absolute bottom-6 right-6 px-6 py-4 bg-white text-gray-900 rounded-2xl text-xs font-black shadow-2xl hover:bg-gray-50 flex items-center gap-2 transition-all active:scale-95 uppercase tracking-widest border border-gray-100">
                                        <i class="fas fa-crosshairs text-indigo-600 text-base"></i> Locate Me
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">City</p>
                                        <p id="city-text" class="text-sm font-black text-gray-900">{{ $room->city ?? '–' }}</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">State</p>
                                        <p id="state-text" class="text-sm font-black text-gray-900">{{ $room->state ?? '–' }}</p>
                                    </div>
                                </div>

                                <div class="p-5 bg-gradient-to-br from-indigo-600 to-blue-700 rounded-3xl text-white shadow-lg overflow-hidden relative">
                                    <div class="relative z-10">
                                        <p class="text-[10px] font-black uppercase tracking-widest opacity-70 mb-1">Verified Address</p>
                                        <p id="full-address-text" class="text-sm font-bold leading-relaxed line-clamp-2">
                                            {{ $room->address ?? 'No address selected...' }}
                                        </p>
                                    </div>
                                    <i class="fas fa-map-marked-alt absolute -right-4 -bottom-4 text-8xl opacity-10 -rotate-12"></i>
                                @if(\App\Models\Setting::isColoniesEnabled() && isset($colonies) && $colonies->count() > 0)
                                <div class="p-4 bg-emerald-50/50 rounded-2xl border border-emerald-100">
                                    <label class="block text-xs font-black text-emerald-900 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                                        <span>Gated Society / Township / Colony (Optional)</span>
                                        <span class="text-[10px] text-emerald-700 font-bold bg-white px-2 py-0.5 rounded-full shadow-2xs border border-emerald-200">
                                            <i class="fas fa-map-marked-alt mr-1"></i>Society Grouping
                                        </span>
                                    </label>
                                    <select name="colony_id" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-semibold text-slate-800">
                                        <option value="">-- None / Standalone Building --</option>
                                        @foreach($colonies as $col)
                                            <option value="{{ $col->id }}" {{ (old('colony_id', $room->colony_id) == $col->id) ? 'selected' : '' }}>
                                                {{ $col->name }} ({{ $col->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-[11px] text-slate-500 mt-1">Link this property to a township to showcase it on the society layout page.</p>
                                </div>
                                @endif

                                <div class="hidden">
                                    <input type="text" name="country" id="countryInput" value="{{ $room->country }}">
                                    <input type="text" name="state" id="stateInput" value="{{ $room->state }}">
                                    <input type="text" name="city" id="cityInput" value="{{ $room->city }}">
                                    <input type="text" name="pincode" id="pincodeInput" value="{{ $room->feature('pincode') }}">
                                    <input type="text" name="address" id="location_address" value="{{ $room->address }}">
                                    <input type="hidden" name="latitude" id="latitude" value="{{ $room->latitude }}">
                                    <input type="hidden" name="longitude" id="longitude" value="{{ $room->longitude }}">
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="owner-form-wide pt-2 px-2">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-indigo-600 to-blue-700 hover:from-indigo-700 hover:to-blue-800 text-white font-black py-5 px-4 rounded-3xl transition-all duration-300 shadow-xl hover:shadow-2xl transform active:scale-[0.98] flex items-center justify-center gap-3 text-lg uppercase tracking-widest">
                                <i class="fas fa-check-circle"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
    </div>
</div>

@include('owner.rooms.partials.editor-styles')

<!-- Location Instructions Modal -->
<div id="locationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg max-w-md w-full p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Enable Location Access</h3>
        <div class="space-y-4">
            <div>
                <p class="font-semibold text-gray-700">Chrome/Edge:</p>
                <ol class="list-decimal list-inside text-sm text-gray-600 ml-4">
                    <li>Click the lock icon <i class="fas fa-lock text-gray-400"></i> in the address bar</li>
                    <li>Set "Location" to "Allow"</li>
                    <li>Refresh the page and try again</li>
                </ol>
            </div>
            <div>
                <p class="font-semibold text-gray-700">Firefox:</p>
                <ol class="list-decimal list-inside text-sm text-gray-600 ml-4">
                    <li>Click the padlock icon <i class="fas fa-lock text-gray-400"></i> in the address bar</li>
                    <li>Set "Location" to "Allow"</li>
                    <li>Refresh the page and try again</li>
                </ol>
            </div>
            <div>
                <p class="font-semibold text-gray-700">Safari:</p>
                <ol class="list-decimal list-inside text-sm text-gray-600 ml-4">
                    <li>Go to Settings > Privacy > Location Services</li>
                    <li>Enable location for this website</li>
                    <li>Refresh the page and try again</li>
                </ol>
            </div>
        </div>
        <button onclick="closeLocationModal()" 
                class="mt-4 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg">
            Got it, thanks!
        </button>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const ROOM_PRIMARY_COLOR = '{{ \App\Models\Setting::get("primary_color", "#4F46E5") }}';
const razorpayKey = '{{ \App\Models\Setting::get("razorpay_key", "") }}';

// Leaflet Map Initialization
let leafletMap = null;
let leafletMarker = null;

function updateLocation(lat, lng, addressText) {
    document.getElementById('latitude').value = lat.toFixed(7);
    document.getElementById('longitude').value = lng.toFixed(7);

    if (addressText) {
        document.getElementById('location_address').value = addressText;
        document.getElementById('full-address-text').textContent = addressText;
    } else {
        // Reverse geocoding via Nominatim
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(r => r.json())
            .then(data => {
                if (data && data.display_name) {
                    document.getElementById('location_address').value = data.display_name;
                    document.getElementById('full-address-text').textContent = data.display_name;
                    const addr = data.address || {};
                    const city = addr.city || addr.town || addr.village || addr.county || '';
                    const state = addr.state || '';
                    if (city) {
                        document.getElementById('cityInput').value = city;
                        document.getElementById('city-text').textContent = city;
                    }
                    if (state) {
                        document.getElementById('stateInput').value = state;
                        document.getElementById('state-text').textContent = state;
                    }
                }
            })
            .catch(() => {});
    }
}

function initOwnerLeafletMap() {
    const mapEl = document.getElementById('map');
    if (!mapEl) return;

    mapEl.style.height = '380px';
    mapEl.style.minHeight = '380px';
    mapEl.style.display = 'block';

    if (typeof L === 'undefined') {
        setTimeout(initOwnerLeafletMap, 150);
        return;
    }

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    let initialLat = parseFloat(latInput?.value) || 22.7196;
    let initialLng = parseFloat(lngInput?.value) || 75.8577;
    const hasExistingCoords = Boolean(latInput?.value && lngInput?.value);

    if (!leafletMap) {
        leafletMap = L.map('map').setView([initialLat, initialLng], hasExistingCoords ? 15 : 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(leafletMap);

        leafletMarker = L.marker([initialLat, initialLng], { draggable: true }).addTo(leafletMap);

        leafletMarker.on('dragend', () => {
            const pos = leafletMarker.getLatLng();
            updateLocation(pos.lat, pos.lng);
        });

        leafletMap.on('click', (e) => {
            leafletMarker.setLatLng(e.latlng);
            updateLocation(e.latlng.lat, e.latlng.lng);
        });

        // Search Input handler
        const searchInput = document.getElementById('locationSearch');
        if (searchInput) {
            const doSearch = () => {
                const q = searchInput.value.trim();
                if (!q) return;
                fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(q)}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.length > 0) {
                            const lat = parseFloat(data[0].lat);
                            const lon = parseFloat(data[0].lon);
                            leafletMap.setView([lat, lon], 15);
                            leafletMarker.setLatLng([lat, lon]);
                            updateLocation(lat, lon, data[0].display_name);
                            toastr.success('Location found and marker updated!');
                        } else {
                            toastr.warning('Location not found. Try searching with city name.');
                        }
                    })
                    .catch(() => toastr.error('Search failed. Please click directly on the map.'));
            };

            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    doSearch();
                }
            });
        }

        // GPS Locate Me Button
        const locateBtn = document.getElementById('getCurrentLocationBtn');
        if (locateBtn) {
            locateBtn.addEventListener('click', () => {
                if (navigator.geolocation) {
                    const orig = locateBtn.innerHTML;
                    locateBtn.disabled = true;
                    locateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Locating...';

                    navigator.geolocation.getCurrentPosition((pos) => {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        leafletMap.setView([lat, lng], 16);
                        leafletMarker.setLatLng([lat, lng]);
                        updateLocation(lat, lng);
                        locateBtn.disabled = false;
                        locateBtn.innerHTML = orig;
                        toastr.success('Current GPS location pinned!');
                    }, () => {
                        locateBtn.disabled = false;
                        locateBtn.innerHTML = orig;
                        toastr.warning('Could not detect location. Please allow browser location access.');
                    });
                } else {
                    toastr.error('Geolocation is not supported by your browser.');
                }
            });
        }
    }

    setTimeout(() => {
        if (leafletMap) leafletMap.invalidateSize();
    }, 200);
}

document.addEventListener('DOMContentLoaded', initOwnerLeafletMap);

// Landmark Tag Logic
const landmarkInput = document.getElementById('landmark-input');
const landmarkContainer = document.getElementById('landmark-container');

if (landmarkInput) {
    landmarkInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const value = this.value.trim();
            if (value && value.length > 0) {
                addLandmarkTag(value);
                this.value = '';
            }
        }
    });
}

function addLandmarkTag(text) {
    const tag = document.createElement('div');
    tag.className = 'font-bold px-4 py-2 rounded-xl flex items-center gap-2 text-sm shadow-sm border animate-in fade-in zoom-in duration-300';
    tag.style.background = 'var(--dark-primary, #0f1d32)';
    tag.style.color = 'var(--accent-gold, #d4af6a)';
    tag.style.borderColor = 'var(--dark-primary, #0f1d32)';
    const label = document.createElement('span');
    label.textContent = text;
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'hover:text-red-500 transition-colors';
    remove.setAttribute('aria-label', 'Remove landmark');
    remove.innerHTML = '<i class="fas fa-times"></i>';
    remove.addEventListener('click', () => tag.remove());
    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'landmarks[]';
    hidden.value = text;
    tag.append(label, remove, hidden);
    landmarkContainer.insertBefore(tag, landmarkInput);
}

// Media Handling
function handlePhotosUpload(event) {
    const files = event.target.files;
    const preview = document.getElementById('photosPreview');
    preview.innerHTML = '';
    preview.classList.remove('hidden');
    
    if (files.length > 5) {
        toastr.warning('Please select up to 5 photos only');
        event.target.value = '';
        return;
    }

    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'relative aspect-square rounded-2xl overflow-hidden border-2 border-white shadow-sm';
            div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            preview.appendChild(div);
        }
        reader.readAsDataURL(file);
    });
}

function handleVideoUpload(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('videoPreview');
    
    if (file) {
        if (file.size > 20 * 1024 * 1024) {
            toastr.error('Video size must be less than 20MB');
            event.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}

// Form Submission
function showRoomFormErrors(form, payload, fallback) {
    const messages = payload?.errors
        ? Object.values(payload.errors).flat().filter(Boolean)
        : [];

    window.renderFormErrors?.(form, payload?.errors || {});

    if (messages.length) {
        messages.forEach(message => toastr.error(message, 'Please check the form'));
        return messages[0];
    }

    return payload?.message || fallback;
}

document.getElementById('editRoomForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = this.querySelector('button[type="submit"]');

    // Auto-tag current landmark input if not empty
    const lInput = document.getElementById('landmark-input');
    if (lInput && lInput.value.trim()) {
        const val = lInput.value.trim();
        addLandmarkTag(val);
        lInput.value = '';
    }

    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    
    if (!latitude || !longitude) {
        toastr.error('Please select a location on the map or use your current location');
        return;
    }
    
    const formData = new FormData(this);
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
    
    try {
        const response = await fetch('{{ $updateRoute ?? route("owner.rooms.update", $room->id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({ message: 'Failed to update room' }));
            const requestError = new Error(showRoomFormErrors(this, errorData, 'Failed to update property'));
            requestError.alreadyShown = Boolean(errorData?.errors && Object.keys(errorData.errors).length);
            throw requestError;
        }
        
        const data = await response.json();
        
        if (data.success) {
            toastr.success(data.message || 'Property updated successfully!');
            setTimeout(() => {
                window.location.href = data.redirect_url || '{{ $redirectRoute ?? route("owner.rooms") }}';
            }, 1500);
        } else {
            showRoomFormErrors(this, data, 'Failed to update room');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error:', error);
        if (!error.alreadyShown) {
            toastr.error(error.message || 'Something went wrong. Please try again.');
        }
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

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

bindLiveBadge('editRentInput', 'editRentBadge', '/ month');
bindLiveBadge('editPriceInput', 'editPriceBadge', 'Total Sale Price');
bindLiveBadge('editOwnerTokenInput', 'editOwnerTokenBadge', '');

// Purpose Radio Toggle
document.querySelectorAll('.edit-purpose-radio').forEach(function(r) {
    r.addEventListener('change', function() {
        const isSell = (this.value === 'sell');
        const rentSec = document.getElementById('editRentSection');
        const sellSec = document.getElementById('editSellSection');
        const tenantGrp = document.getElementById('editTenantGroup');

        if (rentSec) rentSec.classList.toggle('hidden', isSell);
        if (sellSec) sellSec.classList.toggle('hidden', !isSell);
        if (tenantGrp) tenantGrp.classList.toggle('hidden', isSell);

        document.querySelectorAll('.edit-purpose-card').forEach(function(card) {
            const radio = card.querySelector('.edit-purpose-radio');
            if (radio && radio.checked) {
                card.className = isSell 
                    ? 'edit-purpose-card flex items-center gap-2.5 p-3 rounded-2xl border-2 border-emerald-600 bg-emerald-50/50 text-emerald-900 font-black cursor-pointer transition'
                    : 'edit-purpose-card flex items-center gap-2.5 p-3 rounded-2xl border-2 border-indigo-600 bg-indigo-50/50 text-indigo-900 font-black cursor-pointer transition';
            } else {
                card.className = 'edit-purpose-card flex items-center gap-2.5 p-3 rounded-2xl border-2 border-slate-200 bg-white text-slate-700 font-bold cursor-pointer transition';
            }
        });
    });
});

function toggleBrokerFee(type) {
    const container = document.getElementById('broker_fee_container');
    const input = document.getElementById('broker_fee');
    if (!container || !input) return;
    if (type === 'broker') {
        container.classList.remove('hidden');
        input.required = true;
    } else {
        container.classList.add('hidden');
        input.required = false;
        input.value = 0;
    }
}

// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
});
</script>
@endpush
@endsection
