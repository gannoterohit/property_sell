@php
    $gaEnabled = \App\Models\Setting::get('google_ads_enabled') == '1';
    $ga4Id = \App\Models\Setting::get('ga4_measurement_id');
    $adsId = \App\Models\Setting::get('google_ads_tag_id');
    $adsConversionLabel = \App\Models\Setting::get('google_ads_conversion_label');
    $adsenseEnabled = \App\Models\Setting::get('adsense_enabled') == '1';
    $adsenseId = \App\Models\Setting::get('adsense_client_id');
    $metaPixelEnabled = \App\Models\Setting::get('meta_pixel_enabled', '0') == '1';
    $metaPixelIdRaw = trim((string) \App\Models\Setting::get('meta_pixel_id', ''));
    $metaPixelId = '';
    if ($metaPixelIdRaw !== '') {
        if (preg_match('/(\d{12,20})/', $metaPixelIdRaw, $pixelMatches)) {
            $metaPixelId = $pixelMatches[1];
        } else {
            $metaPixelId = $metaPixelIdRaw;
        }
    }
    $isPrivateRoute = request()->routeIs('admin.*', 'owner.*', 'dashboard', 'profile.*', 'wallet', 'referral.*', 'wishlist.*', 'complaints.*');
    $isProd = app()->environment('production');
@endphp

<!-- Google Consent Mode v2 Defaults + Consent-Gated Tracking Loader -->
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){ window.dataLayer.push(arguments); }
gtag('consent', 'default', {
    analytics_storage: 'denied',
    ad_storage: 'denied',
    ad_user_data: 'denied',
    ad_personalization: 'denied',
    functionality_storage: 'denied',
    personalization_storage: 'denied',
    wait_for_update: 500
});
</script>
<script>
(function () {
    const IS_PROD = @json($isProd);
    const IS_PRIVATE = @json($isPrivateRoute);
    const GA4_ID = @json($ga4Id ?: '');
    const ADS_ENABLED = @json($gaEnabled);
    const ADS_ID = @json($adsId ?: '');
    const ADS_LABEL = @json($adsConversionLabel ?: '');
    const ADSENSE_ENABLED = @json($adsenseEnabled);
    const ADSENSE_ID = @json($adsenseId ?: '');
    const META_ENABLED = @json($metaPixelEnabled);
    const META_ID = @json($metaPixelId ?: '');

    let gaLoaded = false;
    let adsenseLoaded = false;
    let metaLoaded = false;

    window.trackMetaPixel = function () {};
    window.trackAdsConversion = function () {};

    function hasConsent(category) {
        if (typeof window.apnaHasConsent === 'function') {
            return window.apnaHasConsent(category);
        }
        try {
            const raw = localStorage.getItem('apnanest_cookie_consent');
            if (!raw) return false;
            const parsed = JSON.parse(raw);
            return !!(parsed && parsed[category] === true);
        } catch (_) { return false; }
    }

    function loadScript(src, attrs) {
        const s = document.createElement('script');
        s.async = true;
        s.src = src;
        if (attrs) Object.keys(attrs).forEach(k => s.setAttribute(k, attrs[k]));
        document.head.appendChild(s);
    }

    function updateGoogleConsentMode() {
        if (typeof window.gtag !== 'function') return;
        const analytics = hasConsent('analytics') ? 'granted' : 'denied';
        const marketing = hasConsent('marketing') ? 'granted' : 'denied';
        const functional = hasConsent('functional') ? 'granted' : 'denied';
        window.gtag('consent', 'update', {
            analytics_storage: analytics,
            ad_storage: marketing,
            ad_user_data: marketing,
            ad_personalization: marketing,
            functionality_storage: functional,
            personalization_storage: functional
        });
    }

    function initConsentedScripts() {
        updateGoogleConsentMode();
        if (!IS_PROD || IS_PRIVATE) return;

        // Analytics: GA4
        if (!gaLoaded && hasConsent('analytics') && (GA4_ID || (ADS_ENABLED && ADS_ID))) {
            gaLoaded = true;
            const primaryTag = GA4_ID || ADS_ID;
            loadScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(primaryTag));
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { window.dataLayer.push(arguments); };
            window.gtag('js', new Date());
            if (GA4_ID) window.gtag('config', GA4_ID);
            if (ADS_ENABLED && ADS_ID && hasConsent('marketing')) {
                window.gtag('config', ADS_ID);
            }
            window.trackAdsConversion = function (label, value, currency) {
                if (!ADS_ENABLED || !ADS_ID || !label || !hasConsent('marketing')) return;
                window.gtag('event', 'conversion', {
                    'send_to': ADS_ID + '/' + label,
                    'value': value || 1.0,
                    'currency': currency || 'INR'
                });
            };
        }

        // Marketing: AdSense
        if (!adsenseLoaded && hasConsent('marketing') && ADSENSE_ENABLED && ADSENSE_ID) {
            adsenseLoaded = true;
            loadScript('https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' + encodeURIComponent(ADSENSE_ID), { crossorigin: 'anonymous' });
        }

        // Marketing: Meta Pixel
        if (!metaLoaded && hasConsent('marketing') && META_ENABLED && META_ID) {
            metaLoaded = true;
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}
            (window, document,'script','https://connect.facebook.net/en_US/fbevents.js');
            window.fbq('init', META_ID);
            window.fbq('track', 'PageView');
            window.trackMetaPixel = function (eventName, params) {
                if (typeof window.fbq === 'function' && hasConsent('marketing')) {
                    window.fbq('track', eventName, params || {});
                }
            };
        }
    }

    window.trackRoomNestAnalytics = function (eventName, params = {}) {
        if (!hasConsent('analytics')) return;
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!token || !eventName) return;

        const payload = {
            event_name: eventName,
            room_id: params.room_id || (Array.isArray(params.content_ids) ? params.content_ids[0] : null),
            payment_id: params.payment_id || null,
            city: params.city || null,
            amount: params.amount || params.value || null,
            currency: params.currency || 'INR',
            url: window.location.href,
            referrer: document.referrer || null,
            payload: params
        };

        fetch(@json(route('analytics.events.store')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(payload),
            credentials: 'same-origin'
        }).catch(() => {});
    };

    window.trackRoomNestEvent = function (eventName, params = {}) {
        if (hasConsent('marketing')) {
            window.trackMetaPixel?.(eventName, params);
        }
        window.trackRoomNestAnalytics?.(eventName, params);

        if (typeof window.gtag === 'function' && hasConsent('analytics')) {
            const gaEventMap = {
                'ViewContent': 'view_item',
                'Search': 'search',
                'InitiateCheckout': 'begin_checkout',
                'Purchase': 'purchase'
            };
            const gaEvent = gaEventMap[eventName] || eventName;
            window.gtag('event', gaEvent, params);
        }

        if (IS_PROD && ADS_ENABLED && ADS_ID && ADS_LABEL && eventName === 'Purchase' && hasConsent('marketing')) {
            window.trackAdsConversion(ADS_LABEL, params.amount || params.value || 1.0);
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        initConsentedScripts();
        if (!IS_PRIVATE && hasConsent('analytics')) {
            window.trackRoomNestAnalytics('PageView', {
                city: new URLSearchParams(window.location.search).get('city')
            });
        }
    });

    window.addEventListener('apna:cookie-consent-updated', function () {
        initConsentedScripts();
    });
})();
</script>
