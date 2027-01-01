@php
    $rentOn = \App\Models\Setting::isRentEnabled();
    $sellOn = \App\Models\Setting::isSellEnabled();
    $defaultShowcaseTab = $rentOn ? 'rent' : 'sell';
@endphp
@if($rentOn || $sellOn)
<section class="apna-section apna-section-soft">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">
                    Featured stays &amp; homes @if($displayCity)in {{ $displayCity }}@endif
                </h2>
                <p class="apna-subheading">Hand-verified listings with real photos, clear pricing, and zero middlemen.</p>
            </div>

            @if($rentOn && $sellOn)
            <div class="apna-seg-tabs">
                <button type="button" onclick="switchShowcaseTab('rent')" id="tabBtnRent" class="apna-seg-tab is-active">
                    For Rent <span>{{ $rentRooms->count() }}</span>
                </button>
                <button type="button" onclick="switchShowcaseTab('sell')" id="tabBtnSell" class="apna-seg-tab">
                    For Sale <span>{{ $sellRooms->count() }}</span>
                </button>
            </div>
            @else
                <a href="{{ route('rooms.index', ['purpose' => $defaultShowcaseTab]) }}" class="apna-link-more">
                    Explore all <i class="fas fa-arrow-right"></i>
                </a>
            @endif
        </div>

        @if($rentOn)
        <div id="showcaseRentPanel" class="showcase-tab-content">
            <div class="apna-prop-grid">
                @forelse($rentRooms as $room)
                    @php
                        $roomImg = $room->photo_url ?: asset('assets/images/default-room.svg');
                        $primaryLocality = is_array($room->landmarks) && !empty($room->landmarks[0])
                            ? trim((string) preg_replace('/\s*[-–]\s*\d+(\.\d+)?\s*(m|km|meter|meters|min|mins)\s*$/iu', '', $room->landmarks[0]))
                            : null;
                        $locationLine = trim(implode(', ', array_filter([$primaryLocality, $room->city ?: $displayCity])));
                        $furnishLabel = $room->furnishingOption?->label;
                        $shortFurnish = $furnishLabel ? str_replace(' Furnished', ' Furn.', $furnishLabel) : null;
                        $areaLabel = $room->area_sqft ? number_format((float) $room->area_sqft) . ' sq ft' : null;
                        $catLabel = $room->propertyCategory?->name ?: $room->propertyType?->name;
                        $specLine = implode(' · ', array_filter([$catLabel, $areaLabel, $shortFurnish]));
                    @endphp
                    <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="apna-prop-card">
                        <div class="apna-prop-media">
                            <img src="{{ $roomImg }}" alt="{{ $room->title }}" width="480" height="320" loading="lazy" decoding="async" class="loaded">
                            <div class="apna-prop-badges">
                                @if($room->is_featured)
                                    <span class="apna-badge-verified"><i class="fas fa-check-circle"></i> Verified</span>
                                @endif
                                @if($catLabel)
                                    <span class="apna-badge-type">{{ $catLabel }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="apna-prop-body">
                            <div class="apna-prop-price-row">
                                <span class="apna-prop-price">{{ $room->displayPrice() }}</span>
                                @if($room->listing_type === 'owner')
                                    <span class="apna-prop-owner-pill">Zero Brokerage</span>
                                @endif
                            </div>
                            <h3 class="apna-prop-title">{{ $room->title }}</h3>
                            @if($specLine)
                                <p class="apna-prop-inline-specs">{{ $specLine }}</p>
                            @endif
                            <p class="apna-prop-loc">
                                <span class="apna-prop-loc-text">
                                    <i class="fas fa-location-dot"></i>
                                    <span>{{ $locationLine ?: 'Verified Location' }}</span>
                                </span>
                                @if($room->latitude && $room->longitude)
                                    <span class="distance-tag apna-prop-dist hidden" data-lat="{{ $room->latitude }}" data-lng="{{ $room->longitude }}" title="Distance from your current location">
                                        <i class="fas fa-route"></i>
                                        <span class="distance-km">--</span>
                                    </span>
                                @endif
                            </p>
                            <div class="apna-prop-foot">
                                <span>{{ $room->tenantOption?->label ?: 'Direct Owner' }}</span>
                                <span class="apna-prop-foot-arrow">Explore <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="apna-empty">
                        <i class="fas fa-home"></i>
                        <p>No residential properties listed in this city yet.</p>
                    </div>
                @endforelse
            </div>

            @if(isset($commercialRentRooms) && $commercialRentRooms->isNotEmpty())
                <div class="apna-comm-block">
                    <div class="apna-section-head apna-comm-head">
                        <div>
                            <span class="apna-comm-eyebrow">Commercial Real Estate</span>
                            <h3 class="apna-comm-title">Offices &amp; retail spaces @if($displayCity)in {{ $displayCity }}@endif</h3>
                        </div>
                        <a href="{{ route('rooms.index', array_filter(['purpose' => 'rent', 'city' => $displayCity])) }}" class="apna-link-more">
                            All commercial <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    @php
                        $commCount = $commercialRentRooms->count();
                        $commGridClass = $commCount === 1 ? 'apna-comm-grid-1' : ($commCount === 2 ? 'apna-comm-grid-2' : 'apna-comm-grid-3');
                    @endphp
                    <div class="apna-prop-grid apna-comm-grid {{ $commGridClass }}">
                        @foreach($commercialRentRooms as $room)
                            @php
                                $roomImg = $room->photo_url ?: asset('assets/images/default-room.svg');
                                $primaryLocality = is_array($room->landmarks) && !empty($room->landmarks[0])
                                    ? trim((string) preg_replace('/\s*[-–]\s*\d+(\.\d+)?\s*(m|km|meter|meters|min|mins)\s*$/iu', '', $room->landmarks[0]))
                                    : null;
                                $locationLine = trim(implode(', ', array_filter([$primaryLocality, $room->city ?: $displayCity])));
                                $areaLabel = $room->area_sqft ? number_format((float) $room->area_sqft) . ' sq ft' : null;
                                $catLabel = $room->propertyCategory?->name ?: $room->propertyType?->name;
                                $shortFurnish = $room->furnishingOption?->label ? str_replace(' Furnished', ' Furn.', $room->furnishingOption->label) : null;
                                $specLine = implode(' · ', array_filter([$catLabel, $areaLabel, $shortFurnish]));
                            @endphp
                            <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="apna-prop-card">
                                <div class="apna-prop-media">
                                    <img src="{{ $roomImg }}" alt="{{ $room->title }}" width="480" height="320" loading="lazy" decoding="async" class="loaded">
                                    <div class="apna-prop-badges">
                                        <span class="apna-badge-type">{{ $room->propertyType?->name ?: 'Commercial' }}</span>
                                    </div>
                                </div>
                                <div class="apna-prop-body">
                                    <div class="apna-prop-price-row">
                                        <span class="apna-prop-price">{{ $room->displayPrice() }}</span>
                                        <span class="apna-prop-owner-pill">Commercial</span>
                                    </div>
                                    <h3 class="apna-prop-title">{{ $room->title }}</h3>
                                    @if($specLine)
                                        <p class="apna-prop-inline-specs">{{ $specLine }}</p>
                                    @endif
                                    <p class="apna-prop-loc">
                                        <span class="apna-prop-loc-text">
                                            <i class="fas fa-location-dot"></i>
                                            <span>{{ $locationLine ?: 'Verified Location' }}</span>
                                        </span>
                                        @if($room->latitude && $room->longitude)
                                            <span class="distance-tag apna-prop-dist hidden" data-lat="{{ $room->latitude }}" data-lng="{{ $room->longitude }}" title="Distance from your current location">
                                                <i class="fas fa-route"></i>
                                                <span class="distance-km">--</span>
                                            </span>
                                        @endif
                                    </p>
                                    <div class="apna-prop-foot">
                                        <span>{{ $room->tenantOption?->label ?: 'Company Lease' }}</span>
                                        <span class="apna-prop-foot-arrow">Explore <i class="fas fa-arrow-right"></i></span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        @endif

        @if($sellOn)
        <div id="showcaseSellPanel" class="showcase-tab-content {{ $defaultShowcaseTab === 'sell' ? '' : 'hidden' }}">
            <div class="apna-prop-grid">
                @forelse($sellRooms as $room)
                    @php
                        $roomImg = $room->photo_url ?: asset('assets/images/default-room.svg');
                        $primaryLocality = is_array($room->landmarks) && !empty($room->landmarks[0])
                            ? trim((string) preg_replace('/\s*[-–]\s*\d+(\.\d+)?\s*(m|km|meter|meters|min|mins)\s*$/iu', '', $room->landmarks[0]))
                            : null;
                        $locationLine = trim(implode(', ', array_filter([$primaryLocality, $room->city ?: $displayCity])));
                        $areaLabel = $room->area_sqft ? number_format((float) $room->area_sqft) . ' sq ft' : null;
                        $catLabel = $room->propertyCategory?->name ?: $room->propertyType?->name;
                    @endphp
                    <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}" class="apna-prop-card">
                        <div class="apna-prop-media">
                            <img src="{{ $roomImg }}" alt="{{ $room->title }}" width="400" height="300" loading="lazy" decoding="async" class="loaded">
                            <div class="apna-prop-badges">
                                <span class="apna-badge-sale">For Sale</span>
                                @if($catLabel)
                                    <span class="apna-badge-type">{{ $catLabel }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="apna-prop-body">
                            <div class="apna-prop-price-row">
                                <span class="apna-prop-price">{{ $room->displayPrice() }}</span>
                                <span class="apna-prop-tag">Verified Seller</span>
                            </div>

                            <h3 class="apna-prop-title">{{ $room->title }}</h3>

                            <p class="apna-prop-loc">
                                <span class="apna-prop-loc-text">
                                    <i class="fas fa-location-dot"></i>
                                    <span>{{ $locationLine ?: 'Prime Location' }}</span>
                                </span>
                                @if($room->latitude && $room->longitude)
                                    <span class="distance-tag apna-prop-dist hidden" data-lat="{{ $room->latitude }}" data-lng="{{ $room->longitude }}" title="Distance from your current location">
                                        <i class="fas fa-route"></i>
                                        <span class="distance-km">--</span>
                                    </span>
                                @endif
                            </p>

                            <div class="apna-prop-specs">
                                @if($areaLabel)
                                    <span><i class="fas fa-ruler-combined"></i> {{ $areaLabel }}</span>
                                @endif
                                <span><i class="fas fa-circle-check"></i> Freehold</span>
                                <span><i class="fas fa-house"></i> Ready to Move</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="apna-empty">
                        <i class="fas fa-building"></i>
                        <p>No properties for sale listed yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</section>
@endif

<script>
function switchShowcaseTab(tab) {
    const rentPanel = document.getElementById('showcaseRentPanel');
    const sellPanel = document.getElementById('showcaseSellPanel');
    const tabBtnRent = document.getElementById('tabBtnRent');
    const tabBtnSell = document.getElementById('tabBtnSell');
    if (!rentPanel || !sellPanel || !tabBtnRent || !tabBtnSell) return;

    if (tab === 'rent') {
        rentPanel.classList.remove('hidden');
        sellPanel.classList.add('hidden');
        tabBtnRent.classList.add('is-active');
        tabBtnSell.classList.remove('is-active');
    } else {
        rentPanel.classList.add('hidden');
        sellPanel.classList.remove('hidden');
        tabBtnSell.classList.add('is-active');
        tabBtnRent.classList.remove('is-active');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const tags = document.querySelectorAll('.apna-prop-dist[data-lat][data-lng]');
    if (!tags.length || typeof detectUserLocation !== 'function' || typeof calculateDistance !== 'function') return;

    detectUserLocation((coords) => {
        if (!coords || !coords.lat || !coords.lng) return;
        tags.forEach((tag) => {
            const roomLat = parseFloat(tag.dataset.lat);
            const roomLng = parseFloat(tag.dataset.lng);
            if (!roomLat || !roomLng) return;

            const rawDist = parseFloat(calculateDistance(coords.lat, coords.lng, roomLat, roomLng));
            if (isNaN(rawDist)) return;

            const label = rawDist < 1
                ? Math.max(50, Math.round(rawDist * 1000)) + ' m'
                : rawDist.toFixed(1) + ' km';

            const span = tag.querySelector('.distance-km');
            if (span) span.textContent = label;
            tag.classList.remove('hidden');
        });
    });
});
</script>
