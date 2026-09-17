<!-- ===== TOP SEARCH HEADER BAR ===== -->
<div class="rooms-search-shell border-b border-slate-200/80 hidden lg:block">
    <div class="w-full">
        <div class="rooms-search-panel bg-white border border-slate-200/90 px-4 py-2.5 rounded-2xl shadow-sm">
            <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-wrap gap-4 items-center justify-between">
                @php
                    $hdrPurpose = request('purpose');
                    if (!\App\Models\Setting::isSellEnabled() && $hdrPurpose === 'sell') {
                        $hdrPurpose = \App\Models\Setting::isRentEnabled() ? 'rent' : '';
                    } elseif (!\App\Models\Setting::isRentEnabled() && $hdrPurpose === 'rent') {
                        $hdrPurpose = \App\Models\Setting::isSellEnabled() ? 'sell' : '';
                    }
                @endphp
                @if($hdrPurpose)
                    <input type="hidden" name="purpose" value="{{ $hdrPurpose }}">
                @endif
                <!-- Location -->
                <div class="flex-1 min-w-[200px] border-r border-slate-100 pr-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center justify-between mb-1">
                        <span>Location</span>
                        <button type="button" onclick="detectLocation(true)" class="rooms-theme-link text-[9px] flex items-center gap-0.5 font-bold">
                            <i class="fas fa-location-crosshairs"></i> Near Me
                        </button>
                    </label>
                    <div class="relative">
                        <i class="fas fa-map-pin absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" name="city" id="hero-city-input"
                               value="{{ $displayCity }}"
                               placeholder="City or area..."
                               autocomplete="off"
                               class="w-full py-2 pl-8 pr-7 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white outline-none transition-all">
                        <div id="searchHeaderLocalityDropdown" style="display:none;position:absolute;top:100%;left:0;right:0;z-index:999;background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,0.15);border:1px solid #e2e8f0;margin-top:6px;max-height:240px;overflow-y:auto;text-align:left;"></div>
                        @if(request('city') || session('user_city'))
                            <a href="{{ route('rooms.index', ['clear' => 1]) }}" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-red-500">
                                <i class="fas fa-times-circle text-xs"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Property Type -->
                <div class="flex-1 min-w-[180px] border-r border-slate-100 pr-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Property Type</label>
                    <div class="relative">
                        <i class="fas fa-building absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <select name="property_type_id" class="w-full py-2 pl-8 pr-3 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white outline-none appearance-none transition-all">
                            <option value="">Any Type</option>
                            @foreach($propertyTypes as $type)
                                <option value="{{ $type->id }}" {{ request('property_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Property Category -->
                <div class="flex-1 min-w-[180px] border-r border-slate-100 pr-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Category</label>
                    <div class="relative">
                        <i class="fas fa-layer-group absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <select name="property_category_id" class="w-full py-2 pl-8 pr-3 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white outline-none appearance-none transition-all">
                            <option value="">Any Category</option>
                            @foreach(($propertyCategories ?? collect()) as $category)
                                <option value="{{ $category->id }}" {{ request('property_category_id') == $category->id ? 'selected' : '' }}>{{ $category->propertyType?->name ? $category->propertyType->name.' - ' : '' }}{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Budget -->
                <div class="flex-1 min-w-[150px] border-r border-slate-100 pr-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Max Budget (₹/mo)</label>
                    <div class="relative">
                        <i class="fas fa-rupee-sign absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="number" name="max_rent" value="{{ request('max_rent') }}" placeholder="Max"
                               class="w-full py-2 pl-7 pr-3 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white outline-none transition-all">
                    </div>
                </div>

                <!-- Gender -->
                <div class="flex-1 min-w-[150px] border-r border-slate-100 pr-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Preferred For</label>
                    <div class="relative">
                        <i class="fas fa-users absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <select name="tenant_type[]" class="w-full py-2 pl-8 pr-3 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white outline-none appearance-none transition-all">
                            <option value="">Any Gender</option>
                            @foreach(App\Models\RoomOption::optionsFor('tenant_type') as $option)
                                <option value="{{ $option->id }}" {{ in_array($option->id, (array)request('tenant_type')) ? 'selected' : '' }}>{{ $option->label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="w-[120px] pl-1">
                    <button type="submit" class="room-theme-primary-button w-full py-2.5 font-extrabold rounded-xl transition-all shadow-md flex items-center justify-center gap-1.5 text-xs">
                        <i class="fas fa-search text-[10px]"></i> Search Properties
                    </button>
                </div>
            </form>
        </div>

        @include('rooms.partials.index.locality-chips')
    </div>
</div>

<!-- Mobile layout search box -->
<div class="md:hidden">
    @include('partials.mobile-search')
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
        input.closest('form')?.submit();
    };

    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
})();
</script>
