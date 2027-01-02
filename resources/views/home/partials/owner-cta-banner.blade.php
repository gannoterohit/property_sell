@php
    $oVal = fn (string $k, string $d = '') => ($v = trim((string) \App\Models\Setting::get($k))) !== '' ? $v : $d;
    $ownerCtaEnabled = (string) \App\Models\Setting::get('home_owner_cta_enabled', '1') === '1';
    $ownerCtaImage = \App\Models\Setting::get('owner_cta_image');
    $ownerCtaImageUrl = $ownerCtaImage ? \App\Models\Setting::mediaUrl($ownerCtaImage) : null;
    $ownerPerksRaw = $oVal('home_owner_cta_perks', "Free Listing Under 2 Mins\nDirect Calls & WhatsApp\n100% Privacy Protected");
    $ownerPerks = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $ownerPerksRaw))));
@endphp
@if($ownerCtaEnabled && \App\Models\Setting::isOwnerModuleEnabled() && \App\Models\Setting::areNewListingsEnabled())
<section class="market-section py-6">
    <div class="market-wrap">
        <div class="market-owner-banner">
            <div class="owner-banner-decor">
                <i class="fas fa-city"></i>
            </div>
            
            <div class="owner-banner-grid">
                <!-- Left Column: Content & Buttons -->
                <div class="owner-banner-content">
                    <span class="owner-badge">
                        <i class="fas fa-tag"></i> {{ $oVal('home_owner_cta_badge', '100% Free & Zero Brokerage') }}
                    </span>
                    
                    <h2 class="owner-title">
                        {{ $oVal('home_owner_cta_title', 'Are You a Property Owner') }} @if(!empty($displayCity))in {{ $displayCity }}@endif?
                    </h2>
                    
                    <p class="owner-subtitle">
                        {{ $oVal('home_owner_cta_subtitle', 'List your Flat, Room, PG, House or Plot for FREE and connect with thousands of verified tenants & buyers directly. No middlemen, no commission delays.') }}
                    </p>

                    <div class="owner-perks">
                        @foreach($ownerPerks as $perk)
                            <span class="owner-perk-item">
                                <i class="fas fa-circle-check"></i> {{ $perk }}
                            </span>
                        @endforeach
                    </div>

                    <div class="owner-actions">
                        @if(Route::has('owner.rooms.create'))
                        <a href="{{ route('owner.rooms.create') }}" class="owner-btn-primary">
                            <i class="fas fa-plus-circle"></i> Post Property FREE
                        </a>
                        @else
                        <a href="{{ route('register', ['role' => 'owner']) }}" class="owner-btn-primary">
                            <i class="fas fa-plus-circle"></i> Post Property FREE
                        </a>
                        @endif
                        
                        @if(\App\Models\Setting::isSubscriptionEnabled() && Route::has('plans'))
                        <a href="{{ route('plans') }}" class="owner-btn-secondary">
                            View Plans <i class="fas fa-arrow-right"></i>
                        </a>
                        @elseif(Route::has('pages.how-it-works'))
                        <a href="{{ route('pages.how-it-works') }}" class="owner-btn-secondary">
                            How It Works <i class="fas fa-arrow-right"></i>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Right Column: Dynamic Admin Image Display -->
                <div class="owner-banner-visual">
                    <div class="owner-visual-card">
                        @if($ownerCtaImageUrl)
                            <img src="{{ $ownerCtaImageUrl }}" alt="Property Owner" width="600" height="380" loading="lazy" decoding="async" class="owner-visual-img" onerror="this.style.display='none';">
                        @else
                            <div class="owner-visual-img" style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;min-height:240px;background:linear-gradient(135deg, rgba(var(--accent-gold-rgb, 212, 175, 106), 0.14) 0%, rgba(15, 29, 50, 0.96) 100%);border:1px solid rgba(var(--accent-gold-rgb, 212, 175, 106), 0.22);border-radius:12px;">
                                <i class="fas fa-house-chimney" style="font-size:64px;color:rgba(var(--accent-gold-rgb, 212, 175, 106), 0.35);"></i>
                            </div>
                        @endif
                        
                        <!-- Floating Glassmorphic Feature Pill -->
                        <div class="owner-visual-float-badge">
                            <div class="float-badge-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div>
                                <strong>{{ $oVal('home_owner_cta_float_title', 'Instant Inquiries') }}</strong>
                                <small>{{ $oVal('home_owner_cta_float_subtitle', 'Direct calls on your phone') }}</small>
                            </div>
                        </div>

                        <div class="owner-visual-verified-badge">
                            <i class="fas fa-shield-halved"></i> {{ $oVal('home_owner_cta_verified_badge', '100% Verified Owners') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
