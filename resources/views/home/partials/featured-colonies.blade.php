@if(\App\Models\Setting::isColoniesEnabled() && isset($featuredColonies) && $featuredColonies->count() > 0)
<section class="market-section py-14 bg-white">
    <div class="market-wrap">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider border border-emerald-200">
                    <i class="fas fa-crown text-emerald-600"></i> Top Colonies
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">
                    Top Colonies &amp; Townships @if($displayCity)in {{ $displayCity }}@endif
                </h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Gated communities, modern infrastructure, and great investment opportunities.</p>
            </div>
            <a href="{{ route('colonies.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition shadow-md shadow-emerald-600/20 self-start sm:self-auto">
                View All Colonies <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        @php
            $colonyCount = $featuredColonies->count();
            $gridClass = $colonyCount <= 2 ? 'grid grid-cols-1 sm:grid-cols-2 max-w-4xl mx-auto gap-6' : ($colonyCount === 3 ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6');
        @endphp

        <div class="{{ $gridClass }}">
            @foreach($featuredColonies->take(4) as $colony)
                @php
                    $colonyFallbackImg = asset('assets/images/default-room.svg');
                    $coverImg = !empty($colony->images) && is_array($colony->images) && count($colony->images) > 0 ? \App\Models\Setting::mediaUrl($colony->images[0]) : $colonyFallbackImg;
                @endphp
                <a href="{{ route('colonies.show', $colony->slug) }}" class="colony-feature-card group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $coverImg }}" alt="{{ $colony->name }}" width="400" height="250" loading="lazy" decoding="async" crossorigin="anonymous" referrerpolicy="no-referrer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider shadow">
                            <i class="fas fa-shield-halved mr-1"></i>Verified
                        </span>
                        @if($colony->price_range)
                            <span class="absolute bottom-3 left-3 bg-slate-900/90 text-white text-xs font-black px-3 py-1 rounded-xl backdrop-blur shadow">
                                {{ $colony->price_range }}
                            </span>
                        @endif
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-black text-base text-slate-900 group-hover:text-emerald-600 transition line-clamp-1">{{ $colony->name }}</h3>
                            <p class="text-xs text-slate-600 mt-1 flex items-center gap-1.5">
                                <i class="fas fa-location-dot text-emerald-600 text-[11px]"></i> 
                                <span>{{ $colony->locality ?: ($colony->city ?: ($displayCity ?: 'Prime Location')) }}</span>
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600 font-semibold">
                            <span><i class="fas fa-layer-group text-slate-500 mr-1"></i>{{ $colony->total_plots ?: 'Multiple' }} Plots/Units</span>
                            <span class="text-emerald-600 font-extrabold flex items-center gap-1">Explore <i class="fas fa-chevron-right text-[9px]"></i></span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
