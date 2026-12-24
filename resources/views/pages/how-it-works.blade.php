@extends('layouts.public')

@section('title', ($title ?? 'How It Works') . ' - ' . \App\Models\Setting::get('website_name', 'ApnaNest'))
@section('description', $metaDescription ?: 'Learn how users find verified properties and connect directly with owners.')

@php
    $hiwHeroImagesRaw = \App\Models\Setting::get('hiw_hero_images');
    $hiwHeroImages = is_string($hiwHeroImagesRaw) ? json_decode($hiwHeroImagesRaw, true) : (is_array($hiwHeroImagesRaw) ? $hiwHeroImagesRaw : []);
    if (!is_array($hiwHeroImages) || empty($hiwHeroImages)) {
        $legacy = \App\Models\Setting::get('hiw_hero_image');
        if ($legacy) $hiwHeroImages = [$legacy];
    }
    $hiwHeroImages = array_values(array_filter($hiwHeroImages));
    $hiwHeroImageUrls = array_map(fn($p) => \App\Models\Setting::mediaUrl($p), $hiwHeroImages);
    $ownerOn = \App\Models\Setting::isOwnerModuleEnabled();
    $safetyUrl = \App\Models\CmsPage::where('slug', 'safety-tips')->where('status', 'published')->exists()
        ? route('pages.show', 'safety-tips')
        : route('pages.contact');
@endphp

@section('content')
<main class="apna-hiw-page">
    <section class="apna-hiw-hero">
        @if(count($hiwHeroImageUrls))
            <div class="apna-hiw-hero-slides" aria-hidden="true">
                @foreach($hiwHeroImageUrls as $i => $url)
                    <div class="apna-hiw-hero-slide {{ $i === 0 ? 'is-active' : '' }}" style="background-image:url('{{ $url }}')"></div>
                @endforeach
            </div>
            <div class="apna-hiw-hero-overlay"></div>
        @endif

        <div class="apna-hiw-wrap apna-hiw-hero-inner">
            <div>
                <span class="apna-hiw-eyebrow">
                    <i class="fas fa-route"></i>
                    {{ \App\Models\Setting::get('hiw_hero_eyebrow', 'Simple & Transparent Renting') }}
                </span>
                <h1>
                    {{ \App\Models\Setting::get('hiw_hero_title', 'Find the right property.') }}
                    <br>
                    <span>{{ \App\Models\Setting::get('hiw_hero_highlight', 'Connect directly.') }}</span>
                </h1>
                <p>{{ \App\Models\Setting::get('hiw_hero_description', '') }}</p>
                <div class="apna-hiw-actions">
                    <a href="{{ route('rooms.index') }}" class="apna-hiw-btn-primary">
                        <i class="fas fa-search"></i>
                        <span>{{ \App\Models\Setting::get('hiw_primary_button_label', 'Browse Rentals') }}</span>
                    </a>
                    @if($ownerOn)
                        <a href="{{ route('register', ['role' => 'owner']) }}" class="apna-hiw-btn-secondary">
                            <i class="fas fa-plus"></i>
                            <span>{{ \App\Models\Setting::get('hiw_secondary_button_label', 'List a Property') }}</span>
                        </a>
                    @else
                        <a href="{{ route('rooms.map') }}" class="apna-hiw-btn-secondary">
                            <i class="fas fa-map-location-dot"></i>
                            <span>{{ \App\Models\Setting::get('hiw_secondary_button_label', 'Explore on Map') }}</span>
                        </a>
                    @endif
                </div>
            </div>

            @if(($items['hero_feature'] ?? collect())->isNotEmpty())
                <div class="apna-hiw-feature-stack">
                    @foreach($items['hero_feature'] as $item)
                        <div class="apna-hiw-feature">
                            <span class="apna-hiw-feature-icon"><i class="fas {{ $item->icon ?: 'fa-check' }}"></i></span>
                            <div>
                                <strong>{{ $item->title }}</strong>
                                @if(!empty($item->description))
                                    <span>{{ $item->description }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if(($items['seeker_step'] ?? collect())->isNotEmpty())
        <section class="apna-hiw-section">
            <div class="apna-hiw-wrap">
                <div class="apna-hiw-head">
                    <span class="apna-hiw-kicker">{{ \App\Models\Setting::get('hiw_seeker_eyebrow', 'For Tenants & Students') }}</span>
                    <h2>{{ \App\Models\Setting::get('hiw_seeker_title', 'Find & Move Into Your Next Home in 3 Steps') }}</h2>
                    <p>{{ \App\Models\Setting::get('hiw_seeker_description', '') }}</p>
                </div>

                <div class="apna-hiw-grid-3">
                    @foreach($items['seeker_step'] as $idx => $item)
                        <article class="apna-hiw-card">
                            <div class="apna-hiw-card-top">
                                <span class="apna-hiw-step-num">{{ $item->badge ?: str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="apna-hiw-card-icon"><i class="fas {{ $item->icon ?: 'fa-check' }}"></i></span>
                            </div>
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if(($items['owner_step'] ?? collect())->isNotEmpty())
        <section class="apna-hiw-section is-white">
            <div class="apna-hiw-wrap apna-hiw-owner-layout">
                <div class="apna-hiw-owner-copy">
                    <span class="apna-hiw-kicker">{{ \App\Models\Setting::get('hiw_owner_eyebrow', 'For Property Owners') }}</span>
                    <h2>{{ \App\Models\Setting::get('hiw_owner_title', 'List & Rent Out Your Property Smoothly') }}</h2>
                    <p>{{ \App\Models\Setting::get('hiw_owner_description', '') }}</p>
                    <a href="{{ $ownerOn && Route::has('plans') ? route('plans') : route('pages.contact') }}" class="apna-hiw-owner-link">
                        <span>{{ \App\Models\Setting::get('hiw_owner_button_label', 'Contact Team') }}</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="apna-hiw-grid-3">
                    @foreach($items['owner_step'] as $idx => $item)
                        <article class="apna-hiw-card is-dark-top">
                            <div class="apna-hiw-card-top">
                                <span class="apna-hiw-step-num">{{ $item->badge ?: str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="apna-hiw-card-icon"><i class="fas {{ $item->icon ?: 'fa-check' }}"></i></span>
                            </div>
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="apna-hiw-section">
        <div class="apna-hiw-wrap">
            <div class="apna-hiw-safety">
                <div class="apna-hiw-safety-left">
                    <span class="apna-hiw-safety-icon"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h2>{{ \App\Models\Setting::get('hiw_safety_title', 'Your Safety Comes First') }}</h2>
                        <p>{{ \App\Models\Setting::get('hiw_safety_description', '') }}</p>
                    </div>
                </div>
                <a href="{{ $safetyUrl }}" class="apna-hiw-safety-btn">
                    <span>{{ \App\Models\Setting::get('hiw_safety_button_label', 'Read Safety Tips') }}</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</main>

@push('scripts')
<script>
(function () {
    var slides = document.querySelectorAll('.apna-hiw-hero-slide');
    if (slides.length < 2) return;
    var idx = 0;
    setInterval(function () {
        slides[idx].classList.remove('is-active');
        idx = (idx + 1) % slides.length;
        slides[idx].classList.add('is-active');
    }, 4500);
})();
</script>
@endpush
@endsection
