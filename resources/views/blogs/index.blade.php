@extends('layouts.public')

@php
    $siteName = \App\Models\Setting::get('website_name', 'ApnaNest');
    $featuredBlog = $blogs->count() > 0 && !request()->filled('search') && $blogs->currentPage() === 1 ? $blogs->first() : null;
    $gridBlogs = $featuredBlog ? $blogs->slice(1) : $blogs;
@endphp

@section('title', 'Blog & Rental Guides | ' . $siteName)
@section('description', 'Practical rental guides, locality comparisons, safety checklists, and living tips from ' . $siteName . '.')

@section('content')
<div class="apna-blog-page">
    <section class="apna-blog-hero">
        <div class="apna-blog-wrap">
            <div class="apna-blog-hero-row">
                <div>
                    <p class="apna-blog-eyebrow">The Rental Journal</p>
                    <h1>Insights, Guides &amp; City Tips</h1>
                    <p>Practical advice on renting safely, comparing localities, understanding deposits, and setting up your home.</p>
                </div>
                <form action="{{ route('blogs.index') }}" method="GET" class="apna-blog-search">
                    <label for="blog-search-input" class="sr-only">Search articles</label>
                    <input id="blog-search-input" type="text" name="search" value="{{ request('search') }}" placeholder="Search rental guides...">
                    <button type="submit" aria-label="Search articles"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </section>

    <div class="apna-blog-wrap">
        @if($blogs->count() > 0)
            @if($featuredBlog)
                <a href="{{ route('blogs.show', $featuredBlog->slug) }}" class="apna-blog-featured">
                    <div class="apna-blog-featured-media">
                        @if($featuredBlog->image)
                            <img src="{{ $featuredBlog->featured_image }}" alt="{{ $featuredBlog->title }}" loading="eager">
                        @endif
                    </div>
                    <div class="apna-blog-featured-body">
                        <span class="apna-blog-tag">Featured Guide</span>
                        <h2>{{ $featuredBlog->title }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($featuredBlog->content), 160) }}</p>
                        <div class="apna-blog-meta">
                            <span>{{ $featuredBlog->created_at->format('M d, Y') }}</span>
                            <span>&middot;</span>
                            <span><i class="far fa-clock"></i> {{ max(1, (int) ceil(str_word_count(strip_tags($featuredBlog->content)) / 200)) }} min read</span>
                        </div>
                        <span class="apna-blog-read-link">Read Full Guide <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            @endif

            <div class="apna-blog-layout">
                <div>
                    <div class="apna-blog-section-head">
                        <h2>{{ request()->filled('search') ? 'Search Results for "' . request('search') . '"' : 'Latest Articles' }}</h2>
                        <span class="apna-blog-count">{{ $blogs->total() }} {{ $blogs->total() === 1 ? 'Post' : 'Posts' }}</span>
                    </div>

                    <div class="apna-blog-grid">
                        @foreach($gridBlogs as $blog)
                            <article class="apna-blog-card">
                                <a href="{{ route('blogs.show', $blog->slug) }}" class="apna-blog-card-media">
                                    @if($blog->image)
                                        <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" loading="lazy" decoding="async">
                                    @endif
                                </a>
                                <div class="apna-blog-card-body">
                                    <h3>
                                        <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 105) }}</p>
                                    <div class="apna-blog-card-foot">
                                        <span>{{ $blog->created_at->format('M d, Y') }}</span>
                                        <span><i class="far fa-clock"></i> {{ max(1, (int) ceil(str_word_count(strip_tags($blog->content)) / 200)) }}m read</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($blogs->hasPages())
                        <div style="margin-top: 28px; display: flex; justify-content: center;">
                            {{ $blogs->links() }}
                        </div>
                    @endif
                </div>

                <aside>
                    <div class="apna-blog-sidebar-card">
                        <h3>Popular Guides</h3>
                        @foreach($blogs->take(4) as $pop)
                            <a href="{{ route('blogs.show', $pop->slug) }}" class="apna-blog-trend-item">
                                @if($pop->image)
                                    <img src="{{ $pop->featured_image }}" alt="{{ $pop->title }}" loading="lazy">
                                @endif
                                <div>
                                    <strong>{{ $pop->title }}</strong>
                                    <span>{{ $pop->created_at->format('M d, Y') }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="apna-blog-sidebar-card apna-blog-cta-box">
                        <h3>Find Verified Rentals</h3>
                        <p>Ready to shortlist a safe room, PG, or flat with transparent pricing?</p>
                        <a href="{{ route('rooms.index', ['purpose' => \App\Models\Setting::isRentEnabled() ? 'rent' : null]) }}">
                            <span>Browse Listings</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </aside>
            </div>
        @else
            <div class="apna-blog-empty">
                <i class="fas fa-book-open" style="font-size: 28px; color: var(--accent-gold, #C8A45D); margin-bottom: 12px;"></i>
                <h2 style="margin: 0 0 8px; font-size: 22px; font-weight: 900; color: var(--dark-primary, #14181F);">No articles found</h2>
                <p style="margin: 0 0 18px; font-size: 13.5px; color: var(--text-secondary, #5A626E);">
                    {{ request()->filled('search') ? 'Try searching with a different keyword.' : 'New rental guides will appear here soon.' }}
                </p>
                <a href="{{ request()->filled('search') ? route('blogs.index') : route('home') }}"
                   style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: var(--dark-primary, #14181F); color: var(--text-on-dark, #FAF9F6); font-size: 12px; font-weight: 800; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> {{ request()->filled('search') ? 'Clear Search' : 'Back to Home' }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
