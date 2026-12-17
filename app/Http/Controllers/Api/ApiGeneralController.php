<?php

namespace App\Http\Controllers\Api;

use App\Mail\BrandedMessageMail;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\BlogResource;
use App\Http\Resources\ColonyResource;
use App\Http\Resources\RoomResource;
use App\Models\Blog;
use App\Models\City;
use App\Models\CityAlert;
use App\Models\Colony;
use App\Models\Offer;
use App\Models\PropertyCategory;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Support\ReferralReward;
use App\Services\CityOperations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ApiGeneralController extends BaseApiController
{
    /**
     * Consolidated Mobile Home Feed
     * Returns banners, categories with counts, featured properties, recent listings,
     * featured colonies, popular cities, and active offers in 1 high-speed call.
     */
    public function home(Request $request)
    {
        $city = $request->input('city');
        $promoCodesEnabled = Setting::isEnabled('promo_enabled', true);
        $cacheKey = 'api.home_feed.' . md5((string) $city . '|promo-codes:' . (int) $promoCodesEnabled);

        $data = Cache::remember($cacheKey, 300, function () use ($city, $promoCodesEnabled) {
            // 1. App Promo Banners / Modal
            $promoModal = [
                'enabled'     => filter_var(Setting::get('promo_modal_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
                'badge'       => Setting::get('promo_modal_badge', 'Special Offer'),
                'title'       => Setting::get('promo_modal_title', ''),
                'description' => Setting::get('promo_modal_description', ''),
                'btn_text'    => Setting::get('promo_modal_btn_text', 'Explore Deals'),
                'btn_url'     => Setting::get('promo_modal_btn_url', ''),
                'image_url'   => Setting::get('promo_modal_image') ? asset('storage/' . Setting::get('promo_modal_image')) : null,
            ];

            // 2. Popular & Selector Cities
            $popularCities = CityOperations::selectorCities();

            // 3. Property Categories with Counts
            $categoriesById = PropertyCategory::publicSelectable()->get()->keyBy('id');
            $categories = Room::publicVisible()
                ->select('property_category_id', DB::raw('count(*) as total'))
                ->when($city, fn ($q) => $q->where('city', 'like', '%' . $city . '%'))
                ->whereNotNull('property_category_id')
                ->groupBy('property_category_id')
                ->orderByDesc('total')
                ->get()
                ->map(function ($item) use ($categoriesById) {
                    $cat = $categoriesById->get($item->property_category_id);
                    if (!$cat) return null;
                    return [
                        'id'               => $cat->id,
                        'name'             => $cat->name,
                        'slug'             => $cat->slug,
                        'property_type_id' => $cat->property_type_id,
                        'total_properties' => (int) $item->total,
                    ];
                })
                ->filter()
                ->values();

            // 4. Featured Properties (For Rent & Sale)
            $featuredRooms = Room::publicVisible()
                ->with(['owner', 'broker', 'propertyType', 'propertyCategory'])
                ->when($city, fn ($q) => $q->where('city', 'like', '%' . $city . '%'))
                ->where('is_featured', true)
                ->latest()
                ->take(8)
                ->get();

            // 5. Recent Verified Listings
            $recentRooms = Room::publicVisible()
                ->with(['owner', 'broker', 'propertyType', 'propertyCategory'])
                ->when($city, fn ($q) => $q->where('city', 'like', '%' . $city . '%'))
                ->latest()
                ->take(10)
                ->get();

            // 6. Featured Colonies / Townships
            $featuredColonies = collect();
            if (Setting::isColoniesEnabled()) {
                $featuredColonies = Colony::active()
                    ->when($city, fn ($q) => $q->where('city', 'like', '%' . $city . '%'))
                    ->orderByDesc('is_featured')
                    ->latest()
                    ->take(6)
                    ->get();
            }

            // 7. Active Offers & Deals
            $activeOffers = $promoCodesEnabled ? Offer::active()->latest()->take(4)->get() : collect();

            // 8. Stats Overview
            $stats = [
                'total_verified_properties' => Room::publicVisible()->count(),
                'total_active_colonies'     => Setting::isColoniesEnabled() ? Colony::active()->count() : 0,
                'total_cities'              => City::where('is_active', true)->count(),
            ];

            return [
                'promo_banner'        => $promoModal,
                'popular_cities'      => $popularCities,
                'categories'          => $categories,
                'featured_properties' => RoomResource::collection($featuredRooms),
                'recent_properties'   => RoomResource::collection($recentRooms),
                'featured_colonies'   => ColonyResource::collection($featuredColonies),
                'active_offers'       => $activeOffers,
                'stats'               => $stats,
                'modules'             => [
                    'rent_enabled'     => Setting::isRentEnabled(),
                    'sell_enabled'     => Setting::isSellEnabled(),
                    'colonies_enabled' => Setting::isColoniesEnabled(),
                ],
            ];
        });

        return $this->sendSuccess($data, 'Home feed fetched successfully.');
    }

    public function offers(Request $request)
    {
        if (!Setting::isEnabled('promo_enabled', true)) {
            return $this->sendSuccess([]);
        }

        $audience = $request->user()?->role ?? 'user';
        return $this->sendSuccess(\App\Models\Offer::active()->forAudience($audience)->latest()->get());
    }

    /**
     * Get all blogs
     */
    public function blogs(Request $request)
    {
        $query = Blog::published()->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('content', 'like', "%$search%");
            });
        }

        $blogs = $query->paginate(max(1, min(50, $request->integer('limit', 10))));
        return BlogResource::collection($blogs)->additional(['status' => 'success']);
    }

    /**
     * Get single blog by slug
     */
    public function blogShow($slug)
    {
        $blog = Blog::where('slug', $slug)
                    ->published()
                    ->first();

        if (!$blog) {
            return $this->sendError('Blog post not found', [], 404);
        }

        return $this->sendSuccess(new BlogResource($blog));
    }

    /**
     * Get static page content
     */
    public function page($slug)
    {
        $content = Setting::get($slug . '_content', 'Content for ' . $slug);

        return $this->sendSuccess([
            'title'   => ucwords(str_replace('-', ' ', $slug)),
            'content' => \App\Services\HtmlSanitizer::clean((string) $content),
        ]);
    }

    /**
     * Subscribe to city alerts
     */
    public function addCityAlert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        $alert = CityAlert::create([
            'user_id' => Auth::id(),
            'city'    => $request->city
        ]);

        return $this->sendSuccess($alert, 'Subscribed to alerts for ' . $request->city);
    }

    /**
     * Get user's city alerts
     */
    public function getCityAlerts()
    {
        $alerts = CityAlert::where('user_id', Auth::id())->get();
        return $this->sendSuccess($alerts);
    }

    /**
     * Subscribe to newsletter
     */
    public function subscribeNewsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        \App\Models\Subscriber::updateOrCreate(['email' => $request->email]);

        return $this->sendSuccess([], 'Successfully subscribed to newsletter');
    }

    /**
     * Submit Contact Us form
     */
    public function contactSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        // Save to database for Admin Panel visibility
        $contactMessage = \App\Models\ContactMessage::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'subject'    => 'Mobile App Inquiry' . ($request->phone ? " ({$request->phone})" : ''),
            'message'    => $request->message,
            'ip_address' => $request->ip(),
        ]);

        // Notify admin (API side)
        try {
            \App\Models\AdminNotification::send(
                'contact_inquiry',
                'New Contact Message (App)',
                $request->name . ': ' . \Illuminate\Support\Str::limit($request->message, 60),
                route('admin.contact-messages.index'),
                'fa-envelope'
            );

            \App\Services\FirebaseService::sendToAdmins(
                'New Contact Enquiry (App) 📩',
                'From ' . $request->name . ': ' . \Illuminate\Support\Str::limit($request->message, 60),
                ['type' => 'contact_inquiry'],
                route('admin.contact-messages.index')
            );
        } catch (\Throwable $e) {
            report($e);
        }

        $adminEmail = Setting::get('contact_email', Setting::get('business_email', null));

        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new BrandedMessageMail(
                    'New mobile app enquiry from ' . $request->name,
                    'A mobile app user contacted ApnaNest',
                    $request->message,
                    'Mobile enquiry',
                    'Open contact enquiries',
                    route('admin.contact-messages.index'),
                    array_filter(['Name' => $request->name, 'Email' => $request->email, 'Phone' => $request->phone]),
                    'primary'
                ));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Contact form mail failed: ' . $e->getMessage());
                // We still return success because it's saved in the DB
            }
        }

        return $this->sendSuccess([], 'Your message has been sent successfully. We will get back to you soon.');
    }

    /**
     * Validate referral code (for mobile deep links)
     */
    public function validateReferral(string $code)
    {
        if (!Setting::isEnabled('referral_enabled', true)) {
            return $this->sendError('Referral program is currently disabled.', [], 503);
        }

        $referrer = User::where('referral_code', $code)->where('is_blocked', false)->first();

        if (!$referrer) {
            return $this->sendError('Invalid or expired referral code.', [], 404);
        }

        $joinReward = ReferralReward::forNewUser();
        $rewardLabel = $joinReward === 1 ? 'free contact unlock' : 'free contact unlocks';
        $message = $joinReward > 0
            ? "Register with this code to receive {$joinReward} {$rewardLabel}!"
            : 'This referral code is valid, but no joining unlock reward is currently configured.';

        return $this->sendSuccess([
            'code'          => $code,
            'referrer_name' => $referrer->name,
            'join_reward'   => $joinReward,
            'message'       => $message,
        ], 'Referral code is valid');
    }

    /**
     * Track / validate referral code via POST payload
     */
    public function trackReferral(Request $request)
    {
        $code = (string) ($request->input('code') ?: $request->input('referral_code'));
        if (trim($code) === '') {
            return $this->sendError('Referral code is required.', [], 422);
        }

        return $this->validateReferral(trim($code));
    }

    /**
     * Get FAQ content
     */
    public function faq()
    {
        $json = Setting::get('faq_content', '[]');
        $faqs = json_decode($json, true);
        if (!is_array($faqs)) {
            $faqs = [];
        }
        return $this->sendSuccess([
            'title' => 'Frequently Asked Questions',
            'faqs'  => $faqs
        ]);
    }

    /**
     * Remove city alert
     */
    public function removeCityAlert($id)
    {
        $alert = CityAlert::where('user_id', Auth::id())->find($id);
        if ($alert) {
            $alert->delete();
            return $this->sendSuccess([], 'Alert removed');
        }
        return $this->sendError('Alert not found');
    }
}
