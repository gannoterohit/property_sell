@php
    $siteName = \App\Models\Setting::get('website_name', 'ApnaNest');
    $defaultDescription = \App\Models\Setting::get('seo_meta_description', 'Find verified rooms, flats, and PGs for rent in your city.');
    $defaultKeywords = \App\Models\Setting::get('seo_meta_keywords', 'room for rent, flat for rent, pg, rental property');
    $defaultImage = \App\Models\Setting::mediaUrl(\App\Models\Setting::get('website_logo')) ?: asset('assets/images/og-image.jpg');
    $siteUrl = trim((string) \App\Models\Setting::get('website_url', ''));
    $siteBase = $siteUrl !== '' ? rtrim($siteUrl, '/') : null;
    $toPublicUrl = function ($url) use ($siteBase) {
        if (!$siteBase || !$url) {
            return $url;
        }

        $parts = parse_url($url);
        if (!$parts || empty($parts['path'])) {
            return $url;
        }

        $host = $parts['host'] ?? null;
        $currentHost = parse_url(url('/'), PHP_URL_HOST);
        $configuredHost = parse_url($siteBase, PHP_URL_HOST);
        $isLocalHost = in_array($host, ['localhost', '127.0.0.1'], true);
        if ($host && !$isLocalHost && $host !== $currentHost && $host !== $configuredHost) {
            return $url;
        }

        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        return $siteBase . $parts['path'] . $query;
    };
    $decodeEntities = static fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $title = $decodeEntities(trim($__env->yieldContent('title')) ?: $siteName);
    $description = $decodeEntities(trim($__env->yieldContent('description')) ?: $defaultDescription);
    $keywords = $decodeEntities(trim($__env->yieldContent('keywords')) ?: $defaultKeywords);
    $canonical = $toPublicUrl(trim($__env->yieldContent('canonical')) ?: url()->current());
    $ogTitle = $decodeEntities(trim($__env->yieldContent('og_title')) ?: $title);
    $ogDescription = $decodeEntities(trim($__env->yieldContent('og_description')) ?: $description);
    $ogUrl = $toPublicUrl(trim($__env->yieldContent('og_url')) ?: $canonical);
    $ogImage = $toPublicUrl(trim($__env->yieldContent('og_image')) ?: $defaultImage);
@endphp

<!-- Canonical -->
<link rel="canonical" href="{{ $canonical }}">

<!-- Open Graph -->
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $ogUrl }}">
@if($ogImage)
<meta property="og:image" content="{{ $ogImage }}">
@endif
<meta property="og:type" content="@yield('og_type', 'website')">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
@if($ogImage)
<meta name="twitter:image" content="{{ $ogImage }}">
@endif

<!-- Sitemap link -->
<link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">

@stack('head')

@php
    $gscRaw = trim((string) \App\Models\Setting::get('google_search_console_code', ''));
    $gsc = '';
    if ($gscRaw !== '') {
        if (preg_match('/content=[\'"]([^\'"]+)[\'"]/i', $gscRaw, $matches)) {
            $gsc = trim($matches[1]);
        } else {
            $gsc = trim(strip_tags($gscRaw));
        }
    }
@endphp

@if($gsc !== '')
    <meta name="google-site-verification" content="{{ $gsc }}">
@endif

@php
    $fbDomainVerificationRaw = trim((string) \App\Models\Setting::get('facebook_domain_verification', ''));
    $fbDomainVerification = '';
    if ($fbDomainVerificationRaw !== '') {
        if (preg_match('/content=[\'"]([^\'"]+)[\'"]/i', $fbDomainVerificationRaw, $fbMatches)) {
            $fbDomainVerification = trim($fbMatches[1]);
        } else {
            $fbDomainVerification = trim(strip_tags($fbDomainVerificationRaw));
        }
    }
@endphp

@if($fbDomainVerification !== '')
    <meta name="facebook-domain-verification" content="{{ $fbDomainVerification }}">
@endif
