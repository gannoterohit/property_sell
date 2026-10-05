<section class="market-section py-14 bg-white">
    <div class="market-wrap">
        <div class="localities-guide-card">
            <div class="localities-guide-grid">
                
                <!-- Left Column: Title & Description & CTA -->
                <div class="localities-guide-info">
                    <div>
                        <span class="localities-badge">
                            <i class="fas fa-location-crosshairs"></i> Prime Neighborhoods
                        </span>
                        
                        <h2 class="localities-title">
                            Discover the Best Localities @if(!empty($displayCity))in {{ $displayCity }}@endif
                        </h2>
                        
                        <p class="localities-desc">
                            From top commercial centers to student-friendly PG zones and peaceful family colonies — find verified properties with zero brokerage.
                        </p>
                    </div>

                    <div class="localities-features-list">
                        <div class="loc-feature-item">
                            <i class="fas fa-bus-simple text-blue-500"></i>
                            <span>Great Transit &amp; City Connectivity</span>
                        </div>
                        <div class="loc-feature-item">
                            <i class="fas fa-graduation-cap text-emerald-500"></i>
                            <span>Near Top Colleges &amp; Work Hubs</span>
                        </div>
                        <div class="loc-feature-item">
                            <i class="fas fa-shield-halved text-emerald-600"></i>
                            <span>Safe &amp; Verified Neighborhoods</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('rooms.index', array_filter(['city' => $displayCity])) }}" class="localities-btn">
                            <span>Explore All @if(!empty($displayCity)){{ $displayCity }} @endif Localities</span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Locality Chips Grid -->
                <div class="localities-chips-card">
                    <div class="localities-chips-header">
                        <i class="fas fa-map-pin text-emerald-600"></i>
                        <span>Trending Localities @if(!empty($displayCity))in {{ $displayCity }}@endif</span>
                    </div>

                    <div class="localities-chips-grid">
                        @php
                            $locationsList = (isset($popularLocations) && $popularLocations->count() > 0)
                                ? $popularLocations->take(12)
                                : collect();
                        @endphp

                        @forelse($locationsList as $hub)
                            <a href="{{ route('rooms.index', array_filter(['city' => $displayCity, 'search' => $hub->name])) }}" class="locality-pill-card">
                                <div class="locality-pill-left">
                                    <div class="locality-pill-icon">
                                        <i class="fas fa-location-dot"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $hub->name }}</strong>
                                        <small>{{ $hub->type ?? 'Verified Hub' }}</small>
                                    </div>
                                </div>
                                <span class="locality-pill-count">{{ $hub->total }}+</span>
                            </a>
                        @empty
                            <div class="col-span-full py-6 text-center text-slate-500">
                                <p class="text-sm">Explore verified properties across top locations.</p>
                                <a href="{{ route('rooms.index', array_filter(['city' => $displayCity])) }}" class="inline-flex items-center gap-1.5 mt-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700">
                                    <span>Browse All Available Properties</span>
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
