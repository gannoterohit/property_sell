@if(isset($featuredColonies) && $featuredColonies->count() > 0)
<section class="market-section py-10 bg-emerald-50/40 border-y border-emerald-100">
    <div class="market-wrap">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider border border-emerald-200">
                    <i class="fas fa-crown text-emerald-600"></i> Featured Colonies
                </span>
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 mt-2">Top Colonies &amp; Townships @if($displayCity)in {{ $displayCity }}@endif</h2>
                <p class="text-sm text-slate-600 mt-1 font-medium">Modern living, better infrastructure, and great investment opportunities.</p>
            </div>
            <a href="{{ route('colonies.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition shadow-md shadow-emerald-600/20 self-start lg:self-auto">
                View All Colonies <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredColonies->take(4) as $colony)
                @php
                    $colonyFallbackImg = 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&q=80';
                    $coverImg = !empty($colony->images) && is_array($colony->images) && count($colony->images) > 0 ? \App\Models\Setting::mediaUrl($colony->images[0]) : $colonyFallbackImg;
                @endphp
                <a href="{{ route('colonies.show', $colony->slug) }}" class="colony-feature-card group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="relative h-44 overflow-hidden bg-slate-100">
                        <img src="{{ $coverImg }}" alt="{{ $colony->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider shadow">
                            <i class="fas fa-shield-check mr-1"></i>Verified
                        </span>
                        @if($colony->price_range)
                            <span class="absolute bottom-3 left-3 bg-slate-900/90 text-white text-xs font-extrabold px-3 py-1 rounded-lg backdrop-blur">
                                {{ $colony->price_range }}
                            </span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-black text-base text-slate-900 group-hover:text-emerald-600 transition line-clamp-1">{{ $colony->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                            <i class="fas fa-location-dot text-emerald-600"></i> {{ $colony->locality ?: $colony->city }}
                        </p>
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-600 font-semibold">
                            <span><i class="fas fa-layer-group text-slate-400 mr-1"></i>{{ $colony->total_plots ?: 'Multiple' }} Plots/Villas</span>
                            <span class="text-emerald-600 font-extrabold">Explore <i class="fas fa-chevron-right text-[9px]"></i></span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
