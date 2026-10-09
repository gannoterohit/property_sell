@php
    $appPlayStore = \App\Models\Setting::get('play_store_url', '#');
    $appAppStore = \App\Models\Setting::get('app_store_url', '#');
    $websiteName = \App\Models\Setting::get('website_name', 'ApnaNest');
@endphp
<section class="market-section py-10 bg-slate-50 border-t border-slate-200/80">
    <div class="market-wrap">
        <div class="app-download-banner">
            <div class="app-download-content">
                <div class="app-icon-box">
                    <i class="fas fa-mobile-screen-button"></i>
                    <span>MOBILE APP</span>
                </div>
                
                <div>
                    <span class="app-pill-badge">
                        <i class="fas fa-bolt text-amber-500"></i> Fast &amp; Easy On Mobile
                    </span>
                    <h2 class="app-heading">Find Properties on the Go!</h2>
                    <p class="app-subtext">Download the {{ $websiteName }} mobile app for instant notifications, direct WhatsApp owner chat &amp; saved searches.</p>
                </div>
            </div>

            <div class="app-download-actions">
                <div class="app-qr-card">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url()->current()) }}" alt="Scan QR Code" width="100" height="100" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer">
                    <span>Scan to Open</span>
                </div>
                
                <div class="app-store-btns">
                    <a href="{{ $appPlayStore && $appPlayStore !== '#' ? $appPlayStore : '#' }}" class="store-badge-btn">
                        <i class="fab fa-google-play text-emerald-400"></i>
                        <div>
                            <small>GET IT ON</small>
                            <strong>Google Play</strong>
                        </div>
                    </a>
                    
                    <a href="{{ $appAppStore && $appAppStore !== '#' ? $appAppStore : '#' }}" class="store-badge-btn">
                        <i class="fab fa-apple text-white"></i>
                        <div>
                            <small>Download on the</small>
                            <strong>App Store</strong>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
