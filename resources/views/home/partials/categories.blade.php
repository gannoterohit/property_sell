<section class="market-section pt-6 pb-8">
    <div class="market-wrap">
        <div class="market-section-head">
            <div>
                <span class="market-kicker">Quick Navigation</span>
                <h2>Explore Properties &amp; Colonies</h2>
                <p>Find the best options for your needs @if($displayCity)in {{ $displayCity }}@endif</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mt-6">
            <!-- 1. Rent Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="explore-cat-card group">
                <div class="explore-cat-img-box bg-blue-900/90 text-white">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&q=80" alt="Properties for Rent" class="explore-cat-bg">
                    <span class="explore-cat-badge bg-blue-600"><i class="fas fa-key mr-1.5"></i>Rent</span>
                </div>
                <div class="explore-cat-content">
                    <h3 class="explore-cat-title">Properties For Rent</h3>
                    <p class="explore-cat-tags">Rooms | Flats | PG | Commercial</p>
                </div>
            </a>

            <!-- 2. Buy Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="explore-cat-card group">
                <div class="explore-cat-img-box bg-purple-900/90 text-white">
                    <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80" alt="Properties for Sale" class="explore-cat-bg">
                    <span class="explore-cat-badge bg-purple-600"><i class="fas fa-tag mr-1.5"></i>Buy / Sale</span>
                </div>
                <div class="explore-cat-content">
                    <h3 class="explore-cat-title">Properties For Sale</h3>
                    <p class="explore-cat-tags">Flats | Houses | Plots | Villas</p>
                </div>
            </a>

            <!-- 3. Colonies Card -->
            <a href="{{ route('colonies.index') }}" class="explore-cat-card group">
                <div class="explore-cat-img-box bg-emerald-900/90 text-white">
                    <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&q=80" alt="Colonies & Townships" class="explore-cat-bg">
                    <span class="explore-cat-badge bg-emerald-600"><i class="fas fa-map-location-dot mr-1.5"></i>Colonies</span>
                </div>
                <div class="explore-cat-content">
                    <h3 class="explore-cat-title">Colonies &amp; Townships</h3>
                    <p class="explore-cat-tags">Townships | Plots | Residential</p>
                </div>
            </a>

            <!-- 4. New Projects Card -->
            <a href="{{ route('rooms.index', ['is_featured' => 1]) }}" class="explore-cat-card group">
                <div class="explore-cat-img-box bg-amber-900/90 text-white">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80" alt="New Projects" class="explore-cat-bg">
                    <span class="explore-cat-badge bg-amber-600"><i class="fas fa-city mr-1.5"></i>Featured</span>
                </div>
                <div class="explore-cat-content">
                    <h3 class="explore-cat-title">Featured Projects</h3>
                    <p class="explore-cat-tags">Upcoming &amp; RERA Approved</p>
                </div>
            </a>

            <!-- 5. Owner Listing CTA Box -->
            <div class="explore-owner-card bg-gradient-to-br from-slate-900 to-indigo-950 text-white p-5 rounded-2xl flex flex-col justify-between border border-indigo-800/40 shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold uppercase tracking-wider mb-2">For Owners</span>
                    <h3 class="text-base font-extrabold text-white leading-snug">Are you a Property Owner?</h3>
                    <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">List your property for free and reach thousands of verified tenants &amp; buyers.</p>
                </div>
                <div class="mt-4 relative z-10">
                    <a href="{{ route('owner.rooms.create') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs transition shadow-md">
                        <i class="fas fa-plus"></i> List Now
                    </a>
                </div>
                <i class="fas fa-building-circle-arrow-right absolute -bottom-4 -right-4 text-7xl text-white/5 pointer-events-none"></i>
            </div>
        </div>
    </div>
</section>
