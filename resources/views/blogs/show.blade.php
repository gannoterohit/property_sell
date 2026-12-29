@extends('layouts.public')

@section('title', $blog->meta_title ?: $blog->title)
@section('description', $blog->meta_description ?: Str::limit(strip_tags($blog->content), 160))
@section('keywords', $blog->meta_keywords)
@section('canonical', route('blogs.show', $blog->slug))
@section('og_type', 'article')
@if($blog->featured_image)
@section('og_image', $blog->featured_image)
@endif

@push('head')
@php
    $blogJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $blog->title,
        'description' => $blog->meta_description ?: Str::limit(strip_tags($blog->content), 160),
        'datePublished' => optional($blog->created_at)->toIso8601String(),
        'dateModified' => optional($blog->updated_at)->toIso8601String(),
        'mainEntityOfPage' => route('blogs.show', $blog->slug),
        'author' => [
            '@type' => 'Organization',
            'name' => \App\Models\Setting::get('website_name', 'ApnaNest'),
        ],
    ];
    if ($blog->featured_image) {
        $blogJsonLd['image'] = [$blog->featured_image];
    }
@endphp
<script type="application/ld+json">{!! json_encode($blogJsonLd, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog-show.css') }}">
@endpush

@section('content')
<div class="article-mobile-bar">
    <a href="{{ route('blogs.index') }}" aria-label="Back to articles"><i class="fas fa-arrow-left"></i></a>
    <strong>{{ $blog->title }}</strong>
</div>

<div class="article-page">
    <div class="article-wrap">
        <nav class="article-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><i class="fas fa-chevron-right text-[8px]"></i>
            <a href="{{ route('blogs.index') }}">Blog</a><i class="fas fa-chevron-right text-[8px]"></i>
            <span>{{ Str::limit($blog->title, 56) }}</span>
        </nav>
    </div>

    <header class="article-header">
        <div class="article-wrap">
            <div class="article-header-inner">
                <span class="article-label"><i class="fas fa-book-open"></i>Rental guide</span>
                <h1>{{ $blog->title }}</h1>
                @if($blog->meta_description)
                    <p class="article-summary">{{ $blog->meta_description }}</p>
                @endif
            </div>
            <div class="article-meta">
                <div class="article-author">
                    <span class="article-author-icon"><i class="fas fa-pen-nib"></i></span>
                    <div>
                        <strong>{{ \App\Models\Setting::get('website_name', 'ApnaNest') }} Editorial</strong>
                        <span>{{ $blog->created_at->format('d M Y') }} · {{ max(1, ceil(str_word_count(strip_tags($blog->content)) / 200)) }} min read</span>
                    </div>
                </div>
                <div class="article-share">
                    <span>Share</span>
                    <a href="https://api.whatsapp.com/send?text={{ rawurlencode($blog->title.' '.request()->url()) }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </header>

    <div class="article-wrap">
        <div class="article-layout">
            <div class="min-w-0">
                <figure class="article-feature">
                    @if($blog->featured_image)
                        <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" width="1200" height="675" fetchpriority="high">
                    @else
                        <div class="article-feature-empty"><i class="fas fa-newspaper"></i></div>
                    @endif
                </figure>

                <article class="article-main">
                    <div class="article-body">{!! \App\Services\HtmlSanitizer::clean($blog->content) !!}</div>
                    <div class="article-thanks">
                        <div><strong>Was this guide helpful?</strong><p>Explore more verified rooms and practical rental guides on ApnaNest.</p></div>
                        <a href="{{ route('rooms.index', ['purpose' => \App\Models\Setting::isRentEnabled() ? 'rent' : null]) }}">Browse verified rooms</a>
                    </div>
                </article>
            </div>

            <aside class="article-sidebar">
                @if($recentBlogs->isNotEmpty())
                    <section class="article-widget">
                        <h2 class="article-widget-title">Latest guides</h2>
                        <div class="recent-posts">
                            @foreach($recentBlogs as $recent)
                                <a href="{{ route('blogs.show', $recent->slug) }}" class="recent-post">
                                    <span class="recent-post-image">
                                        @if($recent->featured_image)<img src="{{ $recent->featured_image }}" alt="" loading="lazy">@else<span><i class="fas fa-newspaper"></i></span>@endif
                                    </span>
                                    <span><h3>{{ $recent->title }}</h3><small>{{ $recent->created_at->format('d M Y') }}</small></span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="article-cta">
                    <i class="fas fa-house-circle-check"></i>
                    <h2>Find your next home with confidence</h2>
                    <p>Compare verified listings, clear rents and property details before connecting with an owner.</p>
                    <a href="{{ route('rooms.index') }}">Explore rooms</a>
                </section>
            </aside>
        </div>

        @if(isset($suggestedBlogs) && $suggestedBlogs->isNotEmpty())
            <section class="article-suggested" aria-label="Recommended guides">
                <div class="article-suggested-head">
                    <div>
                        <span class="article-suggested-eyebrow">Continue Reading</span>
                        <h2>Recommended Guides</h2>
                    </div>
                    <a href="{{ route('blogs.index') }}" class="article-suggested-all">View All Articles <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="article-suggested-grid">
                    @foreach($suggestedBlogs as $suggested)
                        <article class="article-suggested-card">
                            <a href="{{ route('blogs.show', $suggested->slug) }}" class="article-suggested-media">
                                @if($suggested->featured_image)
                                    <img src="{{ $suggested->featured_image }}" alt="{{ $suggested->title }}" loading="lazy" decoding="async">
                                @else
                                    <div class="article-suggested-empty"><i class="fas fa-newspaper"></i></div>
                                @endif
                            </a>
                            <div class="article-suggested-body">
                                <h3><a href="{{ route('blogs.show', $suggested->slug) }}">{{ $suggested->title }}</a></h3>
                                <p>{{ Str::limit(strip_tags($suggested->content), 100) }}</p>
                                <div class="article-suggested-foot">
                                    <span>{{ $suggested->created_at->format('d M Y') }}</span>
                                    <span><i class="far fa-clock"></i> {{ max(1, (int) ceil(str_word_count(strip_tags($suggested->content)) / 200)) }} min read</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
