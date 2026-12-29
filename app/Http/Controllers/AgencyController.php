<?php

namespace App\Http\Controllers;

use App\Models\BrokerReview;
use App\Models\BrokerSetting;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    /**
     * Display a public directory of all verified real estate agencies.
     */
    public function index(Request $request)
    {
        if (!\App\Models\Setting::isBrokerModuleEnabled()) {
            abort(404, 'Broker and agency directory is currently disabled.');
        }

        User::cleanupExpiredFeaturedAgencies();

        $query = User::where('role', 'broker')
            ->where('is_broker_active', true)
            ->where('broker_verification_status', 'approved')
            ->select('users.*')
            ->selectSub(function ($sub) {
                $sub->from('rooms')
                    ->where(function ($w) {
                        $w->whereColumn('rooms.user_id', 'users.id')
                          ->orWhereColumn('rooms.broker_id', 'users.id');
                    })
                    ->where('rooms.status', 'active')
                    ->where('rooms.listing_status', 'approved')
                    ->where('rooms.listing_fee_paid', true);

                if (\App\Models\Setting::isRentEnabled() && !\App\Models\Setting::isSellEnabled()) {
                    $sub->where('rooms.purpose', 'rent');
                } elseif (!\App\Models\Setting::isRentEnabled() && \App\Models\Setting::isSellEnabled()) {
                    $sub->where('rooms.purpose', 'sell');
                }

                $sub->selectRaw('count(distinct rooms.id)');
            }, 'active_rooms_count');

        // Search query (agency name, agent name, license, address)
        if ($request->filled('q')) {
            $term = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('agency_name', 'like', $term)
                  ->orWhere('name', 'like', $term)
                  ->orWhere('agency_address', 'like', $term)
                  ->orWhere('broker_license', 'like', $term)
                  ->orWhere('city', 'like', $term)
                  ->orWhereHas('rooms', function ($rq) use ($term) {
                      $rq->publicVisible()->where(function ($sq) use ($term) {
                          $sq->where('city', 'like', $term)
                             ->orWhere('address', 'like', $term)
                             ->orWhere('title', 'like', $term);
                      });
                  });
            });
        }

        // City filter
        if ($request->filled('city')) {
            $city = trim($request->city);
            $query->where(function ($q) use ($city) {
                $q->where('city', $city)
                  ->orWhereHas('rooms', function ($rq) use ($city) {
                      $rq->publicVisible()->where('city', $city);
                  });
            });
        }

        // Sorting: Featured agencies always prioritized on top
        $query->orderByDesc('is_featured_agency');

        $sortBy = $request->get('sort_by', 'popular');
        if ($sortBy === 'properties') {
            $query->orderByDesc('active_rooms_count');
        } elseif ($sortBy === 'rating') {
            $query->orderByDesc('broker_rating')->orderByDesc('broker_reviews_count');
        } elseif ($sortBy === 'name') {
            $query->orderBy('agency_name', 'asc')->orderBy('name', 'asc');
        } else {
            $query->orderByDesc('active_rooms_count')->latest('id');
        }

        $agencies = $query->paginate(12)->withQueryString();

        // Eager load active rooms & preview properties for displayed agencies
        $agencies->load([
            'rooms' => function ($rq) {
                $rq->publicVisible()
                   ->select('rooms.id', 'rooms.slug', 'rooms.broker_id', 'rooms.user_id', 'rooms.city', 'rooms.title', 'rooms.rent', 'rooms.price', 'rooms.purpose', 'rooms.photo', 'rooms.photos')
                   ->latest();
            },
            'brokerProperties' => function ($rq) {
                $rq->publicVisible()
                   ->select('rooms.id', 'rooms.slug', 'rooms.broker_id', 'rooms.user_id', 'rooms.city', 'rooms.title', 'rooms.rent', 'rooms.price', 'rooms.purpose', 'rooms.photo', 'rooms.photos')
                   ->latest();
            }
        ]);

        // Get list of distinct cities where active broker rooms exist
        $brokerRoomCities = Room::publicVisible()
            ->where(function ($q) {
                $q->where('listing_type', 'broker')
                  ->orWhereNotNull('broker_id');
            })
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->pluck('city');

        $brokerUserCities = User::where('role', 'broker')
            ->where('is_broker_active', true)
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->pluck('city');

        $availableCities = $brokerRoomCities->merge($brokerUserCities)->filter()->unique()->sort()->values();

        $totalAgenciesCount = User::where('role', 'broker')->where('is_broker_active', true)->count();
        $totalBrokerProperties = Room::publicVisible()
            ->where(function ($q) {
                $q->where('listing_type', 'broker')
                  ->orWhereNotNull('broker_id');
            })
            ->count();

        if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
            $safeAgencies = $agencies->through(fn ($agency) => [
                'id' => $agency->id,
                'name' => $agency->name,
                'agency_name' => $agency->agency_name,
                'avatar' => $agency->avatar ? asset('storage/' . ltrim($agency->avatar, '/')) : null,
                'agency_logo' => $agency->agency_logo ? asset('storage/' . ltrim($agency->agency_logo, '/')) : null,
                'city' => $agency->city,
                'is_featured_agency' => (bool) $agency->is_featured_agency,
                'rating' => $agency->rating ?? null,
                'reviews_count' => (int) ($agency->reviews_count ?? 0),
                'active_rooms_count' => (int) ($agency->active_rooms_count ?? 0),
                'profile_url' => route('agency.show', $agency),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'agencies' => $safeAgencies,
                    'available_cities' => $availableCities,
                    'total_agencies' => $totalAgenciesCount,
                    'total_properties' => $totalBrokerProperties,
                ]
            ]);
        }

        return view('agency.index', compact('agencies', 'availableCities', 'totalAgenciesCount', 'totalBrokerProperties'));
    }

    /**
     * Display the public profile of a verified broker / agency.
     */
    public function show(User $user, ?Request $request = null)
    {
        if (!\App\Models\Setting::isBrokerModuleEnabled()) {
            abort(404, 'Broker and agency directory is currently disabled.');
        }

        $request = $request ?? request();

        // Only allow active brokers
        if ($user->role !== 'broker' || !$user->isBrokerApproved()) {
            abort(404, 'Agency profile not found or inactive.');
        }

        $query = Room::publicVisible()
            ->where(function ($q) use ($user) {
                $q->where('broker_id', $user->id)
                  ->orWhere('user_id', $user->id);
            })
            ->with(['propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'tenantOption']);

        // Filters
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('room_type')) {
            $query->where('room_type_option_id', $request->room_type);
        }

        if ($request->filled('furnishing')) {
            $query->where('furnishing_option_id', $request->furnishing);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'featured');
        if ($sortBy === 'rent_asc' && \App\Models\Setting::isRentEnabled()) {
            $query->orderBy('rent', 'asc');
        } elseif ($sortBy === 'rent_desc' && \App\Models\Setting::isRentEnabled()) {
            $query->orderBy('rent', 'desc');
        } elseif ($sortBy === 'newest') {
            $query->latest();
        } else {
            $query->orderByDesc('is_featured')->latest();
        }

        $properties = $query->paginate(12)->withQueryString();

        // Agency statistics
        $totalListingsCount = Room::publicVisible()
            ->where(function ($q) use ($user) {
                $q->where('broker_id', $user->id)->orWhere('user_id', $user->id);
            })->count();

        $activeCities = Room::publicVisible()
            ->where(function ($q) use ($user) {
                $q->where('broker_id', $user->id)->orWhere('user_id', $user->id);
            })
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city');

        // Clean phone digits for WhatsApp
        $rawPhone = trim((string) ($user->phone ?? ''));
        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = '91' . substr($digits, 1);
        }
        $agencyName = $user->agency_name ?: ($user->name . ' Real Estate');
        $siteName = \App\Models\Setting::get('website_name', 'RoomRental');
        $waMessage = "Hello {$agencyName}! Maine aapki agency profile {$siteName} par dekhi hai. Mujhe rental property ke baare mein baat karni hai.";
        $waLink = "https://wa.me/{$digits}?text=" . rawurlencode($waMessage);

        // Reviews and Ratings
        $allReviews = $user->approvedBrokerReviews()->with('user:id,name,avatar')->get();
        $totalReviewsCount = $allReviews->count();
        $avgRating = $totalReviewsCount > 0 ? round((float) $allReviews->avg('rating'), 1) : (float) ($user->broker_rating ?: 5.0);
        $ratingCounts = [
            5 => $allReviews->where('rating', 5)->count(),
            4 => $allReviews->where('rating', 4)->count(),
            3 => $allReviews->where('rating', 3)->count(),
            2 => $allReviews->where('rating', 2)->count(),
            1 => $allReviews->where('rating', 1)->count(),
        ];
        $recentReviews = $allReviews->take(15);
        $userExistingReview = auth()->check() ? $allReviews->firstWhere('user_id', auth()->id()) : null;

        if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => [
                    'agency' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'agency_name' => $user->agency_name,
                        'agency_address' => $user->agency_address,
                        'agency_gst' => $user->agency_gst,
                        'broker_license' => $user->broker_license,
                        'broker_experience_years' => $user->broker_experience_years,
                        'broker_rating' => $avgRating,
                        'broker_reviews_count' => $totalReviewsCount,
                        'is_featured_agency' => (bool) $user->is_featured_agency,
                        'whatsapp_link' => $waLink,
                        'phone' => $user->phone,
                    ],
                    'properties' => $properties,
                    'total_listings' => $totalListingsCount,
                    'active_cities' => $activeCities,
                    'reviews' => $recentReviews,
                    'rating_distribution' => $ratingCounts,
                ]
            ]);
        }

        return view('agency.show', compact(
            'user',
            'properties',
            'totalListingsCount',
            'activeCities',
            'waLink',
            'rawPhone',
            'digits',
            'agencyName',
            'recentReviews',
            'totalReviewsCount',
            'avgRating',
            'ratingCounts',
            'userExistingReview'
        ));
    }

    /**
     * Submit a review for a verified broker / agency.
     */
    public function storeReview(Request $request, User $user)
    {
        if (!\App\Models\Setting::isBrokerModuleEnabled()) {
            abort(404, 'Broker and agency directory is currently disabled.');
        }

        abort_if($user->role !== 'broker' || !$user->isBrokerApproved(), 404);

        if (!auth()->check()) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Please log in to submit a review.'], 401);
            }
            return redirect()->route('login')->with('error', 'Please log in to submit a review.');
        }

        if (auth()->id() === $user->id) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'You cannot submit a review for your own agency.'], 400);
            }
            return back()->with('error', 'You cannot submit a review for your own agency.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review = BrokerReview::updateOrCreate(
            [
                'broker_id' => $user->id,
                'user_id' => auth()->id(),
            ],
            [
                'room_id' => null,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'status' => 'approved',
            ]
        );

        $user->recalculateBrokerRating();

        \App\Services\NotificationService::notifyBrokerReviewReceived($user, $review);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your review has been published successfully.',
                'data' => [
                    'review' => $review,
                    'new_rating' => $user->broker_rating,
                ]
            ]);
        }

        return back()->with('success', 'Thank you! Your review has been published successfully.');
    }
}
