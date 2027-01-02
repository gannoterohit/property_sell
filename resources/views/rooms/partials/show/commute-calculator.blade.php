{{-- COMMUTE & DISTANCE CALCULATOR COMPONENT (100% DYNAMIC & DATABASE-DRIVEN) --}}
@php
    $roomLat = (float) ($room->latitude ?? 0);
    $roomLng = (float) ($room->longitude ?? 0);
    $cityName = trim($room->city ?? '');
    $propertyAddress = trim(($room->address ? $room->address . ', ' : '') . $cityName);
    $googleMapsApiKey = \App\Models\Setting::get('google_maps_api_key');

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
        <label for="customDestinationInput" class="commute-label block text-[11px] font-extrabold uppercase tracking-wider mb-1.5">
            Or Type Any Destination (Office / College / Coaching / Landmark):
        </label>
        <div class="flex items-center gap-2">
            <div class="relative flex-1" id="commuteAutocompleteWrap">
                <i class="commute-input-icon fas fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs z-10"></i>
                <input type="text"
                       id="customDestinationInput"
                       autocomplete="off"
                       placeholder="e.g. My Office, Hospital, Coaching, Bhopal, Ujjain..."
                       class="commute-input w-full pl-9 pr-3 py-2.5 rounded-none border text-xs outline-none transition"
                       aria-autocomplete="list"
                       aria-controls="commuteSuggestionsList"
                       aria-expanded="false">
                <div id="commuteSuggestionsList"
                     role="listbox"
                     class="commute-suggestions hidden absolute left-0 right-0 top-full z-40 mt-px max-h-72 overflow-y-auto"></div>
            </div>
            <button type="button"
                    onclick="searchCustomDestination()"
                    id="searchCommuteBtn"
                    class="commute-submit-btn px-5 py-2.5 rounded-none text-xs font-bold transition flex items-center gap-1.5 shrink-0 cursor-pointer">
                <span>Check</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </button>
        </div>
        <p id="commuteSearchStatus" class="commute-status hidden text-[11px] mt-1.5 font-medium"></p>
    </div>

    {{-- Active Result Card --}}
    <div class="commute-result-card rounded-none p-5 relative overflow-hidden" id="commuteResultCard">
        <div class="relative z-10">
            <div class="commute-result-head flex flex-wrap items-center justify-between gap-2 mb-4 pb-3">
                <div class="min-w-0">
                    <span class="commute-result-eyebrow text-[10px] uppercase font-bold tracking-wider block">Estimated Commute To:</span>
                    <h3 class="commute-result-title text-sm sm:text-base font-black truncate flex items-center gap-1.5 mt-0.5" id="commuteTargetName">
                        <i class="commute-result-icon fas fa-location-dot text-xs"></i>
                        <span>{{ $initialLandmark }}</span>
                    </h3>
                </div>
                <div class="text-right">
                    <span class="commute-result-km text-xl sm:text-2xl font-black" id="commuteDistanceKm">Calculating...</span>
                    <span class="commute-result-sub text-xs font-semibold block" id="commuteDistanceSub">road distance</span>
                </div>
            </div>

            {{-- 3 Commute Modes Grid --}}
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3 text-center">
                {{-- Bike / 2 Wheeler --}}
                <div class="commute-mode-tile rounded-none p-3 transition">
                    <div class="commute-mode-icon w-8 h-8 rounded-none mx-auto flex items-center justify-center text-sm mb-1.5">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <div class="commute-mode-label text-[10px] font-bold uppercase tracking-wider">Bike / Scooter</div>
                    <div class="commute-mode-time text-base sm:text-lg font-black mt-0.5" id="commuteBikeTime">--</div>
                    <div class="commute-mode-note text-[10px] font-semibold mt-0.5">Fastest Commute</div>
                </div>

                {{-- Car / Auto --}}
                <div class="commute-mode-tile rounded-none p-3 transition">
                    <div class="commute-mode-icon w-8 h-8 rounded-none mx-auto flex items-center justify-center text-sm mb-1.5">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <div class="commute-mode-label text-[10px] font-bold uppercase tracking-wider">Car / Cab / Auto</div>
                    <div class="commute-mode-time text-base sm:text-lg font-black mt-0.5" id="commuteCarTime">--</div>
                    <div class="commute-mode-note text-[10px] font-semibold mt-0.5">Normal Traffic</div>
                </div>

                {{-- Walking --}}
                <div class="commute-mode-tile rounded-none p-3 transition">
                    <div class="commute-mode-icon w-8 h-8 rounded-none mx-auto flex items-center justify-center text-sm mb-1.5">
                        <i class="fas fa-person-walking"></i>
                    </div>
                    <div class="commute-mode-label text-[10px] font-bold uppercase tracking-wider">Walking</div>
                    <div class="commute-mode-time text-base sm:text-lg font-black mt-0.5" id="commuteWalkTime">--</div>
                    <div class="commute-mode-note text-[10px] font-semibold mt-0.5">Pedestrian</div>
                </div>
            </div>

            {{-- Turn-by-Turn Google Maps Button --}}
            <div class="commute-result-foot mt-4 pt-3 flex items-center justify-between gap-3">
                <span class="commute-result-foot-text text-[11px] font-medium hidden sm:inline">
                    <i class="commute-result-icon fas fa-satellite mr-1"></i> Live road estimate based on geometry &amp; city traffic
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
    const googleMapsApiKey = @json($googleMapsApiKey ?: '');
    let googlePlacesActive = false;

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

    // Dynamic Geocoder using Google Maps Geocoding API with local session cache
    async function geocodeLandmark(placeName, allowIndiaFallback = false) {
        const cacheKey = 'ggeo_' + encodeURIComponent((placeName + '_' + (allowIndiaFallback ? 'any' : propertyCity)).toLowerCase());
        const cached = sessionStorage.getItem(cacheKey);
        if (cached) {
            try { return JSON.parse(cached); } catch(e) {}
        }

        if (!window.ApnaGoogleMaps) return null;

        let gmaps = null;
        try {
            gmaps = await window.ApnaGoogleMaps.load();
        } catch (e) {
            return null;
        }
        const geocoder = new gmaps.Geocoder();

        const queries = [
            `${placeName}, ${propertyCity}`,
        ];
        if (allowIndiaFallback) {
            queries.push(`${placeName}, India`);
        }

        for (const rawQuery of queries) {
            try {
                const res = await new Promise((resolve) => {
                    geocoder.geocode({ address: rawQuery, componentRestrictions: { country: 'IN' } }, (results, status) => {
                        if (status === 'OK' && results && results[0]) {
                            const loc = results[0].geometry.location;
                            resolve({
                                lat: loc.lat(),
                                lng: loc.lng(),
                                label: results[0].formatted_address ? results[0].formatted_address.split(',').slice(0, 2).join(', ') : placeName
                            });
                        } else {
                            resolve(null);
                        }
                    });
                });
                if (res) {
                    try { sessionStorage.setItem(cacheKey, JSON.stringify(res)); } catch(e) {}
                    return res;
                }
            } catch(e) {
                console.warn('Geocode error:', e);
            }
        }
        return null;
    }

    function updateDisplayUnavailable(destName) {
        document.getElementById('commuteTargetName').innerHTML = `<i class="fas fa-location-dot text-xs" style="color:#C8A45D;"></i><span>${destName}</span>`;
        document.getElementById('commuteDistanceKm').textContent = '--';
        document.getElementById('commuteBikeTime').textContent = '--';
        document.getElementById('commuteCarTime').textContent = '--';
        document.getElementById('commuteWalkTime').textContent = '--';

        const originParam = (propertyLat && propertyLng) ? `${propertyLat},${propertyLng}` : encodeURIComponent(propertyAddress);
        const linkEl = document.getElementById('commuteGoogleMapsLink');
        if (linkEl) linkEl.href = `https://www.google.com/maps/dir/?api=1&origin=${originParam}&destination=${encodeURIComponent(destName)}&travelmode=driving`;
    }

    function updateDisplay(destName, distanceKm, destCoords = null) {
        const roundedKm = Math.max(0.4, Math.round(distanceKm * 10) / 10);
        // For highway / inter-city trips (> 25 km), use realistic highway speeds
        const bikeSpeed = roundedKm > 25 ? 45 : 25;
        const carSpeed = roundedKm > 25 ? 55 : 18;
        const bikeMinutes = (roundedKm / bikeSpeed) * 60;
        const carMinutes = (roundedKm / carSpeed) * 60;
        const walkMinutes = (roundedKm / 4.5) * 60;

        document.getElementById('commuteTargetName').innerHTML = `<i class="fas fa-location-dot text-xs" style="color:#C8A45D;"></i><span>${destName}</span>`;
        document.getElementById('commuteDistanceKm').textContent = `${roundedKm} km`;
        document.getElementById('commuteBikeTime').textContent = formatTime(bikeMinutes);
        document.getElementById('commuteCarTime').textContent = formatTime(carMinutes);
        document.getElementById('commuteWalkTime').textContent = roundedKm > 50 ? 'N/A' : formatTime(walkMinutes);

        // Google Maps Link
        const destParam = destCoords ? `${destCoords.lat},${destCoords.lng}` : encodeURIComponent(destName);
        const originParam = (propertyLat && propertyLng) ? `${propertyLat},${propertyLng}` : encodeURIComponent(propertyAddress);
        const gmapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${originParam}&destination=${destParam}&travelmode=driving`;
        const linkEl = document.getElementById('commuteGoogleMapsLink');
        if (linkEl) linkEl.href = gmapsUrl;
    }

    window.selectLandmark = async function(landmarkName, btnEl = null) {
        document.getElementById('commuteTargetName').innerHTML = `<i class="fas fa-spinner fa-spin text-xs" style="color:#C8A45D;"></i><span>${landmarkName}</span>`;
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

        const coords = await geocodeLandmark(landmarkName, false);
        if (coords && propertyLat && propertyLng) {
            const km = calculateHaversineKm(propertyLat, propertyLng, coords.lat, coords.lng);
            updateDisplay(landmarkName, km, coords);
        } else {
            updateDisplayUnavailable(landmarkName);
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
        status.textContent = `Finding "${query}"...`;

        // Deselect preset pills
        document.querySelectorAll('#commuteHubButtons .commute-pill').forEach(el => {
            el.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600', 'shadow-xs');
            el.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200/80');
        });

        const coords = await geocodeLandmark(query, true);
        if (coords && propertyLat && propertyLng) {
            status.classList.add('hidden');
            const km = calculateHaversineKm(propertyLat, propertyLng, coords.lat, coords.lng);
            updateDisplay(coords.label || query, km, coords);
        } else {
            status.textContent = `Location "${query}" could not be found accurately. Try a fuller name or click "Open in Google Maps".`;
            updateDisplayUnavailable(query);
        }
    };

    // Live Google Maps Autocomplete Suggestions (Google Geocoding API, India-biased)
    const acInput = document.getElementById('customDestinationInput');
    const acList = document.getElementById('commuteSuggestionsList');
    const acWrap = document.getElementById('commuteAutocompleteWrap');
    let acTimer = null;
    let acAbort = null;
    let acResults = [];
    let acActiveIdx = -1;

    function closeSuggestions() {
        if (!acList || !acInput) return;
        acList.classList.add('hidden');
        acList.innerHTML = '';
        acInput.setAttribute('aria-expanded', 'false');
        acResults = [];
        acActiveIdx = -1;
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[ch]));
    }

    function applySuggestion(item) {
        if (!item) return;
        const primary = item.display_name ? item.display_name.split(',')[0].trim() : item.name;
        const cityPart = item.display_name ? item.display_name.split(',').slice(0, 2).join(', ').trim() : primary;
        const coords = { lat: parseFloat(item.lat), lng: parseFloat(item.lon), label: cityPart };

        if (acInput) acInput.value = cityPart;
        closeSuggestions();

        const status = document.getElementById('commuteSearchStatus');
        if (status) status.classList.add('hidden');

        // Deselect preset pills
        document.querySelectorAll('#commuteHubButtons .commute-pill').forEach(el => {
            el.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600', 'shadow-xs');
            el.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200/80');
        });

        if (propertyLat && propertyLng) {
            const km = calculateHaversineKm(propertyLat, propertyLng, coords.lat, coords.lng);
            updateDisplay(cityPart, km, coords);
        } else {
            updateDisplayUnavailable(cityPart);
        }
    }

    function renderSuggestions(items) {
        if (!acList || !acInput) return;
        acResults = items;
        acActiveIdx = -1;

        if (!items.length) {
            acList.innerHTML = `<div style="padding:10px 14px;font-size:12px;color:#5A626E;">No matching locations found. Try typing city name.</div>`;
            acList.classList.remove('hidden');
            acInput.setAttribute('aria-expanded', 'true');
            return;
        }

        acList.innerHTML = items.map((item, idx) => {
            const parts = String(item.display_name || '').split(',').map(p => p.trim()).filter(Boolean);
            const title = parts[0] || item.name || 'Location';
            const subtitle = parts.slice(1, 4).join(', ');
            let kmBadge = '';
            if (propertyLat && propertyLng) {
                const km = calculateHaversineKm(propertyLat, propertyLng, parseFloat(item.lat), parseFloat(item.lon));
                const rounded = Math.max(0.4, Math.round(km * 10) / 10);
                kmBadge = `<span style="flex-shrink:0;font-size:10.5px;font-weight:800;color:#14181F;background:#FAF9F6;border:1px solid #E6E2D8;padding:2px 6px;white-space:nowrap;">${rounded} km</span>`;
            }
            return `
                <button type="button" role="option" data-ac-idx="${idx}"
                        style="width:100%;display:flex;align-items:center;gap:10px;padding:10px 12px;text-align:left;background:#FFFFFF;border:0;border-bottom:1px solid #E6E2D8;cursor:pointer;">
                    <i class="fas fa-location-dot" style="color:#C8A45D;font-size:12px;flex-shrink:0;"></i>
                    <span style="min-width:0;flex:1;">
                        <span style="display:block;font-size:12.5px;font-weight:700;color:#14181F;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(title)}</span>
                        ${subtitle ? `<span style="display:block;font-size:11px;color:#5A626E;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:1px;">${escapeHtml(subtitle)}</span>` : ''}
                    </span>
                    ${kmBadge}
                </button>
            `;
        }).join('');

        acList.querySelectorAll('button[data-ac-idx]').forEach((btn) => {
            btn.addEventListener('mouseenter', () => {
                acActiveIdx = parseInt(btn.dataset.acIdx, 10);
                highlightSuggestion();
            });
            btn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                const idx = parseInt(btn.dataset.acIdx, 10);
                applySuggestion(acResults[idx]);
            });
        });

        acList.classList.remove('hidden');
        acInput.setAttribute('aria-expanded', 'true');
    }

    function highlightSuggestion() {
        if (!acList) return;
        acList.querySelectorAll('button[data-ac-idx]').forEach((btn, idx) => {
            btn.style.background = idx === acActiveIdx ? '#FAF9F6' : '#FFFFFF';
        });
    }

    // Try REAL Google Maps Places Autocomplete first when API key is configured
    function initGooglePlacesAutocomplete() {
        if (!googleMapsApiKey || !acInput) return;

        function bindAutocomplete() {
            if (!window.google || !window.google.maps || !window.google.maps.places) return;
            try {
                const options = {
                    componentRestrictions: { country: 'in' },
                    fields: ['name', 'formatted_address', 'geometry'],
                };
                if (propertyLat && propertyLng) {
                    const circle = new google.maps.Circle({
                        center: { lat: propertyLat, lng: propertyLng },
                        radius: 25000, // 25km city bias
                    });
                    options.bounds = circle.getBounds();
                }

                const autocomplete = new google.maps.places.Autocomplete(acInput, options);
                googlePlacesActive = true;
                closeSuggestions();

                autocomplete.addListener('place_changed', () => {
                    const place = autocomplete.getPlace();
                    if (!place || !place.geometry || !place.geometry.location) {
                        searchCustomDestination();
                        return;
                    }
                    const lat = place.geometry.location.lat();
                    const lng = place.geometry.location.lng();
                    const label = place.name
                        ? (place.formatted_address && !place.formatted_address.startsWith(place.name)
                            ? `${place.name}, ${place.formatted_address.split(',').slice(0, 2).join(', ')}`
                            : place.name)
                        : (place.formatted_address || acInput.value.trim());

                    const status = document.getElementById('commuteSearchStatus');
                    if (status) status.classList.add('hidden');

                    document.querySelectorAll('#commuteHubButtons .commute-pill').forEach(el => {
                        el.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600', 'shadow-xs');
                        el.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200/80');
                    });

                    if (propertyLat && propertyLng) {
                        const km = calculateHaversineKm(propertyLat, propertyLng, lat, lng);
                        updateDisplay(label, km, { lat, lng, label });
                    } else {
                        updateDisplayUnavailable(label);
                    }
                });
            } catch (e) {
                googlePlacesActive = false;
            }
        }

        if (window.google && window.google.maps && window.google.maps.places) {
            bindAutocomplete();
            return;
        }

        // Prevent duplicate script injection
        if (document.getElementById('apna-google-places-sdk')) {
            const wait = setInterval(() => {
                if (window.google && window.google.maps && window.google.maps.places) {
                    clearInterval(wait);
                    bindAutocomplete();
                }
            }, 250);
            setTimeout(() => clearInterval(wait), 8000);
            return;
        }

        window.__apnaInitCommutePlaces = bindAutocomplete;
        const script = document.createElement('script');
        script.id = 'apna-google-places-sdk';
        script.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(googleMapsApiKey)}&libraries=places&callback=__apnaInitCommutePlaces`;
        script.async = true;
        script.defer = true;
        script.onerror = () => { googlePlacesActive = false; };
        document.head.appendChild(script);
    }

    if (acInput && acList) {
        acInput.addEventListener('input', () => {
            if (googlePlacesActive) return; // Google Places handles its own real dropdown
            const q = acInput.value.trim();
            if (acTimer) clearTimeout(acTimer);
            if (acAbort) acAbort.abort();

            if (q.length < 2) {
                closeSuggestions();
                return;
            }

            acTimer = setTimeout(async () => {
                acAbort = new AbortController();
                try {
                    // Primary: Photon API (fast fuzzy prefix search biased near the property)
                    const biasParams = (propertyLat && propertyLng)
                        ? `&lat=${encodeURIComponent(propertyLat)}&lon=${encodeURIComponent(propertyLng)}&location_bias_scale=0.6`
                        : '';
                    const photonUrl = `https://photon.komoot.io/api/?q=${encodeURIComponent(q)}&limit=7&lang=en${biasParams}`;
                    const res = await fetch(photonUrl, { signal: acAbort.signal });
                    const data = await res.json();

                    if (data && Array.isArray(data.features) && data.features.length > 0) {
                        const mapped = data.features
                            .filter((f) => {
                                const cc = (f.properties?.countrycode || '').toLowerCase();
                                return !cc || cc === 'in';
                            })
                            .map((f) => {
                                const p = f.properties || {};
                                const coords = f.geometry?.coordinates || [0, 0];
                                const parts = [
                                    p.name,
                                    p.district || p.suburb || p.street,
                                    p.city || p.town || p.county,
                                    p.state
                                ].filter(Boolean);
                                // Remove duplicate consecutive parts
                                const cleanParts = parts.filter((val, idx) => parts.findIndex(x => x.toLowerCase() === val.toLowerCase()) === idx);
                                return {
                                    name: p.name || cleanParts[0] || q,
                                    display_name: cleanParts.join(', '),
                                    lat: coords[1],
                                    lon: coords[0],
                                };
                            });

                        if (mapped.length > 0) {
                            renderSuggestions(mapped);
                            return;
                        }
                    }

                    // Fallback: Google Geocoder India search
                    if (window.ApnaGoogleMaps) {
                        const gmaps = await window.ApnaGoogleMaps.load();
                        const geocoder = new gmaps.Geocoder();
                        const gResults = await new Promise((resolve) => {
                            geocoder.geocode({ address: q, componentRestrictions: { country: 'IN' } }, (results, status) => {
                                if (status === 'OK' && Array.isArray(results)) {
                                    resolve(results.slice(0, 6).map(r => ({
                                        name: (r.formatted_address || q).split(',')[0],
                                        display_name: r.formatted_address || q,
                                        lat: r.geometry.location.lat(),
                                        lon: r.geometry.location.lng(),
                                    })));
                                } else {
                                    resolve([]);
                                }
                            });
                        });
                        renderSuggestions(gResults);
                    } else {
                        renderSuggestions([]);
                    }
                } catch (err) {
                    if (err && err.name !== 'AbortError') {
                        closeSuggestions();
                    }
                }
            }, 220);
        });

        acInput.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown' && acResults.length) {
                e.preventDefault();
                acActiveIdx = (acActiveIdx + 1) % acResults.length;
                highlightSuggestion();
            } else if (e.key === 'ArrowUp' && acResults.length) {
                e.preventDefault();
                acActiveIdx = (acActiveIdx - 1 + acResults.length) % acResults.length;
                highlightSuggestion();
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (acActiveIdx >= 0 && acResults[acActiveIdx]) {
                    applySuggestion(acResults[acActiveIdx]);
                } else {
                    closeSuggestions();
                    searchCustomDestination();
                }
            } else if (e.key === 'Escape') {
                closeSuggestions();
            }
        });

        document.addEventListener('click', (e) => {
            if (acWrap && !acWrap.contains(e.target)) {
                closeSuggestions();
            }
        });
    }

    // Auto-calculate initial landmark on load + initialize Google Places Autocomplete
    document.addEventListener('DOMContentLoaded', () => {
        initGooglePlacesAutocomplete();
        if (initialLandmark) {
            const firstPill = document.querySelector('#commuteHubButtons .commute-pill');
            selectLandmark(initialLandmark, firstPill);
        }
    });
})();
</script>
