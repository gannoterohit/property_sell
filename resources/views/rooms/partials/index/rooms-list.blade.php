            <!-- Rooms list -->
            <div id="rooms-list-container">
                @if($rooms->count() > 0)
                <!-- Desktop Columns Grid (Flexbox wrapper for 3-column desktop layout) -->
                <div class="hidden md:flex flex-wrap -mx-1.5 lg:-mx-2">
                    @foreach($rooms as $room)
                        <div class="rooms-card-col px-2 lg:px-2.5 mb-5 flex flex-col">
                            <div class="room-listing-card group bg-white rounded-2xl border border-slate-200/90 hover:border-emerald-400 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full hover:-translate-y-1.5">
                                <!-- Image Area -->
                                <a href="{{ route('rooms.show', $room) }}" class="room-image relative block overflow-hidden bg-slate-100 aspect-[16/10]">
                                    @if($room->photo_url)
                                        <img src="{{ $room->photo_url }}" alt="{{ $room->title }}" width="400" height="260" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-room.svg') }}'">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-slate-50 text-slate-300">
                                            <i class="fas fa-image text-3xl mb-1 text-slate-300"></i>
                                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-400">No Image</span>
                                        </div>
                                    @endif

                                    <!-- Subtle Bottom Image Gradient Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent pointer-events-none opacity-60 group-hover:opacity-80 transition-opacity duration-300"></div>

                                    <!-- Top-Left Badges: Purpose & Featured (High Contrast & Clean Spacing) -->
                                    <div class="absolute top-3.5 left-3.5 flex items-center gap-1.5 z-10 flex-wrap">
                                        @if($room->isForSell())
                                            <span class="inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-md text-violet-800 text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-md border border-white/80">
                                                <span class="w-2 h-2 rounded-full bg-violet-600 shadow-xs"></span>
                                                Sale
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-md text-emerald-800 text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-md border border-white/80">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-xs"></span>
                                                Rent
                                            </span>
                                        @endif
                                        @if($room->is_featured)
                                            <span class="inline-flex items-center gap-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full shadow-md">
                                                <i class="fas fa-star text-[8px]"></i> Featured
                                            </span>
                                        @endif
                                        @if($room->video || $room->video_url)
                                            <span class="inline-flex items-center gap-1 bg-rose-600/95 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full shadow-md" title="Video tour available">
                                                <i class="fas fa-video text-[8px]"></i> Tour
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Quick Actions (Top Right) -->
                                    <div class="absolute top-3.5 right-3.5 flex items-center gap-1.5 z-10">
                                        <button type="button" 
                                                data-compare-id="{{ $room->id }}"
                                                data-compare-title="{{ $room->title }}"
                                                data-compare-rent="{{ $room->isForSell() ? (float)$room->price : (float)$room->rent }}"
                                                data-compare-image="{{ $room->photo_url ?: asset('assets/images/default-room.svg') }}"
                                                data-compare-url="{{ route('rooms.show', $room->slug ?: $room->id) }}"
                                                onclick="handleCompareClick(this, event)"
                                                title="Compare this property"
                                                class="w-8 h-8 rounded-full bg-white/95 hover:bg-white text-slate-700 hover:text-emerald-600 shadow-md backdrop-blur-md flex items-center justify-center text-xs transition-all hover:scale-110 active:scale-95 border border-white/80 cursor-pointer">
                                            <i class="fas fa-code-compare"></i>
                                        </button>
                                        <button type="button" 
                                                onclick="toggleWishlist(event, {{ $room->id }})" 
                                                id="wishlist-btn-{{ $room->id }}"
                                                title="Save property"
                                                class="w-8 h-8 rounded-full bg-white/95 hover:bg-white text-slate-600 hover:text-rose-500 shadow-md backdrop-blur-md flex items-center justify-center text-xs transition-all hover:scale-110 active:scale-95 border border-white/80 cursor-pointer">
                                            <i class="{{ (Auth::check() && in_array($room->id, $userWishlistIds)) ? 'fas text-rose-500' : 'far' }} fa-heart"></i>
                                        </button>
                                    </div>

                                    <!-- Photo Count Badge (Bottom Right on Image) -->
                                    @if(!empty($room->photos) && is_array($room->photos) && count($room->photos) > 1)
                                        <span class="absolute bottom-2.5 right-2.5 z-10 inline-flex items-center gap-1 bg-black/60 backdrop-blur-md text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                                            <i class="fas fa-camera text-[9px]"></i> {{ count($room->photos) }}
                                        </span>
                                    @endif
                                </a>

                                <!-- Card content -->
                                <div class="room-card-body p-4 sm:p-4.5 flex flex-col flex-grow">
                                    <!-- Meta Tag Row: Property Type & Lister Type & Colony Badge -->
                                    <div class="flex items-center justify-between gap-1.5 mb-2">
                                        <div class="flex items-center gap-1.5 min-w-0 flex-1">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold bg-indigo-50/80 text-indigo-700 truncate max-w-[62%]">
                                                <i class="fas fa-building text-[9px] text-indigo-400 shrink-0"></i>
                                                <span class="truncate">{{ $room->roomTypeLabel() ?: ($room->propertyCategory?->name ?: ($room->propertyType?->name ?? 'Property')) }}</span>
                                            </span>
                                            @if(\App\Models\Setting::isColoniesEnabled() && $room->colony)
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-200/80 px-2 py-0.5 rounded-full shrink-0 truncate max-w-[42%]" title="Located in {{ $room->colony->name }}">
                                                    <i class="fas fa-city text-[8px] text-amber-500 shrink-0"></i>
                                                    <span class="truncate">{{ $room->colony->name }}</span>
                                                </span>
                                            @endif
                                        </div>

                                        @if($room->listing_type === 'broker')
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-700 bg-indigo-50 border border-indigo-200/80 px-2 py-0.5 rounded-full shrink-0">
                                                <i class="fas fa-certificate text-indigo-500 text-[8px]"></i> Agent
                                            </span>
                                        @elseif($room->listed_by === 'admin' || !\App\Models\Setting::isOwnerModuleEnabled())
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-full shrink-0">
                                                <i class="fas fa-shield-halved text-emerald-500 text-[8px]"></i> Verified Listing
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-full shrink-0">
                                                <i class="fas fa-shield-halved text-emerald-500 text-[8px]"></i> Direct Owner
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Price & Negotiation -->
                                    <div class="flex items-baseline justify-between gap-1.5 mb-1.5">
                                        @if($room->isForSell())
                                            <div class="flex items-baseline gap-1.5 min-w-0">
                                                <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-none">{{ $room->displayPrice() }}</span>
                                                @if($room->ratePerSqft())
                                                    <span class="text-[11px] font-semibold text-slate-400 truncate">₹{{ number_format($room->ratePerSqft()) }}/sqft</span>
                                                @endif
                                            </div>
                                            @if($room->feature('price_negotiable'))
                                                <span class="shrink-0 text-[9px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200/60">Neg</span>
                                            @endif
                                        @else
                                            <div class="flex items-baseline gap-1 min-w-0">
                                                <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-none">₹{{ number_format($room->rent) }}</span>
                                                <span class="text-xs font-semibold text-slate-400">/mo</span>
                                            </div>
                                            @if($room->deposit)
                                                <span class="shrink-0 text-[10px] font-semibold text-slate-500 bg-slate-100/90 px-2 py-0.5 rounded-md truncate" title="Security Deposit">Dep: ₹{{ number_format($room->deposit) }}</span>
                                            @elseif($room->feature('price_negotiable'))
                                                <span class="shrink-0 text-[9px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200/60">Neg</span>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- Property Title -->
                                    <h3 class="font-extrabold text-[13px] sm:text-sm text-slate-900 group-hover:text-emerald-600 line-clamp-1 mb-1.5 transition-colors leading-snug">
                                        <a href="{{ route('rooms.show', $room) }}">{{ $room->title }}</a>
                                    </h3>

                                    <!-- Location & Distance -->
                                    <div class="flex items-center text-slate-500 text-xs mb-3 min-w-0">
                                        <i class="fas fa-location-dot text-rose-500 mr-1.5 text-[11px] shrink-0"></i>
                                        <span class="truncate text-[11px] sm:text-xs font-medium">{{ $room->landmarks[0] ?? ($room->address ?? $room->city) }}, {{ $room->city }}</span>
                                        <div class="distance-tag hidden ml-auto shrink-0 flex items-center gap-1 text-[9px] font-bold text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded" data-lat="{{ $room->latitude }}" data-lng="{{ $room->longitude }}">
                                            <i class="fas fa-person-walking text-slate-400"></i>
                                            <span class="distance-km">0</span> km
                                        </div>
                                    </div>

                                    <!-- Specifications Strip (3-column neat grid) -->
                                    <div class="grid grid-cols-3 gap-1.5 py-2 px-2.5 bg-slate-50/90 rounded-xl border border-slate-100 text-[11px] mb-3 text-slate-600">
                                        <div class="flex items-center gap-1.5 min-w-0" title="Furnishing">
                                            <i class="{{ $room->isPlot() ? 'fas fa-compass' : 'fas fa-couch' }} text-emerald-600 text-[11px] shrink-0"></i>
                                            <span class="truncate font-semibold">{{ $room->isPlot() ? ($room->feature('facing') ? $room->feature('facing') . ' Face' : 'Open') : $room->furnishingTypeLabel() }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5 min-w-0" title="{{ $room->isForSell() ? 'Possession' : 'Preferred Tenant' }}">
                                            <i class="{{ $room->isForSell() ? 'fas fa-clock text-amber-500' : 'fas fa-users text-blue-500' }} text-[11px] shrink-0"></i>
                                            <span class="truncate font-semibold">{{ $room->isForSell() ? $room->possessionLabel() : $room->tenantTypeLabel() }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5 min-w-0 justify-end" title="Area">
                                            <i class="fas fa-ruler-combined text-slate-400 text-[11px] shrink-0"></i>
                                            <span class="truncate font-bold text-slate-900">{{ $room->area_sqft ? number_format((float)$room->area_sqft) . ' sqft' : 'On call' }}</span>
                                        </div>
                                    </div>

                                    <!-- Card Footer: Lister Info & Action Button (WhatsApp + Details) -->
                                    <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2 mt-auto">
                                        <div class="flex items-center gap-2 min-w-0">
                                            @if($room->user?->avatar)
                                                <img src="{{ asset('storage/'.$room->user->avatar) }}" alt="{{ $room->user?->name }}" class="w-7 h-7 rounded-full object-cover border border-slate-200 shrink-0" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($room->user?->name ?? 'User') }}&background=e2e8f0&color=334155';">
                                            @else
                                                <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 font-extrabold flex items-center justify-center text-xs shrink-0 border border-slate-200">
                                                    {{ strtoupper(substr($room->user?->name ?? 'O', 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="text-[11px] font-bold text-slate-800 truncate leading-tight">
                                                    @if($room->listing_type === 'broker' && $room->user)
                                                        {{ $room->user->agency_name ?: $room->user->name }}
                                                    @else
                                                        {{ $room->user?->name ?? 'Direct Owner' }}
                                                    @endif
                                                </p>
                                                <p class="text-[9px] text-slate-400 font-medium leading-none mt-0.5">
                                                    {{ $room->listing_type === 'broker' ? 'Agent' : 'Owner' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-1.5 shrink-0">
                                            @auth
                                                @php
                                                    $isMyRoom = Auth::id() === $room->user_id || (Auth::user()->role === 'broker' && Auth::id() === $room->broker_id);
                                                    $editRoute = Auth::user()->role === 'broker' ? route('agent.rooms.edit', $room) : (Auth::user()->role === 'owner' ? route('owner.rooms.edit', $room) : null);
                                                @endphp
                                                @if($isMyRoom && $editRoute)
                                                    <a href="{{ $editRoute }}" class="inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-xl text-[11px] font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition-colors shrink-0">
                                                        <i class="fas fa-edit text-[9px]"></i> Edit
                                                    </a>
                                                @else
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
                                                       class="w-7 h-7 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center text-xs shadow-2xs hover:shadow-xs transition-all hover:scale-105">
                                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                                    </a>
                                                    <a href="{{ route('rooms.show', $room) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-extrabold text-white bg-slate-900 hover:bg-emerald-600 transition-all shadow-xs hover:shadow-md shrink-0 group/btn">
                                                        <span>{{ $room->isForSell() ? 'Deal' : 'Details' }}</span>
                                                        <i class="fas fa-arrow-right text-[9px] transition-transform group-hover/btn:translate-x-0.5"></i>
                                                    </a>
                                                @endif
                                            @else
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
                                                   class="w-7 h-7 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center text-xs shadow-2xs hover:shadow-xs transition-all hover:scale-105">
                                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                                </a>
                                                <a href="{{ route('rooms.show', $room) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-extrabold text-white bg-slate-900 hover:bg-emerald-600 transition-all shadow-xs hover:shadow-md shrink-0 group/btn">
                                                    <span>{{ $room->isForSell() ? 'Deal' : 'Details' }}</span>
                                                    <i class="fas fa-arrow-right text-[9px] transition-transform group-hover/btn:translate-x-0.5"></i>
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- In-Feed Featured Townships & Colonies Spotlight (Between Row 2 & Row 3) --}}
                        @if(\App\Models\Setting::isColoniesEnabled() && $loop->iteration == 6 && isset($colonies) && $colonies->count() > 0)
                            <div class="w-full px-2 lg:px-2.5 my-2 mb-6">
                                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 p-5 sm:p-6 text-white shadow-xl border border-emerald-900/40">
                                    <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

                                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                        <div class="max-w-xl">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-black uppercase tracking-wider border border-emerald-400/30 mb-2">
                                                <i class="fas fa-city text-[10px]"></i> Gated Societies & Townships
                                            </span>
                                            <h3 class="text-lg sm:text-xl font-black text-white tracking-tight leading-snug">
                                                Looking for Plots, Villas or Gated Societies in {{ $displayCity ?? 'Indore' }}?
                                            </h3>
                                            <p class="text-xs text-slate-300 mt-1 font-medium leading-relaxed">
                                                Explore master layout maps (naksha), RERA approved plots, duplex villas & direct colonizer pricing.
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-2.5 flex-wrap shrink-0">
                                            @foreach($colonies->take(2) as $col)
                                                <a href="{{ route('colonies.show', $col->slug) }}" class="flex items-center gap-2.5 px-3 py-2 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 backdrop-blur-md transition-all group/col">
                                                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-sm font-bold shrink-0">
                                                        <i class="fas fa-building-columns"></i>
                                                    </div>
                                                    <div class="text-left">
                                                        <p class="text-xs font-black text-white group-hover/col:text-emerald-300 transition-colors truncate max-w-[130px]">{{ $col->name }}</p>
                                                        <p class="text-[10px] text-emerald-300 font-bold">From ₹{{ number_format((float)($col->price_starting_from ?? 0) / 100000, 1) }} L</p>
                                                    </div>
                                                </a>
                                            @endforeach

                                            <a href="{{ route('colonies.index', ['city' => $displayCity]) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs transition-all shadow-md hover:shadow-emerald-500/20 shrink-0">
                                                <span>All Societies ({{ $colonies->count() }})</span>
                                                <i class="fas fa-arrow-right text-[10px]"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Mobile listing support -->
                <div class="md:hidden">
                    @include('rooms.partials.listing-mobile')
                </div>

                <!-- Custom premium layout pagination -->
                <div class="flex justify-center mt-8">
                    {{ $rooms->withQueryString()->links() }}
                </div>
            @else
                <!-- Empty state fallback -->
                <div class="text-center py-16 bg-white border border-slate-200/80 rounded-2xl shadow-sm">
                    <div class="max-w-md mx-auto">
                        <div class="room-theme-primary-soft inline-flex items-center justify-center w-20 h-20 rounded-full mb-6 shadow-sm">
                            <i class="fas fa-house-circle-xmark text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-800 mb-2">No Properties Found</h3>
                        <p class="text-slate-500 mb-6 text-sm">We couldn't find any properties matching your search criteria. Try modifying your filters or view all properties.</p>
                        <a href="{{ route('rooms.index', ['clear' => 1]) }}" class="room-theme-primary-button inline-flex items-center justify-center font-extrabold py-2.5 px-6 rounded-xl transition-all shadow-md text-xs">
                            <i class="fas fa-rotate-left mr-1.5"></i> Clear All Filters
                        </a>
                        
                        @if(request('city'))
                            <div class="room-theme-alert-box mt-8 p-5 border rounded-2xl">
                                <h4 class="text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Get Alerted</h4>
                                <p class="text-slate-500 text-xs mb-3">Subscribe and we will email you when new rooms open up in <strong>{{ request('city') }}</strong>.</p>
                                <button onclick="subscribeToAlerts('{{ request('city') }}')" id="notify-btn"
                                        class="room-theme-primary-button py-2 px-4 font-extrabold rounded-xl text-xs transition-all shadow-sm">
                                    <i class="fas fa-bell mr-1"></i> Notify Me
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            </div>
            <!-- End rooms-list-container -->
