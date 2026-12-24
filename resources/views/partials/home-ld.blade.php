@php
    $siteName = \App\Models\Setting::get('website_name', 'ApnaNest');
    $siteUrl = rtrim(\App\Models\Setting::get('website_url') ?: config('app.url') ?: url('/'), '/');
    $logoUrl = \App\Models\Setting::mediaUrl(\App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo'));
    $contactEmail = trim((string) \App\Models\Setting::get('contact_email', ''));
    $contactPhone = trim((string) \App\Models\Setting::get('contact_phone', ''));
    $socialLinks = array_values(array_filter([
        trim((string) \App\Models\Setting::get('facebook_url', '')),
        trim((string) \App\Models\Setting::get('instagram_url', '')),
        trim((string) \App\Models\Setting::get('twitter_url', '')),
        trim((string) \App\Models\Setting::get('linkedin_url', '')),
    ]));

    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteName,
        'url' => $siteUrl,
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => $siteUrl . '/rooms?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $siteName,
        'url' => $siteUrl,
    ];
    if ($logoUrl !== '') {
        $orgSchema['logo'] = $logoUrl;
    }
    if (!empty($socialLinks)) {
        $orgSchema['sameAs'] = $socialLinks;
    }
    if ($contactEmail !== '' || $contactPhone !== '') {
        $cp = ['@type' => 'ContactPoint', 'contactType' => 'customer support'];
        if ($contactEmail !== '') { $cp['email'] = $contactEmail; }
        if ($contactPhone !== '') { $cp['telephone'] = $contactPhone; }
        $orgSchema['contactPoint'] = $cp;
    }
@endphp
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
