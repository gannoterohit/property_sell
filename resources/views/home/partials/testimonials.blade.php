@if(($testimonials ?? collect())->count())
<section class="market-section market-testimonial-section py-12">
    <div class="market-wrap">
        <div class="market-section-head mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase tracking-wider border border-amber-200">
                    <i class="fas fa-star text-amber-500"></i> Client Stories
                </span>
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 mt-2">What Our Users Say @if($displayCity)in {{ $displayCity }}@endif</h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Real experiences from verified property owners, tenants &amp; buyers.</p>
            </div>
        </div>
        <div class="market-testimonial-grid" data-testimonial-slider>
            @foreach($testimonials as $testimonial)
                <article class="market-testimonial">
                    <div class="market-testimonial-person">
                        @if($testimonial->avatar_url)
                            <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->name }}" width="200" height="200" loading="lazy">
                        @else
                            <span>{{ strtoupper(substr($testimonial->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <strong>{{ $testimonial->name }}</strong>
                            <small>{{ collect([$testimonial->role, $testimonial->city])->filter()->join(' - ') }}</small>
                        </div>
                    </div>
                    <div class="market-testimonial-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= (int) $testimonial->rating ? 'is-filled' : '' }}"></i>
                        @endfor
                    </div>
                    <p>{{ $testimonial->message }}</p>
                </article>
            @endforeach
        </div>
        @if($testimonials->count() > 1)
            <div class="market-testimonial-dots" data-testimonial-dots aria-label="Testimonials pagination"></div>
        @endif
    </div>
</section>
@endif
