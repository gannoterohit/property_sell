<!-- ===== MOBILE MODERN SEARCH & FILTER BAR ===== -->
<div class="lg:hidden bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    <div class="px-3 py-2">
        <!-- Row 1: Location Pill + Purpose / Colonies Switcher + Filter Button -->
        <div class="flex items-center justify-between gap-1.5 mb-2 min-w-0">
            <!-- City selector -->
            <button type="button" 
                    onclick="document.getElementById('mobileCityModal').classList.remove('hidden')"
                    class="flex items-center gap-1.5 px-2.5 py-2 rounded-full bg-slate-100 hover:bg-slate-200 border border-slate-200/80 text-xs font-black text-slate-800 shrink-0 min-w-0 max-w-[115px] transition-colors">
                <i class="fas fa-location-dot text-rose-500 text-[11px] shrink-0"></i>
                <span class="truncate">{{ $displayCity ?? 'City' }}</span>
                <i class="fas fa-chevron-down text-[8px] text-slate-400 shrink-0"></i>
            </button>

            <!-- Purpose & Colonies segmented control -->
            @if(\App\Models\Setting::isRentEnabled() || \App\Models\Setting::isSellEnabled() || \App\Models\Setting::isColoniesEnabled())
            <div class="inline-flex items-center p-0.5 rounded-full bg-slate-100 border border-slate-200/80 min-w-0 overflow-x-auto hide-scrollbar">
                @if(\App\Models\Setting::isRentEnabled())
                    <a href="{{ route('rooms.index', array_merge(request()->except(['purpose', 'page']), ['purpose' => 'rent'])) }}"
                       class="px-2.5 py-1.5 rounded-full text-[11px] font-bold whitespace-nowrap transition-all {{ request('purpose') !== 'sell' ? 'bg-white text-emerald-700 shadow-sm font-black' : 'text-slate-500' }}">
                        Rent
                    </a>
                @endif
                @if(\App\Models\Setting::isSellEnabled())
                    <a href="{{ route('rooms.index', array_merge(request()->except(['purpose', 'page']), ['purpose' => 'sell'])) }}"
                       class="px-2.5 py-1.5 rounded-full text-[11px] font-bold whitespace-nowrap transition-all {{ request('purpose') === 'sell' ? 'bg-white text-purple-700 shadow-sm font-black' : 'text-slate-500' }}">
                        Buy
                    </a>
                @endif
                @if(\App\Models\Setting::isColoniesEnabled())
                    <a href="{{ route('colonies.index', ['city' => $displayCity]) }}"
                       class="px-2.5 py-1.5 rounded-full text-[11px] font-bold whitespace-nowrap text-slate-600 hover:text-emerald-700 flex items-center gap-1">
                        <span>Colonies</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    </a>
                @endif
            </div>
            @endif

            <!-- Filters button -->
            <button type="button" 
                    onclick="document.getElementById('moreFiltersModal').classList.remove('hidden')"
                    aria-label="Open all filters"
                    class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-emerald-50 hover:text-emerald-600 text-slate-700 shrink-0 flex items-center justify-center transition-colors">
                <i class="fas fa-sliders text-xs"></i>
                @php
                    $mobileFilterCount = count(array_filter([request('min_rent'), request('max_rent'), request('min_price'), request('max_price'), request('property_type_id'), request('property_category_id'), request('tenant_type'), request('furnishing_type'), request('amenities')]));
                @endphp
                @if($mobileFilterCount > 0)
                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-emerald-600 text-white text-[9px] font-black flex items-center justify-center shadow-sm">
                        {{ $mobileFilterCount }}
                    </span>
                @endif
            </button>
        </div>

        <!-- Row 2: Horizontal Scroll BHK Pills -->
        @php
            $mobileBhkOptions = \App\Models\RoomOption::optionsFor('room_type');
            $mobileActiveRoomType = (array) request('room_type', []);
        @endphp
        <div class="flex items-center gap-1.5 overflow-x-auto hide-scrollbar py-0.5 -mx-1 px-1">
            <a href="{{ route('rooms.index', request()->except(['room_type', 'page'])) }}"
               class="px-3 py-1 rounded-full text-[11px] font-bold whitespace-nowrap transition-all shrink-0 {{ empty($mobileActiveRoomType) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                All BHK
            </a>
            @foreach($mobileBhkOptions as $bhkOpt)
                @php
                    $isBhkActive = in_array((string)$bhkOpt->id, array_map('strval', $mobileActiveRoomType)) || in_array((string)$bhkOpt->key, array_map('strval', $mobileActiveRoomType));
                    $newBhkParams = request()->except(['page']);
                    if ($isBhkActive) {
                        $newBhkParams['room_type'] = array_diff($mobileActiveRoomType, [(string)$bhkOpt->id, (string)$bhkOpt->key]);
                    } else {
                        $newBhkParams['room_type'] = [(string)$bhkOpt->id];
                    }
                @endphp
                <a href="{{ route('rooms.index', $newBhkParams) }}"
                   class="px-3 py-1 rounded-full text-[11px] font-bold whitespace-nowrap transition-all shrink-0 {{ $isBhkActive ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ $bhkOpt->label }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Mobile City Modal -->
<div id="mobileCityModal" class="hidden lg:hidden fixed inset-0 z-[1200] flex items-end sm:items-center justify-center bg-slate-900/60 backdrop-blur-sm p-0 sm:p-4">
    <div class="bg-white rounded-t-3xl sm:rounded-3xl w-full max-w-md p-5 shadow-2xl max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
            <h3 class="text-sm font-black text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-location-dot text-rose-500"></i> Select City / Locality
            </h3>
            <button type="button" onclick="document.getElementById('mobileCityModal').classList.add('hidden')" class="w-7 h-7 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('rooms.index') }}" method="GET" class="relative mb-3">
            @if(request('purpose'))
                <input type="hidden" name="purpose" value="{{ request('purpose') }}">
            @endif
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" name="city" value="{{ $displayCity }}" placeholder="Type city or locality..."
                   class="w-full py-2.5 pl-8 pr-16 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold focus:ring-2 focus:ring-emerald-500 outline-none">
            <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3 py-1 bg-emerald-600 text-white rounded-lg text-[11px] font-bold">
                Go
            </button>
        </form>
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Popular Cities</span>
            <button type="button" onclick="detectLocation(true); document.getElementById('mobileCityModal').classList.add('hidden');" class="text-[11px] font-bold text-emerald-600 flex items-center gap-1">
                <i class="fas fa-crosshairs text-[10px]"></i> Current Location
            </button>
        </div>
        <div class="grid grid-cols-2 gap-2 overflow-y-auto max-h-56">
            @foreach($popularCities as $pCity)
                <a href="{{ route('rooms.index', array_merge(request()->except(['city', 'page']), ['city' => $pCity->name])) }}"
                   class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 transition-colors truncate">
                    {{ $pCity->name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- ===== DESIGN 3 MODERN DESKTOP SEARCH & FILTER HEADER ===== -->
<div class="rooms-search-shell hidden lg:block bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 transition-all shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Modern Filter Bar -->
        <form id="roomsDesktopFilterForm" action="{{ route('rooms.index') }}" method="GET" class="py-2.5">
            @php
                $hdrPurpose = request('purpose');
                if (!\App\Models\Setting::isSellEnabled() && $hdrPurpose === 'sell') {
                    $hdrPurpose = \App\Models\Setting::isRentEnabled() ? 'rent' : '';
                } elseif (!\App\Models\Setting::isRentEnabled() && $hdrPurpose === 'rent') {
                    $hdrPurpose = \App\Models\Setting::isSellEnabled() ? 'sell' : '';
                }
                $isSell = ($hdrPurpose === 'sell');
            @endphp
            @if($hdrPurpose)
                <input type="hidden" name="purpose" value="{{ $hdrPurpose }}">
            @endif

            <div class="flex items-center justify-between gap-3 w-full">
                <!-- Group 1: Location & Purpose (Rent/Buy) -->
                <div class="flex items-center gap-2 shrink-0">
                    <!-- Location Selector Pill -->
                    <div class="relative">
                        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 bg-slate-50 hover:bg-white hover:border-emerald-500 transition-all shadow-2xs cursor-pointer"
                             onclick="document.getElementById('desktopCityInputContainer').classList.toggle('hidden'); document.getElementById('hero-city-input').focus();">
                            <i class="fas fa-location-dot text-rose-500 text-xs"></i>
                            <span class="text-xs font-black text-slate-800 tracking-tight">{{ $displayCity ?? 'Select City' }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
                        </div>

                        <!-- Dropdown Input for Localities & Cities -->
                        <div id="desktopCityInputContainer" class="hidden absolute top-full left-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-slate-200 p-3 z-50">
                            <div class="relative mb-2">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" name="city" id="hero-city-input"
                                       value="{{ $displayCity }}"
                                       placeholder="Search locality or city..."
                                       autocomplete="off"
                                       class="w-full py-2 pl-8 pr-7 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">
                                @if(request('city') || session('user_city'))
                                    <a href="{{ route('rooms.index', ['clear' => 1]) }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-red-500">
                                        <i class="fas fa-times-circle text-xs"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="flex items-center justify-between px-1 mb-2">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Popular Cities</span>
                                <button type="button" onclick="detectLocation(true)" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                                    <i class="fas fa-crosshairs text-[9px]"></i> Near Me
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-1 max-h-36 overflow-y-auto">
                                @foreach($popularCities as $pCity)
                                    <a href="{{ route('rooms.index', array_merge(request()->except(['city', 'page']), ['city' => $pCity->name])) }}"
                                       class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors truncate">
                                        {{ $pCity->name }}
                                    </a>
                                @endforeach
                            </div>
                            <div id="searchHeaderLocalityDropdown" style="display:none;position:absolute;top:100%;left:0;right:0;z-index:999;background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,0.15);border:1px solid #e2e8f0;margin-top:6px;max-height:220px;overflow-y:auto;text-align:left;"></div>
                        </div>
                    </div>

                    @php
                        $rentEnabled = \App\Models\Setting::isRentEnabled();
                        $sellEnabled = \App\Models\Setting::isSellEnabled();
                        $coloniesEnabled = \App\Models\Setting::isColoniesEnabled();
                    @endphp
                    @if($rentEnabled || $sellEnabled || $coloniesEnabled)
                        <!-- Purpose & Colonies Segmented Control -->
                        <div class="inline-flex items-center p-0.5 rounded-full bg-slate-100 border border-slate-200/80">
                            @if($rentEnabled)
                                <a href="{{ route('rooms.index', array_merge(request()->except(['purpose', 'page']), ['purpose' => 'rent'])) }}"
                                   class="px-2.5 py-1 rounded-full text-xs font-bold transition-all {{ !$isSell ? 'bg-white text-emerald-700 shadow-2xs font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                                    Rent
                                </a>
                            @endif
                            @if($sellEnabled)
                                <a href="{{ route('rooms.index', array_merge(request()->except(['purpose', 'page']), ['purpose' => 'sell'])) }}"
                                    class="px-2.5 py-1 rounded-full text-xs font-bold transition-all {{ $isSell ? 'bg-white text-purple-600 shadow-2xs font-extrabold' : 'text-slate-500 hover:text-slate-800' }}">
                                    Buy
                                </a>
                            @endif
                            @if($coloniesEnabled)
                                <a href="{{ route('colonies.index', ['city' => $displayCity]) }}"
                                   class="px-2.5 py-1 rounded-full text-xs font-bold text-slate-600 hover:text-emerald-700 transition-all flex items-center gap-1">
                                    <span>Colonies</span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Group 2: BHK Quick Pills (Scrollable horizontally in single line) -->
                @php
                    $bhkOptions = \App\Models\RoomOption::optionsFor('room_type');
                    $activeRoomType = (array) request('room_type', []);
                @endphp
                <div class="flex items-center gap-1.5 overflow-x-auto hide-scrollbar py-0.5 flex-1 min-w-0 px-2">
                    <a href="{{ route('rooms.index', request()->except(['room_type', 'page'])) }}"
                       class="filter-pill-item {{ empty($activeRoomType) ? 'active' : '' }}">
                        All BHK
                    </a>
                    @foreach($bhkOptions as $bhkOpt)
                        @php
                            $isBhkActive = in_array((string)$bhkOpt->id, array_map('strval', $activeRoomType)) || in_array((string)$bhkOpt->key, array_map('strval', $activeRoomType));
                            $newBhkParams = request()->except(['page']);
                            if ($isBhkActive) {
                                $newBhkParams['room_type'] = array_diff($activeRoomType, [(string)$bhkOpt->id, (string)$bhkOpt->key]);
                            } else {
                                $newBhkParams['room_type'] = [(string)$bhkOpt->id];
                            }
                        @endphp
                        <a href="{{ route('rooms.index', $newBhkParams) }}"
                           class="filter-pill-item {{ $isBhkActive ? 'active' : '' }}">
                            {{ $bhkOpt->label }}
                        </a>
                    @endforeach
                </div>

                <!-- Group 3: Right Action Controls -->
                <div class="flex items-center gap-2 shrink-0 ml-auto">
                    <!-- Price Range Popover -->
                    <div class="relative shrink-0">
                        <button type="button" 
                                onclick="document.getElementById('desktopBudgetPopover').classList.toggle('hidden');"
                                class="filter-pill-item {{ (request('min_rent') || request('max_rent') || request('min_price') || request('max_price')) ? 'active' : '' }}">
                            <i class="fas fa-indian-rupee-sign text-[10px]"></i>
                            <span>
                                @if($isSell && (request('min_price') || request('max_price')))
                                    ₹{{ request('min_price') ? round(request('min_price')/100000) . 'L' : '0' }} - ₹{{ request('max_price') ? round(request('max_price')/100000) . 'L' : 'Max' }}
                                @elseif(!$isSell && (request('min_rent') || request('max_rent')))
                                    ₹{{ request('min_rent') ? number_format(request('min_rent')) : '0' }} - ₹{{ request('max_rent') ? number_format(request('max_rent')) : 'Max' }}
                                @else
                                    Price Range
                                @endif
                            </span>
                            <i class="fas fa-chevron-down text-[9px] opacity-70"></i>
                        </button>

                        <!-- Budget Dropdown Popover -->
                        <div id="desktopBudgetPopover" class="hidden absolute top-full right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-slate-200 p-4 z-50">
                            <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100">
                                <span class="text-xs font-black text-slate-800 uppercase tracking-wider">
                                    {{ $isSell ? 'Property Price Range' : 'Monthly Rent Range' }}
                                </span>
                                <button type="button" onclick="document.getElementById('desktopBudgetPopover').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xs">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            @if(!$isSell)
                                <!-- Rent Presets -->
                                <div class="space-y-1.5 mb-3">
                                    @php
                                        $rentPresets = [
                                            ['label' => 'Under ₹10,000', 'min' => 0, 'max' => 10000],
                                            ['label' => '₹10,000 - ₹20,000', 'min' => 10000, 'max' => 20000],
                                            ['label' => '₹20,000 - ₹35,000', 'min' => 20000, 'max' => 35000],
                                            ['label' => '₹35,000 - ₹50,000', 'min' => 35000, 'max' => 50000],
                                            ['label' => 'Above ₹50,000', 'min' => 50000, 'max' => ''],
                                        ];
                                    @endphp
                                    @foreach($rentPresets as $rp)
                                        <a href="{{ route('rooms.index', array_merge(request()->except(['min_rent', 'max_rent', 'page']), array_filter(['min_rent' => $rp['min'], 'max_rent' => $rp['max']]))) }}"
                                           class="block px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                            {{ $rp['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 block mb-1">Min (₹)</span>
                                        <input type="number" name="min_rent" value="{{ request('min_rent') }}" placeholder="0" class="w-full py-1.5 px-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold">
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 block mb-1">Max (₹)</span>
                                        <input type="number" name="max_rent" value="{{ request('max_rent') }}" placeholder="Max" class="w-full py-1.5 px-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold">
                                    </div>
                                </div>
                            @else
                                <!-- Sell Presets -->
                                <div class="space-y-1.5 mb-3">
                                    @php
                                        $sellPresets = [
                                            ['label' => 'Under ₹25 Lakh', 'min' => 0, 'max' => 2500000],
                                            ['label' => '₹25 Lakh - ₹50 Lakh', 'min' => 2500000, 'max' => 5000000],
                                            ['label' => '₹50 Lakh - ₹1 Crore', 'min' => 5000000, 'max' => 10000000],
                                            ['label' => 'Above ₹1 Crore', 'min' => 10000000, 'max' => ''],
                                        ];
                                    @endphp
                                    @foreach($sellPresets as $sp)
                                        <a href="{{ route('rooms.index', array_merge(request()->except(['min_price', 'max_price', 'page']), array_filter(['min_price' => $sp['min'], 'max_price' => $sp['max']]))) }}"
                                           class="block px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-purple-50 hover:text-purple-600 transition-colors">
                                            {{ $sp['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 block mb-1">Min (₹)</span>
                                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full py-1.5 px-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold">
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 block mb-1">Max (₹)</span>
                                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full py-1.5 px-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold">
                                    </div>
                                </div>
                            @endif

                            <div class="mt-3 pt-2 flex items-center justify-between">
                                <a href="{{ route('rooms.index', request()->except(['min_rent', 'max_rent', 'min_price', 'max_price', 'page'])) }}" class="text-[11px] font-bold text-slate-400 hover:text-red-500">Reset</a>
                                <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-extrabold shadow-sm hover:bg-emerald-700">Apply</button>
                            </div>
                        </div>
                    </div>

                    <!-- Property Type Selector -->
                    <div class="relative shrink-0">
                        <button type="button" 
                                onclick="document.getElementById('desktopTypePopover').classList.toggle('hidden');"
                                class="filter-pill-item {{ request('property_type_id') ? 'active' : '' }}">
                            <i class="fas fa-building text-[10px]"></i>
                            <span>
                                @if(request('property_type_id') && is_numeric(request('property_type_id')))
                                    {{ \App\Models\PropertyType::find(request('property_type_id'))?->name ?? 'Type' }}
                                @else
                                    Type
                                @endif
                            </span>
                            <i class="fas fa-chevron-down text-[9px] opacity-70"></i>
                        </button>

                        <!-- Property Type Popover -->
                        <div id="desktopTypePopover" class="hidden absolute top-full right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 p-3 z-50">
                            <div class="space-y-1">
                                <a href="{{ route('rooms.index', request()->except(['property_type_id', 'page'])) }}"
                                   class="block px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('property_type_id') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                                    All Types
                                </a>
                                @foreach($propertyTypes as $type)
                                    @php $isTypeActive = request('property_type_id') == $type->id; @endphp
                                    <a href="{{ route('rooms.index', array_merge(request()->except(['property_type_id', 'page']), ['property_type_id' => $type->id])) }}"
                                       class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold {{ $isTypeActive ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                                        <span>{{ $type->name }}</span>
                                        @if(isset($propertyTypeCounts[$type->id]))
                                            <span class="text-[10px] text-slate-400 font-bold bg-slate-100 px-1.5 py-0.5 rounded">{{ $propertyTypeCounts[$type->id] }}</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Direct Owner Toggle -->
                    @if(\App\Models\Setting::isOwnerModuleEnabled())
                    @php
                        $isVerifiedActive = request('listing_type') === 'owner';
                    @endphp
                    <div class="hidden xl:flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 bg-white hover:border-slate-300 transition-all shrink-0">
                        <span class="text-xs font-bold text-slate-700">Direct Owner</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" onchange="const url = new URL(window.location.href); if(this.checked){ url.searchParams.set('listing_type', 'owner'); } else { url.searchParams.delete('listing_type'); } window.location.href = url.toString();"
                                   {{ $isVerifiedActive ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-7 h-4 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    @endif

                    <!-- Sort By Dropdown -->
                    <div class="flex items-center shrink-0">
                        <select onchange="const url = new URL(window.location.href); url.searchParams.set('sort_by', this.value); window.location.href = url.toString();"
                                class="py-1.5 pl-3 pr-7 bg-white border border-slate-200 text-slate-700 rounded-full text-xs font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none appearance-none cursor-pointer hover:border-slate-300 transition-colors shadow-2xs">
                            <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Newest</option>
                            @if(\App\Models\Setting::isRentEnabled())
                            <option value="rent_asc" {{ request('sort_by') == 'rent_asc' ? 'selected' : '' }}>Price: Low</option>
                            <option value="rent_desc" {{ request('sort_by') == 'rent_desc' ? 'selected' : '' }}>Price: High</option>
                            @endif
                        </select>
                    </div>

                    <!-- More Filters Button -->
                    @php
                        $appliedFiltersCount = count(array_filter([
                            request('property_category_id'),
                            request('colony_id'),
                            request('tenant_type'),
                            request('furnishing_type'),
                            request('amenities'),
                            request('possession_status'),
                            request('min_area_sqft'),
                        ]));
                    @endphp
                    <button type="button" 
                            onclick="document.getElementById('moreFiltersModal').classList.remove('hidden');"
                            class="filter-pill-item {{ $appliedFiltersCount > 0 ? 'active' : '' }} shrink-0">
                        <i class="fas fa-sliders text-xs"></i>
                        <span>Filters</span>
                        @if($appliedFiltersCount > 0)
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold flex items-center justify-center">{{ $appliedFiltersCount }}</span>
                        @endif
                    </button>
                </div>
            </div>
        </form>

        <!-- Locality Chips Row (Single Clean Strip) -->
        @include('rooms.partials.index.locality-chips')
    </div>
</div>

<!-- ===== MORE FILTERS MODAL (ALL ADVANCED FILTERS PRESERVED) ===== -->
<div id="moreFiltersModal" class="hidden fixed inset-0 z-[1200] flex items-end sm:items-center justify-center bg-slate-900/60 backdrop-blur-sm p-0 sm:p-4">
    <div class="bg-white rounded-t-3xl sm:rounded-3xl max-w-xl w-full max-h-[88vh] flex flex-col shadow-2xl overflow-hidden border border-slate-100">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-sliders"></i>
                </div>
                <h3 class="font-black text-slate-900 text-base">All Filters</h3>
            </div>
            <button type="button" onclick="document.getElementById('moreFiltersModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- Modal Body (Scrollable Form) -->
        <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-col flex-1 min-h-0">
            <!-- Hidden inputs to preserve existing filters -->
            <input type="hidden" name="city" value="{{ request('city') }}">
            <input type="hidden" name="purpose" value="{{ request('purpose') }}">
            @if(\App\Models\Setting::isRentEnabled() && request('min_rent')) <input type="hidden" name="min_rent" value="{{ request('min_rent') }}"> @endif
            @if(\App\Models\Setting::isRentEnabled() && request('max_rent')) <input type="hidden" name="max_rent" value="{{ request('max_rent') }}"> @endif
            @if(request('min_price')) <input type="hidden" name="min_price" value="{{ request('min_price') }}"> @endif
            @if(request('max_price')) <input type="hidden" name="max_price" value="{{ request('max_price') }}"> @endif

            <div class="flex-1 overflow-y-auto p-6 space-y-6">
                <!-- Listed By -->
                <div>
                    <label class="text-xs font-black text-slate-800 uppercase tracking-wider block mb-2">Listed By</label>
                    <div class="grid grid-cols-1 {{ \App\Models\Setting::isBrokerModuleEnabled() ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-2">
                        <label class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border text-xs font-bold cursor-pointer transition-all {{ !request('listing_type') ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                            <input type="radio" name="listing_type" value="" {{ !request('listing_type') ? 'checked' : '' }} class="hidden">
                            <span>All</span>
                        </label>
                        <label class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border text-xs font-bold cursor-pointer transition-all {{ request('listing_type') === 'owner' ? 'border-emerald-600 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                            <input type="radio" name="listing_type" value="owner" {{ request('listing_type') === 'owner' ? 'checked' : '' }} class="hidden">
                            <i class="fas fa-shield-check text-[11px] text-emerald-600"></i> Direct Owner
                        </label>
                        @if(\App\Models\Setting::isBrokerModuleEnabled())
                            <label class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border text-xs font-bold cursor-pointer transition-all {{ request('listing_type') === 'broker' ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                <input type="radio" name="listing_type" value="broker" {{ request('listing_type') === 'broker' ? 'checked' : '' }} class="hidden">
                                <i class="fas fa-certificate text-[11px] text-indigo-600"></i> Agent
                            </label>
                        @endif
                    </div>
                </div>

                @if(\App\Models\Setting::isColoniesEnabled() && isset($colonies) && $colonies->count() > 0)
                <!-- Gated Society / Colony -->
                <div>
                    <label class="text-xs font-black text-slate-800 uppercase tracking-wider block mb-2">Gated Society / Colony</label>
                    <select name="colony_id" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-indigo-100 outline-none">
                        <option value="">All Townships & Colonies</option>
                        @foreach($colonies as $colItem)
                            <option value="{{ $colItem->id }}" {{ request('colony_id') == $colItem->id ? 'selected' : '' }}>
                                {{ $colItem->name }}{{ $colItem->city ? ' (' . $colItem->city . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Furnishing Type -->
                <div>
                    <label class="text-xs font-black text-slate-800 uppercase tracking-wider block mb-2">Furnishing</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach(\App\Models\RoomOption::optionsFor('furnishing_type') as $fOpt)
                            @php $isFSelected = in_array((string)$fOpt->id, (array)request('furnishing_type', [])); @endphp
                            <label class="flex items-center gap-2 p-2.5 rounded-xl border text-xs font-bold cursor-pointer transition-all {{ $isFSelected ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                <input type="checkbox" name="furnishing_type[]" value="{{ $fOpt->id }}" {{ $isFSelected ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 w-3.5 h-3.5">
                                <span>{{ $fOpt->label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Tenant Preference (if rent) -->
                <div>
                    <label class="text-xs font-black text-slate-800 uppercase tracking-wider block mb-2">Tenant Preference</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        @foreach(\App\Models\RoomOption::optionsFor('tenant_type') as $tOpt)
                            @php $isTSelected = in_array((string)$tOpt->id, (array)request('tenant_type', [])); @endphp
                            <label class="flex items-center gap-2 p-2.5 rounded-xl border text-xs font-bold cursor-pointer transition-all {{ $isTSelected ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                <input type="checkbox" name="tenant_type[]" value="{{ $tOpt->id }}" {{ $isTSelected ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 w-3.5 h-3.5">
                                <span>{{ $tOpt->label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Amenities / Facilities -->
                <div>
                    <label class="text-xs font-black text-slate-800 uppercase tracking-wider block mb-2">Amenities & Facilities</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 max-h-48 overflow-y-auto p-1">
                        @php
                            $amenityOpts = \App\Models\RoomOption::optionsFor('amenity')->pluck('label', 'label')->all();
                        @endphp
                        @foreach($amenityOpts as $key => $lbl)
                            @php $isASel = in_array($key, (array)request('amenities', [])); @endphp
                            <label class="flex items-center gap-2 p-2 rounded-xl border text-xs font-semibold cursor-pointer {{ $isASel ? 'border-indigo-500 bg-indigo-50/50 text-indigo-900 font-bold' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                <input type="checkbox" name="amenities[]" value="{{ $key }}" {{ $isASel ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 w-3.5 h-3.5">
                                <span class="truncate">{{ $lbl }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between shrink-0 bg-slate-50">
                <a href="{{ route('rooms.index', ['clear' => 1]) }}" class="text-xs font-extrabold text-rose-600 hover:text-rose-700">Clear All</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black shadow-md transition-all">
                    Show Properties
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Mobile layout search box -->
<div class="lg:hidden p-4 bg-white border-b border-slate-200/80">
    <div class="flex items-center gap-2">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" name="city" value="{{ request('city') }}" placeholder="Search Indore locality..."
                   onkeydown="if(event.key === 'Enter'){ const u = new URL(window.location.href); u.searchParams.set('city', this.value); window.location.href = u.toString(); }"
                   class="w-full py-2.5 pl-9 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-100 outline-none">
        </div>
        <button type="button" onclick="document.getElementById('moreFiltersModal').classList.remove('hidden')"
                class="px-3.5 py-2.5 bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 rounded-xl text-xs font-bold border border-slate-200 flex items-center gap-1.5 shadow-2xs">
            <i class="fas fa-sliders"></i>
            <span>Filters</span>
        </button>
    </div>
</div>

<script>
(function() {
    const input = document.getElementById('hero-city-input');
    const dropdown = document.getElementById('searchHeaderLocalityDropdown');
    if (!input || !dropdown) return;

    let timer = null;

    input.addEventListener('input', function() {
        clearTimeout(timer);
        const q = this.value.trim();
        if (q.length < 2) {
            dropdown.style.display = 'none';
            dropdown.innerHTML = '';
            return;
        }

        timer = setTimeout(() => {
            fetch(`/api/localities/suggest?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (!Array.isArray(data) || data.length === 0) {
                        dropdown.style.display = 'none';
                        dropdown.innerHTML = '';
                        return;
                    }

                    dropdown.innerHTML = data.map(item => `
                        <div class="locality-item" style="padding:9px 12px;cursor:pointer;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #f1f5f9;font-size:11px;"
                             onmouseover="this.style.background='#f8fafc'"
                             onmouseout="this.style.background='#fff'"
                             onclick="selectSearchHeaderLocality('${item.name.replace(/'/g, "\\'")}')">
                            <span style="font-weight:700;color:#1e293b;display:flex;align-items:center;gap:5px;">
                                <i class="fas fa-location-dot" style="color:#6366f1;font-size:10px;"></i>
                                ${item.name} <span style="font-size:10px;color:#94a3b8;">(${item.city})</span>
                            </span>
                            <span style="font-size:10px;font-weight:800;color:#059669;background:#ecfdf5;padding:2px 6px;border-radius:6px;">
                                ${item.count}
                            </span>
                        </div>
                    `).join('');

                    dropdown.style.display = 'block';
                })
                .catch(() => {
                    dropdown.style.display = 'none';
                });
        }, 220);
    });

    window.selectSearchHeaderLocality = function(name) {
        input.value = name;
        dropdown.style.display = 'none';
        const url = new URL(window.location.href);
        url.searchParams.set('city', name);
        window.location.href = url.toString();
    };

    document.addEventListener('click', function(e) {
        const container = document.getElementById('desktopCityInputContainer');
        if (container && !container.contains(e.target) && !e.target.closest('[onclick*="desktopCityInputContainer"]')) {
            container.classList.add('hidden');
        }
        const budgetPopover = document.getElementById('desktopBudgetPopover');
        if (budgetPopover && !budgetPopover.contains(e.target) && !e.target.closest('[onclick*="desktopBudgetPopover"]')) {
            budgetPopover.classList.add('hidden');
        }
        const typePopover = document.getElementById('desktopTypePopover');
        if (typePopover && !typePopover.contains(e.target) && !e.target.closest('[onclick*="desktopTypePopover"]')) {
            typePopover.classList.add('hidden');
        }
    });
})();
</script>
