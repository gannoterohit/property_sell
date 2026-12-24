@extends('layouts.public')

@section('title', $seo['title'])

@push('styles')
<style>
.apna-sitemap-page {
    background: var(--bg-primary, #FAF9F6);
    padding: 40px 0 64px;
    color: var(--text-primary, #14181F);
}
.apna-sitemap-container {
    width: min(1240px, calc(100% - 32px));
    margin: 0 auto;
}
.apna-sitemap-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--text-secondary, #5A626E);
    margin-bottom: 18px;
}
.apna-sitemap-breadcrumb a {
    color: var(--text-secondary, #5A626E);
    text-decoration: none;
}
.apna-sitemap-breadcrumb a:hover {
    color: var(--dark-primary, #14181F);
    text-decoration: underline;
}
.apna-sitemap-hero {
    background: var(--dark-primary, #14181F);
    color: var(--text-on-dark, #FAF9F6);
    border-top: 4px solid var(--accent-gold, #C8A45D);
    padding: 36px 36px 0;
    margin-bottom: 28px;
}
.apna-sitemap-hero-top {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    padding-bottom: 28px;
}
.apna-sitemap-eyebrow {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--accent-gold, #C8A45D);
    margin: 0 0 8px;
}
.apna-sitemap-title {
    font-size: clamp(28px, 3.6vw, 40px);
    font-weight: 900;
    line-height: 1.1;
    margin: 0 0 10px;
    color: var(--text-on-dark, #FAF9F6);
}
.apna-sitemap-subtitle {
    font-size: 14px;
    line-height: 1.55;
    margin: 0;
    max-width: 600px;
    color: rgba(250, 249, 246, 0.78);
}
.apna-sitemap-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-top: 1px solid rgba(250, 249, 246, 0.12);
    margin: 0 -36px;
}
.apna-sitemap-stat {
    padding: 18px 24px;
    border-right: 1px solid rgba(250, 249, 246, 0.1);
}
.apna-sitemap-stat:last-child {
    border-right: 0;
}
.apna-sitemap-stat-val {
    font-size: 26px;
    font-weight: 900;
    line-height: 1.1;
    color: var(--text-on-dark, #FAF9F6);
}
.apna-sitemap-stat-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: rgba(250, 249, 246, 0.65);
    margin-top: 4px;
}
.apna-sitemap-grid {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
    gap: 24px;
    align-items: start;
}
.apna-sitemap-card {
    background: #FFFFFF;
    border: 1px solid var(--border-subtle, #E6E2D8);
    padding: 26px;
    margin-bottom: 24px;
}
.apna-sitemap-card:last-child {
    margin-bottom: 0;
}
.apna-sitemap-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 14px;
    margin-bottom: 18px;
    border-bottom: 1px solid var(--border-subtle, #E6E2D8);
}
.apna-sitemap-card-title {
    font-size: 16px;
    font-weight: 800;
    margin: 0;
    color: var(--dark-primary, #14181F);
    display: flex;
    align-items: center;
    gap: 10px;
}
.apna-sitemap-card-title i {
    color: var(--accent-gold, #C8A45D);
    font-size: 14px;
}
.apna-sitemap-badge {
    font-size: 11px;
    font-weight: 800;
    padding: 3px 8px;
    background: var(--bg-primary, #FAF9F6);
    border: 1px solid var(--border-subtle, #E6E2D8);
    color: var(--text-secondary, #5A626E);
}
.apna-sitemap-city-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--dark-primary, #14181F);
    background: var(--bg-primary, #FAF9F6);
    border-left: 3px solid var(--accent-gold, #C8A45D);
    padding: 8px 12px;
    margin: 0 0 12px;
}
.apna-sitemap-links-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    list-style: none;
    padding: 0;
    margin: 0 0 22px;
}
.apna-sitemap-links-grid:last-child {
    margin-bottom: 0;
}
.apna-sitemap-link-item a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 14px;
    border: 1px solid var(--border-subtle, #E6E2D8);
    background: #FFFFFF;
    color: var(--text-primary, #14181F);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: border-color 0.15s ease, background 0.15s ease;
}
.apna-sitemap-link-item a:hover {
    border-color: var(--accent-gold, #C8A45D);
    background: var(--bg-primary, #FAF9F6);
}
.apna-sitemap-link-item a i {
    color: var(--text-secondary, #5A626E);
    font-size: 11px;
    flex-shrink: 0;
}
.apna-sitemap-side-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.apna-sitemap-side-list li {
    border-bottom: 1px solid var(--border-subtle, #E6E2D8);
}
.apna-sitemap-side-list li:last-child {
    border-bottom: 0;
}
.apna-sitemap-side-list a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 10px 2px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-primary, #14181F);
    text-decoration: none;
    transition: color 0.15s ease, padding-left 0.15s ease;
}
.apna-sitemap-side-list a:hover {
    color: var(--accent-gold, #C8A45D);
    padding-left: 4px;
}
.apna-sitemap-side-list a i {
    font-size: 10px;
    color: var(--text-secondary, #5A626E);
}
.apna-sitemap-empty {
    font-size: 13px;
    color: var(--text-secondary, #5A626E);
    padding: 12px 14px;
    background: var(--bg-primary, #FAF9F6);
    border: 1px dashed var(--border-subtle, #E6E2D8);
    margin: 0;
}
@media (max-width: 960px) {
    .apna-sitemap-grid {
        grid-template-columns: 1fr;
    }
    .apna-sitemap-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    .apna-sitemap-stat:nth-child(2) {
        border-right: 0;
    }
    .apna-sitemap-stat:nth-child(1),
    .apna-sitemap-stat:nth-child(2) {
        border-bottom: 1px solid rgba(250, 249, 246, 0.1);
    }
}
@media (max-width: 640px) {
    .apna-sitemap-hero {
        padding: 24px 20px 0;
    }
    .apna-sitemap-stats {
        margin: 0 -20px;
    }
    .apna-sitemap-stat {
        padding: 14px 16px;
    }
    .apna-sitemap-card {
        padding: 20px;
    }
    .apna-sitemap-links-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')
<section class="apna-sitemap-page">
    <div class="apna-sitemap-container">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="apna-sitemap-breadcrumb">
            <a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a>
            <span>/</span>
            <strong style="color: var(--dark-primary, #14181F);">Sitemap</strong>
        </nav>

        <!-- Dark Luxury Masthead -->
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

        <!-- Two-Column Directory Grid -->
        <div class="apna-sitemap-grid">
            <!-- Left Main Column -->
            <div>
                <!-- Properties Grouped by City -->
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

            <!-- Right Sidebar -->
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
