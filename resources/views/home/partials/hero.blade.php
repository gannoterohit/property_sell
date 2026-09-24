<section class="market-hero">
    <div class="market-hero-box">
        <div class="market-hero-slider" id="marketHeroSlider">
            @foreach($heroImages as $idx => $img)
                <div class="market-hero-slide {{ $idx === 0 ? 'is-active' : '' }}" style="background-image:url('{{ $img }}')"></div>
            @endforeach
        </div>
        
        <div class="market-hero-container">
            <div class="market-hero-top">
                <div class="market-hero-copy">
                    <span class="market-eyebrow">
                        <i class="fas fa-shield-halved text-emerald-400"></i> 100% Verified Properties · Direct Owners &amp; Top Agents
                    </span>
                    <h1>
                        Find Your Perfect Property 
                        <span class="hero-city-gradient">@if($displayCity)in {{ $displayCity }}@else Near You @endif</span>
                    </h1>
                    <p>{{ $heroDescription }}</p>

                    <div class="market-benefits">
                        <span><i class="fas fa-circle-check text-emerald-400"></i> Verified Listings</span>
                        <span><i class="fas fa-house-chimney-user text-indigo-400"></i> Direct Owner &amp; Agent</span>
                        <span><i class="fas fa-bolt text-amber-400"></i> Instant Connect</span>
                        <span><i class="fas fa-handshake-slash text-sky-400"></i> Zero Brokerage Options</span>
                    </div>
                </div>

                <div class="market-city-card">
                    <small><i class="fas fa-location-arrow"></i> Active Location</small>
                    <strong>{{ $displayCity ?: 'Your City' }}</strong>
                    <span>Verified Properties Ready</span>
                </div>
            </div>

            <div class="market-search-wrap">
                @php
                    $heroRentEnabled = \App\Models\Setting::isRentEnabled();
                    $heroSellEnabled = \App\Models\Setting::isSellEnabled();
                    $heroColoniesEnabled = \App\Models\Setting::isColoniesEnabled();
                    $defaultPurpose = $heroRentEnabled ? 'rent' : ($heroSellEnabled ? 'sell' : 'rent');
                @endphp

                @if(($heroRentEnabled && $heroSellEnabled) || $heroColoniesEnabled)
                <!-- Ultra-Premium Purpose Switcher Tabs -->
                <div class="hero-purpose-tabs">
                    @if($heroRentEnabled)
                    <button type="button" id="heroTabRent" onclick="setHeroPurpose('rent')" class="hero-purpose-btn {{ $defaultPurpose === 'rent' ? 'is-active-rent' : '' }}">
                        <i class="fas fa-key text-xs"></i> Rent Properties
                    </button>
                    @endif
                    
                    @if($heroSellEnabled)
                    <button type="button" id="heroTabSell" onclick="setHeroPurpose('sell')" class="hero-purpose-btn {{ $defaultPurpose === 'sell' ? 'is-active-sell' : '' }}">
                        <i class="fas fa-tag text-xs"></i> Buy / Sale Properties
                        <span class="hero-tab-badge">BUY</span>
                    </button>
                    @endif

                    @if($heroColoniesEnabled)
                    <a href="{{ route('colonies.index') }}" class="hero-purpose-btn hero-purpose-colony">
                        <i class="fas fa-map-location-dot text-xs text-emerald-400"></i> Townships &amp; Plots
                        <span class="hero-tab-badge-emerald">EXPLORE</span>
                    </a>
                    @endif
                </div>
                @endif

                <form action="{{ route('rooms.index') }}" method="GET" class="market-search" id="heroSearchForm">
                    <input type="hidden" name="purpose" id="heroPurposeInput" value="{{ $defaultPurpose }}">
                    <div class="market-search-grid">
                        
                        <!-- Location Field -->
                        <div class="market-field market-field-location" style="position:relative;">
                            <label for="city"><i class="fas fa-location-dot text-indigo-400 mr-1"></i> Location / Locality</label>
                            <input id="city" name="city" value="{{ $displayCity }}" placeholder="Enter city or locality..." autocomplete="off">
                            <div id="heroLocalityDropdown" class="locality-suggestions-box"></div>
                        </div>

                        <!-- Property Type Field -->
                        <div class="market-field">
                            <label for="property_type_id"><i class="fas fa-building text-sky-400 mr-1"></i> Property Type</label>
                            <select id="property_type_id" name="property_type_id">
                                <option value="">All Property Types</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type->id }}" @selected(request('property_type_id') == $type->id)>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Budget Field (Rent vs Sell) -->
                        <div class="market-field" id="heroBudgetRent" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                            <label for="max_rent"><i class="fas fa-indian-rupee-sign text-emerald-400 mr-1"></i> Max Rent / Mo</label>
                            <input id="max_rent" type="number" min="0" name="max_rent" placeholder="Max budget (₹)" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                        </div>

                        @if($heroSellEnabled)
                        <div class="market-field" id="heroBudgetSell" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                            <label for="max_price"><i class="fas fa-indian-rupee-sign text-purple-400 mr-1"></i> Total Budget (₹)</label>
                            <input id="max_price" type="number" min="0" name="max_price" placeholder="Max price (e.g. 5000000)" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                        </div>
                        @endif

                        <!-- Tenant Type (Rent) / Possession (Sell) -->
                        <div class="market-field" id="heroFieldTenant" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                            <label for="tenant_type"><i class="fas fa-users text-amber-400 mr-1"></i> Preferred For</label>
                            <select id="tenant_type" name="tenant_type[]" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                                <option value="">Family, Bachelorette or Anyone</option>
                                @foreach(\App\Models\RoomOption::optionsFor('tenant_type') as $option)
                                    <option value="{{ $option->id }}">{{ $option->label }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if($heroSellEnabled)
                        <div class="market-field" id="heroFieldPossession" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                            <label for="hero_possession_status"><i class="fas fa-clock text-amber-400 mr-1"></i> Possession</label>
                            <select id="hero_possession_status" name="possession_status" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                                <option value="">Any possession status</option>
                                <option value="ready_to_move">Ready to Move</option>
                                <option value="under_construction">Under Construction</option>
                            </select>
                        </div>
                        @endif

                        <button type="submit" id="heroSearchBtn" class="hero-search-submit-btn">
                            <i class="fas fa-magnifying-glass"></i>
                            <span id="heroSearchBtnText">{{ $text('home_search_button','Search Properties') }}</span>
                        </button>
                    </div>
                </form>

                <!-- Quick Filter Tag Chips -->
                <div class="hero-quick-chips">
                    <span class="quick-chip-label">Popular Searches:</span>
                    <a href="{{ route('rooms.index', ['search' => '2 BHK']) }}" class="hero-chip"><i class="fas fa-fire text-amber-400"></i> 2 BHK Flats</a>
                    <a href="{{ route('rooms.index', ['purpose' => 'rent', 'is_featured' => 1]) }}" class="hero-chip"><i class="fas fa-shield-check text-emerald-400"></i> Verified Owners</a>
                    <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="hero-chip"><i class="fas fa-house-chimney text-purple-400"></i> House For Sale</a>
                    <a href="{{ route('colonies.index') }}" class="hero-chip"><i class="fas fa-map text-emerald-400"></i> Townships &amp; Plots</a>
                    <a href="{{ route('rooms.index', ['search' => 'PG']) }}" class="hero-chip"><i class="fas fa-bed text-sky-400"></i> Furnished PG</a>
                </div>

            </div>
<script>
function setHeroPurpose(purpose) {
    const isSell = purpose === 'sell';
    document.getElementById('heroPurposeInput').value = purpose;
    const btnRent = document.getElementById('heroTabRent');
    const btnSell = document.getElementById('heroTabSell');
    
    if (btnRent && btnSell) {
        if (isSell) {
            btnSell.classList.add('is-active-sell');
            btnRent.classList.remove('is-active-rent');
        } else {
            btnRent.classList.add('is-active-rent');
            btnSell.classList.remove('is-active-sell');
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
        btnText.textContent = isSell ? 'Search Properties For Sale' : 'Search Rental Properties';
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
        </div>
    </div>

    <!-- Trust Stats Bar -->
    <div class="market-wrap">
        @include('partials.adsense-slot', ['placement' => 'home_top'])
        <div class="market-stats hero-trust-bar">
            <div class="market-stat">
                <span class="stat-icon-wrap bg-emerald-500/10 text-emerald-600"><i class="fas fa-circle-check"></i></span>
                <div>
                    <strong>100% Verified Listings</strong>
                    <small>Owner &amp; Property Audited</small>
                </div>
            </div>
            <div class="market-stat">
                <span class="stat-icon-wrap bg-indigo-500/10 text-indigo-600"><i class="fas fa-handshake-slash"></i></span>
                <div>
                    <strong>Zero Brokerage Options</strong>
                    <small>Direct Owner Contact</small>
                </div>
            </div>
            <div class="market-stat">
                <span class="stat-icon-wrap bg-purple-500/10 text-purple-600"><i class="fas fa-building-circle-check"></i></span>
                <div>
                    <strong>RERA Approved Colonies</strong>
                    <small>Townships &amp; Plots</small>
                </div>
            </div>
            <div class="market-stat">
                <span class="stat-icon-wrap bg-blue-500/10 text-blue-600"><i class="fas fa-bolt"></i></span>
                <div>
                    <strong>Instant Unlock &amp; Call</strong>
                    <small>Direct WhatsApp / Call</small>
                </div>
            </div>
            <div class="market-stat">
                <span class="stat-icon-wrap bg-amber-500/10 text-amber-600"><i class="fas fa-shield-heart"></i></span>
                <div>
                    <strong>Trusted by Thousands</strong>
                    <small>Genuine Buyers &amp; Renters</small>
                </div>
            </div>
        </div>

        @if($cityContext['isFallback'])
            <div class="launch-banner">
                <div>
                    <strong>Launching soon in {{ $cityContext['launchingSoonCityName'] }}</strong>
                    <span>We're currently active in {{ $cityContext['activeCityName'] }}. Showing verified {{ $cityContext['activeCityName'] }} properties for now.</span>
                </div>
                <a href="{{ route('rooms.index', ['city' => $cityContext['activeCityName']]) }}">View {{ $cityContext['activeCityName'] }} Properties</a>
            </div>
        @endif
    </div>
</section>

