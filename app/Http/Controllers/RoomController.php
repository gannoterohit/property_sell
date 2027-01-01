<?php

namespace App\Http\Controllers;
use App\Models\Room;
use App\Models\Payment;
use App\Models\Enquiry;
use App\Models\RoomOption;
use App\Models\PropertyCategory;
use App\Models\PropertyType;
use App\Models\Setting;
use App\Services\CityOperations;
use App\Services\RoomQueryService;
use App\Services\RoomManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RoomController extends Controller {
    public function __construct(
        protected RoomQueryService $roomQueryService,
        protected RoomManagementService $roomManagementService
    ) {}

    public function index(Request $request)
    {
        $request->validate([
            'q'                  => ['nullable', 'string', 'max:120'],
            'purpose'            => ['nullable', 'in:rent,sell'],
            'min_rent'           => ['nullable', 'numeric', 'min:0'],
            'max_rent'           => ['nullable', 'numeric', 'min:0'],
            'min_price'          => ['nullable', 'numeric', 'min:0'],
            'max_price'          => ['nullable', 'numeric', 'min:0'],
            'min_area_sqft'      => ['nullable', 'numeric', 'min:0'],
            'max_area_sqft'      => ['nullable', 'numeric', 'min:0'],
            'listing_type'       => ['nullable', 'in:owner,broker'],
            'possession_status'  => ['nullable', 'in:ready_to_move,under_construction'],
        ]);

        $query = Room::query();
    
        // Check if owner wants to see their OWN rooms (management view)
        $isOwnerManagementView = Auth::check() && Auth::user()->role === 'owner' && $request->get('view') === 'mine';

        if ($isOwnerManagementView) {
            $query->where('user_id', Auth::id());
        } 
        // Public/Explore view (default)
        else {
            $query->publicVisible();
        }
    
    // Search or Auto-Detect City
    if ($request->has('clear')) {
        session()->forget(['user_city', 'user_lat', 'user_lng', 'location_verified']);
        session(['no_auto' => true]); // Prevent auto-detection from re-triggering immediately
        return redirect()->route('rooms.index');
    }

    $userCity = session('user_city');
    $locationVerified = session('location_verified', false);

    // Prioritize Request > Session
    $lat = $request->lat ?: ($request->filled('city') ? null : session('user_lat'));
    $lng = $request->lng ?: ($request->filled('city') ? null : session('user_lng'));

    if ($request->filled('city')) {
        session(['user_city' => $request->city]);
        session()->forget('no_auto');

        if ($request->has('lat') && $request->has('lng')) {
            session(['user_lat' => $request->lat, 'user_lng' => $request->lng, 'location_verified' => true]);
        } else {
            // If they searched a new city manually, clear previous coordinates
            $lat = $lng = null;
            session()->forget(['user_lat', 'user_lng', 'location_verified']);
        }
    } else {
        // Server-side IP-based city auto-detection fallback
        // Runs only if no session city, no request city, and user hasn't opted out
        if (!session('no_auto') && !$request->filled('city')) {
            try {
                $ip = $request->ip();
                // Skip for localhost/private IPs
                if (!in_array($ip, ['127.0.0.1', '::1']) && !str_starts_with($ip, '192.168.') && !str_starts_with($ip, '10.')) {
                    $geo = Cache::remember('geo_ip_' . md5($ip), now()->addDays(7), function () use ($ip) {
                        try {
                            $geoResponse = \Illuminate\Support\Facades\Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=status,city,lat,lon");
                            if ($geoResponse->successful()) {
                                $data = $geoResponse->json();
                                if (($data['status'] ?? '') === 'success' && !empty($data['city'])) {
                                    return $data;
                                }
                            }
                        } catch (\Throwable) {
                            // ignore
                        }
                        return null;
                    });

                    if ($geo && !empty($geo['city'])) {
                        $detectedCity = $geo['city'];
                        session(['user_city' => $detectedCity, 'user_lat' => $geo['lat'], 'user_lng' => $geo['lon'], 'location_verified' => true]);
                        $userCity = $detectedCity;
                        $lat = $geo['lat'];
                        $lng = $geo['lon'];
                        $locationVerified = true;
                    }
                }
            } catch (\Exception $e) {
                // Fail silently â€” don't break page if geo API is down
            }
        }
    }

    $cityContext = CityOperations::resolve($request->input('city'), session('user_city'));
    if (!$isOwnerManagementView) {
        CityOperations::applyRoomCity($query, $cityContext);
    }

    if ($lat && $lng && $locationVerified && !$cityContext['isFallback']) {
        // SORT BY DISTANCE
        $query->withDistance((float) $lat, (float) $lng)
              ->orderBy('distance', 'asc');
    }
    // No more hidden fallback to session('user_city') if not verified or requested

    // Purpose filter (rent vs sell) with Module ON/OFF enforcement
    $currentPurpose = $this->roomQueryService->applyPurposeFilter($query, $request->input('purpose'));

    $this->roomQueryService->applyFilters($query, $request);

    // Sorting logic
    $hasDistance = ($lat && $lng && $locationVerified && !$cityContext['isFallback']);
    $sortBy = $request->get('sort_by', 'newest');
    $this->roomQueryService->applySorting($query, $sortBy, $hasDistance);

    
    $userWishlistIds = Auth::check() ? Auth::user()->wishlists()->pluck('room_id')->toArray() : [];

    $rooms = $query->with([
                        'user:id,name,avatar',
                        'broker:id,name,phone,avatar,agency_name,broker_license,broker_rating',
                        'propertyType',
                        'propertyCategory',
                        'roomTypeOption',
                        'furnishingOption',
                        'tenantOption',
                    ])
                   ->paginate(20)
                   ->withQueryString();

    // Handle AJAX request for mobile infinite scroll
    if ($request->ajax()) {
        $view = '';
        foreach ($rooms as $room) {
            $view .= view('partials.mobile-room-card', compact('room'))->render();
        }
        return response()->json([
            'html' => $view,
            'hasMore' => $rooms->hasMorePages(),
        ]);
    }

    $popularCities = CityOperations::selectorCities();

    // Log the search or visit if city is detected (with rate limiting)
    if (($request->filled('city') || $request->filled('min_rent') || $request->filled('max_rent') || isset($userCity)) && !$request->ajax()) {
        try {
            $ipAddress = $request->ip();
            $recentLog = \App\Models\SearchLog::where('ip_address', $ipAddress)
                ->where('created_at', '>=', now()->subMinutes(5))
                ->exists();

            if (!$recentLog) {
                \App\Models\SearchLog::create([
                    'city' => $request->city ?? $userCity ?? 'Unknown',
                    'search_term' => $request->city ?? 'Auto-Detected',
                    'filters' => [
                        'min_rent' => $request->min_rent,
                        'max_rent' => $request->max_rent,
                        'property_type_id' => $request->property_type_id,
                        'property_category_id' => $request->property_category_id,
                        'min_area_sqft' => $request->min_area_sqft,
                        'max_area_sqft' => $request->max_area_sqft,
                        'is_auto_detected' => ! $request->filled('city')
                    ],
                    'user_id' => Auth::id(),
                    'ip_address' => $ipAddress,
                ]);
            }
        } catch(\Exception $e) {
            // Fail silently
        }
    }
    
    $filterCacheKey = 'rooms.filter-stats:' . md5((string) ($cityContext['activeCityName'] ?? ''));
    $filterStats = Cache::remember($filterCacheKey, now()->addMinutes(5), function () use ($cityContext) {
        $cityFilter = fn ($q) => $q->when($cityContext['activeCityName'], fn ($query) => $query->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'));

        return [
            'property_type_counts' => $cityFilter(Room::publicVisible())
        ->select('property_type_id', DB::raw('count(*) as total'))
        ->whereNotNull('property_type_id')
        ->groupBy('property_type_id')
        ->pluck('total', 'property_type_id')
        ->map(fn ($total) => (int) $total)
        ->toArray(),
            'property_category_counts' => $cityFilter(Room::publicVisible())
                ->select('property_category_id', DB::raw('count(*) as total'))
                ->whereNotNull('property_category_id')
                ->groupBy('property_category_id')
                ->pluck('total', 'property_category_id')
                ->map(fn ($total) => (int) $total)
                ->toArray(),
            'rent_bounds' => $cityFilter(Room::publicVisible()->forRent())
                ->selectRaw('MIN(rent) as min_rent, MAX(rent) as max_rent')
                ->first(),
            'price_bounds' => $cityFilter(Room::publicVisible()->forSell())
                ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                ->first(),
            'tenant_type_counts' => $cityFilter(Room::publicVisible())
                ->select('tenant_option_id', DB::raw('count(*) as total'))
                ->whereNotNull('tenant_option_id')
                ->groupBy('tenant_option_id')
                ->pluck('total', 'tenant_option_id')
                ->map(fn ($total) => (int) $total)
                ->toArray(),
            'furnishing_counts' => $cityFilter(Room::publicVisible())
                ->select('furnishing_option_id', DB::raw('count(*) as total'))
                ->whereNotNull('furnishing_option_id')
                ->groupBy('furnishing_option_id')
                ->pluck('total', 'furnishing_option_id')
                ->map(fn ($total) => (int) $total)
                ->toArray(),
        ];
    });

    $propertyTypeCounts = $filterStats['property_type_counts'];

    $propertyTypes = PropertyType::cachedActive();

    $propertyCategoryCounts = $filterStats['property_category_counts'];

    $propertyCategories = PropertyCategory::with('propertyType:id,name')
        ->publicSelectable()
        ->orderBy('property_type_id')
        ->orderBy('name')
        ->get(['id', 'property_type_id', 'name']);

    // Dynamic rent bounds from actual DB data
    $rentBounds  = $filterStats['rent_bounds'];
    $priceBounds = $filterStats['price_bounds'];

    // Tenant type counts (girls/boys/family/any)
    $tenantTypeCounts = $filterStats['tenant_type_counts'];

    // Furnishing counts from DB
    $furnishingCounts = $filterStats['furnishing_counts'];

    // Top localities for current city
    $activeCityName = $cityContext['activeCityName'] ?? session('user_city') ?? request('city') ?? '';
    $topLocalities = Cache::remember('rooms.top-localities:' . md5((string) $activeCityName), now()->addMinutes(10), function () use ($activeCityName) {
        $lQuery = Room::publicVisible()->whereNotNull('landmarks');
        if (!empty($activeCityName)) {
            $lQuery->where('city', 'like', '%' . $activeCityName . '%');
        }
        $raw = $lQuery->limit(100)->pluck('landmarks')->flatten();
        $counted = $raw->filter(fn ($l) => is_string($l) && mb_strlen(trim($l)) >= 2)
            ->map(fn ($l) => trim($l))
            ->countBy()
            ->sortDesc()
            ->take(8)
            ->keys();

        if ($counted->isNotEmpty()) {
            return $counted->values()->all();
        }

        return [];
    });

    $colonies = \App\Models\Setting::isColoniesEnabled() ? \App\Models\Colony::active()->orderBy('name')->get() : collect();

    return view('rooms.index', compact(
        'rooms', 'popularCities', 'propertyTypes', 'propertyTypeCounts',
        'propertyCategories', 'propertyCategoryCounts', 'rentBounds', 'priceBounds',
        'tenantTypeCounts', 'furnishingCounts', 'cityContext', 'userWishlistIds',
        'currentPurpose', 'topLocalities', 'colonies'
    ));
    }
    

    public function create(Request $request) {
        $propertyTypes = \App\Models\PropertyType::with(['categories' => function($q) {
            $q->where('status', true)->orderBy('name');
        }])->where('status', true)->orderBy('name')->get();

        $amenities = \App\Models\RoomOption::optionsFor('amenity')->pluck('label')->all();
        if (empty($amenities)) {
            $amenities = ['High-speed WiFi', 'Car & Bike Parking', 'Air Conditioner', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply', 'Fitness Gym', 'Swimming Pool', 'Club House', 'Park / Green Area', 'Fire Safety', 'Piped Gas (PNG)'];
        }

        $roomTypeOptions = \App\Models\RoomOption::optionsFor('room_type');
        $furnishingOptions = \App\Models\RoomOption::optionsFor('furnishing_type');
        $tenantOptions = \App\Models\RoomOption::optionsFor('tenant_type');
        $colonies = \App\Models\Setting::isColoniesEnabled() ? \App\Models\Colony::active()->orderBy('name')->get() : collect();

        $storeRoute = route('owner.rooms.store');
        $draftsIndex = route('owner.rooms.drafts');

        return view('owner.rooms.create-multistep', compact('propertyTypes', 'amenities', 'roomTypeOptions', 'furnishingOptions', 'tenantOptions', 'colonies', 'storeRoute', 'draftsIndex'));
    }

    /**
     * Validates input and prepares normalized payload for room create & update.
     * Consolidates extended specifications into the single 'features' JSON column.
     */
    protected function validateAndPrepareRoomPayload(Request $req, ?Room $existingRoom = null): array
    {
        $isUpdate = $existingRoom !== null;

        $rentEnabled = \App\Models\Setting::isRentEnabled();
        $sellEnabled = \App\Models\Setting::isSellEnabled();
        $allowedPurposes = [];
        if ($rentEnabled) $allowedPurposes[] = 'rent';
        if ($sellEnabled) $allowedPurposes[] = 'sell';
        if (empty($allowedPurposes)) $allowedPurposes = ['rent'];

        $rules = [
            'title'                 => 'required|string|max:255',
            'description'           => 'nullable|string',
            'property_type_id'      => ['required', 'integer', Rule::exists('property_types', 'id')->where('status', true)],
            'property_category_id'  => ['nullable', 'integer', Rule::exists('property_categories', 'id')->where('status', true)],
            'room_type'             => ['nullable'],
            'purpose'               => 'required|in:' . implode(',', $allowedPurposes),
            'rent'                  => 'required_if:purpose,rent|nullable|numeric|min:0',
            'price'                 => 'required_if:purpose,sell|nullable|numeric|min:0',
            'deposit'               => 'nullable|numeric|min:0',
            'area_sqft'             => 'nullable|numeric|min:0',
            'possession_status'     => 'nullable|in:ready_to_move,under_construction',
            'ownership_type'        => 'nullable|string|max:100',
            'city'                  => 'required|string',
            'state'                 => 'nullable|string',
            'country'               => 'nullable|string',
            'pincode'               => 'nullable|string|max:20',
            'available_from'        => 'nullable|string|max:30',
            'address'               => 'nullable|string',
            'landmark'              => 'nullable|string|max:255',
            'latitude'              => 'nullable|numeric',
            'longitude'             => 'nullable|numeric',
            'furnishing_type'       => ['nullable'],
            'tenant_type'           => ['nullable'],
            'amenities'             => 'nullable|array',
            'amenities.*'           => ['string'],
            'landmarks'             => 'nullable|array',
            'landmarks.*'           => 'string',
            'photos.*'              => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'photos'                => $isUpdate ? 'nullable|array|max:10' : 'required|array|min:1|max:10',
            'video'                 => 'nullable|mimes:mp4,avi,mov,wmv|max:20480',
            'video_url'             => 'nullable|url|max:255',
            'listing_type'          => 'nullable|in:owner,broker',
            'broker_fee'            => 'nullable|numeric|min:0',
            'hide_exact_address'    => 'nullable|boolean',
        ];
        if (Auth::user()?->role !== 'broker') {
            $rules['colony_id'] = 'nullable|integer|exists:colonies,id';
        }

        $data = $req->validate($rules);

        // Anti-bypass check: prevent direct contact numbers or emails in title, description, address, landmark
        $checkText = ($data['title'] ?? '') . ' ' . ($data['description'] ?? '') . ' ' . ($data['address'] ?? '') . ' ' . ($data['landmark'] ?? '');
        $contactCheck = Room::detectContactInfoInText($checkText);
        if ($contactCheck['flagged']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'description' => 'For security and verified discovery, direct phone numbers or email addresses are not allowed in description or address. Tenants unlock verified contacts through ApnaNest.'
            ]);
        }

        // Extended market & specification attributes stored directly into 'features' JSON column
        $booleanFeatureKeys = [
            'price_negotiable', 'is_bank_loan_approved', 'bank_loan_available', 'is_main_road_facing',
            'is_corner_property', 'is_corner_plot', 'has_boundary_wall', 'gated_community', 'pet_friendly',
        ];

        $allFeatureKeys = [
            'super_builtup_area', 'carpet_area', 'plot_area', 'plot_area_unit', 'plot_dimensions',
            'road_width_ft', 'plot_facing',
            'facing', 'bathrooms', 'balconies', 'floor_no', 'total_floors',
            'parking_type', 'water_supply', 'possession_date', 'property_age',
            'ownership_type', 'rera_id', 'commercial_type', 'frontage_width_ft',
            'washroom_type', 'power_backup', 'suitable_for', 'maintenance_charges',
            'maintenance_type', 'lockin_period_months', 'notice_period_days', 'food_preference',
            'pincode', 'available_from', 'room_type', 'booking_token_amount', 'brokerage_type', 'brokerage_value',
            'existing_loan_status', 'min_down_payment_pct', 'max_loan_pct', 'approved_banks',
            ...$booleanFeatureKeys,
        ];

        $features = is_array($existingRoom?->features) ? $existingRoom->features : [];
        foreach ($allFeatureKeys as $key) {
            if ($req->has($key)) {
                $features[$key] = in_array($key, $booleanFeatureKeys, true)
                    ? $req->boolean($key)
                    : $req->input($key);
            }
        }

        $data['features'] = $features;
        $data['area_sqft'] = $data['area_sqft'] ?? ($features['carpet_area'] ?? ($features['super_builtup_area'] ?? ($features['plot_area'] ?? $existingRoom?->area_sqft)));

        // Synchronize rent/price for backward-compatible queries when purpose is sell
        if (($data['purpose'] ?? ($existingRoom?->purpose ?? 'rent')) === 'sell') {
            $data['rent'] = !empty($data['rent']) ? $data['rent'] : ($data['price'] ?? $existingRoom?->rent ?? 0);
        }

        // Ownership type (mirrored on column and feature)
        if (!empty($req->input('ownership_type'))) {
            $data['ownership_type'] = $req->input('ownership_type');
        } elseif (!empty($features['ownership_type'])) {
            $data['ownership_type'] = $features['ownership_type'];
        }

        // Handle landmarks: accept both array 'landmarks' and single text 'landmark'
        $landmarks = [];
        if ($req->has('landmarks') && is_array($req->input('landmarks'))) {
            $landmarks = array_values(array_filter(array_map('trim', $req->input('landmarks'))));
        } elseif ($req->filled('landmark')) {
            $parts = explode(',', $req->input('landmark'));
            $landmarks = array_values(array_filter(array_map('trim', $parts)));
        }
        if (!empty($landmarks)) {
            $data['landmarks'] = $landmarks;
        } elseif ($existingRoom?->landmarks) {
            $data['landmarks'] = $existingRoom->landmarks;
        }

        // Clean coordinates
        if (isset($data['latitude']) && $data['latitude'] === '') {
            $data['latitude'] = null;
        }
        if (isset($data['longitude']) && $data['longitude'] === '') {
            $data['longitude'] = null;
        }

        $data['hide_exact_address'] = $req->boolean('hide_exact_address');

        if (!\App\Models\Setting::isColoniesEnabled() && Auth::user()?->role !== 'broker') {
            $data['colony_id'] = null;
        }

        return $data;
    }

    public function store(Request $req) {
        $data = $this->validateAndPrepareRoomPayload($req);

        try {
            $result = $this->roomManagementService->createRoomWithPayment(
                Auth::user(),
                $data,
                $req,
                $req->input('payment_method')
            );

            if (!empty($result['insufficient_wallet'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient wallet balance'
                ], 400);
            }

            $room = $result['room'];
            $chargeResult = $result['chargeResult'];

            if ($chargeResult['is_free']) {
                $gateway = $chargeResult['payment']->gateway ?? '';
                return response()->json([
                    'success' => true,
                    'room_id' => $room->id,
                    'free_listing' => $gateway === 'free',
                    'credits_used' => $gateway === 'credit',
                    'subscription_used' => $gateway === 'subscription',
                    'message' => $chargeResult['message'] ?? 'Room submitted successfully. It will be visible after admin approval.',
                ]);
            }

            if (!$chargeResult['requires_payment']) {
                return response()->json([
                    'success' => true,
                    'room_id' => $room->id,
                    'wallet_used' => true,
                    'new_balance' => Auth::user()->fresh()->wallet_balance,
                    'message' => $chargeResult['message'] ?? 'Room listed successfully using wallet balance!'
                ]);
            }

            return response()->json([
                'success' => true,
                'room_id' => $room->id,
                'payment_id' => $chargeResult['payment']->id,
                'amount' => $chargeResult['amount'],
                'message' => 'Room created. Please pay listing fee to activate.'
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => $e instanceof \RuntimeException || $e instanceof \Illuminate\Validation\ValidationException
                    ? $e->getMessage()
                    : 'The room could not be created. Please try again.'
            ], 500);
        }
    }

    /**
     * Live auto-suggest localities and areas for hero search inputs.
     */
    public function suggestLocalities(Request $request)
    {
        $query = trim((string) $request->input('q', $request->input('query', '')));
        $city = trim((string) $request->input('city', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'locality_suggest_' . md5(mb_strtolower($query . '_' . $city));

        $suggestions = \Illuminate\Support\Facades\Cache::remember($cacheKey, 600, function () use ($query, $city) {
            $roomQuery = Room::publicVisible()->whereNotNull('landmarks');

            if ($city !== '') {
                $roomQuery->where('city', $city);
            }

            $rooms = $roomQuery->select('id', 'city', 'landmarks')
                ->limit(250)
                ->get();

            $matches = [];
            $qLower = mb_strtolower($query);

            foreach ($rooms as $room) {
                $landmarks = is_array($room->landmarks) ? $room->landmarks : [];
                foreach ($landmarks as $landmark) {
                    $landmarkTrim = trim((string) $landmark);
                    if ($landmarkTrim === '') {
                        continue;
                    }

                    if (str_contains(mb_strtolower($landmarkTrim), $qLower)) {
                        $key = mb_strtolower($landmarkTrim) . '___' . $room->city;
                        if (!isset($matches[$key])) {
                            $matches[$key] = [
                                'name'  => $landmarkTrim,
                                'city'  => $room->city,
                                'count' => 0,
                            ];
                        }
                        $matches[$key]['count']++;
                    }
                }
            }

            // Also search city names matching the query
            if ($city === '') {
                $cities = \App\Models\City::where('name', 'LIKE', "%{$query}%")
                    ->where('status', 'active')
                    ->limit(5)
                    ->get();

                foreach ($cities as $c) {
                    $key = mb_strtolower($c->name) . '___city';
                    if (!isset($matches[$key])) {
                        $count = Room::publicVisible()->where('city', $c->name)->count();
                        $matches[$key] = [
                            'name'    => $c->name,
                            'city'    => $c->name,
                            'is_city' => true,
                            'count'   => $count,
                        ];
                    }
                }
            }

            usort($matches, fn ($a, $b) => $b['count'] <=> $a['count']);

            return array_slice(array_values($matches), 0, 8);
        });

        return response()->json($suggestions);
    }

    /**
     * Display printable property factsheet / PDF brochure.
     */
    public function brochure(Request $request, Room $room)
    {
        $isOwner = false;
        $isAdmin = false;
        if (Auth::check()) {
            $isOwner = Auth::id() === $room->user_id
                && (Auth::user()->role === 'owner'
                    || (Auth::user()->role === 'broker' && Setting::isBrokerModuleEnabled()));
            $isAdmin = Auth::user()->role === 'admin';
        }

        if (!$isOwner && !$isAdmin) {
            if (! Room::publicVisible()->whereKey($room->getKey())->exists()) {
                abort(404);
            }
        }

        $room->loadMissing([
            'owner',
            'broker',
            'propertyType',
            'propertyCategory',
            'roomTypeOption',
            'furnishingOption',
            'tenantOption',
        ]);

        $isUnlocked = false;
        if (Auth::check()) {
            if ($isOwner || $isAdmin) {
                $isUnlocked = true;
            } else {
                $unlockFee = Setting::get('unlock_fee', 49);
                $unlockFeeEnabled = filter_var(Setting::get('unlock_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
                if (!$unlockFeeEnabled || $unlockFee <= 0) {
                    $isUnlocked = true;
                } else {
                    $isUnlocked = Enquiry::where('user_id', Auth::id())
                        ->where('room_id', $room->id)
                        ->where('unlocked', true)
                        ->exists();
                }
            }
        }

        return view('rooms.brochure', compact('room', 'isUnlocked'));
    }

    public function show(Request $request, Room $room) {
        // Redirect to slug if accessed by ID
        // We check the URL segment to see if it's numeric (ID) instead of the slug
        if (is_numeric($request->segment(2)) && $room->slug) {
            return redirect()->route('rooms.show', $room, 301);
        }

        $isOwner = false;
        $isAdmin = false;
        if (Auth::check()) {
            $isOwner = Auth::id() === $room->user_id
                && (Auth::user()->role === 'owner'
                    || (Auth::user()->role === 'broker' && Setting::isBrokerModuleEnabled()));
            $isAdmin = Auth::user()->role === 'admin';
        }

        if (!$isOwner && !$isAdmin) {
            if ($room->isForSell() && !\App\Models\Setting::isSellEnabled()) {
                abort(404);
            }
            if ($room->isForRent() && !\App\Models\Setting::isRentEnabled()) {
                abort(404);
            }

            if (! Room::publicVisible()->whereKey($room->getKey())->exists()) {
                abort(404);
            }
        }

        $isUnlocked = false;
        $subscriptionRemaining = 0;
        
        if (Auth::check()) {
            // Check if user is the owner of this room
            if ($isOwner || $isAdmin) {
                $isOwner = true;
                $isUnlocked = true; // Owner/broker can see their own room contact
            } else {
                // Check subscription first - count based, not date based
                $activeSubscription = \App\Models\Subscription::where('user_id', Auth::id())
                    ->where('status', 'active')
                    ->whereHas('plan', fn ($query) => $query->where('type', 'user')->where('is_active', true))
                    ->with('plan')
                    ->first();
                
                if ($activeSubscription && $activeSubscription->plan && $activeSubscription->plan->type === 'user') {
                    // Check subscription usage - count only subscription unlocks (payment_id is null)
                    $usedContacts = $activeSubscription->usages()->where('usage_type', 'contact')->count();
                    
                    $totalContacts = $activeSubscription->plan->contacts_limit ?? 0;
                    
                    if ($totalContacts === -1) {
                        $subscriptionRemaining = 9999;
                    } else {
                        $subscriptionRemaining = max(0, $totalContacts - $usedContacts);
                    }
                    
                    // Check if this specific room was unlocked via subscription
                    $roomUnlockedViaSubscription = \App\Models\Enquiry::where('user_id', Auth::id())
                        ->where('room_id', $room->id)
                        ->where('unlocked', true)
                        ->whereNull('payment_id') // Subscription unlocks have null payment_id
                        ->exists();
                    
                    if ($roomUnlockedViaSubscription) {
                        $isUnlocked = true; // Already unlocked via subscription
                    } elseif ($subscriptionRemaining > 0) {
                        // Has remaining subscription contacts but this room not unlocked yet
                        $isUnlocked = false; // Will unlock via subscription when clicked
                    }
                }
                
                // If not unlocked via subscription, check single unlock (paid unlock)
                if (!$isUnlocked) {
                    // Check if unlock fee is 0
                    $unlockFee = Setting::get('unlock_fee', 49);
                    if ($unlockFee <= 0) {
                        $isUnlocked = true;
                    } else {
                        $enquiry = Enquiry::where('user_id', Auth::id())
                            ->where('room_id', $room->id)
                            ->where('unlocked', true)
                            ->whereNotNull('payment_id') // Single paid unlock
                            ->first();
                        $isUnlocked = $enquiry ? true : false;
                    }
                }
            }
        }
        
        // Auto-unlock for brokers as per transparent model
        if ($room->listing_type === 'broker') {
            $isUnlocked = true;

            // Safely log lead for broker dashboard if authenticated tenant views room
            if (Auth::check() && Auth::id() !== $room->user_id && Auth::id() !== $room->broker_id) {
                \App\Models\Enquiry::firstOrCreate(
                    [
                        'user_id' => Auth::id(),
                        'room_id' => $room->id,
                    ],
                    [
                        'unlocked' => true,
                        'unlocked_at' => now(),
                        'payment_id' => null,
                    ]
                );
            }
        }
        
        $room->load(['owner', 'propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'tenantOption']);

        $purpose = $room->purpose ?? 'rent';
        $basePrice = $room->isForSell() ? (float)($room->price ?? 0) : (float)($room->rent ?? 0);
        $minBudget = max(1, $basePrice * 0.70);
        $maxBudget = $basePrice * 1.35;

        // 1. Primary match: same city + same purpose + similar budget window + same category/type
        $relatedRooms = Room::publicVisible()
            ->whereKeyNot($room->getKey())
            ->where('city', $room->city)
            ->where('purpose', $purpose)
            ->when($basePrice > 0, function ($q) use ($room, $minBudget, $maxBudget) {
                if ($room->isForSell()) {
                    $q->whereBetween('price', [$minBudget, $maxBudget]);
                } else {
                    $q->whereBetween('rent', [$minBudget, $maxBudget]);
                }
            })
            ->when($room->property_category_id, fn ($query) => $query->where('property_category_id', $room->property_category_id))
            ->when(!$room->property_category_id && $room->property_type_id, fn ($query) => $query->where('property_type_id', $room->property_type_id))
            ->with(['owner', 'propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'tenantOption'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(4)
            ->get();

        // Keep Residential listings matched with Residential (never mix Offices/Shops into Home results)
        $isCommercialOrPlot = $room->isCommercial() || $room->isPlot();
        $commercialSlugs = ['office', 'shop', 'showroom', 'warehouse', 'commercial', 'plot', 'land'];
        $sameSegmentFilter = function ($q) use ($isCommercialOrPlot, $commercialSlugs) {
            if ($isCommercialOrPlot) {
                $q->whereHas('propertyType', fn ($tq) => $tq->whereIn('slug', $commercialSlugs));
            } else {
                $q->where(function ($sub) use ($commercialSlugs) {
                    $sub->whereDoesntHave('propertyType')
                        ->orWhereHas('propertyType', fn ($tq) => $tq->whereNotIn('slug', $commercialSlugs));
                });
            }
        };

        // 2. Fallback: If fewer than 4, find other properties in the same city, purpose & segment
        if ($relatedRooms->count() < 4) {
            $excludeIds = $relatedRooms->pluck('id')->push($room->id);
            $cityBackfill = Room::publicVisible()
                ->whereNotIn('id', $excludeIds)
                ->where('city', $room->city)
                ->where('purpose', $purpose)
                ->tap($sameSegmentFilter)
                ->with(['owner', 'propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'tenantOption'])
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4 - $relatedRooms->count())
                ->get();
            $relatedRooms = $relatedRooms->concat($cityBackfill);
        }

        // 3. Global fallback: If still fewer than 4, find top active properties with same purpose & segment
        if ($relatedRooms->count() < 4) {
            $excludeIds = $relatedRooms->pluck('id')->push($room->id);
            $globalBackfill = Room::publicVisible()
                ->whereNotIn('id', $excludeIds)
                ->where('purpose', $purpose)
                ->tap($sameSegmentFilter)
                ->with(['owner', 'propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'tenantOption'])
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4 - $relatedRooms->count())
                ->get();
            $relatedRooms = $relatedRooms->concat($globalBackfill);
        }

        return view('rooms.show', compact('room', 'isUnlocked', 'isOwner', 'subscriptionRemaining', 'relatedRooms'));
    }

    public function edit(Room $room) {
        $user = Auth::user();
        $isBroker = $user->role === 'broker';
        $isOwner = $user->role === 'owner';

        if ((!$isBroker && !$isOwner) || ($room->user_id !== $user->id && $room->broker_id !== $user->id)) {
            abort(403, 'Unauthorized');
        }
        if ($room->isForSell() && !Setting::isSellEnabled()) {
            abort(403, 'Property sale module is currently disabled.');
        }
        if ($room->isForRent() && !Setting::isRentEnabled()) {
            abort(403, 'Property rental module is currently disabled.');
        }

        $propertyTypes = \App\Models\PropertyType::with(['categories' => function($q) {
            $q->where('status', true)->orderBy('name');
        }])->where('status', true)->orderBy('name')->get();

        $amenities = \App\Models\RoomOption::optionsFor('amenity')->pluck('label')->all();
        if (empty($amenities)) {
            $amenities = ['High-speed WiFi', 'Car & Bike Parking', 'Air Conditioner', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply', 'Fitness Gym', 'Swimming Pool', 'Club House', 'Park / Green Area', 'Fire Safety', 'Piped Gas (PNG)'];
        }

        $roomTypeOptions = \App\Models\RoomOption::optionsFor('room_type');
        $furnishingOptions = \App\Models\RoomOption::optionsFor('furnishing_type');
        $tenantOptions = \App\Models\RoomOption::optionsFor('tenant_type');
        $colonies = (!$isBroker && \App\Models\Setting::isColoniesEnabled()) ? \App\Models\Colony::active()->orderBy('name')->get() : collect();

        $redirectRoute = $isBroker ? route('agent.properties') : route('owner.rooms');
        $updateRoute = $isBroker ? route('agent.rooms.update', $room) : route('owner.rooms.update', $room);

        if (!$isBroker) {
            $features = is_array($room->features) ? $room->features : [];
            $existingPhotos = [];
            if (is_array($room->photos) && count($room->photos) > 0) {
                foreach ($room->photos as $p) {
                    if ($p) {
                        $existingPhotos[] = \App\Models\Setting::mediaUrl($p);
                    }
                }
            } elseif ($room->photo_url) {
                $existingPhotos[] = $room->photo_url;
            }

            $editFormData = array_merge($features, [
                'purpose' => $room->purpose ?? 'rent',
                'title' => $room->title,
                'property_type_id' => $room->property_type_id,
                'property_category_id' => $room->property_category_id,
                'room_type' => $room->room_type_option_id,
                'furnishing_type' => $room->furnishing_option_id,
                'tenant_type' => $room->tenant_option_id,
                'colony_id' => $room->colony_id,
                'description' => $room->description,
                'address' => $room->address,
                'city' => $room->city,
                'state' => $room->state,
                'country' => $room->country,
                'pincode' => $features['pincode'] ?? '',
                'landmark' => is_array($room->landmarks) ? ($room->landmarks[0] ?? '') : ($features['landmark'] ?? ''),
                'landmarks' => is_array($room->landmarks) ? implode(', ', $room->landmarks) : '',
                'hide_exact_address' => $room->hide_exact_address ? '1' : '0',
                'latitude' => $room->latitude,
                'longitude' => $room->longitude,
                'rent' => $room->rent,
                'deposit' => $room->deposit,
                'price' => $room->price,
                'possession_status' => $room->possession_status,
                'ownership_type' => $room->ownership_type ?: ($features['ownership_type'] ?? 'Freehold'),
                'area_sqft' => $room->area_sqft,
                'amenities' => is_array($room->amenities) ? $room->amenities : [],
                'video_url' => $room->video_url,
                'listing_type' => $room->listing_type ?: 'owner',
                'broker_fee' => $room->broker_fee,
            ]);

            $storeRoute = $updateRoute;
            $draftsIndex = route('owner.rooms.drafts');
            $isEditMode = true;
            $editingRoom = $room;

            return view('owner.rooms.create-multistep', compact(
                'propertyTypes',
                'amenities',
                'roomTypeOptions',
                'furnishingOptions',
                'tenantOptions',
                'colonies',
                'storeRoute',
                'draftsIndex',
                'redirectRoute',
                'updateRoute',
                'isEditMode',
                'editingRoom',
                'editFormData',
                'existingPhotos'
            ));
        }

        return view('broker.rooms.edit', compact('room', 'propertyTypes', 'amenities', 'roomTypeOptions', 'furnishingOptions', 'tenantOptions', 'colonies', 'isBroker', 'redirectRoute', 'updateRoute'));
    }

    public function update(Request $req, Room $room) {
        $user = Auth::user();
        if (($room->user_id !== $user->id && $room->broker_id !== $user->id) || !in_array($user->role, ['owner', 'broker'])) {
            abort(403, 'Unauthorized');
        }

        $data = $this->validateAndPrepareRoomPayload($req, $room);

        try {
            $this->roomManagementService->updateRoom($room, $data, $req, false);

            $redirectUrl = $user->role === 'broker' ? route('agent.properties') : route('owner.rooms');

            return response()->json([
                'success' => true,
                'message' => 'Property updated successfully',
                'redirect_url' => $redirectUrl,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => $e instanceof \RuntimeException || $e instanceof \Illuminate\Validation\ValidationException
                    ? $e->getMessage()
                    : 'The room could not be updated. Please try again.'
            ], 500);
        }
    }

    public function destroy(Room $room) {
        $user = Auth::user();
        if (($room->user_id !== $user->id && $room->broker_id !== $user->id) || !in_array($user->role, ['owner', 'broker'])) {
            abort(403, 'Unauthorized');
        }

        try {
            $this->roomManagementService->deleteRoom($room);

            return response()->json([
                'success' => true,
                'message' => 'Room deleted successfully'
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Unable to delete the room. Please try again.'
            ], 500);
        }
    }

    public function makeFeatured(Request $request, Room $room) {
        if (($room->user_id !== Auth::id() && $room->broker_id !== Auth::id()) || !in_array(Auth::user()->role, ['owner', 'broker'])) {
            return back()->with('error', 'Unauthorized');
        }

        if ($room->is_featured) {
            return back()->with('info', 'Room is already featured');
        }

        $isBroker = Auth::user()->role === 'broker';

        // Check broker featured toggle
        if ($isBroker && !\App\Models\BrokerSetting::isEnabled('broker_featured_enabled', true)) {
            return back()->with('error', 'Featured listing is currently disabled for brokers.');
        }

        DB::beginTransaction();
        try {
            if ($isBroker) {
                $featuredFee = (float) \App\Models\BrokerSetting::get('broker_featured_charge', 99);
            } else {
                $featuredFee = (float) Setting::get('featured_fee', 99);
            }
            $user = Auth::user();

            if ($featuredFee <= 0) {
                $room->update(['is_featured' => true]);
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Room featured successfully!'
                ]);
            }

            // Wallet Payment
            if ($request->payment_method === 'wallet' && $featuredFee > 0) {
                if ($user->wallet_balance >= $featuredFee) {
                    $user->decrement('wallet_balance', $featuredFee);
                    
                    $payment = Payment::create([
                        'user_id' => $user->id,
                        'type' => $isBroker ? 'broker_featured' : 'featured',
                        'amount' => $featuredFee,
                        'gateway' => 'wallet',
                        'reference_id' => $room->id,
                        'status' => 'completed'
                    ]);

                    $room->update(['is_featured' => true]);

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'wallet_used' => true,
                        'new_balance' => $user->wallet_balance,
                        'message' => 'Room featured successfully using wallet balance!'
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient wallet balance'
                    ], 400);
                }
            }
            
            if ($featuredFee <= 0) {
                $payment = Payment::create([
                    'user_id' => Auth::id(),
                    'type' => $isBroker ? 'broker_featured' : 'featured',
                    'amount' => 0,
                    'gateway' => 'free',
                    'reference_id' => $room->id,
                    'status' => 'completed'
                ]);

                $room->update(['is_featured' => true]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'free_feature' => true,
                    'message' => 'Room featured successfully!'
                ]);
            }

            $payment = Payment::create([
                'user_id' => Auth::id(),
                'type' => $isBroker ? 'broker_featured' : 'featured',
                'amount' => $featuredFee,
                'gateway' => 'razorpay',
                'reference_id' => $room->id,
                'status' => 'pending'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'payment_id' => $payment->id,
                'amount' => $featuredFee,
                'message' => 'Please complete payment to feature your room'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'Unable to feature the room. Please try again.');
        }
    }

    public function markBooked(Request $request, Room $room) {
        if (($room->user_id !== Auth::id() && $room->broker_id !== Auth::id()) || !in_array(Auth::user()->role, ['owner', 'broker'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $requestedStatus = $request->input('status');
        $targetStatus = 'booked';
        $label = 'rented';

        if ($room->isForSell()) {
            if ($requestedStatus === 'under_offer') {
                $targetStatus = 'under_offer';
                $label = 'under offer';
            } else {
                $targetStatus = 'sold';
                $label = 'sold';
            }
        } else {
            if ($requestedStatus === 'under_offer') {
                $targetStatus = 'under_offer';
                $label = 'under discussion';
            } else {
                $targetStatus = 'rented';
                $label = 'rented';
            }
        }

        $room->update([
            'status' => $targetStatus,
            'listing_fee_paid' => false,
            'listing_payment_id' => null,
        ]);

        return response()->json([
            'success' => true,
            'status'  => $targetStatus,
            'message' => "Property marked as {$label} successfully."
        ]);
    }

    public function markAvailable(Request $request, Room $room) {
        if (($room->user_id !== Auth::id() && $room->broker_id !== Auth::id()) || !in_array(Auth::user()->role, ['owner', 'broker'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // If property is booked, rented, sold, or under offer, charge listing fee / use credits to make it available again
        if (in_array($room->status, ['booked', 'rented', 'sold', 'under_offer', 'inactive'], true)) {
            DB::beginTransaction();
            try {
                $isBroker = Auth::user()->role === 'broker';

                // For brokers: Listing Count / Credit based logic
                if ($isBroker) {
                    // Check if broker has listing credits available
                    $brokerCredit = \App\Models\BrokerListingCredit::where('broker_id', Auth::id())
                        ->where('credits_remaining', '>', 0)
                        ->whereIn('type', ['listing', 'paid'])
                        ->lockForUpdate()
                        ->first();

                    if ($brokerCredit) {
                        $brokerCredit->decrement('credits_remaining');

                        $room->update([
                            'status' => 'active',
                            'listing_fee_paid' => true,
                            'listing_payment_id' => null,
                            'expires_at' => null, // No days limit, listing count based
                        ]);

                        DB::commit();

                        return response()->json([
                            'success' => true,
                            'credits_used' => true,
                            'credits_remaining' => $brokerCredit->credits_remaining,
                            'message' => "Room marked as available! 1 listing credit used. Remaining credits: {$brokerCredit->credits_remaining}",
                        ]);
                    }

                    // If broker wants to pay from wallet
                    $brokerPerListingCharge = (float) \App\Models\BrokerSetting::get('broker_per_listing_charge', 199);
                    $user = Auth::user();
                    $brokerWallet = $user->brokerWallet;
                    $walletBalance = (float) ($brokerWallet?->balance ?? $user->wallet_balance ?? 0);

                    if ($request->payment_method === 'wallet' && $walletBalance >= $brokerPerListingCharge) {
                        if ($brokerWallet && $brokerWallet->balance >= $brokerPerListingCharge) {
                            $brokerWallet->decrement('balance', $brokerPerListingCharge);
                        } else {
                            $user->decrement('wallet_balance', $brokerPerListingCharge);
                        }

                        $payment = Payment::create([
                            'user_id' => $user->id,
                            'type' => 'broker_listing',
                            'amount' => $brokerPerListingCharge,
                            'gateway' => 'wallet',
                            'reference_id' => $room->id,
                            'status' => 'completed',
                        ]);

                        $room->update([
                            'status' => 'active',
                            'listing_fee_paid' => true,
                            'listing_payment_id' => $payment->id,
                            'expires_at' => null,
                        ]);

                        DB::commit();

                        return response()->json([
                            'success' => true,
                            'wallet_used' => true,
                            'message' => 'Room made available successfully using wallet balance!',
                        ]);
                    }

                    // Broker has 0 credits remaining
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'insufficient_credits' => true,
                        'plans_url' => route('agent.plans'),
                        'message' => 'You have 0 listing credits remaining. Please purchase a plan or add credits to make this room available again.',
                    ], 402);
                }

                $listingFeeEnabled = filter_var(Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
                if (!$isBroker && !$listingFeeEnabled) {
                    $payment = Payment::create([
                        'user_id' => Auth::id(),
                        'type' => 'listing',
                        'amount' => 0,
                        'gateway' => 'free',
                        'reference_id' => $room->id,
                        'status' => 'completed',
                    ]);
                    $room->update([
                        'status' => 'active',
                        'listing_fee_paid' => true,
                        'listing_payment_id' => $payment->id,
                    ]);
                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'free_listing' => true,
                        'message' => 'Room marked as available successfully.',
                    ]);
                }

                // Check owner subscription for room listing - count based, not date based
                $activeSubscription = \App\Models\Subscription::where('user_id', Auth::id())
                    ->where('status', 'active')
                    ->whereHas('plan', fn ($query) => $query->where('type', 'owner')->where('is_active', true))
                    ->with('plan')
                    ->first();
                
                $useSubscription = false;
                if (!$isBroker && $activeSubscription && $activeSubscription->plan && $activeSubscription->plan->type === 'owner') {
                    // Count rooms listed using subscription
                    $usedListings = $activeSubscription->usages()->where('usage_type', 'listing')->count();
                    
                    $totalListings = $activeSubscription->plan->listing_limit ?? 0;
                    
                    // Check for Unlimited Plan (-1)
                    $remainingListings = 0;
                    if ($totalListings === -1) {
                        $remainingListings = 9999;
                    } else {
                        $remainingListings = max(0, $totalListings - $usedListings);
                    }
                    
                    if ($remainingListings > 0) {
                        // Use subscription - mark as paid without payment
                        $room->update([
                            'listing_fee_paid' => true,
                            'status' => 'active',
                            'listing_payment_id' => null // null means used subscription
                        ]);
                        $useSubscription = true;
                    }
                }

                if (!$useSubscription) {
                    if ($isBroker) {
                        $listingFee = \App\Models\BrokerSetting::get('broker_per_listing_charge', 199);
                    } else {
                        $listingFee = Setting::get('listing_fee', 199);
                    }
                    
                    // Check if payment method is wallet
                    if ($request->payment_method === 'wallet') {
                        // Check if user has enough balance in wallet
                        $user = Auth::user();
                        if ($user->wallet_balance >= $listingFee) {
                            // Deduct from wallet
                            $user->decrement('wallet_balance', $listingFee);
                            
                            // Create payment record for wallet usage
                            $payment = Payment::create([
                                'user_id' => $user->id,
                                'type' => $isBroker ? 'broker_listing' : 'listing',
                                'amount' => $listingFee,
                                'gateway' => 'wallet',
                                'reference_id' => $room->id,
                                'status' => 'completed'
                            ]);
                            
                            // Store payment_id in room for tracking
                            $room->update([
                                'listing_payment_id' => $payment->id,
                                'listing_fee_paid' => true,
                                'status' => 'active'
                            ]);

                            DB::commit();

                            return response()->json([
                                'success' => true,
                                'wallet_used' => true,
                                'new_balance' => $user->wallet_balance,
                                'message' => 'Room made available successfully using wallet balance!'
                            ]);
                        } else {
                            DB::rollBack();
                            return response()->json([
                                'success' => false,
                                'message' => 'Insufficient wallet balance'
                            ], 400);
                        }
                    }

                    if ($listingFee <= 0) {
                        $payment = Payment::create([
                            'user_id' => Auth::id(),
                            'type' => $isBroker ? 'broker_listing' : 'listing',
                            'amount' => 0,
                            'gateway' => 'free',
                            'reference_id' => $room->id,
                            'status' => 'completed'
                        ]);
                        
                        // Store payment_id in room for tracking
                        $room->update([
                            'listing_payment_id' => $payment->id,
                            'listing_fee_paid' => true,
                            'status' => 'active'
                        ]);
    
                        DB::commit();
    
                        return response()->json([
                            'success' => true,
                            'free_listing' => true,
                            'message' => 'Room made available successfully!'
                        ]);
                    }

                    // Create payment record
                    $payment = Payment::create([
                        'user_id' => Auth::id(),
                        'type' => $isBroker ? 'broker_listing' : 'listing',
                        'amount' => $listingFee,
                        'gateway' => 'razorpay',
                        'reference_id' => $room->id,
                        'status' => 'pending'
                    ]);
                    
                    // Store payment_id in room for tracking
                    $room->update(['listing_payment_id' => $payment->id]);

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'payment_id' => $payment->id,
                        'amount' => $listingFee,
                        'message' => 'Please complete payment to make room available again'
                    ]);
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'subscription_used' => true,
                    'message' => 'Room made available using subscription!'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                report($e);
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to make the room available. Please try again.'
                ], 500);
            }
        } else {
            // If not booked, just update status
            $room->update(['status' => 'active']);
            return response()->json([
                'success' => true,
                'message' => 'Room marked as available'
            ]);
        }
    }
    
    public function compare(Request $request)
    {
        $rawIds = $request->get('ids');
        $ids = [];
        if (is_array($rawIds)) {
            $ids = array_filter(array_map('intval', $rawIds));
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $ids = array_filter(array_map('intval', explode(',', $rawIds)));
        }

        $ids = array_slice(array_unique($ids), 0, 3);

        $rooms = collect();
        if (!empty($ids)) {
            $rooms = Room::publicVisible()
                ->whereIn('id', $ids)
                ->with(['propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'tenantOption'])
                ->get()
                ->sortBy(function ($room) use ($ids) {
                    return array_search($room->id, $ids);
                })
                ->values();
        }

        // Active amenities for comparison matrix
        $allAmenities = RoomOption::activeLabelsFor('amenity')->values()->all();
        if (empty($allAmenities)) {
            $allAmenities = ['WiFi', 'AC', 'Attached Bathroom', 'Geyser', 'RO Water', 'Parking', 'Refrigerator', 'Power Backup', 'Security/CCTV', 'Lift', 'Balcony', 'Washing Machine'];
        }

        return view('rooms.compare', compact('rooms', 'allAmenities', 'ids'));
    }

    public function setCity(Request $request) {
        $city = $request->get('city');
        if ($city) {
            session(['user_city' => $city]);
            session()->forget('no_auto');
            if ($request->has('lat') && $request->has('lng')) {
                session(['user_lat' => $request->lat, 'user_lng' => $request->lng]);
            }
            if ($request->has('verified')) {
                session(['location_verified' => true]);
            }
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 400);
    }

    /**
     * Report a room listing (Already Rented, Fake, Wrong Contact, etc.)
     */
    public function report(Request $request, Room $room)
    {
        $request->validate([
            'reason'  => 'required|string|in:already_rented,wrong_contact,fake_listing,broker_posing_as_owner,inappropriate,other',
            'details' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $reasonLabels = [
            'already_rented'         => 'Already Rented / Sold',
            'wrong_contact'          => 'Wrong / Inactive Phone Number',
            'fake_listing'           => 'Fake / Misleading Listing',
            'broker_posing_as_owner' => 'Broker Posing as Direct Owner',
            'inappropriate'          => 'Inappropriate Content or Photos',
            'other'                  => 'Other Issue',
        ];

        $reasonText = $reasonLabels[$request->reason] ?? ucfirst(str_replace('_', ' ', $request->reason));
        $detailsText = $request->filled('details') ? trim($request->details) : 'No additional details provided';

        $noteEntry = "[" . now()->format('d M Y, h:i A') . "] Reported by {$user->name} (User #{$user->id}): {$reasonText}. Note: {$detailsText}";
        $existingNotes = $room->moderation_note ? ($room->moderation_note . "\n" . $noteEntry) : $noteEntry;

        $room->update([
            'moderation_status' => 'reported',
            'moderation_note'   => $existingNotes,
        ]);

        try {
            \App\Models\AdminNotification::send(
                'room_reported',
                "Listing Reported: {$room->title}",
                "User {$user->name} reported '{$room->title}' for '{$reasonText}'.",
                route('admin.all-rooms', ['search' => $room->title]),
                'fa-flag'
            );
        } catch (\Exception $e) {
            \Log::warning('Admin notification for room report failed: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for reporting. Our moderation team will review this listing shortly.',
            ]);
        }

        return back()->with('success', 'Thank you for reporting. Our moderation team will review this listing shortly.');
    }

    /**
     * Submit an enquiry, site visit request, or loan interest for a property.
     */
    public function enquire(Request $request, Room $room)
    {
        if (!\App\Models\Setting::isPropertyEnquiryEnabled()) {
            abort(503, 'Property enquiries are currently disabled.');
        }

        if (!Room::publicVisible()->whereKey($room->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This property is not available for enquiry.',
            ], 404);
        }

        $user = Auth::user();
        if ($user && ((int) $user->id === (int) $room->user_id || (int) $user->id === (int) $room->broker_id)) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot enquire about your own property.',
            ], 403);
        }

        $validated = $request->validate([
            'enquiry_type'        => 'required|in:general,site_visit,loan_assistance,offer_price,contact_unlock',
            'name'                => $user ? 'nullable|string|max:100' : 'required|string|max:100',
            'phone'               => $user ? 'nullable|string|regex:/^[6-9]\d{9}$/' : ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email'               => 'nullable|email|max:150',
            'preferred_date'      => 'nullable|date|after_or_equal:today',
            'preferred_time_slot' => 'nullable|string|max:50',
            'offer_amount'        => 'nullable|numeric|min:1',
            'need_home_loan'      => 'nullable|boolean',
            'message'             => 'nullable|string|max:1000',
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $enquiry = $user
            ? Enquiry::firstOrNew(['user_id' => $user->id, 'room_id' => $room->id])
            : new Enquiry(['user_id' => null, 'room_id' => $room->id]);
        $enquiry->fill([
            'enquiry_type'        => $validated['enquiry_type'],
            'guest_name'          => $user ? null : $validated['name'],
            'guest_phone'         => $user ? null : $validated['phone'],
            'guest_email'         => $user ? null : ($validated['email'] ?? null),
            'preferred_date'      => $validated['preferred_date'] ?? null,
            'preferred_time_slot' => $validated['preferred_time_slot'] ?? null,
            'offer_amount'        => $validated['offer_amount'] ?? null,
            'need_home_loan'      => $request->boolean('need_home_loan'),
            'message'             => $validated['message'] ?? null,
            'status'              => $enquiry->exists ? $enquiry->status : 'new',
        ]);
        if (!$enquiry->exists) {
            $enquiry->unlocked = false;
        }
        $enquiry->save();

        \App\Services\NotificationService::notifyPropertyEnquiryReceived($user, $room, $enquiry);

        return response()->json([
            'success' => true,
            'message' => 'Your enquiry has been submitted successfully! The owner/broker has been notified.',
            'enquiry' => $enquiry,
        ]);
    }
}
