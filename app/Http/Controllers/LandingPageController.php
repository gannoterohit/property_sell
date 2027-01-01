<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\HomeFeature;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\CityOperations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache as FacadesCache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class LandingPageController extends Controller
{
    public function city(?Request $request = null, ?string $citySlug = null)
    {
        $request = $request ?: request();

        // If accessed under XAMPP subfolder or citySlug is empty, show index
        if (empty($citySlug) || strtolower($citySlug) === 'apnanestsell') {
            return $this->index($request);
        }

        $city = City::where('slug', $citySlug)->first();
        if (!$city) {
            if (\App\Models\CmsPage::where('slug', $citySlug)->where('status', 'published')->exists()) {
                return redirect()->route('pages.show', $citySlug, 301);
            }
            return $this->index($request);
        }

        session(['user_city' => $city->name]);
        $request->merge(['city' => $city->name]);

        return $this->index($request);
    }

    public function index(Request $request)
    {
        $query = Room::query()
            ->publicVisible()
            ->with(['user:id,name,avatar', 'broker:id,name,phone,avatar,agency_name,broker_license,broker_rating', 'propertyType', 'propertyCategory']);

        $userCity = session('user_city');
        $locationVerified = session('location_verified', false);
        $lat = $request->lat ?: ($request->filled('city') ? null : session('user_lat'));
        $lng = $request->lng ?: ($request->filled('city') ? null : session('user_lng'));

        if ($request->filled('city')) {
            session(['user_city' => $request->city]);
            session()->forget('no_auto');

            if ($request->has('lat') && $request->has('lng')) {
                session(['user_lat' => $request->lat, 'user_lng' => $request->lng]);
                if ($request->has('verified')) {
                    session(['location_verified' => true]);
                }
            } else {
                $lat = $lng = null;
                session()->forget(['user_lat', 'user_lng', 'location_verified']);
            }
        } else {
            // Server-side IP-based city auto-detection fallback
            if (!session('no_auto') && !$request->filled('city')) {
                try {
                    $ip = $request->ip();
                    if (!in_array($ip, ['127.0.0.1', '::1']) && !str_starts_with($ip, '192.168.') && !str_starts_with($ip, '10.')) {
                        $geoResponse = \Illuminate\Support\Facades\Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=status,city,lat,lon");
                        if ($geoResponse->successful()) {
                            $geo = $geoResponse->json();
                            if (($geo['status'] ?? '') === 'success' && !empty($geo['city'])) {
                                $detectedCity = $geo['city'];
                                session(['user_city' => $detectedCity, 'user_lat' => $geo['lat'], 'user_lng' => $geo['lon'], 'location_verified' => true]);
                                $userCity = $detectedCity;
                                $lat = $geo['lat'];
                                $lng = $geo['lon'];
                                $locationVerified = true;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // Fail silently
                }
            }
        }

        $cityContext = CityOperations::resolve($request->input('city'), session('user_city'));
        CityOperations::applyRoomCity($query, $cityContext);

        if ($lat && $lng && $locationVerified && !$request->filled('city') && !$cityContext['isFallback']) {
            $query->withDistance((float) $lat, (float) $lng)
                  ->orderBy('distance', 'asc');
        }

        $rooms = $query->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        $moduleKey = (\App\Models\Setting::isRentEnabled() ? 'r1' : 'r0') . (\App\Models\Setting::isSellEnabled() ? 's1' : 's0');
        $otherRooms = FacadesCache::remember('home.other_rooms.' . md5(($cityContext['activeCityName'] ?? 'all') . $moduleKey), 600, function () use ($cityContext) {
            return Room::publicVisible()
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->with(['user:id,name,avatar', 'broker:id,name,phone,avatar,agency_name,broker_license,broker_rating', 'propertyType', 'propertyCategory'])
                ->orderBy('is_featured', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(32)
                ->get();
        });

        $otherRoomGroups = $otherRooms->filter(fn($room) => $room->propertyType?->id)
            ->groupBy(fn($room) => $room->propertyType->id)
            ->map(function ($group, $typeId) {
                $first = $group->first();

                return (object)[
                    'label' => $first->propertyType->name,
                    'params' => ['property_type_id' => $typeId],
                    'rooms' => $group->take(4),
                ];
            });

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

        $otherRoomGroups = $otherRoomGroups->filter(function ($group) {
            return $group->rooms->count() > 0;
        });

        $popularCities = CityOperations::selectorCities();

        // Room categories with dynamic counts from DB
        $propertyTypes = \App\Models\PropertyType::cachedActive();

        $propertyCategories = FacadesCache::remember('home.property_categories.' . md5($cityContext['activeCityName'] ?? 'all'), 600, function () use ($cityContext) {
            $categoriesById = \App\Models\PropertyCategory::publicSelectable()->get()->keyBy('id');

            return Room::publicVisible()
                ->select('property_category_id', \DB::raw('count(*) as total'))
                ->when($cityContext['activeCityName'], fn ($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->whereNotNull('property_category_id')
                ->groupBy('property_category_id')
                ->orderByDesc('total')
                ->get()
                ->map(function ($item) use ($categoriesById) {
                    $category = $categoriesById->get($item->property_category_id);
                    if (! $category) {
                        return null;
                    }

                    $item->label = $category->name;
                    $item->property_type_id = $category->property_type_id;
                    $item->icon = 'fas fa-building';
                    return $item;
                })
                ->filter()
                ->values();
        });

        $activeCityLower = strtolower(trim((string) ($cityContext['activeCityName'] ?? '')));
        $otherCityNames = collect(CityOperations::selectorCities())
            ->pluck('name')
            ->map(fn ($n) => strtolower(trim((string) $n)))
            ->filter(fn ($n) => $n !== '' && $n !== $activeCityLower)
            ->values()
            ->all();

        $latestBlogs = FacadesCache::remember('home.latest_blogs.' . md5($activeCityLower ?: 'all'), 600, function () use ($activeCityLower, $otherCityNames) {
            $all = \App\Models\Blog::published()->orderBy('created_at', 'desc')->take(20)->get();

            $scored = $all->map(function ($blog) use ($activeCityLower, $otherCityNames) {
                $haystack = strtolower($blog->title . ' ' . ($blog->slug ?? ''));
                $score = 1; // general rental guide (neutral)
                if ($activeCityLower !== '' && str_contains($haystack, $activeCityLower)) {
                    $score = 2; // exact city match first
                } else {
                    foreach ($otherCityNames as $other) {
                        if (str_contains($haystack, $other)) {
                            $score = 0; // another city's guide goes last
                            break;
                        }
                    }
                }
                return ['blog' => $blog, 'score' => $score];
            });

            return $scored->sortByDesc('score')->pluck('blog')->take(3)->values();
        });
        $faqs = json_decode((string) \App\Models\Setting::get('faq_content', '[]'), true);
        $faqs = is_array($faqs) ? collect($faqs)->filter(fn ($faq) => !empty($faq['question']) && !empty($faq['answer']))->values() : collect();
        $homeFeatures = FacadesCache::remember('home.home_features', 600, function () {
            return HomeFeature::active()->orderBy('sort_order')->orderBy('id')->take(6)->get();
        });
        $testimonials = FacadesCache::remember('home.testimonials', 600, function () {
            return Testimonial::active()->orderBy('sort_order')->orderByDesc('created_at')->take(6)->get();
        });

        // Hero room â€” cheapest featured/active room in current city
        $heroRoom = FacadesCache::remember('home.hero_room.' . md5($cityContext['activeCityName'] ?? 'all'), 600, function () use ($cityContext) {
            return Room::publicVisible()
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->orderByDesc('is_featured')
                ->orderBy('rent', 'asc')
                ->first();
        });

        // Popular locations & localities with listing counts (Dynamic from DB)
        $popularLocations = FacadesCache::remember('home.popular_localities.' . md5($cityContext['activeCityName'] ?? 'all'), 1800, function () use ($cityContext) {
            $city = $cityContext['activeCityName'] ?? null;
            $rooms = Room::publicVisible()
                ->when($city, fn($q) => $q->where('city', 'like', '%' . $city . '%'))
                ->whereNotNull('landmarks')
                ->select('id', 'city', 'landmarks')
                ->get();

            $localityCounts = [];
            foreach ($rooms as $room) {
                $landmarks = is_array($room->landmarks) ? array_values(array_filter(array_map('trim', $room->landmarks))) : [];
                if (empty($landmarks)) continue;

                // Use only the primary locality (first entry) so nearby malls/stations don't inflate the list
                $name = trim((string) preg_replace('/\s*[-–]\s*\d+(\.\d+)?\s*(m|km|meter|meters|min|mins)\s*$/iu', '', $landmarks[0]));
                if ($name === '' || mb_strlen($name) < 3) continue;
                $localityCounts[$name] = ($localityCounts[$name] ?? 0) + 1;
            }

            // Also include colonies only when Colonies module is enabled
            if (\App\Models\Setting::isColoniesEnabled()) {
                $coloniesQuery = \App\Models\Colony::where('status', 'active');
                if ($city) {
                    $coloniesQuery->where('city', 'like', '%' . $city . '%');
                }
                $colonies = $coloniesQuery->select('name')->get();
                foreach ($colonies as $col) {
                    $cName = trim((string) $col->name);
                    if ($cName !== '' && !isset($localityCounts[$cName])) {
                        $localityCounts[$cName] = 1;
                    }
                }
            }

            arsort($localityCounts);

            // If no landmarks found, fallback to distinct cities from database
            if (empty($localityCounts)) {
                $distinctLocations = Room::publicVisible()
                    ->select('city', \DB::raw('count(*) as total'))
                    ->groupBy('city')
                    ->orderByDesc('total')
                    ->limit(10)
                    ->get();
                foreach ($distinctLocations as $loc) {
                    if ($loc->city) {
                        $localityCounts[$loc->city] = $loc->total;
                    }
                }
            }

            return collect($localityCounts)->take(10)->map(function ($count, $name) {
                return (object)[
                    'name' => $name,
                    'total' => $count,
                    'type' => 'Verified Hub',
                    'slug' => \Illuminate\Support\Str::slug($name),
                ];
            })->values();
        });

        $hiwItems = FacadesCache::remember('home.hiw_items', 3600, function () {
            return \App\Models\HowItWorksItem::active()
                ->orderBy('group')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->groupBy('group');
        });

        $ownerCtaItems = $hiwItems['owner_cta'] ?? collect();

        $totalRooms  = FacadesCache::remember('home.stats.total_rooms', 3600, fn() => Room::publicVisible()->count());
        $totalOwners = FacadesCache::remember('home.stats.total_owners', 3600, fn() => Room::publicVisible()->distinct('user_id')->count('user_id'));
        $totalUsers  = FacadesCache::remember('home.stats.total_users', 3600, fn() => User::where('role', 'user')->count());
        $totalAreas  = FacadesCache::remember('home.stats.total_areas.' . md5($cityContext['activeCityName'] ?? 'all'), 3600, function () use ($cityContext) {
            return Room::publicVisible()
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->distinct('city')->count('city');
        });

        $topAgencies = FacadesCache::remember('home.top_agencies.' . md5($cityContext['activeCityName'] ?? 'all'), 600, function () use ($cityContext) {
            User::cleanupExpiredFeaturedAgencies();

            $query = User::where('role', 'broker')
                ->where('is_broker_active', true)
                ->where('broker_verification_status', 'approved')
                ->withCount([
                    'rooms as active_rooms_count' => function ($q) {
                        $q->publicVisible();
                    }
                ])
                ->orderByDesc('is_featured_agency')
                ->orderByDesc('active_rooms_count')
                ->take(6);

            if (!empty($cityContext['activeCityName'])) {
                $city = $cityContext['activeCityName'];
                $query->where(function ($q) use ($city) {
                    $q->where('city', 'like', '%' . $city . '%')
                      ->orWhereHas('rooms', function ($rq) use ($city) {
                          $rq->publicVisible()->where('city', 'like', '%' . $city . '%');
                      });
                });
            }

            $agencies = $query->get();

            if ($agencies->isEmpty()) {
                $agencies = User::where('role', 'broker')
                    ->where('is_broker_active', true)
                    ->where('broker_verification_status', 'approved')
                    ->withCount([
                        'rooms as active_rooms_count' => function ($q) {
                            $q->publicVisible();
                        }
                    ])
                    ->orderByDesc('is_featured_agency')
                    ->orderByDesc('active_rooms_count')
                    ->take(6)
                    ->get();
            }

            $agencies->load(['rooms' => function ($rq) {
                $rq->publicVisible()->select('rooms.id', 'rooms.broker_id', 'rooms.user_id', 'rooms.city');
            }]);

            return $agencies;
        });

        $featuredColonies = FacadesCache::remember('home.featured_colonies.' . md5($cityContext['activeCityName'] ?? 'all'), 600, function () use ($cityContext) {
            if (!class_exists('\App\Models\Colony')) {
                return collect();
            }
            return \App\Models\Colony::query()
                ->where('status', 'active')
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->orderByDesc('is_featured')
                ->orderByDesc('created_at')
                ->take(8)
                ->get();
        });

        $commercialTypeIds = \App\Models\PropertyType::whereIn('slug', ['shop', 'office', 'showroom', 'warehouse', 'plot-land'])->pluck('id')->all();

        $rentRooms = FacadesCache::remember('home.rent_rooms.res.' . md5(($cityContext['activeCityName'] ?? 'all') . $moduleKey), 600, function () use ($cityContext, $commercialTypeIds) {
            return Room::publicVisible()
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->where(function($q) {
                    $q->where('purpose', 'rent')->orWhere('rent', '>', 0);
                })
                ->when(!empty($commercialTypeIds), fn($q) => $q->whereNotIn('property_type_id', $commercialTypeIds))
                ->with(['user:id,name,avatar', 'propertyType', 'propertyCategory', 'furnishingOption', 'tenantOption'])
                ->orderByDesc('is_featured')
                ->orderByDesc('created_at')
                ->take(6)
                ->get();
        });

        $commercialRentRooms = FacadesCache::remember('home.rent_rooms.comm.' . md5(($cityContext['activeCityName'] ?? 'all') . $moduleKey), 600, function () use ($cityContext, $commercialTypeIds) {
            if (empty($commercialTypeIds)) {
                return collect();
            }
            return Room::publicVisible()
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->where(function($q) {
                    $q->where('purpose', 'rent')->orWhere('rent', '>', 0);
                })
                ->whereIn('property_type_id', $commercialTypeIds)
                ->with(['user:id,name,avatar', 'propertyType', 'propertyCategory', 'furnishingOption', 'tenantOption'])
                ->orderByDesc('is_featured')
                ->orderByDesc('created_at')
                ->take(3)
                ->get();
        });

        $sellRooms = FacadesCache::remember('home.sell_rooms.' . md5(($cityContext['activeCityName'] ?? 'all') . $moduleKey), 600, function () use ($cityContext) {
            return Room::publicVisible()
                ->when($cityContext['activeCityName'], fn($q) => $q->where('city', 'like', '%' . $cityContext['activeCityName'] . '%'))
                ->where(function($q) {
                    $q->where('purpose', 'sell')->orWhere('price', '>', 0);
                })
                ->with(['user:id,name,avatar', 'propertyType', 'propertyCategory', 'furnishingOption', 'tenantOption'])
                ->orderByDesc('is_featured')
                ->orderByDesc('created_at')
                ->take(6)
                ->get();
        });

        return view('home.index', compact(
            'rooms', 'otherRooms', 'otherRoomGroups', 'popularCities', 'popularLocations', 'propertyTypes', 'propertyCategories', 'latestBlogs',
            'homeFeatures', 'testimonials',
            'faqs',
            'heroRoom', 'totalRooms', 'totalOwners', 'totalUsers', 'totalAreas',
            'cityContext', 'hiwItems', 'ownerCtaItems', 'topAgencies',
            'featuredColonies', 'rentRooms', 'commercialRentRooms', 'sellRooms'
        ));
    }
}
