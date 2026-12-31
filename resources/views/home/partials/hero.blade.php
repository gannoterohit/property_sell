@php
    $hVal = fn (string $k, string $d = '') => ($v = trim((string) \App\Models\Setting::get($k))) !== '' ? $v : $d;
    $heroRentEnabled = \App\Models\Setting::isRentEnabled();
    $heroSellEnabled = \App\Models\Setting::isSellEnabled();
    $heroColoniesEnabled = \App\Models\Setting::isColoniesEnabled();
    $defaultPurpose = $heroRentEnabled ? 'rent' : ($heroSellEnabled ? 'sell' : 'rent');
@endphp
<section class="market-hero apna-mockup-hero">
    <div class="market-hero-box">
        <div class="market-hero-slider" id="marketHeroSlider">
            @foreach($heroImages as $idx => $img)
                <div class="market-hero-slide {{ $idx === 0 ? 'is-active' : '' }}" style="background-image:url('{{ $img }}')"></div>
            @endforeach
        </div>
        <div class="market-hero-overlay"></div>

        <div class="market-hero-container">
            <div class="market-hero-top">
                <div class="market-hero-copy">
                    <h1 class="hero-main-title">
                        {{ $hVal('home_hero_title', 'Find Your Perfect Property') }}
                        <span class="hero-city-highlight">@if($displayCity)in {{ $displayCity }}@else Near You @endif</span>
                    </h1>
                    <p class="hero-subtext">
                        {{ $hVal('home_hero_description', $heroDescription ?: 'Curated rooms, flats, and residences tailored to your lifestyle.') }}
                    </p>
                </div>
            </div>

            <div class="market-search-wrap">
                @php
                    $quickTypes = isset($propertyTypes)
                        ? $propertyTypes->whereIn('slug', ['pg', 'flat', 'house', 'room'])->values()->take(3)
                        : collect();
                @endphp
                <div class="apna-hero-quick-tabs">
                    @if($heroRentEnabled)
                    <button type="button" id="heroTabRent" onclick="selectHeroQuickType('', 'rent', this)" class="apna-quick-tab is-active">Rent</button>
                    @endif
                    @if($heroSellEnabled)
                    <button type="button" id="heroTabSell" onclick="selectHeroQuickType('', 'sell', this)" class="apna-quick-tab {{ !$heroRentEnabled ? 'is-active' : '' }}">Buy / Sale</button>
                    @endif
                    @if($heroRentEnabled)
                        @foreach($quickTypes as $qt)
                        <button type="button" onclick="selectHeroQuickType('{{ $qt->id }}', 'rent', this)" class="apna-quick-tab">{{ $qt->name }}</button>
                        @endforeach
                    @endif
                    @if($heroColoniesEnabled)
                    <a href="{{ route('colonies.index') }}" class="apna-quick-tab">Townships</a>
                    @endif
                </div>

                @if($heroRentEnabled || $heroSellEnabled)
                <form action="{{ route('rooms.index') }}" method="GET" class="market-search-box apna-compact-search" id="heroSearchForm">
                    <input type="hidden" name="purpose" id="heroPurposeInput" value="{{ $defaultPurpose }}">
                    <div class="search-fields-row">
                        <div class="search-field search-field-locality">
                            <label for="city">Location</label>
                            <input id="city" name="city" value="{{ $displayCity }}" placeholder="City or locality..." autocomplete="off">
                            <div id="heroLocalityDropdown" class="locality-suggestions-box"></div>
                        </div>

                        <div class="search-field">
                            <label for="property_type_id">Property Type</label>
                            <select id="property_type_id" name="property_type_id">
                                <option value="">All Property Types</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type->id }}" @selected(request('property_type_id') == $type->id)>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="search-field" id="heroBudgetRent" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                            <label for="max_rent">Budget / Price Range</label>
                            <input id="max_rent" type="number" min="0" name="max_rent" placeholder="Max ₹ / month" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                        </div>

                        @if($heroSellEnabled)
                        <div class="search-field" id="heroBudgetSell" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                            <label for="max_price">Total Budget</label>
                            <input id="max_price" type="number" min="0" name="max_price" placeholder="Max Price (₹)" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                        </div>
                        @endif

                        <div class="search-submit-wrap">
                            <button type="submit" id="heroSearchBtn" class="search-submit-btn apna-hero-search-cta">
                                <i class="fas fa-magnifying-glass"></i>
                                <span>Search Properties</span>
                            </button>
                        </div>
                    </div>
                </form>
                @endif

                @php
                    $heroPopularLinks = isset($popularLocations) ? $popularLocations->take(3) : collect();
                @endphp
                @if(($heroRentEnabled || $heroSellEnabled) && $heroPopularLinks->isNotEmpty())
                <div class="apna-hero-popular-row">
                    <span class="apna-hero-popular-label">Popular:</span>
                    @foreach($heroPopularLinks as $popHub)
                        <a href="{{ route('rooms.index', array_filter(['purpose' => $defaultPurpose, 'city' => $displayCity, 'search' => $popHub->name])) }}">{{ $popHub->name }}</a>
                    @endforeach
                </div>
                @endif

                @php
                    $heroTrustRaw = trim((string) \App\Models\Setting::get('home_hero_trust_items', ''));
                    $heroTrustItems = $heroTrustRaw !== ''
                        ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $heroTrustRaw))))
                        : [];
                @endphp
                @if(!empty($heroTrustItems))
                <div class="apna-hero-inline-trust">
                    @foreach($heroTrustItems as $trustItem)
                        <span><i class="fas fa-check"></i> {{ $trustItem }}</span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    @if($cityContext['isFallback'])
    <div class="market-wrap">
        <div class="launch-banner">
            <div>
                <strong>Launching soon in {{ $cityContext['launchingSoonCityName'] }}</strong>
                <span>We're currently active in {{ $cityContext['activeCityName'] }}. Showing verified {{ $cityContext['activeCityName'] }} properties for now.</span>
            </div>
            @if($heroRentEnabled || $heroSellEnabled)
            <a href="{{ route('rooms.index', ['city' => $cityContext['activeCityName']]) }}">View {{ $cityContext['activeCityName'] }} Properties</a>
            @endif
        </div>
    </div>
    @endif
</section>

<script>
function selectHeroQuickType(typeId, purpose, btn) {
    setHeroPurpose(purpose);
    const select = document.getElementById('property_type_id');
    if (select) select.value = typeId;
    document.querySelectorAll('.apna-quick-tab').forEach(el => el.classList.remove('is-active'));
    if (btn) btn.classList.add('is-active');
}
function setHeroPurpose(purpose) {
    const isSell = purpose === 'sell';
    const pInput = document.getElementById('heroPurposeInput');
    if (pInput) pInput.value = purpose;
    const btnRent = document.getElementById('heroTabRent');
    const btnSell = document.getElementById('heroTabSell');
    if (btnRent && btnSell) {
        btnSell.classList.toggle('is-active', isSell);
        btnRent.classList.toggle('is-active', !isSell);
    }
    const rentBudget = document.getElementById('heroBudgetRent');
    const sellBudget = document.getElementById('heroBudgetSell');
    const rentInput = document.getElementById('max_rent');
    const sellInput = document.getElementById('max_price');
    if (rentBudget && sellBudget) {
        rentBudget.style.display = isSell ? 'none' : 'flex';
        sellBudget.style.display = isSell ? 'flex' : 'none';
        rentInput.disabled = isSell;
        sellInput.disabled = !isSell;
    }
}
(function() {
    const input = document.getElementById('city');
    const dropdown = document.getElementById('heroLocalityDropdown');
    if (!input || !dropdown) return;
    let timer = null;
    input.addEventListener('input', function() {
        clearTimeout(timer);
        const q = this.value.trim();
        if (q.length < 2) { dropdown.style.display = 'none'; dropdown.innerHTML = ''; return; }
        timer = setTimeout(() => {
            fetch(`{{ route('api.localities.suggest') }}?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    dropdown.textContent = '';
                    if (!Array.isArray(data) || data.length === 0) { dropdown.style.display = 'none'; return; }
                    data.forEach(item => {
                        const row = document.createElement('div');
                        row.className = 'locality-item';
                        row.addEventListener('click', () => window.selectHeroLocality(String(item.name || '')));

                        const nameWrap = document.createElement('span');
                        nameWrap.className = 'locality-item-name';
                        const icon = document.createElement('i');
                        icon.className = 'fas fa-location-dot';
                        nameWrap.appendChild(icon);
                        nameWrap.appendChild(document.createTextNode(' ' + String(item.name || '') + ' '));
                        if (item.city) {
                            const cityEl = document.createElement('small');
                            cityEl.textContent = `(${String(item.city)})`;
                            nameWrap.appendChild(cityEl);
                        }

                        const countEl = document.createElement('span');
                        countEl.className = 'locality-item-count';
                        countEl.textContent = String(item.count ?? '');

                        row.appendChild(nameWrap);
                        row.appendChild(countEl);
                        dropdown.appendChild(row);
                    });
                    dropdown.style.display = 'block';
                }).catch(() => { dropdown.style.display = 'none'; });
        }, 220);
    });
    window.selectHeroLocality = function(name) {
        input.value = name;
        dropdown.style.display = 'none';
        document.getElementById('heroSearchForm')?.submit();
    };
    document.addEventListener('click', e => {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) dropdown.style.display = 'none';
    });
})();
</script>
