@php
    $catalogActive = $active ?? '';
    $catalogTabs = [
        [
            'key' => 'main',
            'step' => '1',
            'title' => 'Main Categories',
            'hint' => 'Top-level cards (e.g. Room/PG, Complete, Commercial)',
            'icon' => 'fa-layer-group',
            'url' => route('admin.property-main-categories.index'),
        ],
        [
            'key' => 'types',
            'step' => '2',
            'title' => 'Property Types',
            'hint' => 'Actual types inside cards (Room, PG, Flat, Shop...)',
            'icon' => 'fa-building',
            'url' => route('admin.property-types.index'),
        ],
        [
            'key' => 'categories',
            'step' => '3',
            'title' => 'Sub-Categories',
            'hint' => 'Formats inside a type (1BHK, 2BHK, Studio...)',
            'icon' => 'fa-tags',
            'url' => route('admin.property-categories.index'),
        ],
        [
            'key' => 'options',
            'step' => '4',
            'title' => 'Common Options',
            'hint' => 'Shared dropdowns (Amenities, Furnishing, Tenant)',
            'icon' => 'fa-sliders',
            'url' => route('admin.room-options.index'),
        ],
    ];
@endphp

<nav aria-label="Property setup steps" class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-sm">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
        @foreach($catalogTabs as $tab)
            @php $isActive = $catalogActive === $tab['key']; @endphp
            <a href="{{ $tab['url'] }}"
               class="flex items-start gap-3 p-3 rounded-xl border transition {{ $isActive ? 'bg-slate-900 border-slate-900 text-white shadow-sm' : 'bg-slate-50/70 border-slate-200/80 text-slate-800 hover:bg-white hover:border-slate-300' }}">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-black shrink-0 {{ $isActive ? 'bg-amber-400/20 text-amber-300 border border-amber-400/40' : 'bg-white text-slate-600 border border-slate-200' }}">
                    {{ $tab['step'] }}
                </span>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 text-xs font-extrabold leading-tight">
                        <i class="fas {{ $tab['icon'] }} text-[10px] {{ $isActive ? 'text-amber-300' : 'text-slate-400' }}"></i>
                        <span class="truncate">{{ $tab['title'] }}</span>
                    </div>
                    <p class="mt-0.5 text-[10.5px] leading-snug {{ $isActive ? 'text-slate-300' : 'text-slate-500' }}">{{ $tab['hint'] }}</p>
                </div>
            </a>
        @endforeach
    </div>
</nav>
