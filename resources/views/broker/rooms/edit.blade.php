@extends('layouts.agent')

@section('title', 'Edit Property - ' . \App\Models\Setting::get('website_name', 'RoomRental'))

@section('broker-content')
@php
    $logo = \App\Models\Setting::get('website_logo');
@endphp
<div class="owner-workspace room-editor min-h-screen bg-slate-50">
    <!-- Mobile App Header -->
    <div class="lg:hidden bg-white px-4 py-4 flex items-center justify-between sticky top-0 z-40 border-b">
        <div class="flex items-center gap-3">
            <a href="{{ route('agent.properties') }}" class="text-gray-900">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-lg font-black text-gray-900">Edit Property</h1>
        </div>
        <div class="w-8"></div>
    </div>

    <div class="owner-form-shell">
        <!-- Main Content -->
        <main class="flex-1">
            <!-- Desktop Header -->
            <div class="owner-page-header owner-form-page-header hidden lg:block bg-white border-b border-slate-200">
                <div class="max-w-6xl mx-auto flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-black uppercase tracking-wider">Agent Workspace</span>
                        </div>
                        <h1 class="font-black text-slate-950">Update Property Listing</h1>
                        <p class="text-slate-500">Update property details, pricing, brokerage terms and images.</p>
                    </div>
                    <a href="{{ route('agent.properties') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition inline-flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Back to Properties
                    </a>
                </div>
            </div>

            <div class="room-editor-content max-w-6xl mx-auto p-4 sm:p-6 lg:p-8 pb-12 lg:pb-16">
                <!-- Status Alert -->
                <div class="bg-indigo-50 border border-indigo-100 rounded-[2rem] p-6 mb-8 flex items-start gap-4">
                    <div class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center text-indigo-600 shadow-sm shrink-0">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <p class="font-bold text-indigo-900">Property Status: {{ ucfirst($room->status) }} ({{ ucfirst($room->listing_status ?? 'pending') }})</p>
                        <p class="text-sm text-indigo-700">Any price or specification updates will be saved and reviewed to maintain verification quality.</p>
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
                                    <input type="text" name="title" required value="{{ $room->title }}" placeholder="e.g. Luxury 3BHK Apartment in Indiranagar"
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
                                                 <span id="editTokenBadge" class="text-xs font-bold text-amber-600"></span>
                                             </div>
                                             <input type="number" name="booking_token_amount" id="editTokenInput" min="0" value="{{ $room->feature('booking_token_amount') }}" placeholder="e.g. 51000"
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
                                         <div>
                                             <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Property Age</label>
                                             <select name="property_age" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                 <option value="">Select Age</option>
                                                 <option value="Under 1 year" {{ $room->feature('property_age') === 'Under 1 year' ? 'selected' : '' }}>Under 1 year</option>
                                                 <option value="1-3 years" {{ $room->feature('property_age') === '1-3 years' ? 'selected' : '' }}>1-3 years</option>
                                                 <option value="3-5 years" {{ $room->feature('property_age') === '3-5 years' ? 'selected' : '' }}>3-5 years</option>
                                                 <option value="5-10 years" {{ $room->feature('property_age') === '5-10 years' ? 'selected' : '' }}>5-10 years</option>
                                                 <option value="10+ years" {{ $room->feature('property_age') === '10+ years' ? 'selected' : '' }}>10+ years</option>
                                             </select>
                                         </div>
                                     </div>
                                     <div class="grid grid-cols-2 gap-4">
                                         <div>
                                             <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Ownership Type</label>
                                             <select name="ownership_type" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                                 <option value="Freehold" {{ ($room->ownership_type ?? $room->feature('ownership_type')) === 'Freehold' ? 'selected' : '' }}>Freehold</option>
                                                 <option value="Leasehold" {{ ($room->ownership_type ?? $room->feature('ownership_type')) === 'Leasehold' ? 'selected' : '' }}>Leasehold</option>
                                                 <option value="Power of Attorney" {{ ($room->ownership_type ?? $room->feature('ownership_type')) === 'Power of Attorney' ? 'selected' : '' }}>Power of Attorney</option>
                                                 <option value="Co-Operative Society" {{ ($room->ownership_type ?? $room->feature('ownership_type')) === 'Co-Operative Society' ? 'selected' : '' }}>Co-Operative Society</option>
                                             </select>
                                         </div>
                                         <div>
                                             <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">RERA Registration ID</label>
                                             <input type="text" name="rera_id" value="{{ $room->feature('rera_id') }}" placeholder="e.g. PRM/KA/RERA/..."
                                                    class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-emerald-500 transition text-sm font-medium">
                                         </div>
                                     </div>
                                     <div class="grid grid-cols-2 gap-4">
                                         <label class="flex items-center gap-2 p-3 bg-white rounded-2xl cursor-pointer">
                                             <input type="checkbox" name="price_negotiable" value="1" {{ $room->feature('price_negotiable') ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500 h-4 w-4">
                                             <span class="text-xs font-black text-gray-700">Price Negotiable</span>
                                         </label>
                                         <label class="flex items-center gap-2 p-3 bg-white rounded-2xl cursor-pointer">
                                             <input type="checkbox" name="is_bank_loan_approved" value="1" {{ $room->feature('is_bank_loan_approved') ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500 h-4 w-4">
                                             <span class="text-xs font-black text-gray-700">Bank Loan Approved</span>
                                         </label>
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

                                @endif

                                {{-- BROKER COMMISSION / BROKERAGE --}}
                                <div class="space-y-3 pt-2 bg-indigo-50/60 p-4 rounded-2xl border border-indigo-100/80">
                                    <div class="text-xs font-black text-indigo-900 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-briefcase"></i> Brokerage & Commission Policy
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Brokerage Policy</label>
                                            <select name="brokerage_type" id="brokerageTypeSelect" class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                                <option value="standard" {{ $room->feature('brokerage_type', 'standard') === 'standard' ? 'selected' : '' }}>Standard Market Commission</option>
                                                <option value="zero" {{ $room->feature('brokerage_type') === 'zero' ? 'selected' : '' }}>Zero Brokerage from Seeker</option>
                                                <option value="fixed" {{ $room->feature('brokerage_type') === 'fixed' ? 'selected' : '' }}>Fixed Flat Amount (₹)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1" id="brokerFeeLabel">Commission Amount (₹)</label>
                                            <input type="number" name="broker_fee" id="brokerFeeInput" min="0" value="{{ $room->broker_fee ?? 0 }}" placeholder="e.g. 15000"
                                                   class="w-full px-4 py-3 bg-white border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <p id="brokerageHintText" class="text-[11px] text-indigo-700 mt-1 font-medium ml-1">Standard: 15–30 days rent or 1–2% of property sale value</p>
                                        </div>
                                    </div>
                                    <input type="hidden" name="listing_type" value="broker">
                                </div>

                                {{-- RESIDENTIAL SPECIFICATIONS --}}
                                <div id="editResidentialGroup" class="{{ ($room->isCommercial() || $room->isPlot()) ? 'hidden' : '' }} space-y-4 pt-2">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Carpet Area (sq ft)</label>
                                            <input type="number" name="carpet_area" min="0" value="{{ $room->feature('carpet_area') }}" placeholder="e.g. 850"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Super Built-up Area</label>
                                            <input type="number" name="super_builtup_area" min="0" value="{{ $room->feature('super_builtup_area') }}" placeholder="e.g. 1100"
                                                   class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-4 gap-3">
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Baths</label>
                                            <input type="number" name="bathrooms" min="0" value="{{ $room->feature('bathrooms', 1) }}"
                                                   class="w-full px-3 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Balconies</label>
                                            <input type="number" name="balconies" min="0" value="{{ $room->feature('balconies', 0) }}"
                                                   class="w-full px-3 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Floor</label>
                                            <input type="number" name="floor_no" value="{{ $room->feature('floor_no') }}" placeholder="4"
                                                   class="w-full px-3 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Total Flrs</label>
                                            <input type="number" name="total_floors" min="0" value="{{ $room->feature('total_floors') }}" placeholder="12"
                                                   class="w-full px-3 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        </div>
                                    </div>
                                </div>

                                {{-- TENANT PREFERENCES (Only for Rent) --}}
                                @if($editRentEnabled)
                                <div id="editTenantGroup" class="{{ ($room->purpose ?? 'rent') === 'sell' ? 'hidden' : '' }} grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Preferred Tenants</label>
                                        <select name="tenant_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="">-- Anyone --</option>
                                            @foreach(\App\Models\RoomOption::optionsFor('tenant_type', $room->tenant_option_id) as $option)
                                                <option value="{{ $option->id }}" {{ $room->tenant_option_id == $option->id ? 'selected' : '' }}>{{ $option->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-1 ml-1">Food Restriction</label>
                                        <select name="food_preference" class="w-full px-4 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                            <option value="No Preference" {{ $room->feature('food_preference') === 'No Preference' ? 'selected' : '' }}>No Food Restriction</option>
                                            <option value="Vegetarian Only" {{ $room->feature('food_preference') === 'Vegetarian Only' ? 'selected' : '' }}>Pure Vegetarian Only</option>
                                        </select>
                                    </div>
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
                                    <label class="block text-xs font-black text-gray-500 uppercase tracking-wider mb-3 ml-1">Property Photos (Up to 10)</label>
                                    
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
                                        <p class="text-[10px] text-gray-400 mt-2 px-1">Paste a YouTube link to show a walkthrough video.</p>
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
                                Facilities & Amenities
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

                        <!-- Location & Map Card -->
                        <div class="owner-form-wide bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                <span class="w-8 h-8 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600 text-sm">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                Property Location
                            </h3>
                            
                            <div class="space-y-6">
                                <div class="flex gap-2">
                                    <div class="relative flex-1 group">
                                        <input type="text" id="locationSearch" placeholder="Search area, colony, landmark or city on map..." 
                                               class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-slate-200 rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm font-medium">
                                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    </div>
                                    <button type="button" id="brokerSearchBtn" class="px-5 py-3.5 bg-indigo-600 text-white rounded-2xl text-xs font-bold hover:bg-indigo-700 transition cursor-pointer flex items-center gap-1.5 shrink-0">
                                        <i class="fas fa-search"></i> Search Pin
                                    </button>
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
                                </div>
                                
                                {{-- Anti-Bypass Protection Toggle --}}
                                <div class="p-3.5 rounded-2xl border border-indigo-100 bg-indigo-50/50 hover:bg-indigo-50 transition">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="hide_exact_address" value="1" {{ old('hide_exact_address', $room->hide_exact_address) ? 'checked' : '' }} class="mt-1 rounded text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                        <div>
                                            <span class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                                <i class="fas fa-user-shield text-indigo-600"></i> 🛡️ Hide Exact Flat / House Number (Anti-Bypass Protection)
                                            </span>
                                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                                Hides the flat/house number and building name from public visitors so clients cannot bypass you directly. Public will only see the locality & landmark.
                                            </p>
                                        </div>
                                    </label>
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
                                <i class="fas fa-check-circle"></i> Save Changes & Publish
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

@include('owner.rooms.partials.editor-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const ROOM_PRIMARY_COLOR = '{{ \App\Models\Setting::get("primary_color", "#4F46E5") }}';
const razorpayKey = '{{ \App\Models\Setting::get("razorpay_key", "") }}';
const googleMapsKey = '{{ trim(\App\Models\Setting::get("google_maps_api_key", "")) }}';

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

// Category Dynamic Sync
const pTypeSelect = document.getElementById('property_type_id');
const pCatSelect = document.getElementById('property_category_id');

if (pTypeSelect && pCatSelect) {
    pTypeSelect.addEventListener('change', async function() {
        const typeId = this.value;
        pCatSelect.innerHTML = '<option value="">Loading categories...</option>';
        if (!typeId) {
            pCatSelect.innerHTML = '<option value="">Select category</option>';
            return;
        }
        try {
            const res = await fetch(`/api/property-types/${typeId}/categories`);
            if (res.ok) {
                const cats = await res.json();
                pCatSelect.innerHTML = '<option value="">Select category</option>';
                cats.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = c.name;
                    pCatSelect.appendChild(opt);
                });
            } else {
                pCatSelect.innerHTML = '<option value="">Select category</option>';
            }
        } catch (e) {
            pCatSelect.innerHTML = '<option value="">Select category</option>';
        }
    });
}

// Media Handling
function handlePhotosUpload(event) {
    const files = event.target.files;
    const preview = document.getElementById('photosPreview');
    preview.innerHTML = '';
    preview.classList.remove('hidden');
    
    if (files.length > 10) {
        toastr.warning('Please select up to 10 photos only');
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
bindLiveBadge('editTokenInput', 'editTokenBadge', '');

// Brokerage Policy live change
const bTypeSelect = document.getElementById('brokerageTypeSelect');
const bFeeInput = document.getElementById('brokerFeeInput');
const bHint = document.getElementById('brokerageHintText');
if (bTypeSelect && bFeeInput && bHint) {
    const updateBHint = () => {
        if (bTypeSelect.value === 'zero') {
            bHint.textContent = 'Seeker / Buyer will pay 0% brokerage. Deal is free for clients.';
            bFeeInput.value = 0;
            bFeeInput.placeholder = '0 (Zero Brokerage)';
        } else if (bTypeSelect.value === 'fixed') {
            bHint.textContent = 'Fixed flat fee charged from client upon agreement closing.';
            bFeeInput.placeholder = 'e.g. 10000';
        } else {
            bHint.textContent = 'Standard Indian Market Terms (15-30 days rent or 1-2% on sale).';
            bFeeInput.placeholder = '0 (Standard market terms)';
        }
    };
    bTypeSelect.addEventListener('change', updateBHint);
    updateBHint();
}

// Leaflet Map Initialization
let leafletMap = null;
let leafletMarker = null;

function updateLocation(lat, lng, addressText) {
    document.getElementById('latitude').value = Number(lat).toFixed(7);
    document.getElementById('longitude').value = Number(lng).toFixed(7);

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

function initBrokerLeafletMap() {
    const mapEl = document.getElementById('map');
    if (!mapEl) return;

    mapEl.style.height = '380px';
    mapEl.style.minHeight = '380px';
    mapEl.style.display = 'block';

    if (typeof L === 'undefined') {
        setTimeout(initBrokerLeafletMap, 150);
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
        const searchBtn = document.getElementById('brokerSearchBtn');

        const doSearch = () => {
            const q = searchInput?.value.trim();
            if (!q) return;
            const orig = searchBtn ? searchBtn.innerHTML : '';
            if (searchBtn) searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        leafletMap.setView([lat, lon], 15);
                        leafletMarker.setLatLng([lat, lon]);
                        updateLocation(lat, lon, data[0].display_name);
                        toastr && toastr.success('Location found and pinned on map!');
                    } else {
                        toastr && toastr.warning('Location not found. Try entering city name with area.');
                    }
                })
                .catch(() => toastr && toastr.error('Search failed. Please click directly on the map.'))
                .finally(() => {
                    if (searchBtn) searchBtn.innerHTML = orig;
                });
        };

        if (searchBtn) searchBtn.addEventListener('click', doSearch);
        if (searchInput) {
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
                        toastr && toastr.success('Current GPS location pinned!');
                    }, () => {
                        locateBtn.disabled = false;
                        locateBtn.innerHTML = orig;
                        toastr && toastr.warning('Could not detect location. Please allow browser location access.');
                    });
                } else {
                    toastr && toastr.error('Geolocation is not supported by your browser.');
                }
            });
        }
    }

    setTimeout(() => {
        if (leafletMap) leafletMap.invalidateSize();
    }, 200);
}

document.addEventListener('DOMContentLoaded', initBrokerLeafletMap);

// Form Submit
document.getElementById('editRoomForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';

    const formData = new FormData(this);
    try {
        const response = await fetch('{{ route("agent.rooms.update", $room->id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok && data.success) {
            toastr.success(data.message || 'Property updated successfully!');
            setTimeout(() => {
                window.location.href = data.redirect_url || '{{ route("agent.properties") }}';
            }, 1500);
        } else {
            toastr.error(data.message || 'Could not update property. Please check required fields.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (err) {
        toastr.error('Network error. Please try again.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
</script>
@endpush
@endsection
