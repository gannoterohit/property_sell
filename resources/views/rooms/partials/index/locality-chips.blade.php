@if(!empty($topLocalities))
<div class="locality-chips-wrapper py-2 border-t border-slate-100/90">
    <div class="flex items-center gap-1.5 overflow-x-auto hide-scrollbar py-0.5 px-0.5">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 shrink-0 flex items-center gap-1.5 pl-0.5 mr-1">
            <i class="fas fa-location-crosshairs text-emerald-600 text-xs"></i>
            <span>Localities:</span>
        </span>

        @foreach($topLocalities as $locality)
            @php
                $isActive = (request('area') === $locality || request('q') === $locality);
                $params = request()->except(['area', 'q', 'page']);
                if (!$isActive) {
                    $params['area'] = $locality;
                }
                $chipUrl = route('rooms.index', $params);
            @endphp
            <a href="{{ $chipUrl }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition-all shrink-0 select-none shadow-2xs {{ $isActive ? 'bg-emerald-600 text-white shadow-emerald-200 shadow-md ring-2 ring-emerald-600 ring-offset-1' : 'bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200/70' }}"
               title="{{ $isActive ? 'Click to remove filter' : 'Filter by ' . $locality }}">
                <i class="fas {{ $isActive ? 'fa-check' : 'fa-location-dot text-[10px] text-slate-400' }}"></i>
                <span>{{ $locality }}</span>
                @if($isActive)
                    <span class="w-3.5 h-3.5 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-[9px] -mr-1 ml-0.5">✕</span>
                @endif
            </a>
        @endforeach

        @if(request('area') || (request('q') && in_array(request('q'), $topLocalities)))
            <a href="{{ route('rooms.index', request()->except(['area', 'q', 'page'])) }}" 
               class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200/60 shrink-0 transition-colors">
                <i class="fas fa-rotate-left text-[10px]"></i>
                <span>Reset Area</span>
            </a>
        @endif
    </div>
</div>
@endif
