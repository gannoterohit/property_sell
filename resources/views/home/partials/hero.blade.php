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
                    <span class="market-eyebrow"><i class="fas fa-shield-halved"></i>100% Verified Properties · Direct Owners &amp; Trusted Agents</span>
                    <h1>Find your perfect property <span>@if($displayCity)in {{ $displayCity }}@else near you @endif</span></h1>
                    <p>{{ $heroDescription }}</p>
                    <div class="market-benefits">
                        <span><i class="fas fa-shield-halved"></i>Verified Listings</span>
                        <span><i class="fas fa-house-chimney-user"></i>Direct Owners &amp; Agents</span>
                        <span><i class="fas fa-unlock-keyhole"></i>Instant Unlock</span>
                    </div>
                </div>
                <div class="market-city-card"><small><i class="fas fa-location-arrow"></i> Currently available in</small><strong>{{ $displayCity ?: 'Your city' }}</strong><span>More cities coming soon!</span></div>
            </div>
            <div class="market-search-wrap">
                @php
                    $heroRentEnabled = \App\Models\Setting::isRentEnabled();
                    $heroSellEnabled = \App\Models\Setting::isSellEnabled();
                    $heroColoniesEnabled = \App\Models\Setting::isColoniesEnabled();
                    $defaultPurpose = $heroRentEnabled ? 'rent' : ($heroSellEnabled ? 'sell' : 'rent');
                @endphp

                @if(($heroRentEnabled && $heroSellEnabled) || $heroColoniesEnabled)
                <!-- Purpose Switcher Tabs (Rent vs Buy vs Townships) -->
                <div class="hero-purpose-tabs" style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap;align-items:center;">
                    @if($heroRentEnabled)
                    <button type="button" id="heroTabRent" onclick="setHeroPurpose('rent')" class="hero-purpose-btn" style="padding:9px 20px;border-radius:12px;font-size:13px;font-weight:800;cursor:pointer;border:none;background:{{ $defaultPurpose === 'rent' ? '#2563eb' : 'rgba(255,255,255,0.9)' }};color:{{ $defaultPurpose === 'rent' ? '#fff' : '#475569' }};display:inline-flex;align-items:center;gap:7px;transition:all 0.2s;{{ $defaultPurpose === 'rent' ? 'box-shadow:0 2px 10px rgba(37,99,235,0.35);' : '' }}">
                        <i class="fas fa-key text-xs"></i> Rent
                    </button>
                    @endif
                    @if($heroSellEnabled)
                    <button type="button" id="heroTabSell" onclick="setHeroPurpose('sell')" class="hero-purpose-btn" style="padding:9px 20px;border-radius:12px;font-size:13px;font-weight:800;cursor:pointer;border:none;background:{{ $defaultPurpose === 'sell' ? '#7c3aed' : 'rgba(255,255,255,0.9)' }};color:{{ $defaultPurpose === 'sell' ? '#fff' : '#475569' }};display:inline-flex;align-items:center;gap:7px;transition:all 0.2s;{{ $defaultPurpose === 'sell' ? 'box-shadow:0 2px 10px rgba(124,58,237,0.35);' : '' }}">
                        <i class="fas fa-tag text-xs" style="{{ $defaultPurpose === 'sell' ? 'color:#fff;' : 'color:#7c3aed;' }}"></i> Buy / Sale <span style="background:{{ $defaultPurpose === 'sell' ? 'rgba(255,255,255,0.25)' : '#f3e8ff' }};color:{{ $defaultPurpose === 'sell' ? '#fff' : '#7c3aed' }};font-size:9px;padding:2px 7px;border-radius:999px;font-weight:900;margin-left:3px;">NEW</span>
                    </button>
                    @endif
                    @if($heroColoniesEnabled)
                    <a href="{{ route('colonies.index') }}" class="hero-purpose-btn" style="padding:9px 18px;border-radius:12px;font-size:13px;font-weight:800;text-decoration:none;background:rgba(255,255,255,0.9);color:#059669;display:inline-flex;align-items:center;gap:7px;transition:all 0.2s;border:1px solid #d1fae5;box-shadow:0 1px 4px rgba(0,0,0,0.04);">
                        <i class="fas fa-map-location-dot text-xs text-emerald-600"></i> Townships &amp; Plots <span style="background:#d1fae5;color:#065f46;font-size:9px;padding:2px 7px;border-radius:999px;font-weight:900;">EXPLORE</span>
                    </a>
                    @endif
                </div>
                @endif

                <form action="{{ route('rooms.index') }}" method="GET" class="market-search" id="heroSearchForm">
                    <input type="hidden" name="purpose" id="heroPurposeInput" value="{{ $defaultPurpose }}">
                    <div class="market-search-grid">
                          <div class="market-field market-field-location" style="position:relative;">
                              <i class="market-field-icon fas fa-location-dot"></i>
                              <label for="city">Location</label>
                              <input id="city" name="city" value="{{ $displayCity }}" placeholder="City or locality" autocomplete="off">
                              <div id="heroLocalityDropdown" class="locality-suggestions-box" style="display:none;position:absolute;top:100%;left:0;right:0;z-index:999;background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,0.15);border:1px solid #e2e8f0;margin-top:6px;max-height:240px;overflow-y:auto;text-align:left;"></div>
                          </div>
                         <div class="market-field"><i class="market-field-icon fas fa-house"></i><label for="property_type_id">Property Type</label><select id="property_type_id" name="property_type_id"><option value="">Any type</option>@foreach($propertyTypes as $type)<option value="{{ $type->id }}" @selected(request('property_type_id') == $type->id)>{{ $type->name }}</option>@endforeach</select></div>
                         
                         {{-- Budget field: Rent vs Sell --}}
                         <div class="market-field" id="heroBudgetRent" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                             <i class="market-field-icon fas fa-indian-rupee-sign"></i>
                             <label for="max_rent">Monthly Budget</label>
                             <input id="max_rent" type="number" min="0" name="max_rent" placeholder="Max rent (e.g. 15000)" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                         </div>
                         @if($heroSellEnabled)
                         <div class="market-field" id="heroBudgetSell" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                             <i class="market-field-icon fas fa-tag" style="color:#7c3aed;"></i>
                             <label for="max_price">Total Budget (₹)</label>
                             <input id="max_price" type="number" min="0" name="max_price" placeholder="Max price (e.g. 5000000)" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                         </div>
                         @endif

                         {{-- 4th field: Tenant (Rent) / Possession (Sell) --}}
                         <div class="market-field" id="heroFieldTenant" style="{{ $defaultPurpose === 'sell' ? 'display:none;' : '' }}">
                             <i class="market-field-icon fas fa-user"></i>
                             <label for="tenant_type">Preferred For</label>
                             <select id="tenant_type" name="tenant_type[]" {{ $defaultPurpose === 'sell' ? 'disabled' : '' }}>
                                 <option value="">Anyone</option>
                                 @foreach(\App\Models\RoomOption::optionsFor('tenant_type') as $option)
                                     <option value="{{ $option->id }}">{{ $option->label }}</option>
                                 @endforeach
                             </select>
                         </div>
                         @if($heroSellEnabled)
                         <div class="market-field" id="heroFieldPossession" style="{{ $defaultPurpose === 'sell' ? '' : 'display:none;' }}">
                             <i class="market-field-icon fas fa-clock" style="color:#7c3aed;"></i>
                             <label for="hero_possession_status">Possession</label>
                             <select id="hero_possession_status" name="possession_status" {{ $defaultPurpose === 'sell' ? '' : 'disabled' }}>
                                 <option value="">Any status</option>
                                 <option value="ready_to_move">Ready to Move</option>
                                 <option value="under_construction">Under Construction</option>
                             </select>
                         </div>
                         @endif

                        <button type="submit" id="heroSearchBtn"><i class="fas fa-magnifying-glass"></i><span id="heroSearchBtnText">{{ $text('home_search_button','Search Properties') }}</span></button>
                    </div>
                </form>
            </div>
<script>
function setHeroPurpose(purpose) {
    const isSell = purpose === 'sell';
    document.getElementById('heroPurposeInput').value = purpose;
    const btnRent = document.getElementById('heroTabRent');
    const btnSell = document.getElementById('heroTabSell');
    if (btnRent && btnSell) {
        if (isSell) {
            btnSell.style.background = '#7c3aed';
            btnSell.style.color = '#fff';
            btnSell.style.boxShadow = '0 2px 10px rgba(124,58,237,0.35)';
            btnRent.style.background = 'rgba(255,255,255,0.9)';
            btnRent.style.color = '#475569';
            btnRent.style.boxShadow = 'none';
        } else {
            btnRent.style.background = '#2563eb';
            btnRent.style.color = '#fff';
            btnRent.style.boxShadow = '0 2px 10px rgba(37,99,235,0.35)';
            btnSell.style.background = 'rgba(255,255,255,0.9)';
            btnSell.style.color = '#475569';
            btnSell.style.boxShadow = 'none';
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
        btnText.textContent = isSell ? 'Search for Sale' : 'Search Properties';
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
                        <div class="locality-item" style="padding:10px 14px;cursor:pointer;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #f1f5f9;font-size:12px;"
                             onmouseover="this.style.background='#f8fafc'"
                             onmouseout="this.style.background='#fff'"
                             onclick="selectHeroLocality('${item.name.replace(/'/g, "\\'")}')">
                            <span style="font-weight:700;color:#1e293b;display:flex;align-items:center;gap:6px;">
                                <i class="fas fa-location-dot" style="color:#6366f1;font-size:11px;"></i>
                                ${item.name} <span style="font-size:10px;color:#94a3b8;font-weight:500;">(${item.city})</span>
                            </span>
                            <span style="font-size:10px;font-weight:800;color:#059669;background:#ecfdf5;padding:2px 8px;border-radius:6px;">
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
    <div class="market-wrap">
        @include('partials.adsense-slot', ['placement' => 'home_top'])
        <div class="market-stats hero-trust-bar">
            <div class="market-stat"><span><i class="fas fa-circle-check text-emerald-500"></i></span><div><strong>Verified Listings</strong><small>Authentic &amp; Updated</small></div></div>
            <div class="market-stat"><span><i class="fas fa-handshake-slash text-indigo-500"></i></span><div><strong>No Brokerage</strong><small>On Many Listings</small></div></div>
            <div class="market-stat"><span><i class="fas fa-users-viewfinder text-purple-500"></i></span><div><strong>Owner &amp; Broker</strong><small>Direct Contact</small></div></div>
            <div class="market-stat"><span><i class="fas fa-phone-volume text-blue-500"></i></span><div><strong>Easy Contact</strong><small>Call / WhatsApp</small></div></div>
            <div class="market-stat"><span><i class="fas fa-shield-heart text-amber-500"></i></span><div><strong>Trusted Platform</strong><small>Thousands of Users</small></div></div>
        </div>
        @if($cityContext['isFallback'])
            <div class="launch-banner">
                <div><strong>Launching soon in {{ $cityContext['launchingSoonCityName'] }}</strong><span>We're currently active in {{ $cityContext['activeCityName'] }}. Showing verified {{ $cityContext['activeCityName'] }} properties for now.</span></div>
                <a href="{{ route('rooms.index', ['city' => $cityContext['activeCityName']]) }}">View {{ $cityContext['activeCityName'] }}</a>
            </div>
        @endif
    </div>
</section>
