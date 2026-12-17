@extends('layouts.broker')

@section('title', 'My Properties')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-rooms.css') }}">
@endpush

@section('broker-content')
<div class="owner-rooms-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Page Header --}}
    <div class="agent-page-header">
        <div>
            <h2 class="agent-page-header-title">Your Properties</h2>
            <p class="agent-page-header-sub">Manage your listings, pricing, and availability.</p>
        </div>
        @if(\App\Models\Setting::areNewListingsEnabled())
            @if(Auth::user()->isBrokerApproved())
                <a href="{{ route('agent.rooms.create') }}" class="agent-page-header-action">
                    <i class="fas fa-plus"></i> Add Property
                </a>
            @else
                <button type="button" onclick="alert('Aapka broker account abhi verification me pending hai. Admin approval milne ke baad hi aap nayi property add kar sakte hain.');" class="agent-page-header-action opacity-60 cursor-not-allowed bg-slate-200 text-slate-600 border border-slate-300 hover:bg-slate-200 shadow-none" title="Account Pending Approval">
                    <i class="fas fa-lock"></i> Add Property (Locked)
                </button>
            @endif
        @endif
    </div>

    {{-- Stat Tiles --}}
    @php
        $curListingStatus = request('listing_status');
        $curStatus = request('status');
    @endphp
    <div class="owner-room-stats">
        @foreach([
            ['all',       $roomCounts['all'],    'All Properties', 'fa-building',     'stat-indigo',  route('agent.properties'), !$curListingStatus && !$curStatus],
            ['active',    $roomCounts['active'], 'Live / Active',  'fa-circle-check', 'stat-emerald', route('agent.properties', ['status' => 'active', 'listing_status' => 'approved']), $curStatus === 'active' && $curListingStatus === 'approved'],
            ['pending',   $roomCounts['pending'],'Pending Review', 'fa-clock',        'stat-amber',   route('agent.properties', ['listing_status' => 'pending']), $curListingStatus === 'pending'],
            ['rejected',  $roomCounts['rejected'],'Rejected',      'fa-circle-exclamation', 'stat-rose', route('agent.properties', ['listing_status' => 'rejected']), $curListingStatus === 'rejected'],
            ['booked',    $roomCounts['booked'], 'Rented / Sold',  'fa-key',          'stat-purple',  route('agent.properties', ['status' => 'booked']), $curStatus === 'booked'],
        ] as [$key, $count, $label, $icon, $color, $url, $isActive])
            <a href="{{ $url }}" class="owner-room-stat block transition hover:border-slate-300 {{ $isActive ? 'ring-2 ring-indigo-600 bg-indigo-50/30' : '' }}">
                <div class="owner-room-stat-row">
                    <i class="fas {{ $icon }} owner-room-stat-icon {{ $color }}"></i>
                    <span class="owner-room-stat-label">{{ $label }}</span>
                </div>
                <div class="owner-room-stat-value">{{ $count ?? 0 }}</div>
            </a>
        @endforeach
    </div>

    {{-- Listing Grid --}}
    <section class="owner-listing-section">
        <div class="owner-listing-heading">
            <div>
                <h2 class="owner-listing-title">All Listings</h2>
                <p class="owner-listing-sub">Click Edit to update details, pricing or availability.</p>
            </div>
            <span class="owner-listing-count">
                {{ $properties->total() }} {{ Str::plural('property', $properties->total()) }}
            </span>
        </div>

        @if($properties->count())
            <div class="owner-room-grid">
                @foreach($properties as $property)
                    <article class="owner-room-card">
                        <div class="owner-room-media">
                            <div class="owner-room-placeholder"><i class="fas fa-house"></i></div>
                            @if($property->photo_url)
                                <img src="{{ $property->photo_url }}" alt="{{ $property->title }}" width="400" height="300" loading="lazy" onerror="this.style.display='none'">
                            @endif
                            @if($property->isForSell())
                                <span class="owner-room-status-badge" style="left: 12px; right: auto; background: #7c3aed; color: #ffffff; font-weight: 800; font-size: 10px; letter-spacing: 0.5px;">
                                    FOR SALE
                                </span>
                            @endif
                            @if($property->listing_status === 'pending')
                                <span class="owner-room-status-badge badge-pending">
                                    <span class="badge-dot"></span>Pending Review
                                </span>
                            @elseif($property->listing_status === 'rejected')
                                <span class="owner-room-status-badge" style="background:#ffe4e6; color:#9f1239; border:1px solid #fecdd3;">
                                    <span class="badge-dot" style="background:#e11d48;"></span>Rejected
                                </span>
                            @elseif($property->status === 'booked')
                                <span class="owner-room-status-badge badge-booked">
                                    <span class="badge-dot"></span>{{ $property->isForSell() ? 'Sold' : 'Rented' }}
                                </span>
                            @else
                                <span class="owner-room-status-badge badge-active">
                                    <span class="badge-dot"></span>Live
                                </span>
                            @endif
                        </div>
                        <div class="owner-room-body">
                            @if($property->listing_status === 'rejected')
                                <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50/80 p-3 text-[11px] text-rose-900">
                                    <div class="font-bold flex items-center gap-1 text-rose-800">
                                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i> Rejected by Admin
                                    </div>
                                    @if($property->rejectionReasons && $property->rejectionReasons->count() > 0)
                                        <ul class="mt-1 list-disc list-inside space-y-0.5 text-[10px] text-rose-700">
                                            @foreach($property->rejectionReasons as $reason)
                                                <li>{{ $reason->reason }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    @if($property->moderation_note)
                                        <p class="mt-1 text-[10px] text-rose-700 italic">"{{ $property->moderation_note }}"</p>
                                    @endif
                                    <div class="mt-1 text-[10px] font-semibold text-rose-800">Click <strong>Edit</strong> to fix details and resubmit.</div>
                                </div>
                            @endif
                            <div class="owner-room-meta">
                                <div style="min-width:0">
                                    <p class="owner-room-name">{{ $property->title }}</p>
                                    <p class="owner-room-loc"><i class="fas fa-location-dot"></i>{{ $property->city }}{{ $property->state ? ', '.$property->state : '' }}</p>
                                </div>
                                <div class="owner-room-price">
                                    <span class="owner-room-price-amt">{{ $property->displayPrice() }}</span>
                                    <span class="owner-room-price-unit">{{ $property->isForSell() ? 'Total Price' : 'per month' }}</span>
                                </div>
                            </div>

                            @if($property->expires_at)
                                @php
                                    $daysRemaining = $property->expiresInDays();
                                @endphp
                                <div class="mt-2 text-xs">
                                    @if($daysRemaining < 0)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-rose-50 px-2 py-0.5 font-bold text-rose-700">
                                            <i class="fas fa-circle-exclamation text-[10px]"></i> Expired {{ abs($daysRemaining) }}d ago
                                        </span>
                                    @elseif($daysRemaining <= 7)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 font-bold text-amber-700">
                                            <i class="fas fa-triangle-exclamation text-[10px]"></i> Expires in {{ $daysRemaining }} day{{ $daysRemaining == 1 ? '' : 's' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] text-slate-400">
                                            <i class="fas fa-calendar-check text-[10px]"></i> Active till {{ $property->expires_at->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                            <div class="owner-room-actions">
                                <a href="{{ route('agent.rooms.show', $property) }}" class="owner-room-btn owner-room-btn-outline" title="Preview listing">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('agent.rooms.edit', $property) }}" class="owner-room-btn owner-room-btn-indigo" title="Edit details">
                                    <i class="fas fa-pen"></i> Edit
                                </a>
                                @if(\App\Models\Setting::areNewListingsEnabled())
                                    <form action="{{ route('agent.rooms.duplicate', $property) }}" method="POST" class="inline" onsubmit="return confirm('Duplicate this listing? A fresh copy will be created so you can quickly change the floor/unit number and rent.');">
                                        @csrf
                                        <button type="submit" class="owner-room-btn owner-room-btn-outline hover:text-indigo-600 hover:border-indigo-300" title="1-Click Duplicate: Clone for another floor/unit in the same building">
                                            <i class="fas fa-clone text-indigo-500"></i> Duplicate
                                        </button>
                                    </form>
                                @endif
                                <button type="button" 
                                        data-share-title="{{ $property->title }}"
                                        data-share-price="{{ $property->displayPrice() }}"
                                        data-share-purpose="{{ $property->purpose ?? 'rent' }}"
                                        data-share-deposit="{{ $property->deposit ? number_format($property->deposit) : '' }}"
                                        data-share-location="{{ $property->displayAddress() }}"
                                        data-share-amenities="{{ is_array($property->amenities) ? implode(', ', array_slice($property->amenities, 0, 5)) : '' }}"
                                        data-share-furnishing="{{ ucfirst(str_replace('_', ' ', $property->furnishing_type ?? 'Semi-Furnished')) }}"
                                        data-share-type="{{ $property->roomTypeLabel() !== 'N/A' ? $property->roomTypeLabel() : ($property->isForSell() ? 'Property for Sale' : 'Flat/Room') }}"
                                        data-share-agency="{{ Auth::user()->agency_name ?: Auth::user()->name }}"
                                        data-share-phone="{{ Auth::user()->phone }}"
                                        data-share-link="{{ route('rooms.show', $property->slug ?: $property->id) }}"
                                        onclick="shareBrochureFromBtn(this)" 
                                        class="owner-room-btn owner-room-btn-outline hover:text-emerald-700 hover:border-emerald-300" 
                                        style="color: #059669; border-color: #a7f3d0;" 
                                        title="1-Click WhatsApp Client Brochure">
                                    <i class="fa-brands fa-whatsapp text-emerald-600"></i> Share
                                </button>
                                @if($property->status === 'active')
                                    <button type="button" onclick="markRoomRented({{ $property->id }}, '{{ $property->isForSell() ? 'sold' : 'rented' }}')" class="owner-room-btn owner-room-btn-rose owner-room-btn-full">
                                        <i class="fas fa-key"></i> Mark as {{ $property->isForSell() ? 'Sold' : 'Rented' }}
                                    </button>
                                @elseif($property->status === 'booked')
                                    <button type="button" onclick="makeRoomAvailable({{ $property->id }})" class="owner-room-btn owner-room-btn-green owner-room-btn-full">
                                        <i class="fas fa-rotate"></i> Make Available
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="agent-empty-state">
                <i class="fas fa-house-circle-xmark"></i>
                <h2>No properties listed yet</h2>
                <p>Add your first property and start receiving enquiries from clients.</p>
                @if(\App\Models\Setting::areNewListingsEnabled() && Auth::user()->isBrokerApproved())
                    <a href="{{ route('agent.rooms.create') }}" class="agent-empty-btn">
                        <i class="fas fa-plus"></i> Add Your First Property
                    </a>
                @elseif(\App\Models\Setting::areNewListingsEnabled())
                    <button type="button" onclick="alert('Aapka broker account abhi verification me pending hai. Admin approval ke baad hi aap property create kar sakte hain.');" class="agent-empty-btn opacity-60 cursor-not-allowed bg-slate-200 text-slate-600 border border-slate-300 hover:bg-slate-200 shadow-none" title="Account Pending Approval">
                        <i class="fas fa-lock"></i> Add Property (Account Pending Approval)
                    </button>
                @else
                    <p class="text-sm text-slate-500">New property submissions are currently paused.</p>
                @endif
            </div>
        @endif

        @if($properties->hasPages())
            <div style="margin-top:2rem">{{ $properties->links() }}</div>
        @endif
    </section>
</div>

@push('scripts')
<script>
const agentRoomCsrf = '{{ csrf_token() }}';
async function agentRoomPost(url, payload = {}) {
    const response = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': agentRoomCsrf, 'Accept': 'application/json' }, body: JSON.stringify(payload) });
    const data = await response.json().catch(() => ({ success: false, message: 'Invalid server response' }));
    if (!response.ok) throw new Error(data.message || 'Request failed');
    return data;
}
async function markRoomRented(roomId, actionType = 'rented') {
    const isSold = (actionType === 'sold');
    const label = isSold ? 'sold' : 'rented';
    const result = await Swal.fire({ 
        title: `Mark property as ${label}?`, 
        text: 'This property will stop appearing to property seekers.', 
        icon: 'warning', 
        showCancelButton: true, 
        confirmButtonText: `Yes, mark ${label}`, 
        confirmButtonColor: '#e11d48' 
    });
    if (!result.isConfirmed) return;
    try { 
        const data = await agentRoomPost(`{{ route('agent.rooms.markBooked', ':room') }}`.replace(':room', roomId)); 
        await Swal.fire(`Property marked as ${label}`, data.message, 'success'); 
        location.reload(); 
    } catch (error) { 
        Swal.fire('Could not update property', error.message, 'error'); 
    }
}
async function makeRoomAvailable(roomId) {
    const confirmation = await Swal.fire({
        title: 'Make property available?',
        text: 'This will use 1 listing credit from your plan and make the property live again.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Make Available (1 Credit)',
        confirmButtonColor: '#059669'
    });
    if (!confirmation.isConfirmed) return;
    try {
        const data = await agentRoomPost(`{{ route('agent.rooms.markAvailable', ':room') }}`.replace(':room', roomId));
        await Swal.fire('Property Available!', data.message || 'Your property is now live and visible to property seekers.', 'success');
        location.reload();
    } catch (error) {
        Swal.fire({
            title: 'Credits Required',
            text: error.message || 'You have 0 listing credits remaining. Please buy more credits to activate this property.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Buy Listing Credits',
            confirmButtonColor: '#4f46e5'
        }).then((res) => {
            if (res.isConfirmed) {
                window.location.href = '{{ route("agent.plans") }}';
            }
        });
    }
}
function shareBrochureFromBtn(btn) {
    if (!btn) return;
    var title = btn.getAttribute('data-share-title') || 'Property';
    var price = btn.getAttribute('data-share-price') || '0';
    var purpose = btn.getAttribute('data-share-purpose') || 'rent';
    var deposit = btn.getAttribute('data-share-deposit') || '';
    var location = btn.getAttribute('data-share-location') || '';
    var amenities = btn.getAttribute('data-share-amenities') || '';
    var furnishing = btn.getAttribute('data-share-furnishing') || 'Semi-Furnished';
    var type = btn.getAttribute('data-share-type') || 'Property';
    var agency = btn.getAttribute('data-share-agency') || @json(Auth::user()->agency_name ?: Auth::user()->name);
    var phone = btn.getAttribute('data-share-phone') || @json(Auth::user()->phone);
    var link = btn.getAttribute('data-share-link') || window.location.href;

    var isSell = (purpose === 'sell');
    var priceLine = isSell 
        ? ("💰 *Price:* " + price + " (Total Price)\n") 
        : ("💰 *Rent:* " + price + "/mo" + (deposit ? " | *Deposit:* ₹" + deposit : "") + "\n");

    var amenitiesLine = amenities ? ("✨ *Key Amenities:* " + amenities + "\n") : "";
    var contactLine = "📞 *For Visit / Enquiries:* Contact " + agency + (phone ? " (" + phone + ")" : "") + "\n";

    var text = "🏡 *" + title + "* (" + type + ")\n" +
               (isSell ? "🏷️ *Status:* For Purchase / Sale\n" : "") +
               priceLine +
               amenitiesLine +
               (location ? "📍 *Location:* " + location + "\n" : "") +
               "🛋️ *Furnishing:* " + furnishing + "\n" +
               contactLine + "\n" +
               "🔗 *View Full Photos & Video:* \n" + link + "\n\n" +
               "_Interested? Reply to this message to schedule an immediate site visit!_";

    var waUrl = "https://wa.me/?text=" + encodeURIComponent(text);
    window.open(waUrl, '_blank');
}
</script>
@endpush
@endsection
