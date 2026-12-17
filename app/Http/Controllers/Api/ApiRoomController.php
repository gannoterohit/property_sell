<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\RoomResource;
use App\Models\Enquiry;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomOption;
use App\Models\Setting;
use App\Models\SubscriptionUsage;
use App\Services\CityOperations;
use App\Services\RoomQueryService;
use App\Services\RoomManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ApiRoomController extends BaseApiController
{
    public function __construct(
        protected RoomQueryService $roomQueryService,
        protected RoomManagementService $roomManagementService
    ) {}

    /**
     * List rooms with filters (Public)
     */
    public function index(Request $request)
    {
        $request->validate([
            'purpose'             => ['nullable', 'in:rent,sell'],
            'min_rent'            => ['nullable', 'numeric', 'min:0'],
            'max_rent'            => ['nullable', 'numeric', 'min:0'],
            'min_price'           => ['nullable', 'numeric', 'min:0'],
            'max_price'           => ['nullable', 'numeric', 'min:0'],
            'possession_status'   => ['nullable', 'in:ready_to_move,under_construction'],
            'min_area_sqft'       => ['nullable', 'numeric', 'min:0'],
            'max_area_sqft'       => ['nullable', 'numeric', 'min:0'],
            'listing_type'        => ['nullable', 'in:owner,broker'],
            'lat'                 => ['nullable', 'numeric', 'between:-90,90'],
            'lng'                 => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $query = Room::query()
            ->with(['owner', 'propertyType', 'propertyCategory'])
            ->publicVisible();

        if ($request->filled('city')) {
            $query->where('city', 'like', '%'.$request->city.'%');
        }

        // Purpose filter with Admin Setting enforcement
        $this->roomQueryService->applyPurposeFilter($query, $request->input('purpose'));

        $this->roomQueryService->applyFilters($query, $request);

        if ($request->filled('lat') && $request->filled('lng')) {
            $query->withDistance((float) $request->lat, (float) $request->lng)
                ->orderBy('distance', 'asc');
        } else {
            $this->roomQueryService->applySorting($query, $request->get('sort_by', 'newest'));
        }

        $rooms = $query->paginate(max(1, min(50, $request->integer('limit', 10))));

        // Log the search
        if ($request->filled('city') || $request->filled('min_rent') || $request->filled('max_rent') || $request->filled('search')) {
            try {
                \App\Models\SearchLog::create([
                    'city' => $request->city ?? 'Unknown',
                    'search_term' => $request->search ?? $request->city ?? 'Filter Applied',
                    'filters' => [
                        'min_rent' => $request->min_rent,
                        'room_type_option_id' => $request->input('room_type_option_id', $request->input('room_type')),
                        'furnishing_option_id' => $request->input('furnishing_option_id', $request->input('furnishing_type')),
                        'tenant_option_id' => $request->input('tenant_option_id', $request->input('tenant_type')),
                        'property_type_id' => $request->property_type_id,
                        'property_category_id' => $request->property_category_id,
                        'min_area_sqft' => $request->min_area_sqft,
                        'max_area_sqft' => $request->max_area_sqft,
                        'is_api' => true,
                    ],
                    'user_id' => Auth::id(),
                    'ip_address' => $request->ip(),
                ]);
            } catch (\Exception $e) {
                // Fail silently
            }
        }

        return $this->sendPaginated(
            RoomResource::collection($rooms),
            'Rooms fetched successfully.'
        );
    }

    /**
     * Get single room details
     */
    public function show(Request $request, $id)
    {
        $room = Room::with(['owner', 'broker', 'propertyType', 'propertyCategory'])
            ->publicVisible()
            ->where(fn ($query) => $query->where('id', $id)->orWhere('slug', $id))
            ->first();

        if (! $room) {
            return $this->sendError('Room not found', [], 404);
        }

        if ($room->isForRent() && !\App\Models\Setting::isRentEnabled()) {
            return $this->sendError('Property rental module is currently disabled by administrator.', [], 404);
        }
        if ($room->isForSell() && !\App\Models\Setting::isSellEnabled()) {
            return $this->sendError('Property sale module is currently disabled by administrator.', [], 404);
        }

        $viewer = $request->user('sanctum');
        $isUnlocked = false;
        if ($viewer) {
            $isUnlocked = ($viewer->id === $room->user_id || $viewer->id === $room->broker_id) ||
                          Enquiry::where('user_id', $viewer->id)->where('room_id', $room->id)->where('unlocked', true)->exists();
        }

        if ($room->listing_type === 'broker') {
            $isUnlocked = true;
        }

        $resource = new RoomResource($room);
        $contactPerson = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;

        return $this->sendSuccess([
            'room' => $resource,
            'is_unlocked' => $isUnlocked,
            'owner_contact' => $isUnlocked ? [
                'name'  => $contactPerson?->name,
                'phone' => $contactPerson?->phone,
                'email' => $contactPerson?->email,
            ] : null,
        ]);
    }

    /**
     * Get similar rooms
     */
    public function similar(Request $request, $id)
    {
        $room = Room::find($id);
        if (! $room) {
            return $this->sendError('Room not found', [], 404);
        }

        if (($room->isForRent() && !\App\Models\Setting::isRentEnabled()) || ($room->isForSell() && !\App\Models\Setting::isSellEnabled())) {
            return $this->sendSuccess([]);
        }

        $rooms = Room::publicVisible()
            ->where('id', '!=', $id)
            ->where('city', $room->city)
            ->limit(4)
            ->get();

        return $this->sendSuccess(RoomResource::collection($rooms));
    }

    /**
     * Detect city from coordinates
     */
    public function detectCity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Coordinates required', $validator->errors(), 422);
        }

        // Logic to find closest city from our database
        $closestRoom = Room::publicVisible()
            ->withDistance((float) $request->lat, (float) $request->lng)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('distance', 'asc')
            ->first();

        if ($closestRoom && $closestRoom->distance < 50) { // Within 50km
            return $this->sendSuccess(['city' => $closestRoom->city]);
        }

        return $this->sendError('No nearby city found with listings', [], 404);
    }


    /**
     * List rooms owned by the authenticated user or managed as broker.
     * Role-aware: owner sees user_id rooms; broker sees broker_id rooms.
     * Supports ?status=active|pending|rejected|booked|expired, ?purpose=rent|sell, ?colony_id=X
     */
    public function myRooms(Request $request)
    {
        $userId   = Auth::id();
        $isBroker = Auth::user()->role === 'broker';

        // Owners see only their own rooms; brokers see only the rooms they manage
        $query = $isBroker
            ? Room::where('broker_id', $userId)
            : Room::where('user_id', $userId);

        $rentEnabled = \App\Models\Setting::isRentEnabled();
        $sellEnabled = \App\Models\Setting::isSellEnabled();
        if (!$rentEnabled && !$sellEnabled) {
            $query->whereRaw('1 = 0');
        } elseif (!$rentEnabled) {
            $query->where('purpose', 'sell');
        } elseif (!$sellEnabled) {
            $query->where('purpose', 'rent');
        }

        $query->with(['rejectionReasons']);

        // Status filter (matches web OwnerController & BrokerDashboardController filtering)
        if ($status = $request->get('status')) {
            if ($status === 'active') {
                $query->where('status', 'active')->where('listing_status', 'approved');
            } elseif ($status === 'pending') {
                $query->where('listing_status', 'pending');
            } elseif ($status === 'rejected') {
                $query->where('listing_status', 'rejected');
            } elseif ($status === 'booked') {
                $query->where('status', 'booked');
            } elseif ($status === 'expired') {
                $query->where('expires_at', '<', now());
            }
        }

        // Purpose filter (rent / sell)
        if ($purpose = $request->get('purpose')) {
            if (in_array($purpose, ['rent', 'sell'], true)) {
                $query->where('purpose', $purpose);
            }
        }

        // Colony filter (broker only — matches web broker properties page)
        if ($isBroker && $colonyId = $request->get('colony_id')) {
            $query->where('colony_id', $colonyId);
        }

        $rooms = $query->orderBy('created_at', 'desc')
            ->paginate(max(1, min(50, $request->integer('limit', 10))));

        // Tab counts (matches web's roomCounts array)
        $baseQ = $isBroker
            ? Room::where('broker_id', $userId)
            : Room::where('user_id', $userId);
        if (!$rentEnabled && !$sellEnabled) {
            $baseQ->whereRaw('1 = 0');
        } elseif (!$rentEnabled) {
            $baseQ->where('purpose', 'sell');
        } elseif (!$sellEnabled) {
            $baseQ->where('purpose', 'rent');
        }

        $counts = [
            'all'      => (clone $baseQ)->count(),
            'active'   => (clone $baseQ)->where('status', 'active')->where('listing_status', 'approved')->count(),
            'pending'  => (clone $baseQ)->where('listing_status', 'pending')->count(),
            'rejected' => (clone $baseQ)->where('listing_status', 'rejected')->count(),
            'booked'   => (clone $baseQ)->where('status', 'booked')->count(),
        ];
        if ($isBroker) {
            $counts['expired'] = (clone $baseQ)->where('expires_at', '<', now())->count();
        }

        return $this->sendPaginated(
            RoomResource::collection($rooms),
            'Rooms fetched successfully.',
            ['counts' => $counts]
        );
    }

    /**
     * Store a new room (Owner)
     */
    public function store(Request $request)
    {
        $this->normalizeRoomOptionInput($request);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'property_type_id' => ['required', 'integer', Rule::exists('property_types', 'id')->where('status', true)],
            'property_category_id' => [
                'required',
                'integer',
                Rule::exists('property_categories', 'id')->where(fn ($query) => $query->where('status', true)->where('property_type_id', $request->property_type_id)),
            ],
            'purpose'             => 'required|in:rent,sell',
            'rent'                => 'required_if:purpose,rent|nullable|numeric|min:0',
            'price'               => 'required_if:purpose,sell|nullable|numeric|min:0',
            'deposit'             => 'nullable|numeric|min:0',
            'area_sqft'           => 'nullable|numeric|min:0',
            'possession_status'   => 'nullable|in:ready_to_move,under_construction',
            'ownership_type'      => 'nullable|string|max:100',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'furnishing_type' => ['nullable', 'in:'.implode(',', RoomOption::validIdsFor('furnishing_type'))],
            'tenant_type' => ['nullable', 'in:'.implode(',', RoomOption::validIdsFor('tenant_type'))],
            'room_type' => ['nullable', 'in:'.implode(',', RoomOption::validIdsFor('room_type'))],
            'plot_dimensions' => 'nullable|string|max:100',
            'road_width_ft' => 'nullable|numeric|min:0',
            'plot_facing' => 'nullable|string|max:50',
            'has_boundary_wall' => 'nullable|boolean',
            'is_corner_plot' => 'nullable|boolean',
            'hide_exact_address' => 'nullable|boolean',
            'colony_id' => 'nullable|integer|exists:colonies,id',
            'amenities' => 'nullable|array',
            'amenities.*' => ['string', Rule::in(RoomOption::activeLabelsFor('amenity')->all())],
            'landmarks' => 'nullable|array',
            'landmarks.*' => 'string',
            'photos' => 'required|array|min:1|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:10240',
            'video_url' => 'nullable|url|max:255',
            'listing_type' => 'required|in:owner,broker',
            'broker_fee' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:wallet,online',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        // Anti-bypass check: prevent direct contact numbers or emails in title, description, address
        $checkText = ($request->input('title') ?? '') . ' ' . ($request->input('description') ?? '') . ' ' . ($request->input('address') ?? '');
        $contactCheck = Room::detectContactInfoInText($checkText);
        if ($contactCheck['flagged']) {
            return $this->sendError('For security and verified discovery, direct phone numbers or email addresses are not allowed in description or address. Tenants unlock verified contacts through ApnaNest.', [
                'contact_details' => ['Please remove personal contact info from text: ' . implode(', ', $contactCheck['matches'])]
            ], 422);
        }

        $purpose = $request->input('purpose', $request->input('listing_purpose', 'rent'));
        if ($purpose === 'sell' && !\App\Models\Setting::isSellEnabled()) {
            return $this->sendError('Property sale module is currently disabled by administrator.', [], 403);
        }
        if ($purpose === 'rent' && !\App\Models\Setting::isRentEnabled()) {
            return $this->sendError('Property rental module is currently disabled by administrator.', [], 403);
        }

        try {
            $data = $validator->validated();
            unset($data['photos'], $data['video'], $data['payment_method']);

            $result = $this->roomManagementService->createRoomWithPayment(
                Auth::user(),
                $data,
                $request,
                $request->payment_method
            );

            if (!empty($result['insufficient_wallet'])) {
                return $this->sendError('Insufficient wallet balance', [], 400);
            }

            $room = $result['room'];
            $chargeResult = $result['chargeResult'];

            if ($chargeResult['is_free'] || !$chargeResult['requires_payment']) {
                return $this->sendSuccess(new RoomResource($room->fresh()), $chargeResult['message']);
            }

            return $this->sendSuccess([
                'room' => new RoomResource($room->fresh()),
                'payment_record_id' => $chargeResult['payment']->id,
                'amount' => $chargeResult['amount'],
                'type' => 'listing',
            ], 'Room created. Please complete payment to activate.');

        } catch (\Exception $e) {
            return $this->sendError($this->safeErrorMessage($e, 'Unable to save room. Please try again.'), [], 500);
        }
    }

    /**
     * Update room details
     */
    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (! $this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or room not found', [], 403);
        }

        $this->normalizeRoomOptionInput($request);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'property_type_id' => ['required', 'integer', Rule::exists('property_types', 'id')->where('status', true)],
            'property_category_id' => [
                'required',
                'integer',
                Rule::exists('property_categories', 'id')->where(fn ($query) => $query->where('status', true)->where('property_type_id', $request->property_type_id)),
            ],
            'purpose'             => 'required|in:rent,sell',
            'rent'                => 'required_if:purpose,rent|nullable|numeric|min:0',
            'price'               => 'required_if:purpose,sell|nullable|numeric|min:0',
            'deposit'             => 'nullable|numeric|min:0',
            'area_sqft'           => 'nullable|numeric|min:0',
            'possession_status'   => 'nullable|in:ready_to_move,under_construction',
            'ownership_type'      => 'nullable|string|max:100',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'furnishing_type' => ['nullable', Rule::in(RoomOption::validIdsFor('furnishing_type'))],
            'tenant_type' => ['nullable', Rule::in(RoomOption::validIdsFor('tenant_type'))],
            'room_type' => ['nullable', Rule::in(RoomOption::validIdsFor('room_type'))],
            'plot_dimensions' => 'nullable|string|max:100',
            'road_width_ft' => 'nullable|numeric|min:0',
            'plot_facing' => 'nullable|string|max:50',
            'has_boundary_wall' => 'nullable|boolean',
            'is_corner_plot' => 'nullable|boolean',
            'hide_exact_address' => 'nullable|boolean',
            'colony_id' => 'nullable|integer|exists:colonies,id',
            'amenities' => 'nullable|array',
            'amenities.*' => ['string', Rule::in(RoomOption::activeLabelsFor('amenity')->all())],
            'landmarks' => 'nullable|array',
            'landmarks.*' => 'string',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:10240',
            'video_url' => 'nullable|url|max:255',
            'listing_type' => 'required|in:owner,broker',
            'broker_fee' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Please check your input and try again.', $validator->errors(), 422);
        }

        // Anti-bypass check: prevent direct contact numbers or emails in title, description, address
        $checkText = ($request->input('title') ?? '') . ' ' . ($request->input('description') ?? '') . ' ' . ($request->input('address') ?? '');
        $contactCheck = Room::detectContactInfoInText($checkText);
        if ($contactCheck['flagged']) {
            return $this->sendError('For security and verified discovery, direct phone numbers or email addresses are not allowed in description or address. Tenants unlock verified contacts through ApnaNest.', [
                'contact_details' => ['Please remove personal contact info from text: ' . implode(', ', $contactCheck['matches'])]
            ], 422);
        }

        $data = $validator->validated();
        unset($data['photos'], $data['video']);

        $purpose = $request->input('purpose', $request->input('listing_purpose', $room->purpose ?? ($room->listing_purpose ?: 'rent')));
        if ($purpose === 'sell' && !\App\Models\Setting::isSellEnabled()) {
            return $this->sendError('Property sale module is currently disabled by administrator.', [], 403);
        }
        if ($purpose === 'rent' && !\App\Models\Setting::isRentEnabled()) {
            return $this->sendError('Property rental module is currently disabled by administrator.', [], 403);
        }

        try {
            $updatedRoom = $this->roomManagementService->updateRoom($room, $data, $request, false);
            return $this->sendSuccess(new RoomResource($updatedRoom->fresh()), 'Room updated successfully and submitted for approval');
        } catch (\Throwable $e) {
            return $this->sendError($this->safeErrorMessage($e, 'Unable to update room. Please try again.'), [], 500);
        }
    }

    public function ownerShow(Request $request, $id)
    {
        $userId = $request->user()->id;
        $room = Room::where(function ($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->orWhere('broker_id', $userId);
            })
            ->with(['owner', 'broker', 'propertyType', 'propertyCategory', 'rejectionReasons'])
            ->findOrFail($id);

        return $this->sendSuccess(new RoomResource($room), 'Owner room fetched successfully');
    }

    /**
     * Determine whether the authenticated user has permission to manage the given room.
     */
    protected function canManageRoom(?Room $room): bool
    {
        if (! $room) {
            return false;
        }

        $userId = Auth::id();
        if ($room->user_id === $userId || $room->broker_id === $userId) {
            return true;
        }

        return Auth::user()?->role === 'admin';
    }

    /**
     * Accept canonical Room model foreign-key names while retaining the
     * original mobile API aliases. Canonical *_option_id values take priority.
     */
    private function normalizeRoomOptionInput(Request $request): void
    {
        $aliases = [
            'room_type_option_id' => 'room_type',
            'furnishing_option_id' => 'furnishing_type',
            'tenant_option_id' => 'tenant_type',
        ];

        foreach ($aliases as $canonical => $alias) {
            if ($request->has($canonical)) {
                $request->merge([$alias => $request->input($canonical)]);
            }
        }
    }

    /**
     * Delete room
     */
    public function destroy($id)
    {
        $room = Room::find($id);

        if (! $this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or room not found', [], 403);
        }

        try {
            $this->roomManagementService->deleteRoom($room);
            return $this->sendSuccess([], 'Room deleted successfully');
        } catch (\Throwable $e) {
            return $this->sendError($this->safeErrorMessage($e, 'Unable to delete room.'), [], 500);
        }
    }

    /**
     * Toggle room status (Rented/Available)
     */
    public function toggleStatus(Request $request, $id)
    {
        $room = Room::find($id);

        if (! $this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or room not found', [], 403);
        }

        if ($room->status === 'active') {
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

            return $this->sendSuccess(['new_status' => $targetStatus], "Property marked as {$label}");
        } else {
            // Making available again! In web, this charges listing fee again.

            DB::beginTransaction();
            try {
                $isBroker = Auth::user()->role === 'broker';
                $brokerListingChargesEnabled = \App\Models\BrokerSetting::isEnabled('broker_listing_charges_enabled', false);

                if ($isBroker && !$brokerListingChargesEnabled) {
                    $payment = Payment::create([
                        'user_id' => Auth::id(),
                        'type' => 'broker_listing',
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

                    return $this->sendSuccess(['new_status' => 'active', 'free_listing' => true], 'Room marked as available');
                }

                $listingFeeEnabled = filter_var(Setting::get('listing_fee_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
                if (!$isBroker && ! $listingFeeEnabled) {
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

                    return $this->sendSuccess(['new_status' => 'active', 'free_listing' => true], 'Room marked as available');
                }

                // 1. Check Owner Subscription
                $activeSub = \App\Models\Subscription::where('user_id', Auth::id())
                    ->where('status', 'active')
                    ->whereHas('plan', fn ($q) => $q->where('type', 'owner')->where('is_active', true))
                    ->with('plan')
                    ->first();

                if ($activeSub && !$isBroker) {
                    $used = $activeSub->usages()->where('usage_type', 'listing')->count();
                    if ($activeSub->plan->listing_limit === -1 || $used < $activeSub->plan->listing_limit) {
                        $room->update([
                            'status' => 'active',
                            'listing_fee_paid' => true,
                            'listing_payment_id' => null,
                        ]);
                        SubscriptionUsage::firstOrCreate(
                            ['subscription_id' => $activeSub->id, 'usage_type' => 'listing', 'room_id' => $room->id],
                            ['user_id' => Auth::id(), 'used_at' => now()]
                        );
                        DB::commit();

                        return $this->sendSuccess(['new_status' => 'active'], 'Room marked as available using subscription');
                    }
                }

                $listingFee = $isBroker
                    ? (float) \App\Models\BrokerSetting::get('broker_per_listing_charge', 199)
                    : (float) Setting::get('listing_fee', 199);

                // 2. Handle Wallet
                if ($request->payment_method === 'wallet') {
                    $user = Auth::user();
                    if ($user->wallet_balance >= $listingFee) {
                        $user->decrement('wallet_balance', $listingFee);
                        $payment = Payment::create([
                            'user_id' => $user->id,
                            'type' => $isBroker ? 'broker_listing' : 'listing',
                            'amount' => $listingFee,
                            'gateway' => 'wallet',
                            'reference_id' => $room->id,
                            'status' => 'completed',
                        ]);
                        $room->update([
                            'status' => 'active',
                            'listing_fee_paid' => true,
                            'listing_payment_id' => $payment->id,
                        ]);
                        DB::commit();

                        return $this->sendSuccess(['new_status' => 'active', 'new_balance' => $user->wallet_balance], 'Room marked as available using wallet balance');
                    } else {
                        DB::rollBack();

                        return $this->sendError('Insufficient wallet balance', [], 400);
                    }
                }

                // 3. Create the same pending listing payment used by the web flow.
                $payment = Payment::create([
                    'user_id' => Auth::id(),
                    'type' => $isBroker ? 'broker_listing' : 'listing',
                    'amount' => $listingFee,
                    'gateway' => 'razorpay',
                    'reference_id' => $room->id,
                    'status' => 'pending',
                ]);
                $room->update(['listing_payment_id' => $payment->id]);
                DB::commit();

                return $this->sendSuccess([
                    'payment_id' => $payment->id,
                    'amount' => $listingFee,
                    'type' => 'listing',
                    'action' => 'mark_available',
                ], 'Payment required to make room available again');

            } catch (\Exception $e) {
                DB::rollBack();

                return $this->sendError($this->safeErrorMessage($e, 'Unable to complete this action. Please try again.'), [], 500);
            }
        }
    }

    public function markBooked(Request $request, $id)
    {
        $room = Room::find($id);

        if (! $this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or room not found', [], 403);
        }

        if ($room->status !== 'active') {
            return $this->sendSuccess(['new_status' => $room->status], 'Room is already '.$room->status);
        }

        return $this->toggleStatus($request, $id);
    }

    public function markAvailable(Request $request, $id)
    {
        $room = Room::find($id);

        if (! $this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or room not found', [], 403);
        }

        if ($room->status === 'active') {
            return $this->sendSuccess(['new_status' => $room->status], 'Property is already active');
        }

        return $this->toggleStatus($request, $id);
    }

    /**
     * Make room featured
     */
    public function makeFeatured(Request $request, $id)
    {
        $room = Room::find($id);

        if (! $this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or room not found', [], 403);
        }

        if ($room->is_featured) {
            return $this->sendError('Room is already featured', [], 400);
        }

        $isBroker = Auth::user()->role === 'broker';

        if ($isBroker && !\App\Models\BrokerSetting::isEnabled('broker_featured_enabled', true)) {
            return $this->sendError('Featured listing is currently disabled for brokers.', [], 400);
        }

        $featuredFee = $isBroker
            ? (float) \App\Models\BrokerSetting::get('broker_featured_charge', 99)
            : (float) Setting::get('featured_fee', 99);
        $user = Auth::user();

        if ($featuredFee <= 0) {
            $room->update(['is_featured' => true]);
            return $this->sendSuccess([], 'Room featured successfully!');
        }

        if ($request->payment_method === 'wallet') {
            if ($user->wallet_balance >= $featuredFee) {
                $user->decrement('wallet_balance', $featuredFee);

                Payment::create([
                    'user_id' => $user->id,
                    'type' => 'featured',
                    'amount' => $featuredFee,
                    'gateway' => 'wallet',
                    'reference_id' => $room->id,
                    'status' => 'completed',
                ]);

                $room->update(['is_featured' => true]);

                return $this->sendSuccess([
                    'new_balance' => $user->wallet_balance,
                ], 'Room featured successfully using wallet balance');
            } else {
                return $this->sendError('Insufficient wallet balance', [], 400);
            }
        }

        // Return payment details for Flutter to handle Razorpay
        return $this->sendSuccess([
            'amount' => (float) $featuredFee,
            'reference_id' => $room->id,
            'type' => 'featured',
        ], 'Proceed to payment to feature this room');
    }

    /**
     * Get list of unique cities with room listings
     */
    public function getCities()
    {
        $cities = CityOperations::selectorCities()->pluck('name')->values();

        return $this->sendSuccess($cities);
    }

    /**
     * Set preferred city for mobile user
     */
    public function setCity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city' => 'required|string',
            'lat'  => 'nullable|numeric',
            'lng'  => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return $this->sendError('City is required', $validator->errors(), 422);
        }

        $user = Auth::user();
        $user->update([
            'preferred_city' => $request->city,
            'latitude'       => $request->lat,
            'longitude'      => $request->lng,
        ]);

        return $this->sendSuccess([
            'city' => $request->city,
            'lat'  => $request->lat,
            'lng'  => $request->lng,
        ], 'Preferred city set successfully');
    }

    /**
     * Map-based search - returns markers for a given area
     */
    public function mapSearch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat'    => 'nullable|numeric',
            'lng'    => 'nullable|numeric',
            'radius' => 'nullable|numeric|min:1|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Invalid parameters', $validator->errors(), 422);
        }

        $query = Room::query()
            ->publicVisible()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if (\App\Models\Setting::isRentEnabled() && $request->filled('min_rent')) {
            $query->where('rent', '>=', $request->min_rent);
        }
        if (\App\Models\Setting::isRentEnabled() && $request->filled('max_rent')) {
            $query->where('rent', '<=', $request->max_rent);
        }
        if ($request->filled('property_type_id')) {
            $query->whereIn('property_type_id', (array) $request->property_type_id);
        }

        if ($request->filled('lat') && $request->filled('lng') && $request->filled('radius')) {
            $query->withinDistance((float) $request->lat, (float) $request->lng, (float) $request->radius);
        } else {
            $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
        }

        $rooms = $query->limit(500)->get();

        $markers = $rooms->map(function ($room) {
            return [
                'id'           => $room->id,
                'slug'         => $room->slug,
                'title'        => $room->title,
                'rent'         => (float) $room->rent,
                'city'         => $room->city,
                'lat'          => (float) $room->latitude,
                'lng'          => (float) $room->longitude,
                'photo'        => $room->photo ? (\Illuminate\Support\Str::startsWith($room->photo, ['http://', 'https://']) ? $room->photo : url('storage/' . $room->photo)) : null,
                'is_featured'  => (bool) $room->is_featured,
                'url'          => route('rooms.show', $room),
            ];
        })->values();

        return $this->sendSuccess([
            'markers' => $markers,
            'count'   => $markers->count(),
        ], 'Map markers fetched successfully.');
    }

    /**
     * Compare properties by ID
     */
    public function compare(Request $request)
    {
        $rawIds = $request->get('ids');
        $ids = [];
        if (is_array($rawIds)) {
            $ids = array_filter(array_map('intval', $rawIds));
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $ids = array_filter(array_map('intval', explode(',', $rawIds)));
        }

        $ids = array_slice(array_unique($ids), 0, 4);

        if (empty($ids)) {
            return $this->sendError('Please provide property IDs to compare.', [], 422);
        }

        $rooms = Room::publicVisible()
            ->whereIn('id', $ids)
            ->with(['owner', 'broker', 'propertyType', 'propertyCategory'])
            ->get()
            ->sortBy(fn ($room) => array_search($room->id, $ids))
            ->values();

        $allAmenities = RoomOption::activeLabelsFor('amenity')->values()->all();
        if (empty($allAmenities)) {
            $allAmenities = ['WiFi', 'AC', 'Attached Bathroom', 'Geyser', 'RO Water', 'Parking', 'Refrigerator', 'Power Backup', 'Security/CCTV', 'Lift', 'Balcony', 'Washing Machine'];
        }

        return $this->sendSuccess([
            'properties'     => RoomResource::collection($rooms),
            'amenities_list' => $allAmenities,
        ]);
    }

    /**
     * Get property brochure data / shareable payload
     *
     * FIX BUG-SEC-01: Phone/email are only revealed when:
     *   1. The authenticated user is the owner/broker of this property, OR
     *   2. The authenticated user has a paid/active unlock for this room.
     * All other callers (guests, non-unlocked users) receive masked contact info.
     */
    public function brochure($id)
    {
        $room = Room::publicVisible()
            ->with(['owner', 'broker', 'propertyType', 'propertyCategory'])
            ->where(fn ($q) => $q->where('id', $id)->orWhere('slug', $id))
            ->first();

        if (!$room) {
            return $this->sendError('Property not found.', [], 404);
        }

        if ($room->isForRent() && !\App\Models\Setting::isRentEnabled()) {
            return $this->sendError('Property rental module is currently disabled by administrator.', [], 404);
        }
        if ($room->isForSell() && !\App\Models\Setting::isSellEnabled()) {
            return $this->sendError('Property sale module is currently disabled by administrator.', [], 404);
        }

        $contactPerson = $room->listing_type === 'broker'
            ? ($room->broker ?: $room->owner)
            : $room->owner;

        // ── Determine whether this caller may see real contact details ──────
        $canSeeContact = false;
        $user = Auth::guard('sanctum')->user();

        if ($user) {
            // Owner or broker of this specific listing
            $isOwner  = $room->user_id   && $room->user_id   === $user->id;
            $isBroker = $room->broker_id && $room->broker_id === $user->id;

            if ($isOwner || $isBroker || in_array($user->role, ['admin', 'staff'], true)) {
                $canSeeContact = true;
            } else {
                // Check paid contact unlock for this room
                $hasUnlock = Enquiry::where('user_id', $user->id)
                    ->where('room_id', $room->id)
                    ->where('unlocked', true)
                    ->exists();

                // Also accept active subscription-based unlocks (contacts_limit)
                if (!$hasUnlock) {
                    $hasUnlock = SubscriptionUsage::where('user_id', $user->id)
                        ->where('room_id', $room->id)
                        ->where('type', 'contact')
                        ->exists();
                }

                $canSeeContact = $hasUnlock;
            }
        }

        // ── Build contact payload ─────────────────────────────────────────
        if ($canSeeContact) {
            $contact = [
                'name'         => $contactPerson?->name,
                'agency_name'  => $contactPerson?->agency_name,
                'phone'        => $contactPerson?->phone,
                'email'        => $contactPerson?->email,
                'is_revealed'  => true,
            ];
        } else {
            // Mask: show first 2 digits and last 2 digits of phone, hide email
            $rawPhone = $contactPerson?->phone ?? '';
            $masked   = strlen($rawPhone) >= 6
                ? Str::substr($rawPhone, 0, 2) . str_repeat('*', strlen($rawPhone) - 4) . Str::substr($rawPhone, -2)
                : str_repeat('*', strlen($rawPhone));

            $contact = [
                'name'         => $contactPerson?->name,
                'agency_name'  => $contactPerson?->agency_name,
                'phone'        => $masked ?: null,
                'email'        => null,   // never expose email without unlock
                'is_revealed'  => false,
                'unlock_hint'  => 'Unlock contact to view full phone number.',
            ];
        }

        return $this->sendSuccess([
            'property'   => new RoomResource($room),
            'contact'    => $contact,
            'share_url'  => route('rooms.show', $room),
        ]);
    }

    /**
     * Report a room listing (Already Rented, Fake, Wrong Contact, etc.)
     */
    public function report(Request $request, $id)
    {
        $request->validate([
            'reason'  => 'required|string|in:already_rented,wrong_contact,fake_listing,broker_posing_as_owner,inappropriate,other',
            'details' => 'nullable|string|max:500',
        ]);

        $room = Room::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id)->orWhere('slug', $id);
            } else {
                $q->where('slug', $id);
            }
        })->first();

        if (!$room) {
            return $this->sendError('Room not found', [], 404);
        }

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

        return $this->sendSuccess([
            'room_id' => $room->id,
            'status'  => 'reported',
        ], 'Thank you for reporting. Our moderation team will review this listing shortly.');
    }

    /**
     * Update inventory status (available, sold, rented, under_offer) for owner/broker
     */
    public function markInventoryStatus(Request $request, $id)
    {
        $room = Room::find($id);
        if (!$room || !$this->canManageRoom($room)) {
            return $this->sendError('Unauthorized or property not found.', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,available,sold,rented,booked,under_offer',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Invalid status.', $validator->errors(), 422);
        }

        $status = $request->status;
        if (in_array($status, ['active', 'available'], true)) {
            $room->update(['status' => 'active']);
            return $this->sendSuccess(new RoomResource($room->fresh()), 'Property marked as available.');
        }

        $targetStatus = match ($status) {
            'sold'             => 'sold',
            'rented', 'booked' => $room->isForSell() ? 'sold' : 'rented',
            'under_offer'      => 'under_offer',
            default            => 'booked',
        };

        $room->update([
            'status'             => $targetStatus,
            'listing_fee_paid'   => false,
            'listing_payment_id' => null,
        ]);

        return $this->sendSuccess(new RoomResource($room->fresh()), "Property status updated to {$targetStatus}.");
    }

    /**
     * Submit an enquiry or lead for a property (Site visit, loan, offer, general)
     */
    public function enquire(Request $request, $id)
    {
        if (!\App\Models\Setting::isPropertyEnquiryEnabled()) {
            return $this->sendError('Property enquiries are currently disabled.', [], 503);
        }

        $room = Room::publicVisible()->where(fn ($q) => $q->where('id', $id)->orWhere('slug', $id))->first();
        if (!$room) {
            return $this->sendError('Property not found or unavailable.', [], 404);
        }

        $user = $request->user('sanctum');
        if ($user && ((int) $user->id === (int) $room->user_id || (int) $user->id === (int) $room->broker_id)) {
            return $this->sendError('You cannot enquire about your own property.', [], 403);
        }

        $validator = Validator::make($request->all(), [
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

        if ($validator->fails()) {
            return $this->sendError('Please check your input.', $validator->errors(), 422);
        }

        $enquiry = $user
            ? Enquiry::firstOrNew(['user_id' => $user->id, 'room_id' => $room->id])
            : new Enquiry(['user_id' => null, 'room_id' => $room->id]);
        $enquiry->fill([
            'enquiry_type'        => $request->input('enquiry_type'),
            'guest_name'          => $user ? null : $request->input('name'),
            'guest_phone'         => $user ? null : $request->input('phone'),
            'guest_email'         => $user ? null : $request->input('email'),
            'preferred_date'      => $request->input('preferred_date'),
            'preferred_time_slot' => $request->input('preferred_time_slot'),
            'offer_amount'        => $request->input('offer_amount'),
            'need_home_loan'      => $request->boolean('need_home_loan'),
            'message'             => $request->input('message'),
            'status'              => $enquiry->exists ? $enquiry->status : 'new',
        ]);
        if (!$enquiry->exists) {
            $enquiry->unlocked = false;
        }
        $enquiry->save();

        \App\Services\NotificationService::notifyPropertyEnquiryReceived($user, $room, $enquiry);

        return $this->sendSuccess([
            'enquiry_id'   => $enquiry->id,
            'enquiry_type' => $enquiry->enquiry_type,
            'status'       => $enquiry->status,
        ], 'Your enquiry has been submitted successfully! The host has been notified.');
    }
}

