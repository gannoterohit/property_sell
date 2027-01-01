@extends('layouts.owner')

@section('title', 'My Properties - ' . \App\Models\Setting::get('website_name', 'RoomRental'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-rooms.css') }}?v={{ filemtime(public_path('css/owner-rooms.css')) }}">
@endpush

@section('owner-content')
<div class="owner-rooms-content w-full px-4 sm:px-5 lg:px-6">
            @php
                $currentStatus = request('status', 'all');
                $statTiles = [
                    ['All properties', 'all', '', 'fa-layer-group'],
                    ['Live / Active', 'active', 'active', 'fa-circle-check'],
                    ['Pending Review', 'pending', 'pending', 'fa-clock'],
                    ['Rejected', 'rejected', 'rejected', 'fa-circle-xmark'],
                    ['Rented / Sold', 'booked', 'booked', 'fa-key'],
                ];
                $activeLabel = collect($statTiles)->firstWhere(1, $currentStatus)[0] ?? 'All properties';
            @endphp

            {{-- Executive Portfolio Header --}}
            <div class="owner-portfolio-header">
                <div>
                    <p class="owner-portfolio-eyebrow"><i class="fas fa-building"></i> Portfolio Management</p>
                    <h2 class="owner-portfolio-title">My Properties</h2>
                    <p class="owner-portfolio-sub">Monitor approvals, update pricing, and manage availability across all listings.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('owner.rooms.drafts') }}" class="owner-btn-view inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold">
                        <i class="fas fa-folder-open" style="color: var(--accent-gold, #D4AF6A);"></i> My Drafts
                    </a>
                    @if(\App\Models\Setting::areNewListingsEnabled())
                        <a href="{{ route('owner.rooms.create') }}" class="owner-empty-cta inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold">
                            <i class="fas fa-plus"></i> Add Property
                        </a>
                    @endif
                </div>
            </div>

            <div class="owner-room-stats">
                @foreach($statTiles as $item)
                    <a href="{{ route('owner.rooms', $item[2] ? ['status' => $item[2]] : []) }}" class="owner-room-stat flex items-start justify-between gap-2 transition {{ $currentStatus === $item[1] ? 'is-active' : '' }}">
                        <div>
                            <p class="owner-room-stat-title text-xs font-semibold">{{ $item[0] }}</p>
                            <p class="owner-room-stat-num mt-1.5 text-2xl font-extrabold">{{ $roomCounts[$item[1]] ?? 0 }}</p>
                        </div>
                        <span class="owner-room-stat-badge"><i class="fas {{ $item[3] }}"></i></span>
                    </a>
                @endforeach
            </div>

            <section class="owner-listing-section">
                <div class="owner-listing-toolbar">
                    <div class="flex items-center gap-2.5">
                        <span class="owner-toolbar-dot"></span>
                        <h3 class="text-sm font-extrabold" style="color: var(--dark-primary, #0F1D32);">{{ $activeLabel }}</h3>
                        <span class="owner-toolbar-count">{{ $myRooms->total() }} {{ Str::plural('property', $myRooms->total()) }}</span>
                    </div>
                    @if($currentStatus !== 'all')
                        <a href="{{ route('owner.rooms') }}" class="text-xs font-bold underline" style="color: var(--dark-primary, #0F1D32);">Show all properties</a>
                    @endif
                </div>
            @if($myRooms->count())
                <div class="owner-room-grid">
                    @foreach($myRooms as $room)
                        <article class="owner-room-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition">
                            <div class="owner-room-media relative">
                                <div class="owner-room-placeholder"><i class="fas fa-house text-3xl"></i></div>
                                @if($room->photo_url)
                                     <img src="{{ $room->photo_url }}" alt="{{ $room->title }}" width="400" height="300" loading="lazy" onerror="this.style.display='none'">
                                @endif
                                @if($room->listing_status === 'pending')
                                    <span class="absolute right-3 top-3 z-10 inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 px-2.5 py-1 text-[10px] font-extrabold uppercase shadow-sm">
                                        <i class="fa-solid fa-clock"></i> Pending Review
                                    </span>
                                @elseif($room->listing_status === 'rejected')
                                    <span class="absolute right-3 top-3 z-10 inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 text-rose-800 px-2.5 py-1 text-[10px] font-extrabold uppercase shadow-sm">
                                        <i class="fa-solid fa-circle-exclamation"></i> Rejected
                                    </span>
                                @elseif(in_array($room->status, ['booked', 'rented', 'sold', 'under_offer'], true))
                                    <span class="absolute right-3 top-3 z-10 inline-flex items-center gap-1 rounded-full bg-slate-100 border border-slate-300 text-slate-700 px-2.5 py-1 text-[10px] font-extrabold uppercase shadow-sm">
                                        <i class="fa-solid fa-lock"></i> {{ $room->inventoryStatusLabel() }}
                                    </span>
                                @else
                                    <span class="absolute right-3 top-3 z-10 inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-2.5 py-1 text-[10px] font-extrabold uppercase shadow-sm">
                                        <i class="fa-solid fa-circle-check"></i> Live
                                    </span>
                                @endif
                            </div>
                            <div class="p-5">
                                @if($room->listing_status === 'rejected')
                                    <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50/80 p-3 text-[11px] text-rose-900">
                                        <div class="font-bold flex items-center gap-1 text-rose-800">
                                            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i> Listing Rejected by Admin
                                        </div>
                                        @if($room->rejectionReasons && $room->rejectionReasons->count() > 0)
                                            <ul class="mt-1 list-disc list-inside space-y-0.5 text-[10px] text-rose-700">
                                                @foreach($room->rejectionReasons as $reason)
                                                    <li>{{ $reason->reason }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        @if($room->moderation_note)
                                            <p class="mt-1 text-[10px] text-rose-700 italic">"{{ $room->moderation_note }}"</p>
                                        @endif
                                        <div class="mt-1.5 text-[10px] font-semibold text-rose-800">Please click <strong>Edit</strong> below to fix the details and resubmit.</div>
                                    </div>
                                @endif
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0"><h2 class="truncate font-bold text-slate-950">{{ $room->title }}</h2><p class="mt-1 truncate text-xs text-slate-500"><i class="fas fa-location-dot mr-1 text-rose-400"></i>{{ $room->city }}{{ $room->state ? ', '.$room->state : '' }}</p></div>
                                    @if($room->isForSell())
                                        <p class="shrink-0 text-sm font-extrabold text-emerald-700"><i class="fas fa-tag text-xs mr-0.5"></i>{{ $room->displayPrice() }}<span class="block text-right text-[10px] font-medium text-slate-400">sale price</span></p>
                                    @else
                                        <p class="shrink-0 text-sm font-extrabold text-slate-950">&#8377;{{ number_format($room->rent) }}<span class="block text-right text-[10px] font-medium text-slate-400">per month</span></p>
                                    @endif
                                </div>
                                <div class="mt-5 grid grid-cols-2 gap-3">
                                    <a href="{{ route('owner.rooms.show', $room) }}" class="owner-btn-view flex items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-bold"><i class="fas fa-eye"></i>View</a>
                                    <a href="{{ route('owner.rooms.edit', $room) }}" class="owner-btn-edit flex items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-bold"><i class="fas fa-pen"></i>Edit</a>
                                </div>
                                <button type="button"
                                        data-share-title="{{ $room->title }}"
                                        data-share-price="{{ $room->displayPrice() }}"
                                        data-share-purpose="{{ $room->purpose ?? 'rent' }}"
                                        data-share-deposit="{{ $room->deposit ? number_format($room->deposit) : '' }}"
                                        data-share-location="{{ $room->displayAddress() }}"
                                        data-share-amenities="{{ is_array($room->amenities) ? implode(', ', array_slice($room->amenities, 0, 5)) : '' }}"
                                        data-share-furnishing="{{ ucfirst(str_replace('_', ' ', $room->furnishing_type ?? 'Semi-Furnished')) }}"
                                        data-share-type="{{ $room->roomTypeLabel() !== 'N/A' ? $room->roomTypeLabel() : ($room->isForSell() ? 'Property for Sale' : 'Flat/Room') }}"
                                        data-share-agency="{{ Auth::user()->name }}"
                                        data-share-phone="{{ Auth::user()->phone }}"
                                        data-share-link="{{ route('rooms.show', $room->slug ?: $room->id) }}"
                                        onclick="shareBrochureFromBtn(this)"
                                        class="mt-2.5 flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50/70 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition"
                                        title="1-Click WhatsApp Client Brochure">
                                    <i class="fa-brands fa-whatsapp text-emerald-600"></i> Share on WhatsApp
                                </button>
                                @if($room->status === 'active')
                                    @if($room->isForSell())
                                        <button type="button" onclick="markRoomRented({{ $room->id }}, 'sold')" class="owner-btn-rented mt-3 flex w-full items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-extrabold transition"><i class="fas fa-tag"></i>Mark as Sold</button>
                                    @else
                                        <button type="button" onclick="markRoomRented({{ $room->id }}, 'rented')" class="owner-btn-rented mt-3 flex w-full items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-extrabold transition"><i class="fas fa-key"></i>Mark as Rented</button>
                                    @endif
                                @elseif(in_array($room->status, ['booked', 'rented', 'sold', 'under_offer'], true))
                                    <button type="button" onclick="makeRoomAvailable({{ $room->id }})" class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 py-2.5 text-xs font-bold text-white hover:bg-emerald-700"><i class="fas fa-rotate"></i>Make Available</button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="owner-empty-box rounded-2xl border bg-white px-6 py-16 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl" style="background: var(--bg-primary, #F6F3EC); border: 1px solid var(--border-subtle, #E4DDD0); color: var(--accent-gold, #D4AF6A);">
                        <i class="fas fa-house-circle-xmark text-2xl"></i>
                    </span>
                    <h2 class="mt-4 text-lg font-bold" style="color: var(--dark-primary, #0F1D32);">No properties listed yet</h2>
                    <p class="mt-2 text-sm text-slate-500">Add your first property and start receiving enquiries.</p>
                    @if(\App\Models\Setting::areNewListingsEnabled())
                        <a href="{{ route('owner.rooms.create') }}" class="owner-empty-cta mt-5 inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-bold"><i class="fas fa-plus"></i>Add Your First Property</a>
                    @else
                        <p class="mt-4 inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold" style="background: var(--bg-primary, #F6F3EC); color: var(--dark-primary, #0F1D32); border: 1px solid var(--border-subtle, #E4DDD0);"><i class="fas fa-pause-circle" style="color: var(--accent-gold, #D4AF6A);"></i>New property submissions are currently paused.</p>
                    @endif
                </div>
            @endif
        @if($myRooms->hasPages())<div class="mt-8">{{ $myRooms->links() }}</div>@endif
    </section>
</div>

@push('scripts')
<script>
const ownerRoomCsrf = '{{ csrf_token() }}';
const ownerRazorpayKey = '{{ \App\Models\Setting::get("razorpay_key", "") }}';
const listingFeeEnabled = @json(filter_var(\App\Models\Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN));

async function ownerRoomPost(url, payload = {}) {
    const response = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': ownerRoomCsrf, 'Accept': 'application/json' }, body: JSON.stringify(payload) });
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
        const data = await ownerRoomPost(`{{ route('owner.rooms.markBooked', ':room') }}`.replace(':room', roomId)); 
        await Swal.fire(`Property marked as ${label}`, data.message, 'success'); 
        location.reload(); 
    } catch (error) { 
        Swal.fire('Could not update property', error.message, 'error'); 
    }
}

async function makeRoomAvailable(roomId) {
    try {
        if (!listingFeeEnabled) {
            const confirmation = await Swal.fire({ title: 'Make property available?', text: 'The listing fee is currently disabled, so no payment or plan credit will be used.', icon: 'question', showCancelButton: true, confirmButtonText: 'Make available', confirmButtonColor: '#2b6b4b' });
            if (!confirmation.isConfirmed) return;
            const data = await ownerRoomPost(`{{ route('owner.rooms.markAvailable', ':room') }}`.replace(':room', roomId), { payment_method: 'free' });
            await Swal.fire('Property available', data.message || 'Your property is visible to property seekers again.', 'success');
            location.reload();
            return;
        }
        const data = await ownerRoomPost(`{{ route('owner.rooms.markAvailable', ':room') }}`.replace(':room', roomId), { payment_method: 'online' });
        if (data.payment_id) return startAvailabilityPayment(data.payment_id, data.amount, roomId);
        await Swal.fire('Property available', data.message || 'Your property is visible to users again.', 'success');
        location.reload();
    } catch (error) {
        Swal.fire('Could not publish property', error.message, 'error');
    }
}

async function startAvailabilityPayment(paymentId, amount, roomId) {
    try {
        const RazorpayClient = await loadRazorpaySDK();
        const order = await ownerRoomPost('{{ route('razorpay.createOrder') }}', { payment_id: paymentId });
        if (!order.success || !order.order_id) throw new Error(order.message || 'Payment order could not be created');
        new RazorpayClient({ key: ownerRazorpayKey, amount: order.amount * 100, currency: 'INR', name: '{{ \App\Models\Setting::get("website_name", "RoomRental") }}', description: 'Property listing activation', order_id: order.order_id,
            handler: async function (response) {
                try {
                    const verified = await ownerRoomPost('{{ route('razorpay.verify') }}', { razorpay_payment_id: response.razorpay_payment_id, razorpay_order_id: response.razorpay_order_id || order.order_id, razorpay_signature: response.razorpay_signature, payment_id: paymentId, type: 'listing', reference_id: roomId });
                    if (verified.status !== 'success') throw new Error(verified.message || 'Payment verification failed');
                    await Swal.fire('Payment successful', 'Property is available to users again.', 'success'); location.reload();
                } catch (error) { Swal.fire('Verification failed', error.message, 'error'); }
            }, prefill: { name: '{{ Auth::user()->name }}', email: '{{ Auth::user()->email }}' }, theme: { color: '#4f46e5' }
        }).open();
    } catch (error) { Swal.fire('Payment could not start', error.message, 'error'); }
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
    var agency = btn.getAttribute('data-share-agency') || @json(Auth::user()->name);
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
