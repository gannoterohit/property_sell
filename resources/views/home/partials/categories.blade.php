<section class="market-section pt-8 pb-10">
    <div class="market-wrap">
        <div class="market-section-head">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-[10px] font-extrabold uppercase tracking-wider border border-blue-200">
                    <i class="fas fa-compass text-blue-600"></i> Quick Navigation
                </span>
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 mt-2">Explore Real Estate @if($displayCity)in {{ $displayCity }}@endif</h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Find verified rental rooms, buy properties, townships &amp; commercial spaces.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mt-6">
            <!-- 1. Rent Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="explore-cat-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="explore-cat-img-box bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&q=80" alt="Properties for Rent" class="explore-cat-bg group-hover:scale-105 transition duration-500 opacity-90">
                    <span class="explore-cat-badge bg-blue-600 text-white"><i class="fas fa-key mr-1.5"></i>Rent</span>
                </div>
                <div class="explore-cat-content p-4">
                    <h3 class="explore-cat-title text-sm font-black text-slate-900 group-hover:text-blue-600 transition">Properties For Rent</h3>
                    <p class="explore-cat-tags text-xs text-slate-500 mt-1 font-semibold">Flats · Rooms · PGs · Shops</p>
                </div>
            </a>

            <!-- 2. Buy Card -->
            <a href="{{ route('rooms.index', ['purpose' => 'sell']) }}" class="explore-cat-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="explore-cat-img-box bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80" alt="Properties for Sale" class="explore-cat-bg group-hover:scale-105 transition duration-500 opacity-90">
                    <span class="explore-cat-badge bg-purple-600 text-white"><i class="fas fa-tag mr-1.5"></i>Buy / Sale</span>
                </div>
                <div class="explore-cat-content p-4">
                    <h3 class="explore-cat-title text-sm font-black text-slate-900 group-hover:text-purple-600 transition">Properties For Sale</h3>
                    <p class="explore-cat-tags text-xs text-slate-500 mt-1 font-semibold">Flats · Houses · Plots · Villas</p>
                </div>
            </a>

            <!-- 3. Colonies Card -->
            <a href="{{ route('colonies.index') }}" class="explore-cat-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="explore-cat-img-box bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&q=80" alt="Colonies & Townships" class="explore-cat-bg group-hover:scale-105 transition duration-500 opacity-90">
                    <span class="explore-cat-badge bg-emerald-600 text-white"><i class="fas fa-map-location-dot mr-1.5"></i>Colonies</span>
                </div>
                <div class="explore-cat-content p-4">
                    <h3 class="explore-cat-title text-sm font-black text-slate-900 group-hover:text-emerald-600 transition">Colonies &amp; Townships</h3>
                    <p class="explore-cat-tags text-xs text-slate-500 mt-1 font-semibold">Townships · Gated Plots</p>
                </div>
            </a>

            <!-- 4. New Projects Card -->
            <a href="{{ route('rooms.index', ['is_featured' => 1]) }}" class="explore-cat-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="explore-cat-img-box bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&q=80" alt="New Projects" class="explore-cat-bg group-hover:scale-105 transition duration-500 opacity-90">
                    <span class="explore-cat-badge bg-amber-600 text-white"><i class="fas fa-star mr-1.5"></i>Featured</span>
                </div>
                <div class="explore-cat-content p-4">
                    <h3 class="explore-cat-title text-sm font-black text-slate-900 group-hover:text-amber-600 transition">Featured Projects</h3>
                    <p class="explore-cat-tags text-xs text-slate-500 mt-1 font-semibold">Verified &amp; RERA Approved</p>
                </div>
            </a>

            <!-- 5. Owner Listing Card -->
            <div class="explore-owner-card bg-gradient-to-br from-emerald-600 via-teal-600 to-emerald-700 text-white p-5 rounded-2xl flex flex-col justify-between border border-emerald-500/30 shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/20 text-white text-[10px] font-black uppercase tracking-wider mb-2">For Property Owners</span>
                    <h3 class="text-base font-black text-white leading-snug">Are you an Owner?</h3>
                    <p class="text-xs text-emerald-100 mt-1.5 leading-relaxed font-medium">List your property 100% Free and reach verified buyers &amp; tenants.</p>
                </div>
                <div class="mt-4 relative z-10">
                    <a href="{{ route('owner.rooms.create') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 font-extrabold text-xs transition shadow-md">
                        <i class="fas fa-plus-circle text-emerald-600"></i> List Free Property
                    </a>
                </div>
                <i class="fas fa-building-circle-arrow-right absolute -bottom-4 -right-4 text-7xl text-white/10 pointer-events-none"></i>
            </div>
        </div>
    </div>
</section>

