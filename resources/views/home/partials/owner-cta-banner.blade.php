@php
    $ownerCtaImage = \App\Models\Setting::get('owner_cta_image');
    $ownerCtaImageUrl = $ownerCtaImage 
        ? \App\Models\Setting::mediaUrl($ownerCtaImage) 
        : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80';
@endphp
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
                        <i class="fas fa-tag"></i> 100% Free &amp; Zero Brokerage
                    </span>
                    
                    <h2 class="owner-title">
                        Are You a Property Owner @if(!empty($displayCity))in {{ $displayCity }}@endif?
                    </h2>
                    
                    <p class="owner-subtitle">
                        List your Flat, Room, PG, House or Plot for <strong class="text-white">FREE</strong> and connect with thousands of verified tenants &amp; buyers directly. No middlemen, no commission delays.
                    </p>

                    <div class="owner-perks">
                        <span class="owner-perk-item">
                            <i class="fas fa-circle-check"></i> Free Listing Under 2 Mins
                        </span>
                        <span class="owner-perk-item">
                            <i class="fas fa-circle-check"></i> Direct Calls &amp; WhatsApp
                        </span>
                        <span class="owner-perk-item">
                            <i class="fas fa-circle-check"></i> 100% Privacy Protected
                        </span>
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
                        
                        @if(Route::has('plans'))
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
                        <img src="{{ $ownerCtaImageUrl }}" alt="Property Owner" width="600" height="380" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer" class="owner-visual-img" onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80'">
                        
                        <!-- Floating Glassmorphic Feature Pill -->
                        <div class="owner-visual-float-badge">
                            <div class="float-badge-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div>
                                <strong>Instant Inquiries</strong>
                                <small>Direct calls on your phone</small>
                            </div>
                        </div>

                        <div class="owner-visual-verified-badge">
                            <i class="fas fa-shield-halved"></i> 100% Verified Owners
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
