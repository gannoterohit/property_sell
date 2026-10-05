<!-- Mobile App Room Card - Enhanced Mobile First Design -->
<div class="mobile-room-card lg:hidden mb-4 bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-100 active:scale-[0.98] transition-all duration-200">
    <!-- Image Section -->
    <a href="{{ route('rooms.show', $room) }}" class="block relative h-52 w-full bg-slate-100" aria-label="View details for {{ $room->title }}">
        @if($room->photo_url)
            @php
                $photoUrl = $room->photo_url;
                if (str_contains($photoUrl, 'unsplash.com')) {
                    $baseUrl = strtok($photoUrl, '?');
                    $tinyUrl = $baseUrl . '?w=400&h=300&fit=crop&fm=webp&q=75';
                } else {
                    $tinyUrl = $photoUrl;
                }
            @endphp
            <img src="{{ $tinyUrl }}" 
                 class="w-full h-full object-cover" 
                 alt="Photo of {{ $room->title }} in {{ $room->city }}"
                 loading="lazy"
                 decoding="async"
                 onerror="this.onerror=null; this.src='https://placehold.co/400x300?text=Room+Image';">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center bg-slate-50">
                <i class="fas fa-house-chimney text-4xl text-slate-300 mb-2"></i>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">No Image</span>
            </div>
        @endif
        
        <!-- Minimal Image Tags: Purpose & Featured Only -->
        <div class="absolute top-3.5 left-3.5 flex items-center gap-1.5 z-10">
            @if($room->isForSell())
                <span class="bg-white/95 backdrop-blur-md text-violet-800 px-3 py-1 rounded-full text-[10px] font-black shadow-md uppercase tracking-wider flex items-center gap-1.5 border border-white/80">
                    <span class="w-2 h-2 rounded-full bg-violet-600 shadow-xs"></span> For Sale
                </span>
            @else
                <span class="bg-white/95 backdrop-blur-md text-emerald-800 px-3 py-1 rounded-full text-[10px] font-black shadow-md uppercase tracking-wider flex items-center gap-1.5 border border-white/80">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-xs"></span> For Rent
                </span>
            @endif
            @if($room->is_featured)
                <span class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-2.5 py-1 rounded-full text-[10px] font-black shadow-md uppercase tracking-wider">
                    <i class="fas fa-star text-[8px]"></i> Featured
                </span>
            @endif
        </div>

        <!-- Wishlist heart top-right -->
        <div class="absolute top-3 right-3 z-10">
            <button type="button" onclick="toggleWishlist(event, {{ $room->id }})" 
                    class="w-8 h-8 rounded-full bg-white/95 text-slate-400 hover:text-rose-500 shadow-md flex items-center justify-center text-xs active:scale-90 transition-all">
                <i class="far fa-heart"></i>
            </button>
        </div>

        <!-- Photo Count Badge (Bottom Right on Image) -->
        @if(!empty($room->photos) && is_array($room->photos) && count($room->photos) > 1)
            <span class="absolute bottom-2.5 right-2.5 z-10 inline-flex items-center gap-1 bg-black/60 backdrop-blur-md text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                <i class="fas fa-camera text-[9px]"></i> {{ count($room->photos) }}
            </span>
        @endif

        <!-- Bottom Gradient Overlay -->
        <div class="absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/30 to-transparent pointer-events-none"></div>
    </a>
    
    <!-- Content Section -->
    <div class="p-4">
        <!-- Meta Row: Category & Lister Status & Colony Badge -->
        <div class="flex items-center justify-between gap-2 mb-2">
            <div class="flex items-center gap-1.5 min-w-0 flex-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700 truncate">
                    <i class="fas fa-building text-[10px] text-slate-400 shrink-0"></i>
                    <span class="truncate">{{ $room->roomTypeLabel() ?: ($room->propertyCategory?->name ?: ($room->propertyType?->name ?? 'Property')) }}</span>
                </span>
                @if($room->colony)
                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full shrink-0 truncate max-w-[130px]" title="Located in {{ $room->colony->name }}">
                        <i class="fas fa-city text-[8px] text-amber-500 shrink-0"></i>
                        <span class="truncate">{{ $room->colony->name }}</span>
                    </span>
                @endif
            </div>

            @if($room->listing_type === 'broker')
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-md shrink-0">
                    <i class="fas fa-certificate text-indigo-500 text-[8px]"></i> Agent
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                    <i class="fas fa-shield-halved text-emerald-500 text-[8px]"></i> Owner
                </span>
            @endif
        </div>

        <!-- Title & Location -->
        <div class="mb-3">
            <h2 class="font-extrabold text-base text-slate-900 leading-snug line-clamp-1 mb-1">
                <a href="{{ route('rooms.show', $room) }}" class="hover:text-emerald-600 transition-colors">{{ $room->title }}</a>
            </h2>
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <div class="flex items-center min-w-0">
                    <i class="fas fa-location-dot mr-1.5 text-rose-500 text-xs shrink-0"></i>
                    <span class="truncate">{{ $room->landmarks[0] ?? ($room->address ?? $room->city) }}, {{ $room->city }}</span>
                </div>
                @if($room->listing_type === 'broker' && $room->user)
                    <span class="text-[11px] font-semibold text-indigo-600 shrink-0 ml-2">
                        {{ $room->user->agency_name ?: $room->user->name }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Quick Specs Row -->
        <div class="grid grid-cols-3 gap-1.5 py-2 px-2.5 bg-slate-50 rounded-xl border border-slate-100 text-xs mb-3 text-slate-600">
            <div class="flex items-center gap-1 min-w-0">
                <i class="{{ $room->isPlot() ? 'fas fa-compass' : 'fas fa-couch' }} text-slate-400 text-xs shrink-0"></i>
                <span class="truncate font-semibold text-[11px]">{{ $room->isPlot() ? ($room->feature('facing') ? $room->feature('facing') . ' Face' : 'Open') : $room->furnishingTypeLabel() }}</span>
            </div>
            <div class="flex items-center gap-1 min-w-0">
                <i class="{{ $room->isForSell() ? 'fas fa-clock' : 'fas fa-users' }} text-slate-400 text-xs shrink-0"></i>
                <span class="truncate font-semibold text-[11px]">{{ $room->isForSell() ? $room->possessionLabel() : $room->tenantTypeLabel() }}</span>
            </div>
            <div class="flex items-center gap-1 min-w-0 justify-end">
                <i class="fas fa-ruler-combined text-slate-400 text-xs shrink-0"></i>
                <span class="truncate font-bold text-[11px] text-slate-800">{{ $room->area_sqft ? number_format((float)$room->area_sqft) . ' sqft' : 'On call' }}</span>
            </div>
        </div>

        <!-- Price & Action (WhatsApp + View Details) -->
        <div class="flex items-center justify-between pt-3 border-t border-slate-100 gap-2">
            <div class="flex flex-col min-w-0">
                @if($room->isForSell())
                    <span class="text-xl font-black text-slate-900 tracking-tight leading-none">{{ $room->displayPrice() }}</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Sale Price</span>
                @else
                    <span class="text-xl font-black text-slate-900 tracking-tight leading-none">&#x20b9;{{ number_format($room->rent) }}</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Per Month</span>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @php
                    $ownerPhone = $room->user?->phone ?? '';
                    $cleanPhone = preg_replace('/\D+/', '', $ownerPhone);
                    if (strlen($cleanPhone) === 10) { $cleanPhone = '91' . $cleanPhone; }
                    $waMsg = "Hello, I saw your listing '{$room->title}' on " . config('app.name', 'RoomStay') . ". Is it available? " . route('rooms.show', $room);
                    $waUrl = $cleanPhone ? "https://wa.me/{$cleanPhone}?text=" . rawurlencode($waMsg) : route('rooms.show', $room);
                @endphp
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                   onclick="event.stopPropagation();"
                   title="Chat on WhatsApp"
                   class="w-10 h-10 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center text-lg shadow-sm active:scale-95 transition-all shrink-0">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <a href="{{ route('rooms.show', $room) }}" class="text-white px-4 py-2.5 rounded-xl font-extrabold text-xs shadow-sm active:scale-95 transition-all flex items-center gap-1.5 min-h-[40px] bg-slate-900 hover:bg-emerald-600">
                    <span>{{ $room->isForSell() ? 'View Deal' : 'Details' }}</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>
</div>
