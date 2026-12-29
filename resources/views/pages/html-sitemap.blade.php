@extends('layouts.public')

@section('title', $seo['title'])
@if(!empty($seo['description']))@section('description', $seo['description'])@endif
@if(!empty($seo['canonical']))@section('canonical', $seo['canonical'])@endif
@if(!empty($seo['robots']))@section('robots', $seo['robots'])@endif

@section('content')
<section class="apna-sitemap-page">
    <div class="apna-sitemap-container">
        <nav aria-label="Breadcrumb" class="apna-sitemap-breadcrumb">
            <a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a>
            <span>/</span>
            <strong style="color: var(--dark-primary, #14181F);">Sitemap</strong>
        </nav>

        <div class="apna-sitemap-hero">
            <div class="apna-sitemap-hero-top">
                <div>
                    <p class="apna-sitemap-eyebrow">Website Directory</p>
                    <h1 class="apna-sitemap-title">HTML Sitemap</h1>
                    <p class="apna-sitemap-subtitle">
                        Quickly navigate all verified properties, active cities, rental guides, and legal pages across {{ $siteName }}.
                    </p>
                </div>
            </div>

            <div class="apna-sitemap-stats">
                <div class="apna-sitemap-stat">
                    <div class="apna-sitemap-stat-val">{{ number_format($counts['listings']) }}</div>
                    <div class="apna-sitemap-stat-label">Active Listings</div>
                </div>
                <div class="apna-sitemap-stat">
                    <div class="apna-sitemap-stat-val">{{ number_format($counts['cities']) }}</div>
                    <div class="apna-sitemap-stat-label">Operational Cities</div>
                </div>
                <div class="apna-sitemap-stat">
                    <div class="apna-sitemap-stat-val">{{ number_format($counts['blogs']) }}</div>
                    <div class="apna-sitemap-stat-label">Blog Articles</div>
                </div>
                <div class="apna-sitemap-stat">
                    <div class="apna-sitemap-stat-val">{{ number_format($counts['pages']) }}</div>
                    <div class="apna-sitemap-stat-label">Info &amp; Legal Pages</div>
                </div>
            </div>
        </div>

        <div class="apna-sitemap-grid">
            <div>
                <div class="apna-sitemap-card">
                    <div class="apna-sitemap-card-head">
                        <h2 class="apna-sitemap-card-title">
                            <i class="fas fa-building"></i>
                            <span>Published Properties by City</span>
                        </h2>
                        <span class="apna-sitemap-badge">{{ $rooms->count() }} Total</span>
                    </div>

                    @forelse($roomsByCity as $cityName => $cityRooms)
                        <div class="apna-sitemap-city-heading">
                            <span><i class="fas fa-location-dot" style="color: var(--accent-gold, #C8A45D); margin-right: 6px;"></i>{{ $cityName }}</span>
                            <span>{{ $cityRooms->count() }} {{ $cityRooms->count() === 1 ? 'Listing' : 'Listings' }}</span>
                        </div>
                        <ul class="apna-sitemap-links-grid">
                            @foreach($cityRooms as $room)
                                <li class="apna-sitemap-link-item">
                                    <a href="{{ route('rooms.show', $room->slug ?: $room->id) }}">
                                        <span>{{ $room->title }}</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @empty
                        <p class="apna-sitemap-empty">No active property listings available yet.</p>
                    @endforelse
                </div>

                @if($colonies->isNotEmpty())
                    <div class="apna-sitemap-card">
                        <div class="apna-sitemap-card-head">
                            <h2 class="apna-sitemap-card-title">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>Colonies &amp; Townships</span>
                            </h2>
                            <span class="apna-sitemap-badge">{{ $colonies->count() }}</span>
                        </div>
                        <ul class="apna-sitemap-links-grid">
                            @foreach($colonies as $colony)
                                <li class="apna-sitemap-link-item">
                                    <a href="{{ route('colonies.show', $colony->slug) }}">
                                        <span>{{ $colony->name }} <small style="color: var(--text-secondary, #5A626E); font-weight: 400;">({{ $colony->city }})</small></span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="apna-sitemap-card">
                    <div class="apna-sitemap-card-head">
                        <h2 class="apna-sitemap-card-title">
                            <i class="fas fa-newspaper"></i>
                            <span>Blog &amp; Rental Guides</span>
                        </h2>
                        <span class="apna-sitemap-badge">{{ $blogs->count() }}</span>
                    </div>
                    @if($blogs->isNotEmpty())
                        <ul class="apna-sitemap-links-grid">
                            @foreach($blogs as $blog)
                                <li class="apna-sitemap-link-item">
                                    <a href="{{ route('blogs.show', $blog->slug) }}">
                                        <span>{{ $blog->title }}</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="apna-sitemap-empty">
                            No published blog articles yet. <a href="{{ route('blogs.index') }}" style="color: var(--dark-primary, #14181F); font-weight: 700; text-decoration: underline;">Visit Blog</a>.
                        </p>
                    @endif
                </div>
            </div>

            <aside>
                <div class="apna-sitemap-card">
                    <div class="apna-sitemap-card-head">
                        <h2 class="apna-sitemap-card-title">
                            <i class="fas fa-city"></i>
                            <span>Cities</span>
                        </h2>
                        <span class="apna-sitemap-badge">{{ $cities->count() }}</span>
                    </div>
                    <ul class="apna-sitemap-side-list">
                        @foreach($cities as $city)
                            <li>
                                <a href="{{ route('rooms.index', ['city' => $city->name]) }}">
                                    <span>Properties in {{ $city->name }}</span>
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="apna-sitemap-card">
                    <div class="apna-sitemap-card-head">
                        <h2 class="apna-sitemap-card-title">
                            <i class="fas fa-file-lines"></i>
                            <span>Info &amp; Legal Pages</span>
                        </h2>
                    </div>
                    <ul class="apna-sitemap-side-list">
                        <li><a href="{{ route('home') }}"><span>Home</span><i class="fas fa-chevron-right"></i></a></li>
                        <li><a href="{{ route('rooms.index') }}"><span>All Properties</span><i class="fas fa-chevron-right"></i></a></li>
                        @if(\App\Models\Setting::isRentEnabled())
                            <li><a href="{{ route('rooms.index', ['purpose' => 'rent']) }}"><span>Properties For Rent</span><i class="fas fa-chevron-right"></i></a></li>
                        @endif
                        @if(\App\Models\Setting::isSellEnabled())
                            <li><a href="{{ route('rooms.index', ['purpose' => 'sell']) }}"><span>Properties For Sale</span><i class="fas fa-chevron-right"></i></a></li>
                        @endif
                        <li><a href="{{ route('pages.how-it-works') }}"><span>How It Works</span><i class="fas fa-chevron-right"></i></a></li>
                        <li><a href="{{ route('pages.faq') }}"><span>FAQ</span><i class="fas fa-chevron-right"></i></a></li>
                        <li><a href="{{ route('pages.contact') }}"><span>Contact Us</span><i class="fas fa-chevron-right"></i></a></li>
                        <li><a href="{{ route('cookie-policy') }}"><span>Cookie Policy</span><i class="fas fa-chevron-right"></i></a></li>
                        @foreach($cmsPages as $page)
                            <li><a href="{{ route('pages.show', $page->slug) }}"><span>{{ $page->title }}</span><i class="fas fa-chevron-right"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
