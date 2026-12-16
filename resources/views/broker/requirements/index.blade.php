@extends('layouts.broker')

@section('title', 'B2B Broker Network & Demands')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-rooms.css') }}">
<style>
    .b2b-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        transition: all 0.2s ease-in-out;
        position: relative;
        overflow: hidden;
    }
    .b2b-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        transform: translateY(-2px);
    }
    .b2b-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 4px;
        background: #6366f1;
    }
    .b2b-card.purpose-buy::before {
        background: #8b5cf6;
    }
    .b2b-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.2rem 0.6rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
</style>
@endpush

@section('broker-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                    <i class="fas fa-handshake mr-1"></i> B2B Co-Brokering Network
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    Active Feed
                </span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Client Requirements & Demands</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Connect with local brokers who have verified tenants/buyers ready. Match your inventory and close deals 2x faster with 50:50 commission sharing.</p>
        </div>
        <div class="flex items-center gap-2.5">
            @if(Auth::user()->isBrokerApproved())
                <button type="button" onclick="openRequirementModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 transition shadow-sm">
                    <i class="fas fa-plus"></i> Post Client Requirement
                </button>
            @else
                <button type="button" onclick="alert('Aapka broker account abhi verification me pending hai. Admin approval ke baad aap B2B network par requirement post kar sakte hain.');" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs bg-slate-200 text-slate-500 border border-slate-300 cursor-not-allowed">
                    <i class="fas fa-lock"></i> Post Requirement (Locked)
                </button>
            @endif
        </div>
    </div>

    {{-- Stat Tiles --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 my-6">
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 text-base">
                <i class="fas fa-comments-dollar"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Open Demands</p>
                <p class="text-xl font-extrabold text-slate-900 leading-none mt-1">{{ $stats['total_open'] }}</p>
            </div>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 text-base">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">My Active Posts</p>
                <p class="text-xl font-extrabold text-slate-900 leading-none mt-1">{{ $stats['my_active'] }}</p>
            </div>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 text-base">
                <i class="fas fa-city"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Covered Cities</p>
                <p class="text-xl font-extrabold text-slate-900 leading-none mt-1">{{ $stats['cities_count'] }}</p>
            </div>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 text-base">
                <i class="fas fa-handshake-angle"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Collaboration Model</p>
                <p class="text-sm font-black text-amber-900 leading-none mt-1.5">50:50 Broker Split</p>
            </div>
        </div>
    </div>

    {{-- Tabs & Filters Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            {{-- Tabs --}}
            <div class="flex items-center gap-2 border-b lg:border-b-0 border-slate-100 pb-3 lg:pb-0">
                <a href="{{ route('agent.requirements.index', array_merge(request()->except('tab', 'page'), ['tab' => 'all'])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $tab === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    All Network Demands ({{ $stats['total_open'] }})
                </a>
                <a href="{{ route('agent.requirements.index', array_merge(request()->except('tab', 'page'), ['tab' => 'my'])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $tab === 'my' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    My Demands ({{ $stats['my_total'] }})
                </a>
            </div>

            {{-- Search & Filter Form --}}
            <form action="{{ route('agent.requirements.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="hidden" name="tab" value="{{ $tab }}">
                
                @php
                    $reqRentEnabled = \App\Models\Setting::isRentEnabled();
                    $reqSellEnabled = \App\Models\Setting::isSellEnabled();
                @endphp

                @if($reqRentEnabled && $reqSellEnabled)
                {{-- Purpose --}}
                <select name="purpose" onchange="this.form.submit()" class="h-9 px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                    <option value="">All Types (Rent/Buy)</option>
                    <option value="rent" {{ request('purpose') === 'rent' ? 'selected' : '' }}>For Rent</option>
                    <option value="sell" {{ request('purpose') === 'sell' ? 'selected' : '' }}>For Buy / Sale</option>
                </select>
                @elseif($reqRentEnabled)
                    <input type="hidden" name="purpose" value="rent">
                @elseif($reqSellEnabled)
                    <input type="hidden" name="purpose" value="sell">
                @endif

                {{-- Property Type --}}
                <select name="property_type" onchange="this.form.submit()" class="h-9 px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                    <option value="">All Configurations</option>
                    <option value="1bhk" {{ request('property_type') === '1bhk' ? 'selected' : '' }}>1 BHK</option>
                    <option value="2bhk" {{ request('property_type') === '2bhk' ? 'selected' : '' }}>2 BHK</option>
                    <option value="3bhk" {{ request('property_type') === '3bhk' ? 'selected' : '' }}>3 BHK</option>
                    <option value="4bhk_plus" {{ request('property_type') === '4bhk_plus' ? 'selected' : '' }}>4+ BHK / Villa</option>
                    <option value="commercial_shop" {{ request('property_type') === 'commercial_shop' ? 'selected' : '' }}>Commercial Shop</option>
                    <option value="office_space" {{ request('property_type') === 'office_space' ? 'selected' : '' }}>Office Space</option>
                    <option value="plot" {{ request('property_type') === 'plot' ? 'selected' : '' }}>Plot / Land</option>
                </select>

                {{-- City Search --}}
                <input type="text" name="city" value="{{ request('city') }}" placeholder="Filter City (e.g. Indore)" class="h-9 px-3 text-xs font-medium rounded-lg border border-slate-200 bg-slate-50 text-slate-700 w-36">

                {{-- Search Keyword --}}
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search locality / area..." class="h-9 px-3 text-xs font-medium rounded-lg border border-slate-200 bg-slate-50 text-slate-700 w-44">

                <button type="submit" class="h-9 px-3.5 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-slate-800 transition">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                @if(request()->hasAny(['purpose', 'property_type', 'city', 'search']))
                    <a href="{{ route('agent.requirements.index', ['tab' => $tab]) }}" class="h-9 px-2.5 flex items-center text-xs text-rose-600 font-bold hover:underline" title="Clear Filters">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Requirements Feed Grid --}}
    @if($requirements->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($requirements as $item)
                @php
                    $isMine = ($item->user_id === Auth::id());
                    $brokerUser = $item->user;
                @endphp
                <div class="b2b-card {{ $item->purpose === 'buy' ? 'purpose-buy' : 'purpose-rent' }} p-5 flex flex-col justify-between">
                    {{-- Card Top: Purpose & Commission --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="b2b-badge {{ $item->purpose === 'buy' ? 'bg-purple-100 text-purple-800' : 'bg-indigo-100 text-indigo-800' }}">
                                <i class="fas {{ $item->purpose === 'buy' ? 'fa-tag' : 'fa-key' }}"></i>
                                {{ $item->purpose === 'buy' ? 'SEEKING TO BUY' : 'LOOKING TO RENT' }}
                            </span>
                            <span class="b2b-badge bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px]">
                                <i class="fas fa-handshake"></i> {{ $item->displayCommission() }}
                            </span>
                        </div>

                        {{-- Property Title & Locality --}}
                        <h2 class="text-base font-extrabold text-slate-900 leading-snug">
                            {{ $item->displayPropertyType() }} in {{ $item->locality }}
                        </h2>
                        <p class="text-xs text-slate-500 font-medium flex items-center gap-1.5 mt-1">
                            <i class="fas fa-location-dot text-rose-500 text-[11px]"></i>
                            <span>{{ $item->locality }}, {{ $item->city }}</span>
                        </p>

                        {{-- Budget & Key Badges --}}
                        <div class="mt-3.5 p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Client Budget</span>
                                <span class="text-sm font-black text-indigo-900">{{ $item->displayBudget() }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Move-in</span>
                                <span class="text-xs font-bold text-slate-700">{{ $item->displayPossession() }}</span>
                            </div>
                        </div>

                        {{-- Tenant Type / Preferences --}}
                        @if($item->tenant_type)
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs text-slate-600">
                                <i class="fas fa-users text-slate-400 text-[11px]"></i>
                                <span class="font-semibold">Profile:</span>
                                <span>{{ ucfirst($item->tenant_type) }}</span>
                            </div>
                        @endif

                        {{-- Specific notes / requirement description --}}
                        @if($item->description)
                            <p class="mt-2.5 text-xs text-slate-600 line-clamp-3 bg-white p-2.5 rounded-lg border border-slate-100 italic">
                                "{{ $item->description }}"
                            </p>
                        @endif
                    </div>

                    {{-- Card Footer: Broker Info & Action Buttons --}}
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 font-extrabold flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($brokerUser?->agency_name ?: ($brokerUser?->name ?: 'B'), 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate leading-tight">
                                        {{ $brokerUser?->agency_name ?: $brokerUser?->name }}
                                    </p>
                                    <span class="text-[10px] text-slate-400 font-medium">
                                        {{ $item->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                            @if($isMine)
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">
                                    Your Post
                                </span>
                            @else
                                <span class="text-[11px] font-bold text-emerald-600 flex items-center gap-1">
                                    <i class="fas fa-circle-check text-[10px]"></i> Verified
                                </span>
                            @endif
                        </div>

                        {{-- Action Buttons --}}
                        @if(!$isMine)
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ $item->whatsappUrl() }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                    <i class="fab fa-whatsapp text-emerald-600 text-sm"></i> WhatsApp
                                </a>
                                @php
                                    $callPhone = $item->phone ?: ($item->whatsapp ?: ($brokerUser?->phone ?? ''));
                                @endphp
                                @if($callPhone)
                                    <a href="tel:{{ $callPhone }}"
                                       class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition">
                                        <i class="fas fa-phone text-slate-500 text-xs"></i> Call
                                    </a>
                                @else
                                    <button disabled class="px-3 py-2 rounded-xl text-xs font-medium text-slate-400 bg-slate-50 border border-slate-200 cursor-not-allowed">
                                        No Phone
                                    </button>
                                @endif
                            </div>
                        @else
                            {{-- Owner Actions --}}
                            <div class="flex items-center gap-2">
                                @if($item->status === 'open')
                                    <form action="{{ route('agent.requirements.status', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Mark this requirement as fulfilled / deal closed?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="fulfilled">
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-3 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition">
                                            <i class="fas fa-check-circle"></i> Mark Fulfilled
                                        </button>
                                    </form>
                                @else
                                    <span class="flex-1 text-center py-1.5 px-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-500">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                                <form action="{{ route('agent.requirements.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this requirement?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl text-xs text-rose-600 hover:bg-rose-50 border border-rose-200 transition" title="Delete requirement">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $requirements->links() }}
        </div>
    @else
        <div class="text-center py-16 px-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-2xl mb-4">
                <i class="fas fa-handshake-slash"></i>
            </div>
            <h2 class="text-lg font-bold text-slate-800">No client demands found in this view</h2>
            <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">
                {{ $tab === 'my' ? 'You have not posted any client requirements yet.' : 'Try adjusting your city/budget filters, or be the first to post a client demand!' }}
            </p>
            @if(Auth::user()->isBrokerApproved())
                <button type="button" onclick="openRequirementModal()" class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-sm">
                    <i class="fas fa-plus"></i> Post Client Requirement
                </button>
            @endif
        </div>
    @endif
</div>

{{-- Post Requirement Modal --}}
<div id="postRequirementModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full max-h-[90vh] flex flex-col my-auto overflow-hidden animate-in fade-in zoom-in-95 duration-200">
        {{-- Modal Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-handshake text-indigo-600"></i> Post Client Requirement
                </h3>
                <p class="text-xs text-slate-500">Share your client's search with other local brokers to collaborate.</p>
            </div>
            <button type="button" onclick="closeRequirementModal()" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-sm transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Modal Form --}}
        <form action="{{ route('agent.requirements.store') }}" method="POST" class="overflow-y-auto p-6 space-y-4">
            @csrf

            @if($reqRentEnabled && $reqSellEnabled)
            {{-- Purpose Selection --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Requirement Purpose <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-2.5">
                    <label class="flex items-center justify-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-indigo-50/50 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-900 font-bold text-xs transition">
                        <input type="radio" name="purpose" value="rent" checked class="accent-indigo-600">
                        <span><i class="fas fa-key mr-1 text-indigo-600"></i> For Rent / Lease</span>
                    </label>
                    <label class="flex items-center justify-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-indigo-50/50 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-900 font-bold text-xs transition">
                        <input type="radio" name="purpose" value="buy" class="accent-indigo-600">
                        <span><i class="fas fa-tag mr-1 text-purple-600"></i> For Purchase / Buy</span>
                    </label>
                </div>
            </div>
            @elseif($reqRentEnabled)
                <input type="hidden" name="purpose" value="rent">
            @elseif($reqSellEnabled)
                <input type="hidden" name="purpose" value="buy">
            @endif

            {{-- Property Type & Configuration --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Configuration / Type <span class="text-rose-500">*</span></label>
                    <select name="property_type" required class="w-full h-11 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="1rk">1 RK / Single Room</option>
                        <option value="1bhk">1 BHK Flat</option>
                        <option value="2bhk" selected>2 BHK Flat</option>
                        <option value="3bhk">3 BHK Flat</option>
                        <option value="4bhk_plus">4+ BHK / Penthouse / Villa</option>
                        <option value="independent_house">Independent House</option>
                        <option value="commercial_shop">Commercial Shop</option>
                        <option value="office_space">Office Space</option>
                        <option value="plot">Plot / Land</option>
                        <option value="warehouse">Godown / Warehouse</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tenant / Buyer Profile</label>
                    <select name="tenant_type" class="w-full h-11 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="family">Family</option>
                        <option value="bachelors">Bachelors / Working Professionals</option>
                        <option value="company_lease">Corporate / Company Lease</option>
                        <option value="any">Any Genuine Client</option>
                    </select>
                </div>
            </div>

            {{-- Location --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">City <span class="text-rose-500">*</span></label>
                    <input type="text" name="city" required value="{{ Auth::user()->agency_city ?: (Auth::user()->city ?: 'Indore') }}" placeholder="e.g. Indore"
                           class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Locality / Preferred Areas <span class="text-rose-500">*</span></label>
                    <input type="text" name="locality" required placeholder="e.g. Vijay Nagar, Scheme 54, Super Corridor"
                           class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- Budget --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Min Budget (₹) (Optional)</label>
                    <input type="number" name="budget_min" min="0" step="500" placeholder="e.g. 15000"
                           class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Budget (₹) <span class="text-rose-500">*</span></label>
                    <input type="number" name="budget_max" required min="1" step="500" placeholder="e.g. 20000"
                           class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- Possession & Commission Sharing --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Possession Timeline</label>
                    <select name="possession_timeline" class="w-full h-11 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="immediate" selected>Immediate Move-in (0-7 days)</option>
                        <option value="within_15_days">Within 15 Days</option>
                        <option value="within_month">Within 30 Days</option>
                        <option value="flexible">Flexible Timeline</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Commission Split Term</label>
                    <select name="commission_split" class="w-full h-11 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="50_50" selected>50:50 Commission Share (Standard)</option>
                        <option value="standard">Standard Local Terms</option>
                        <option value="negotiable">Open for Negotiation</option>
                    </select>
                </div>
            </div>

            {{-- WhatsApp Contact --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Your WhatsApp Number (for instant broker messages)</label>
                <input type="tel" name="whatsapp" value="{{ Auth::user()->phone }}" placeholder="10-digit mobile / WhatsApp number"
                       class="w-full h-11 rounded-xl border border-slate-200 px-3.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- Detailed Notes --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Client Specific Needs / Requirements</label>
                <textarea name="description" rows="3" placeholder="e.g. Client is a Senior Manager at TCS. Needs high-floor flat with lift, covered car parking and piped gas. Vegetarian family preferred."
                          class="w-full rounded-xl border border-slate-200 p-3 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            {{-- Modal Submit Footer --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeRequirementModal()" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 transition shadow-sm flex items-center gap-1.5">
                    <i class="fas fa-paper-plane text-xs"></i> Post to Network
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openRequirementModal() {
        document.getElementById('postRequirementModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeRequirementModal() {
        document.getElementById('postRequirementModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    // Close on backdrop click
    document.getElementById('postRequirementModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRequirementModal();
        }
    });
</script>
@endpush
@endsection
