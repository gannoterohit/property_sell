@if(($testimonials ?? collect())->count())
<section class="market-section py-14 bg-white">
    <div class="market-wrap">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-extrabold uppercase tracking-wider border border-amber-200">
                    <i class="fas fa-star text-amber-500"></i> Client Reviews
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">
                    What Our Users Say @if(!empty($displayCity))in {{ $displayCity }}@endif
                </h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Real experiences from verified {{ \App\Models\Setting::isSellEnabled() ? 'tenants, owners & buyers' : 'tenants & residents' }}.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $avatarGradients = [
                    'from-blue-500 to-indigo-600',
                    'from-emerald-500 to-teal-600',
                    'from-purple-500 to-pink-600',
                    'from-amber-500 to-orange-600',
                ];
            @endphp
            @foreach($testimonials->take(3) as $idx => $testimonial)
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            @if($testimonial->avatar_url)
                                <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->name }}" width="48" height="48" loading="lazy" decoding="async" class="testimonial-avatar-img">
                            @else
                                <div class="testimonial-avatar-initials bg-gradient-to-br {{ $avatarGradients[$idx % count($avatarGradients)] }}">
                                    <span>{{ strtoupper(substr($testimonial->name, 0, 1)) }}</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <strong class="testimonial-name">{{ $testimonial->name }}</strong>
                            <small class="testimonial-role">
                                <i class="fas fa-location-dot text-slate-400 text-[10px]"></i>
                                {{ collect([$testimonial->role ?: 'Verified User', $testimonial->city ?: $displayCity])->filter()->join(' • ') }}
                            </small>
                        </div>
                    </div>

                    <div class="testimonial-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= (int) ($testimonial->rating ?: 5) ? 'text-amber-400' : 'text-slate-200' }}"></i>
                        @endfor
                    </div>

                    <p class="testimonial-quote">
                        "{{ $testimonial->message }}"
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
