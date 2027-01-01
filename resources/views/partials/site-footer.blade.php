@php
    static $footerData;
    if (!isset($footerData)) {
        $websiteName = \App\Models\Setting::get('website_name', 'ApnaNest');
        $footerLogo = \App\Models\Setting::get('footer_logo');
        $contactPhone = trim((string) \App\Models\Setting::get('contact_phone', ''));
        $contactEmail = trim((string) \App\Models\Setting::get('contact_email', ''));
        $businessHours = trim((string) \App\Models\Setting::get('business_hours', ''));
        $playStoreUrl = trim((string) \App\Models\Setting::get('play_store_url'));
        $appStoreUrl = trim((string) \App\Models\Setting::get('app_store_url'));

        $social = [];
        foreach ([
            'facebook' => \App\Models\Setting::get('facebook_url'),
            'twitter' => \App\Models\Setting::get('twitter_url'),
            'instagram' => \App\Models\Setting::get('instagram_url'),
            'linkedin' => \App\Models\Setting::get('linkedin_url'),
        ] as $platform => $url) {
            $url = trim((string) $url);
            if ($url && $url !== '#') {
                $social[$platform] = $url;
            }
        }

        try {
            $legalCmsPages = \App\Models\CmsPage::published()->where('category', 'legal')->orderBy('sort_order')->orderBy('title')->get();
            $guidesCmsPages = \App\Models\CmsPage::published()->where('category', 'guides')->orderBy('sort_order')->orderBy('title')->get();
        } catch (\Throwable $e) {
            $legalCmsPages = collect();
            $guidesCmsPages = collect();
        }

        $footerData = compact(
            'websiteName', 'footerLogo', 'contactPhone', 'contactEmail',
            'businessHours', 'playStoreUrl', 'appStoreUrl', 'social', 'legalCmsPages', 'guidesCmsPages'
        );
    }
    extract($footerData);

    $rentOn = \App\Models\Setting::isRentEnabled();
    $sellOn = \App\Models\Setting::isSellEnabled();
    $coloniesOn = \App\Models\Setting::isColoniesEnabled();
    $brokerOn = \App\Models\Setting::isBrokerModuleEnabled();

    $footerDescription = trim((string) \App\Models\Setting::get('footer_description'));
    if ($footerDescription === '') {
        $actionPhrase = match (true) {
            $rentOn && $sellOn => 'rent and buy verified properties',
            $sellOn => 'buy verified properties',
            default => 'rent verified rooms, PGs & flats',
        };
        $footerDescription = "Trusted real estate platform to {$actionPhrase}. Connect directly with verified owners"
            . ($brokerOn ? ' and trusted agents' : '')
            . ' with zero hassle.';
    }

    $legalSlugs = $legalCmsPages->pluck('slug')->map(fn ($s) => strtolower((string) $s))->all();
    $footerCityContext = \App\Services\CityOperations::resolve(request('city'), session('user_city'));
    $currentFooterCity = $footerCityContext['activeCityName'] ?? $footerCityContext['defaultCityName'] ?? 'Bhopal';
    $currentCityLocalities = \App\Services\CityOperations::getPopularLocalities($currentFooterCity, 10);
    $otherCities = \App\Models\City::where('is_active', true)
        ->where('name', '!=', $currentFooterCity)
        ->orderBy('sort_order')
        ->get();
@endphp

<footer class="apna-footer">
    <div class="apna-footer-wrap">
        <div class="apna-footer-grid">
            <div class="apna-footer-brand-col">
                <a href="{{ route('home') }}" class="apna-footer-brand">
                    @if($footerLogo)
                        <img src="{{ \App\Models\Setting::mediaUrl($footerLogo) }}" alt="{{ $websiteName }}" width="54" height="54" loading="lazy" decoding="async" style="height: 54px; width: auto;">
                        <span class="apna-footer-brand-name" style="font-family:'Playfair Display',Georgia,serif; font-size:21px; font-weight:700; color:var(--text-on-dark, #F6F3EC); letter-spacing:0.01em;">{{ $websiteName }}</span>
                    @else
                        <span class="apna-footer-brand-icon"><i class="fas fa-home"></i></span>
                        <span class="apna-footer-brand-name">{{ $websiteName }}</span>
                    @endif
                </a>
                <p class="apna-footer-desc">{{ $footerDescription }}</p>
                @if(count($social))
                    <div class="apna-footer-social">
                        @foreach($social as $platform => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($platform) }}">
                                <i class="fab fa-{{ $platform === 'facebook' ? 'facebook-f' : ($platform === 'linkedin' ? 'linkedin-in' : $platform) }}"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="apna-footer-col">
                <h3>Quick Links</h3>
                <ul class="apna-footer-list">
                    @if($sellOn)
                        <li><a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="{{ request()->fullUrlIs('*purpose=sell*') ? 'is-active' : '' }}"><i class="fas fa-tag"></i> Properties For Sale</a></li>
                    @endif
                    @if($rentOn)
                        <li><a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="{{ request()->routeIs('rooms.index') && request('purpose') === 'rent' ? 'is-active' : '' }}"><i class="fas fa-key"></i> Properties For Rent</a></li>
                    @endif
                    @if($coloniesOn)
                        <li><a href="{{ route('colonies.index') }}" class="{{ request()->routeIs('colonies.*') ? 'is-active' : '' }}"><i class="fas fa-map-location-dot"></i> Colonies &amp; Townships</a></li>
                    @endif
                    @if($rentOn || $sellOn)
                        <li><a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.index') && !request('purpose') ? 'is-active' : '' }}">All Properties Directory</a></li>
                    @endif
                    <li><a href="{{ route('pages.how-it-works') }}" class="{{ request()->routeIs('pages.how-it-works') ? 'is-active' : '' }}">How It Works</a></li>
                    <li><a href="{{ route('pages.faq') }}" class="{{ request()->routeIs('pages.faq') ? 'is-active' : '' }}">FAQ</a></li>
                    <li><a href="{{ route('blogs.index') }}" class="{{ request()->routeIs('blogs.*') ? 'is-active' : '' }}">Blog</a></li>
                    <li><a href="{{ route('seo.html-sitemap') }}" class="{{ request()->routeIs('seo.html-sitemap') ? 'is-active' : '' }}">Sitemap</a></li>
                </ul>
            </div>

            <div class="apna-footer-col">
                <h3>Legal &amp; Policies</h3>
                <ul class="apna-footer-list">
                    @foreach($legalCmsPages as $cmsPage)
                        <li><a href="{{ route('pages.show', ['slug' => $cmsPage->slug]) }}" class="{{ request()->is('page/' . $cmsPage->slug) ? 'is-active' : '' }}">{{ $cmsPage->title }}</a></li>
                    @endforeach
                    @unless(in_array('privacy-policy', $legalSlugs, true))
                        <li><a href="{{ route('pages.show', ['slug' => 'privacy-policy']) }}" class="{{ request()->is('page/privacy-policy') ? 'is-active' : '' }}">Privacy Policy</a></li>
                    @endunless
                    @unless(in_array('terms-and-conditions', $legalSlugs, true) || in_array('terms', $legalSlugs, true))
                        <li><a href="{{ route('pages.show', ['slug' => 'terms-and-conditions']) }}" class="{{ request()->is('page/terms-and-conditions') ? 'is-active' : '' }}">Terms &amp; Conditions</a></li>
                    @endunless
                    <li><a href="{{ route('cookie-policy') }}" class="{{ request()->routeIs('cookie-policy') ? 'is-active' : '' }}">Cookie Policy</a></li>
                    <li><button type="button" data-cookie-open-prefs onclick="if(window.apnaCookieOpenModal){ window.apnaCookieOpenModal(); }">Cookie Settings</button></li>
                </ul>
            </div>

            <div class="apna-footer-col">
                <h3>Guides &amp; Support</h3>
                <ul class="apna-footer-list">
                    @forelse($guidesCmsPages as $cmsPage)
                        <li><a href="{{ route('pages.show', ['slug' => $cmsPage->slug]) }}" class="{{ request()->is('page/' . $cmsPage->slug) ? 'is-active' : '' }}">{{ $cmsPage->title }}</a></li>
                    @empty
                        <li><a href="{{ route('pages.contact') }}" class="{{ request()->routeIs('pages.contact') ? 'is-active' : '' }}">Support Center</a></li>
                    @endforelse
                </ul>
            </div>

            <div class="apna-footer-col">
                <h3>Contact Us</h3>
                <ul class="apna-footer-list">
                    @if($contactPhone)
                        <li><a href="tel:{{ $contactPhone }}"><i class="fas fa-phone-alt"></i> {{ $contactPhone }}</a></li>
                    @endif
                    @if($contactEmail)
                        <li><a href="mailto:{{ $contactEmail }}"><i class="far fa-envelope"></i> {{ $contactEmail }}</a></li>
                    @endif
                    @if($businessHours)
                        <li style="display:flex; align-items:flex-start; gap:7px; color:rgba(250,249,246,0.7); font-size:13px;">
                            <i class="far fa-clock" style="color:var(--accent-gold, #C8A45D); font-size:11px; margin-top:4px; width:14px; text-align:center;"></i>
                            <span>{{ $businessHours }}</span>
                        </li>
                    @endif
                    @if(!$contactPhone && !$contactEmail && !$businessHours)
                        <li style="color:rgba(250,249,246,0.65); font-size:12.5px; line-height:1.5;">Have a question about a listing or need help? Reach out to our team.</li>
                    @endif
                </ul>
                <a href="{{ route('pages.contact') }}" class="apna-footer-contact-btn">
                    <i class="fas fa-paper-plane"></i>
                    <span>Contact Support</span>
                </a>
                @if($playStoreUrl || $appStoreUrl)
                    <div style="margin-top: 18px;">
                        <h4 style="color:var(--text-on-dark, #FAF9F6); font-size:10.5px; font-weight:800; letter-spacing:0.1em; text-transform:uppercase; margin:0 0 8px;">Get the App</h4>
                        <div style="display:flex; flex-wrap:wrap; gap:6px;">
                            @if($playStoreUrl)
                                <a href="{{ $playStoreUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; padding:7px 10px; border:1px solid rgba(250,249,246,0.18); background:rgba(255,255,255,0.05); color:#FAF9F6; font-size:11.5px; font-weight:700; text-decoration:none;"><i class="fab fa-google-play"></i> Google Play</a>
                            @endif
                            @if($appStoreUrl)
                                <a href="{{ $appStoreUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; padding:7px 10px; border:1px solid rgba(250,249,246,0.18); background:rgba(255,255,255,0.05); color:#FAF9F6; font-size:11.5px; font-weight:700; text-decoration:none;"><i class="fab fa-apple"></i> App Store</a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($rentOn || $sellOn || $coloniesOn)
            <div class="apna-footer-destinations">
                <div class="apna-footer-dest-head">
                    <h4><i class="fas fa-location-dot"></i> Popular Property Destinations in {{ $currentFooterCity }}</h4>
                    @if($otherCities->isNotEmpty())
                        <div style="font-size:12px; color:rgba(250,249,246,0.58); display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
                            <span>Other Cities:</span>
                            @foreach($otherCities as $otherCity)
                                <a href="{{ route('rooms.index', ['city' => $otherCity->name]) }}" style="color:rgba(250,249,246,0.82); text-decoration:underline;">{{ $otherCity->name }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="apna-footer-dest-links">
                    <a href="{{ route('rooms.index', ['city' => $currentFooterCity]) }}" class="is-primary">Properties in {{ $currentFooterCity }}</a>
                    @if($rentOn)
                        <a href="{{ route('rooms.index', ['city' => $currentFooterCity, 'purpose' => 'rent']) }}">Rent in {{ $currentFooterCity }}</a>
                    @endif
                    @if($sellOn)
                        <a href="{{ route('rooms.index', ['city' => $currentFooterCity, 'purpose' => 'sell']) }}">Buy in {{ $currentFooterCity }}</a>
                    @endif
                    @if($coloniesOn)
                        <a href="{{ route('colonies.index', ['city' => $currentFooterCity]) }}">Colonies in {{ $currentFooterCity }}</a>
                    @endif
                    @foreach($currentCityLocalities as $loc)
                        <a href="{{ route('rooms.index', ['city' => $currentFooterCity, 'q' => $loc]) }}">{{ $loc }} ({{ $currentFooterCity }})</a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="apna-footer-bottom">
            <p style="margin:0;">&copy; {{ date('Y') }} {{ $websiteName }}. All rights reserved.</p>
            <div class="apna-footer-trust">
                <span><i class="fas fa-shield-alt"></i> Secure Payments</span>
                <span><i class="fas fa-check-circle"></i> Verified Listings</span>
            </div>
        </div>
    </div>
</footer>
