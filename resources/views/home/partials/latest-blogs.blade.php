@if(isset($latestBlogs) && $latestBlogs->count() > 0)
<section class="apna-section apna-section-soft">
    <div class="market-wrap">
        <div class="apna-section-head">
            <div>
                <h2 class="apna-heading">{{ \App\Models\Setting::get('home_blog_title', 'From the rental journal') }}</h2>
                <p class="apna-subheading">{{ \App\Models\Setting::get('home_blog_subtitle', 'Practical guides, locality comparisons, and safety tips for renters.') }}</p>
            </div>
            <a href="{{ route('blogs.index') }}" class="apna-link-more">
                Read all guides <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="apna-home-blog-grid">
            @foreach($latestBlogs->take(3) as $blog)
                <article class="apna-blog-card">
                    <a href="{{ route('blogs.show', $blog->slug) }}" class="apna-blog-card-media">
                        @if($blog->image)
                            <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" width="400" height="250" loading="lazy" decoding="async">
                        @endif
                    </a>
                    <div class="apna-blog-card-body">
                        <h3>
                            <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                        </h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) }}</p>
                        <div class="apna-blog-card-foot">
                            <span>{{ $blog->created_at->format('M d, Y') }}</span>
                            <span><i class="far fa-clock"></i> {{ max(1, (int) ceil(str_word_count(strip_tags($blog->content)) / 200)) }}m read</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
