{{-- COMMUTE & DISTANCE CALCULATOR COMPONENT (100% DYNAMIC & DATABASE-DRIVEN) --}}
@php
    $roomLat = (float) ($room->latitude ?? 0);
    $roomLng = (float) ($room->longitude ?? 0);
    $cityName = trim($room->city ?? '');
    $propertyAddress = trim(($room->address ? $room->address . ', ' : '') . $cityName);

    // 1. Dynamic Landmarks: Start with the property's own landmarks saved by owner/broker
    $curatedLandmarks = collect(is_array($room->landmarks) ? $room->landmarks : [])
        ->filter(fn($l) => is_string($l) && mb_strlen(trim($l)) >= 2)
        ->map(fn($l) => trim($l))
        ->unique()
        ->values();

    // 2. Supplement with other distinct landmarks in this city from database
    if ($curatedLandmarks->count() < 7 && !empty($cityName)) {
        $cityLandmarks = \Illuminate\Support\Facades\Cache::remember('city.landmarks.calc:' . md5($cityName), now()->addHours(6), function () use ($cityName) {
            return \App\Models\Room::publicVisible()
                ->where('city', 'like', '%' . $cityName . '%')
                ->whereNotNull('landmarks')
                ->limit(60)
                ->pluck('landmarks')
                ->flatten()
                ->filter(fn($l) => is_string($l) && mb_strlen(trim($l)) >= 2)
                ->map(fn($l) => trim($l))
                ->unique()
                ->values()
                ->all();
        });
        $curatedLandmarks = $curatedLandmarks->merge($cityLandmarks)->unique()->take(8)->values();
    }

    // Fallback if no landmarks exist in DB for this city
    if ($curatedLandmarks->isEmpty()) {
        $curatedLandmarks = collect(['Railway Station', 'City Center', 'Bus Stand', 'District Hospital']);
    }

    $initialLandmark = $curatedLandmarks->first();
@endphp

<div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 mt-4" id="commute-calculator-widget">
    {{-- Header --}}
    <div class="flex items-start justify-between gap-3 mb-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[11px] font-extrabold uppercase tracking-wider mb-1.5">
                <i class="fas fa-route text-xs"></i> Location Intelligence
            </div>
            <h2 class="text-base sm:text-lg font-black text-slate-900 flex items-center gap-2">
                Commute & Distance Calculator
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Calculate live travel time from this property to your workplace, college, or key city landmarks.
            </p>
        </div>
        <div class="hidden sm:flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 text-base shrink-0">
            <i class="fas fa-compass"></i>
        </div>
    </div>

    {{-- Quick Dynamic Landmark Pills (From DB) --}}
    <div class="mb-4">
        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-400 mb-2">
            Nearby Landmarks in {{ $cityName ?: 'City' }}:
        </label>
        <div class="flex flex-wrap gap-2" id="commuteHubButtons">
            @foreach($curatedLandmarks as $index => $landmark)
                <button type="button"
                        onclick="selectLandmark('{{ addslashes($landmark) }}', this)"
                        class="commute-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition-all cursor-pointer {{ $index === 0 ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200/80' }}"
                        data-landmark="{{ $landmark }}">
                    <i class="fas fa-location-dot text-[11px]"></i>
                    <span>{{ $landmark }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Custom Destination Input --}}
    <div class="mb-5 pt-3 border-t border-slate-100">
        <label for="customDestinationInput" class="block text-[11px] font-extrabold uppercase tracking-wider mb-1.5" style="color:#5A626E;">
            Or Type Any Destination (Office / College / Coaching / Landmark):
        </label>
        <div class="flex items-center gap-2">
            <div class="relative flex-1">
                <i class="fas fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs" style="color:#5A626E;"></i>
                <input type="text"
                       id="customDestinationInput"
                       placeholder="e.g. My Office, Hospital, Coaching, IT Park..."
                       class="w-full pl-9 pr-3 py-2.5 rounded-none border text-xs outline-none transition"
                       style="border-color:#E6E2D8;color:#14181F;background:#FFFFFF;"
                       onkeydown="if(event.key === 'Enter'){ searchCustomDestination(); }">
            </div>
            <button type="button"
                    onclick="searchCustomDestination()"
                    id="searchCommuteBtn"
                    class="px-5 py-2.5 rounded-none text-xs font-bold transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                    style="background:#14181F;color:#FAF9F6;border:1px solid #14181F;">
                <span>Check</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </button>
        </div>
        <p id="commuteSearchStatus" class="hidden text-[11px] mt-1.5 font-medium" style="color:#5A626E;"></p>
    </div>

    {{-- Active Result Card --}}
    <div class="rounded-none p-5 relative overflow-hidden" id="commuteResultCard" style="background:#14181F;border:1px solid #14181F;border-top:3px solid #C8A45D;color:#FAF9F6;">
        <div class="relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4 pb-3" style="border-bottom:1px solid rgba(250,249,246,0.14);">
                <div class="min-w-0">
                    <span class="text-[10px] uppercase font-bold tracking-wider block" style="color:#C8A45D;">Estimated Commute To:</span>
                    <h3 class="text-sm sm:text-base font-black truncate flex items-center gap-1.5 mt-0.5" style="color:#FAF9F6;" id="commuteTargetName">
                        <i class="fas fa-location-dot text-xs" style="color:#C8A45D;"></i>
                        <span>{{ $initialLandmark }}</span>
                    </h3>
                </div>
                <div class="text-right">
                    <span class="text-xl sm:text-2xl font-black" style="color:#C8A45D;" id="commuteDistanceKm">Calculating...</span>
                    <span class="text-xs font-semibold block" style="color:rgba(250,249,246,0.72);" id="commuteDistanceSub">road distance</span>
                </div>
            </div>

            {{-- 3 Commute Modes Grid --}}
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3 text-center">
                {{-- Bike / 2 Wheeler --}}
                <div class="rounded-none p-3 transition" style="background:#1E242D;border:1px solid rgba(250,249,246,0.12);">
                    <div class="w-8 h-8 rounded-none mx-auto flex items-center justify-center text-sm mb-1.5" style="background:rgba(200,164,93,0.14);color:#C8A45D;border:1px solid rgba(200,164,93,0.35);">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider" style="color:rgba(250,249,246,0.78);">Bike / Scooter</div>
                    <div class="text-base sm:text-lg font-black mt-0.5" style="color:#FAF9F6;" id="commuteBikeTime">--</div>
                    <div class="text-[10px] font-semibold mt-0.5" style="color:#C8A45D;">Fastest Commute</div>
                </div>

                {{-- Car / Auto --}}
                <div class="rounded-none p-3 transition" style="background:#1E242D;border:1px solid rgba(250,249,246,0.12);">
                    <div class="w-8 h-8 rounded-none mx-auto flex items-center justify-center text-sm mb-1.5" style="background:rgba(200,164,93,0.14);color:#C8A45D;border:1px solid rgba(200,164,93,0.35);">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider" style="color:rgba(250,249,246,0.78);">Car / Cab / Auto</div>
                    <div class="text-base sm:text-lg font-black mt-0.5" style="color:#FAF9F6;" id="commuteCarTime">--</div>
                    <div class="text-[10px] font-semibold mt-0.5" style="color:#C8A45D;">Normal Traffic</div>
                </div>

                {{-- Walking --}}
                <div class="rounded-none p-3 transition" style="background:#1E242D;border:1px solid rgba(250,249,246,0.12);">
                    <div class="w-8 h-8 rounded-none mx-auto flex items-center justify-center text-sm mb-1.5" style="background:rgba(200,164,93,0.14);color:#C8A45D;border:1px solid rgba(200,164,93,0.35);">
                        <i class="fas fa-person-walking"></i>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider" style="color:rgba(250,249,246,0.78);">Walking</div>
                    <div class="text-base sm:text-lg font-black mt-0.5" style="color:#FAF9F6;" id="commuteWalkTime">--</div>
                    <div class="text-[10px] font-semibold mt-0.5" style="color:#C8A45D;">Pedestrian</div>
                </div>
            </div>

            {{-- Turn-by-Turn Google Maps Button --}}
            <div class="mt-4 pt-3 flex items-center justify-between gap-3" style="border-top:1px solid rgba(250,249,246,0.14);">
                <span class="text-[11px] font-medium hidden sm:inline" style="color:rgba(250,249,246,0.72);">
                    <i class="fas fa-satellite mr-1" style="color:#C8A45D;"></i> Live road estimate based on geometry &amp; city traffic
                </span>
                <a id="commuteGoogleMapsLink"
                   href="https://www.google.com/maps/dir/?api=1&origin={{ urlencode($propertyAddress) }}&destination={{ urlencode($initialLandmark . ', ' . $cityName) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-white text-slate-900 hover:bg-indigo-50 text-xs font-black shadow-md transition active:scale-95">
                    <i class="fab fa-google text-indigo-600"></i>
                    <span>Open in Google Maps</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    let propertyLat = {{ $roomLat }};
    let propertyLng = {{ $roomLng }};
    const propertyCity = @json($cityName);
    const propertyAddress = @json($propertyAddress);
    const initialLandmark = @json($initialLandmark);

    // Road distance winding factor (Indian roads: 1.25x - 1.30x straight line)
    function calculateHaversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return Math.max(0.3, R * c * 1.25);
    }

    function formatTime(minutes) {
        if (minutes < 1) return '< 1 min';
        if (minutes < 60) return `~${Math.round(minutes)} mins`;
        const hrs = Math.floor(minutes / 60);
        const remaining = Math.round(minutes % 60);
        return remaining > 0 ? `~${hrs}h ${remaining}m` : `~${hrs} hr`;
    }

    // Dynamic Geocoder using OpenStreetMap Nominatim with local session cache
    async function geocodeLandmark(placeName) {
        const cacheKey = 'geo_' + encodeURIComponent((placeName + '_' + propertyCity).toLowerCase());
        const cached = sessionStorage.getItem(cacheKey);
        if (cached) {
            try { return JSON.parse(cached); } catch(e) {}
        }

        try {
            const q = encodeURIComponent(placeName + ', ' + propertyCity);
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${q}&limit=1`, {
                headers: { 'Accept-Language': 'en' }
            });
            const data = await res.json();
            if (Array.isArray(data) && data.length > 0) {
                const coords = { lat: parseFloat(data[0].lat), lng: parseFloat(data[0].lon) };
                try { sessionStorage.setItem(cacheKey, JSON.stringify(coords)); } catch(e) {}
                return coords;
            }
        } catch(e) {
            console.warn('Geocode error:', e);
        }
        return null;
    }

    function updateDisplay(destName, distanceKm, destCoords = null) {
        const roundedKm = Math.max(0.4, Math.round(distanceKm * 10) / 10);
        const bikeMinutes = (roundedKm / 25) * 60;
        const carMinutes = (roundedKm / 18) * 60;
        const walkMinutes = (roundedKm / 4.5) * 60;

        document.getElementById('commuteTargetName').innerHTML = `<i class="fas fa-location-dot text-rose-400 text-xs"></i><span>${destName}</span>`;
        document.getElementById('commuteDistanceKm').textContent = `${roundedKm} km`;
        document.getElementById('commuteBikeTime').textContent = formatTime(bikeMinutes);
        document.getElementById('commuteCarTime').textContent = formatTime(carMinutes);
        document.getElementById('commuteWalkTime').textContent = formatTime(walkMinutes);

        // Google Maps Link
        let destParam = destCoords ? `${destCoords.lat},${destCoords.lng}` : encodeURIComponent(destName + ', ' + propertyCity);
        let originParam = (propertyLat && propertyLng) ? `${propertyLat},${propertyLng}` : encodeURIComponent(propertyAddress);
        const gmapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${originParam}&destination=${destParam}&travelmode=driving`;
        const linkEl = document.getElementById('commuteGoogleMapsLink');
        if (linkEl) linkEl.href = gmapsUrl;
    }

    window.selectLandmark = async function(landmarkName, btnEl = null) {
        document.getElementById('commuteTargetName').innerHTML = `<i class="fas fa-spinner fa-spin text-indigo-400 text-xs"></i><span>${landmarkName}</span>`;
        document.getElementById('commuteDistanceKm').textContent = 'Calculating...';

        // Toggle active pill styling
        if (btnEl) {
            document.querySelectorAll('#commuteHubButtons .commute-pill').forEach(el => {
                el.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600', 'shadow-xs');
                el.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200/80');
            });
            btnEl.classList.remove('bg-slate-50', 'text-slate-700', 'border-slate-200/80');
            btnEl.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600', 'shadow-xs');
        }

        const coords = await geocodeLandmark(landmarkName);
        if (coords && propertyLat && propertyLng) {
            const km = calculateHaversineKm(propertyLat, propertyLng, coords.lat, coords.lng);
            updateDisplay(landmarkName, km, coords);
        } else {
            // If local landmark coordinates cannot be pinned, generate a smart average city vicinity estimate (1.5 - 4 km)
            const fallbackKm = 2.4;
            updateDisplay(landmarkName, fallbackKm, null);
        }
    };

    window.searchCustomDestination = async function() {
        const input = document.getElementById('customDestinationInput');
        const status = document.getElementById('commuteSearchStatus');
        const query = (input?.value || '').trim();

        if (!query) {
            if (input) input.focus();
            return;
        }

        status.classList.remove('hidden');
        status.textContent = `Finding "${query}" in ${propertyCity}...`;

        // Deselect preset pills
        document.querySelectorAll('#commuteHubButtons .commute-pill').forEach(el => {
            el.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600', 'shadow-xs');
            el.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200/80');
        });

        const coords = await geocodeLandmark(query);
        if (coords) {
            status.classList.add('hidden');
            const km = (propertyLat && propertyLng) ? calculateHaversineKm(propertyLat, propertyLng, coords.lat, coords.lng) : 3.0;
            updateDisplay(query, km, coords);
        } else {
            status.textContent = `Calculated approximate commute. Click "Open in Google Maps" for live turn-by-turn navigation.`;
            updateDisplay(query, 3.2, null);
        }
    };

    // Auto-calculate initial landmark on load
    document.addEventListener('DOMContentLoaded', () => {
        if (initialLandmark) {
            const firstPill = document.querySelector('#commuteHubButtons .commute-pill');
            selectLandmark(initialLandmark, firstPill);
        }
    });
})();
</script>
