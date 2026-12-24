@php
    $hVal = fn (string $k, string $d = '') => ($v = trim((string) \App\Models\Setting::get($k))) !== '' ? $v : $d;
    $hOn = fn (string $k, string $d = '1') => (string) \App\Models\Setting::get($k, $d) === '1';
@endphp
<section class="market-hero">
    <div class="market-hero-box">
        <div class="market-hero-slider" id="marketHeroSlider">
            @foreach($heroImages as $idx => $img)
                <div class="market-hero-slide {{ $idx === 0 ? 'is-active' : '' }}" style="background-image:url('{{ $img }}')"></div>
            @endforeach
        </div>
        
        <div class="market-hero-overlay"></div>

        <div class="market-hero-container">
            <!-- Hero Top Header -->
            <div class="market-hero-top">
                <div class="market-hero-copy">
                    <div class="hero-badge-pill">
                        <i class="fas fa-shield-halved text-emerald-400"></i>
                        <span>{{ $hVal('home_hero_badge', '100% Verified Properties · Direct Owners & Zero Brokerage') }}</span>
                    </div>

                    <h1 class="hero-main-title">
                        {{ $hVal('home_hero_title', 'Find Your Perfect Property') }}
                        <span class="hero-city-highlight">@if($displayCity)in {{ $displayCity }}@else Near You @endif</span>
                    </h1>

                    <p class="hero-subtext">
                        {{ $hVal('home_hero_description', $heroDescription ?: 'Discover verified rooms, flats, PGs and luxury villas for rent & sale. Connect directly with genuine property owners.') }}
                    </p>
                </div>

                @if($displayCity)
                <div class="hero-location-badge">
                    <div class="location-badge-icon">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <div>
                        <small>Current City</small>
                        <strong>{{ $displayCity }}</strong>
                    </div>
                </div>
                @endif
            </div>

            <!-- Modern Search Console (Housing / NoBroker Style) -->
            <div class="market-search-wrap">
                @php
                    $heroRentEnabled = \App\Models\Setting::isRentEnabled();
                    $heroSellEnabled = \App\Models\Setting::isSellEnabled();
                    $heroColoniesEnabled = \App\Models\Setting::isColoniesEnabled();
                    $defaultPurpose = $heroRentEnabled ? 'rent' : ($heroSellEnabled ? 'sell' : 'rent');
                @endphp

                <!-- Segmented Purpose Tabs -->
                <div class="hero-purpose-tabs">
                    @if($heroRentEnabled)
                    <button type="button" id="heroTabRent" onclick="setHeroPurpose('rent')" class="hero-purpose-tab {{ $defaultPurpose === 'rent' ? 'is-active' : '' }}">
                        <i class="fas fa-key"></i>
                        <span>Rent</span>
                    </button>
                    @endif
                    
                    @if($heroSellEnabled)
                    <button type="button" id="heroTabSell" onclick="setHeroPurpose('sell')" class="hero-purpose-tab {{ $defaultPurpose === 'sell' ? 'is-active' : '' }}">
                        <i class="fas fa-tag"></i>
                        <span>Buy / Sale</span>
                    </button>
                    @endif

                    @if($heroColoniesEnabled)
                    <a href="{{ route('colonies.index') }}" class="hero-purpose-tab hero-purpose-colony">
                        <i class="fas fa-map-location-dot"></i>
                        <span>Townships &amp; Plots</span>
                    </a>
                    @endif
                </div>

                <!-- Unified Modern Search Form -->
                @if($heroRentEnabled || $heroSellEnabled)
                <form action="{{ route('rooms.index') }}" method="GET" class="market-search-box" id="heroSearchForm">
                    <input type="hidden" name="purpose" id="heroPurposeInput" value="{{ $defaultPurpose }}">
                    
                    <div class="search-fields-row">
                        <!-- 1. Locality Input Field -->
                        <div class="search-field search-field-locality">
                            <label for="city">
                                <i class="fas fa-location-dot text-emerald-500"></i> Locality / Landmark
                            </label>
                            <input id="city" name="city" value="{{ $displayCity }}" placeholder="Enter locality or landmark {{ $displayCity ? 'in '.$displayCity : 'across city' }}..." autocomplete="off">
                            <div id="heroLocalityDropdown" class="locality-suggestions-box"></div>
                        </div>

                        <!-- 2. Property Type Field -->
                        <div class="search-field">
                            <label for="property_type_id">
                                <i class="fas fa-building text-sky-500"></i> Property Type
                            </label>
                            <select id="property_type_id" name="property_type_id">
                                <option value="">All Property Types</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type->id }}" @selected(request('property_type_id') == $type->id)>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- 3. Budget Field (Dynamic Rent vs Sell) -->
                        <div class="search-field" id="heroBudgetRent" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                            <label for="max_rent">
                                <i class="fas fa-indian-rupee-sign text-emerald-500"></i> Max Rent / Month
                            </label>
                            <input id="max_rent" type="number" min="0" name="max_rent" placeholder="₹ Max Rent (e.g. 15,000)" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                        </div>

                        @if($heroSellEnabled)
                        <div class="search-field" id="heroBudgetSell" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                            <label for="max_price">
                                <i class="fas fa-indian-rupee-sign text-purple-500"></i> Total Budget
                            </label>
                            <input id="max_price" type="number" min="0" name="max_price" placeholder="₹ Max Price (e.g. 45 Lakh)" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                        </div>
                        @endif

                        <!-- 4. Tenant Preference (Rent) / Possession (Sell) -->
                        <div class="search-field" id="heroFieldTenant" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                            <label for="tenant_type">
                                <i class="fas fa-users text-amber-500"></i> Suitable For
                            </label>
                            <select id="tenant_type" name="tenant_type[]" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                                <option value="">Any</option>
                                @foreach(\App\Models\RoomOption::optionsFor('tenant_type') as $option)
                                    <option value="{{ $option->id }}">{{ $option->label }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if($heroSellEnabled)
                        <div class="search-field" id="heroFieldPossession" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                            <label for="hero_possession_status">
                                <i class="fas fa-clock text-amber-500"></i> Possession
                            </label>
                            <select id="hero_possession_status" name="possession_status" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                                <option value="">Any Possession Status</option>
                                <option value="ready_to_move">Ready to Move</option>
                                <option value="under_construction">Under Construction</option>
                            </select>
                        </div>
                        @endif

                        <!-- Search Button -->
                        <div class="search-submit-wrap">
                            <button type="submit" id="heroSearchBtn" class="search-submit-btn">
                                <i class="fas fa-magnifying-glass"></i>
                                <span id="heroSearchBtnText">Search</span>
                            </button>
                        </div>
                    </div>
                </form>
                @endif

                <!-- Quick Filter Tag Chips -->
                @if($hOn('home_hero_popular_chips_enabled', '1'))
                @php
                    $rawChips = trim((string) \App\Models\Setting::get('home_hero_popular_chips', ''));
                    $chipLines = $rawChips !== '' ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawChips)))) : [];
                @endphp
                @if(count($chipLines))
                <div class="hero-quick-chips">
                    <span class="quick-chip-label"><i class="fas fa-fire text-amber-400"></i> Popular:</span>
                    @foreach($chipLines as $line)
                        @php
                            $parts = array_map('trim', explode('|', $line, 2));
                            $chipLabel = $parts[0] ?? '';
                            $chipTarget = $parts[1] ?? $chipLabel;
                            if ($chipLabel === '') continue;
                            if (str_starts_with($chipTarget, 'http://') || str_starts_with($chipTarget, 'https://')) {
                                $chipHref = $chipTarget;
                            } elseif (str_starts_with($chipTarget, '/')) {
                                $chipHref = url($chipTarget);
                            } elseif (str_starts_with($chipTarget, '?')) {
                                $chipHref = route('rooms.index') . $chipTarget;
                            } else {
                                $chipHref = route('rooms.index', ['search' => $chipTarget]);
                            }
                        @endphp
                        <a href="{{ $chipHref }}" class="hero-chip">{{ $chipLabel }}</a>
                    @endforeach
                </div>
                @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Clean Modern Trust Proof Bar -->
    <div class="market-wrap">
        @include('partials.adsense-slot', ['placement' => 'home_top'])
        
        @if($hOn('home_trust_strip_enabled', '1'))
        @php
            $coloniesOn = \App\Models\Setting::isColoniesEnabled();
            $trustCards = array_values(array_filter([
                [1, 'fa-shield-halved', 'bg-emerald-50 text-emerald-600 border border-emerald-200', '100% Verified Listings', 'Audited by our local ground team'],
                [2, 'fa-handshake-slash', 'bg-teal-50 text-teal-600 border border-teal-200', 'Zero Brokerage Options', 'Connect directly with owners'],
                $coloniesOn ? [3, 'fa-building-circle-check', 'bg-purple-50 text-purple-600 border border-purple-200', 'RERA Approved Colonies', 'Verified plots & townships'] : null,
                [4, 'fa-comments text-blue-600', 'bg-blue-50 text-blue-600 border border-blue-200', 'Direct Instant Chat & Call', 'No middlemen, no hidden fees'],
            ]));
        @endphp
        <div class="hero-trust-strip hero-trust-strip-{{ count($trustCards) }}">
            @foreach($trustCards as [$tIdx, $tIcon, $tIconCls, $tDefTitle, $tDefDesc])
                <div class="trust-strip-item">
                    <div class="trust-icon {{ $tIconCls }}">
                        <i class="fas {{ $tIcon }}"></i>
                    </div>
                    <div>
                        <strong>{{ $hVal("home_trust_{$tIdx}_title", $tDefTitle) }}</strong>
                        <p>{{ $hVal("home_trust_{$tIdx}_desc", $tDefDesc) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        @if($cityContext['isFallback'])
            <div class="launch-banner">
                <div>
                    <strong>Launching soon in {{ $cityContext['launchingSoonCityName'] }}</strong>
                    <span>We're currently active in {{ $cityContext['activeCityName'] }}. Showing verified {{ $cityContext['activeCityName'] }} properties for now.</span>
                </div>
                @if(\App\Models\Setting::isRentEnabled() || \App\Models\Setting::isSellEnabled())
                <a href="{{ route('rooms.index', ['city' => $cityContext['activeCityName']]) }}">View {{ $cityContext['activeCityName'] }} Properties</a>
                @endif
            </div>
        @endif
    </div>
</section>

<script>
function setHeroPurpose(purpose) {
    const isSell = purpose === 'sell';
    document.getElementById('heroPurposeInput').value = purpose;
    const btnRent = document.getElementById('heroTabRent');
    const btnSell = document.getElementById('heroTabSell');
    
    if (btnRent && btnSell) {
        if (isSell) {
            btnSell.classList.add('is-active');
            btnRent.classList.remove('is-active');
        } else {
            btnRent.classList.add('is-active');
            btnSell.classList.remove('is-active');
        }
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
    
    const tenantField = document.getElementById('heroFieldTenant');
    const possessionField = document.getElementById('heroFieldPossession');
    const tenantInput = document.getElementById('tenant_type');
    const possessionInput = document.getElementById('hero_possession_status');
    
    if (tenantField && possessionField) {
        tenantField.style.display = isSell ? 'none' : 'flex';
        possessionField.style.display = isSell ? 'flex' : 'none';
        tenantInput.disabled = isSell;
        possessionInput.disabled = !isSell;
    }
    
    const btnText = document.getElementById('heroSearchBtnText');
    if (btnText) {
        btnText.textContent = isSell ? 'Search Buy' : 'Search';
    }
}

// Live Locality Auto-Suggest
(function() {
    const input = document.getElementById('city');
    const dropdown = document.getElementById('heroLocalityDropdown');
    if (!input || !dropdown) return;

    let timer = null;

    input.addEventListener('input', function() {
        clearTimeout(timer);
        const q = this.value.trim();
        if (q.length < 2) {
            dropdown.style.display = 'none';
            dropdown.innerHTML = '';
            return;
        }

        timer = setTimeout(() => {
            fetch(`/api/localities/suggest?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (!Array.isArray(data) || data.length === 0) {
                        dropdown.style.display = 'none';
                        dropdown.innerHTML = '';
                        return;
                    }

                    dropdown.innerHTML = data.map(item => `
                        <div class="locality-item"
                             onclick="selectHeroLocality('${item.name.replace(/'/g, "\\'")}')">
                            <span class="locality-item-name">
                                <i class="fas fa-location-dot"></i>
                                ${item.name} <small>(${item.city})</small>
                            </span>
                            <span class="locality-item-count">
                                ${item.count} ${item.count === 1 ? 'Property' : 'Properties'}
                            </span>
                        </div>
                    `).join('');

                    dropdown.style.display = 'block';
                })
                .catch(() => {
                    dropdown.style.display = 'none';
                });
        }, 220);
    });

    window.selectHeroLocality = function(name) {
        input.value = name;
        dropdown.style.display = 'none';
        document.getElementById('heroSearchForm')?.submit();
    };

    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
})();
</script>
