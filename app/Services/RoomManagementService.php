<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomDraft;
use App\Models\RoomOption;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RoomManagementService
{
    /**
     * Remap validated room-option inputs to their corresponding *_option_id columns.
     */
    public function mapRoomOptionData(array $data): array
    {
        $map = [
            'room_type'       => 'room_type_option_id',
            'furnishing_type' => 'furnishing_option_id',
            'tenant_type'     => 'tenant_option_id',
        ];

        foreach ($map as $from => $to) {
            if (array_key_exists($from, $data)) {
                $data[$to] = RoomOption::resolveId($from, $data[$from]);
                unset($data[$from]);
            }
        }

        return $data;
    }

    /**
     * Prepare feature JSON and normalize attributes from request.
     */
    public function extractFeaturesAndNormalize(Request $request, array $data, ?Room $existingRoom = null): array
    {
        $booleanFeatureKeys = [
            'price_negotiable', 'is_bank_loan_approved', 'bank_loan_available', 'is_main_road_facing',
            'is_corner_property', 'gated_community', 'pet_friendly',
        ];

        $allFeatureKeys = array_values(array_unique([
            'super_builtup_area', 'carpet_area', 'plot_area', 'plot_area_unit',
            'facing', 'bathrooms', 'balconies', 'floor_no', 'total_floors',
            'parking_type', 'water_supply', 'possession_date', 'property_age',
            'ownership_type', 'rera_id', 'commercial_type', 'frontage_width_ft',
            'washroom_type', 'power_backup', 'suitable_for', 'maintenance_charges',
            'maintenance_type', 'lockin_period_months', 'notice_period_days', 'food_preference',
            'pincode', 'available_from', 'room_type', 'booking_token_amount', 'brokerage_type', 'brokerage_value',
            'existing_loan_status', 'min_down_payment_pct', 'max_loan_pct', 'approved_banks',
            ...config('property_fields.all_feature_keys', []),
            ...$booleanFeatureKeys,
        ]));

        $features = is_array($existingRoom?->features) ? $existingRoom->features : [];
        foreach ($allFeatureKeys as $key) {
            if ($request->has($key)) {
                $features[$key] = in_array($key, $booleanFeatureKeys, true)
                    ? $request->boolean($key)
                    : $request->input($key);
            }
        }

        // Remove stale property-type-specific keys that do not belong to the active property type
        $activeTypeId = $data['property_type_id'] ?? $existingRoom?->property_type_id;
        if ($activeTypeId) {
            $activeTypeSlug = strtolower((string) (\App\Models\PropertyType::whereKey($activeTypeId)->value('slug') ?? ''));
            if ($activeTypeSlug !== '') {
                $sections = config('property_fields.sections', []);
                $allowedTypeKeys = array_column($sections[$activeTypeSlug]['fields'] ?? [], 'key');
                $allSectionKeys = [];
                foreach ($sections as $sec) {
                    foreach (($sec['fields'] ?? []) as $field) {
                        if (!empty($field['key'])) {
                            $allSectionKeys[] = $field['key'];
                        }
                    }
                }
                foreach (array_diff(array_unique($allSectionKeys), $allowedTypeKeys) as $staleKey) {
                    unset($features[$staleKey]);
                }
            }
        }

        $data['features'] = $features;

        // Area fallback
        $data['area_sqft'] = $data['area_sqft'] ?? ($features['carpet_area'] ?? ($features['super_builtup_area'] ?? ($features['plot_area'] ?? $existingRoom?->area_sqft)));

        // Synchronize rent/price when purpose is sell
        if (($data['purpose'] ?? ($existingRoom?->purpose ?? 'rent')) === 'sell') {
            $data['rent'] = !empty($data['rent']) ? $data['rent'] : ($data['price'] ?? $existingRoom?->rent ?? 0);
        }

        // Ownership type
        if (!empty($request->input('ownership_type'))) {
            $data['ownership_type'] = $request->input('ownership_type');
        } elseif (!empty($features['ownership_type'])) {
            $data['ownership_type'] = $features['ownership_type'];
        }

        // Landmarks normalization
        $landmarks = [];
        if ($request->has('landmarks') && is_array($request->input('landmarks'))) {
            $landmarks = array_values(array_filter(array_map('trim', $request->input('landmarks'))));
        } elseif ($request->filled('landmark')) {
            $parts = explode(',', (string) $request->input('landmark'));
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

        if ($request->has('hide_exact_address')) {
            $data['hide_exact_address'] = $request->boolean('hide_exact_address');
        }

        // Security: verify selected property type is allowed for the room's purpose/active modules
        $purpose = $data['purpose'] ?? ($existingRoom?->purpose ?? 'rent');
        $typeId = $data['property_type_id'] ?? $existingRoom?->property_type_id;
        if ($typeId) {
            $pt = \App\Models\PropertyType::find($typeId);
            if ($pt && $purpose === 'rent' && $pt->isSellOnly() && !Setting::isSellEnabled()) {
                abort(422, 'Plot / Land is reserved for the Sell module and cannot be listed for rent.');
            }
        }

        if (!Setting::isColoniesEnabled()) {
            $data['colony_id'] = null;
        }

        return $data;
    }

    /**
     * Check anti-bypass contact info detection.
     */
    public function assertNoDirectContactInfo(array $data): void
    {
        $checkText = ($data['title'] ?? '') . ' ' . ($data['description'] ?? '') . ' ' . ($data['address'] ?? '') . ' ' . ($data['landmark'] ?? '');
        $contactCheck = Room::detectContactInfoInText($checkText);
        if ($contactCheck['flagged']) {
            throw ValidationException::withMessages([
                'description' => 'For security and verified discovery, direct phone numbers or email addresses are not allowed in description or address. Tenants unlock verified contacts through ApnaNest.'
            ]);
        }
    }

    private function assertPurposeListingEnabled(array $data, ?Room $existingRoom = null): void
    {
        $purpose = $data['purpose'] ?? $existingRoom?->purpose ?? 'rent';

        if ($purpose === 'sell' && !Setting::isSellEnabled()) {
            throw ValidationException::withMessages([
                'purpose' => 'Property sale module is currently disabled.',
            ]);
        }

        if ($purpose === 'rent' && !Setting::isRentEnabled()) {
            throw ValidationException::withMessages([
                'purpose' => 'Property rental module is currently disabled.',
            ]);
        }
    }

    /**
     * Create a new room with transactional media handling and post-save triggers.
     */
    public function createRoom(User $creator, array $data, Request $request, bool $isAdmin = false, bool $canApprove = true, bool $canPublish = true): Room
    {
        $targetUser = $isAdmin && isset($data['user_id']) ? (User::find($data['user_id']) ?? $creator) : $creator;
        $this->assertBrokerListingEnabled(
            $targetUser->role === 'broker' || $request->input('listing_type') === 'broker'
        );
        $this->assertNoDirectContactInfo($data);
        $this->assertPurposeListingEnabled($data);
        $data = $this->extractFeaturesAndNormalize($request, $data);

        $newPhotoPaths = [];
        $newVideoPath = null;
        $disk = Storage::disk('public');

        DB::beginTransaction();
        try {
            $targetUserId = $isAdmin && isset($data['user_id']) ? $data['user_id'] : $creator->id;
            $targetUser = $isAdmin ? (User::find($targetUserId) ?? $creator) : $creator;
            $data['user_id'] = $targetUser->id;

            $isBroker = $targetUser->role === 'broker' || ($request->input('listing_type') === 'broker');
            $isAdminListed = ($data['listed_by'] ?? null) === 'admin' || ($isAdmin && $targetUser->role === 'admin');
            if ($isBroker) {
                $data['colony_id'] = null;
                $data['broker_id'] = $targetUser->id;
                $data['listed_by'] = 'broker';
                $data['listing_type'] = 'broker';
                $data['broker_fee'] = $request->input('broker_fee', 0);
                $data['expires_at'] = null;
            } elseif ($isAdminListed) {
                $data['listed_by'] = 'admin';
                $data['listing_type'] = 'owner';
                $data['broker_fee'] = 0;
            } else {
                $data['listed_by'] = 'owner';
                $data['listing_type'] = 'owner';
                $data['broker_fee'] = 0;
            }

            // Security: verify selected property type is allowed for the room's purpose/active modules
        $purpose = $data['purpose'] ?? ($existingRoom?->purpose ?? 'rent');
        $typeId = $data['property_type_id'] ?? $existingRoom?->property_type_id;
        if ($typeId) {
            $pt = \App\Models\PropertyType::find($typeId);
            if ($pt && $purpose === 'rent' && $pt->isSellOnly() && !Setting::isSellEnabled()) {
                abort(422, 'Plot / Land is reserved for the Sell module and cannot be listed for rent.');
            }
        }

        if (!Setting::isColoniesEnabled()) {
                unset($data['colony_id']);
            }

            if ($isAdmin) {
                $data['listing_fee_paid'] = true;
                $data['is_featured'] = $request->has('is_featured');
                if ($canApprove && $canPublish) {
                    $data['listing_status'] = 'approved';
                    $data['moderation_status'] = 'approved';
                    $data['status'] = 'active';
                    $data['approved_by'] = $creator->id;
                    $data['approved_at'] = now();
                    $data['published_at'] = now();
                } else {
                    $data['listing_status'] = 'pending';
                    $data['moderation_status'] = 'pending';
                    $data['status'] = 'inactive';
                }
            } else {
                $data = array_merge($data, app(ListingStatusPolicy::class)->forNewSubmission());
            }

            // Photos upload and optimization
            if ($request->hasFile('photos')) {
                $photos = [];
                foreach ($request->file('photos') as $photo) {
                    $path = ImageOptimizer::optimize($photo, 'room_photo');
                    $photos[] = $path;
                    $newPhotoPaths[] = $path;
                }
                $data['photos'] = $photos;
                $data['photo'] = $photos[0];
            }

            // Video upload
            if ($request->hasFile('video')) {
                $newVideoPath = $request->file('video')->store('rooms/videos', 'public');
                $data['video'] = $newVideoPath;
            }

            $data = $this->mapRoomOptionData($data);

            $room = Room::create($data);

            // Clean up source draft
            if ($request->filled('draft_id')) {
                try {
                    $draft = RoomDraft::where('id', $request->input('draft_id'))
                        ->where('user_id', $creator->id)
                        ->first();
                    if ($draft) {
                        $draft->update(['is_published' => true]);
                    }
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            // Clear city caches
            Cache::forget('public_cities_list');
            Cache::forget('popular_cities_web');

            // Notifications
            if (!$isAdmin) {
                try {
                    NotificationService::notifyAdminNewPropertySubmitted($room);
                } catch (\Throwable $e) {
                    report($e);
                }

                try {
                    NotificationService::notifyPropertySubmitted($creator, $room);
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            DB::commit();

            return $room;
        } catch (\Throwable $e) {
            DB::rollBack();
            foreach ($newPhotoPaths as $path) {
                if ($disk->exists($path)) {
                    $disk->delete($path);
                }
            }
            if ($newVideoPath && $disk->exists($newVideoPath)) {
                $disk->delete($newVideoPath);
            }
            throw $e;
        }
    }

    /**
     * Create a room with payment processing (wallet/credits/online) and rollback handling.
     */
    public function createRoomWithPayment(User $creator, array $data, Request $request, ?string $paymentMethod = null): array
    {
        $this->assertBrokerListingEnabled(
            $creator->role === 'broker' || $request->input('listing_type') === 'broker'
        );
        $this->assertNoDirectContactInfo($data);
        $this->assertPurposeListingEnabled($data);
        $data = $this->extractFeaturesAndNormalize($request, $data);

        $newPhotoPaths = [];
        $newVideoPath = null;
        $disk = Storage::disk('public');

        DB::beginTransaction();
        try {
            $data['user_id'] = $creator->id;

            $isBroker = $creator->role === 'broker' || ($request->input('listing_type') === 'broker');
            if ($isBroker) {
                $data['colony_id'] = null;
                $data['broker_id'] = $creator->id;
                $data['listed_by'] = 'broker';
                $data['listing_type'] = 'broker';
                $data['broker_fee'] = $request->input('broker_fee', 0);
                $data['expires_at'] = null;
            } else {
                $data['listed_by'] = 'owner';
                $data['listing_type'] = 'owner';
                $data['broker_fee'] = 0;
            }

            // Security: verify selected property type is allowed for the room's purpose/active modules
        $purpose = $data['purpose'] ?? ($existingRoom?->purpose ?? 'rent');
        $typeId = $data['property_type_id'] ?? $existingRoom?->property_type_id;
        if ($typeId) {
            $pt = \App\Models\PropertyType::find($typeId);
            if ($pt && $purpose === 'rent' && $pt->isSellOnly() && !Setting::isSellEnabled()) {
                abort(422, 'Plot / Land is reserved for the Sell module and cannot be listed for rent.');
            }
        }

        if (!Setting::isColoniesEnabled()) {
                unset($data['colony_id']);
            }

            $data = array_merge($data, app(ListingStatusPolicy::class)->forNewSubmission());

            if ($request->hasFile('photos')) {
                $photos = [];
                foreach ($request->file('photos') as $photo) {
                    $path = ImageOptimizer::optimize($photo, 'room_photo');
                    $photos[] = $path;
                    $newPhotoPaths[] = $path;
                }
                $data['photos'] = $photos;
                $data['photo'] = $photos[0];
            }

            if ($request->hasFile('video')) {
                $newVideoPath = $request->file('video')->store('rooms/videos', 'public');
                $data['video'] = $newVideoPath;
            }

            $data = $this->mapRoomOptionData($data);

            $room = Room::create($data);

            if ($request->filled('draft_id')) {
                try {
                    $draft = RoomDraft::where('id', $request->input('draft_id'))
                        ->where('user_id', $creator->id)
                        ->first();
                    if ($draft) {
                        $draft->update(['is_published' => true]);
                    }
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            Cache::forget('public_cities_list');
            Cache::forget('popular_cities_web');

            try {
                NotificationService::notifyAdminNewPropertySubmitted($room);
            } catch (\Throwable $e) {
                report($e);
            }

            try {
                NotificationService::notifyPropertySubmitted($creator, $room);
            } catch (\Throwable $e) {
                report($e);
            }

            $method = $paymentMethod ?? $request->input('payment_method');
            $chargeResult = app(\App\Services\ListingPaymentService::class)->processListingCharge(
                $creator,
                $room,
                $isBroker,
                $method
            );

            if ($method === 'wallet' && !empty($chargeResult['requires_payment'])) {
                DB::rollBack();
                foreach ($newPhotoPaths as $path) {
                    if ($disk->exists($path)) {
                        $disk->delete($path);
                    }
                }
                if ($newVideoPath && $disk->exists($newVideoPath)) {
                    $disk->delete($newVideoPath);
                }
                return [
                    'success' => false,
                    'insufficient_wallet' => true,
                    'message' => 'Insufficient wallet balance',
                ];
            }

            DB::commit();

            return [
                'success' => true,
                'room' => $room,
                'chargeResult' => $chargeResult,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            foreach ($newPhotoPaths as $path) {
                if ($disk->exists($path)) {
                    $disk->delete($path);
                }
            }
            if ($newVideoPath && $disk->exists($newVideoPath)) {
                $disk->delete($newVideoPath);
            }
            throw $e;
        }
    }

    /**
     * Update an existing room with media updates and cache flushing.
     */
    public function updateRoom(Room $room, array $data, Request $request, bool $isAdmin = false): Room
    {
        $targetUserId = $isAdmin ? ($data['user_id'] ?? $room->user_id) : $room->user_id;
        $targetUser = $isAdmin ? User::find($targetUserId) : null;
        $targetIsBroker = $isAdmin && $targetUser?->role === 'broker';

        if ($targetIsBroker || $request->input('listing_type') === 'broker') {
            $data['colony_id'] = null;
        }

        $this->assertBrokerListingEnabled(
            $request->input('listing_type') === 'broker'
                || (!$isAdmin && Auth::user()?->role === 'broker')
                || $targetIsBroker
        );
        if (!Setting::isBrokerModuleEnabled() && ($room->listing_type === 'broker' || $room->broker_id)) {
            unset($data['broker_id'], $data['listed_by'], $data['listing_type'], $data['broker_fee']);
        }
        $this->assertNoDirectContactInfo($data);
        $this->assertPurposeListingEnabled($data, $room);
        $data = $this->extractFeaturesAndNormalize($request, $data, $room);

        $newPhotoPaths = [];
        $newVideoPath = null;
        $disk = Storage::disk('public');

        DB::beginTransaction();
        try {
            // Photos handling
            $existingPhotos = is_array($room->photos) ? $room->photos : [];
            $photosToKeep = $request->has('existing_photos_submitted')
                ? $request->input('existing_photos', [])
                : $request->input('existing_photos', $existingPhotos);
            if (!is_array($photosToKeep)) {
                $photosToKeep = [];
            }
            // Only allow keeping paths that actually belonged to this room
            $photosToKeep = array_values(array_intersect($photosToKeep, $existingPhotos));

            // Remove unselected photos
            $removedPhotos = array_diff($existingPhotos, $photosToKeep);
            foreach ($removedPhotos as $remPhoto) {
                if ($disk->exists($remPhoto)) {
                    $disk->delete($remPhoto);
                }
            }

            $currentPhotos = array_values($photosToKeep);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = ImageOptimizer::optimize($photo, 'room_photo');
                    $currentPhotos[] = $path;
                    $newPhotoPaths[] = $path;
                }
            }

            if (!empty($currentPhotos)) {
                $data['photos'] = $currentPhotos;
                $data['photo'] = $currentPhotos[0];
            }

            // Video upload / delete
            if ($request->boolean('delete_video') || $request->hasFile('video')) {
                if ($room->video && $disk->exists($room->video)) {
                    $disk->delete($room->video);
                }
                $data['video'] = null;
            }

            if ($request->hasFile('video')) {
                $newVideoPath = $request->file('video')->store('rooms/videos', 'public');
                $data['video'] = $newVideoPath;
            }

            $data = $this->mapRoomOptionData($data);

            if (!$isAdmin) {
                $isBroker = (Auth::user()?->role === 'broker');
                if ($isBroker) {
                    $data['broker_id'] = Auth::id();
                    $data['listed_by'] = 'broker';
                    $data['listing_type'] = 'broker';
                } elseif (!Setting::isBrokerModuleEnabled() && ($room->listing_type === 'broker' || $room->broker_id)) {
                    unset($data['broker_id'], $data['listed_by'], $data['listing_type'], $data['broker_fee']);
                } else {
                    $data['broker_id'] = null;
                    $data['listed_by'] = 'owner';
                    $data['listing_type'] = 'owner';
                    $data['broker_fee'] = 0;
                }
                $data['listing_status'] = 'pending';
            } elseif ($targetUser) {
                if ($targetUser->role === 'broker') {
                    $data['broker_id'] = $targetUser->id;
                    $data['listed_by'] = 'broker';
                    $data['listing_type'] = 'broker';
                    $data['colony_id'] = null;
                    $data['broker_fee'] = $data['broker_fee'] ?? $request->input('broker_fee', $room->broker_fee ?? 0) ?? 0;
                } else {
                    $data['broker_id'] = null;
                    $data['listed_by'] = 'owner';
                    $data['listing_type'] = 'owner';
                    $data['broker_fee'] = 0;
                }
            }

            $room->update($data);

            Cache::forget('public_cities_list');
            Cache::forget('popular_cities_web');

            DB::commit();

            return $room;
        } catch (\Throwable $e) {
            DB::rollBack();
            foreach ($newPhotoPaths as $path) {
                if ($disk->exists($path)) {
                    $disk->delete($path);
                }
            }
            if ($newVideoPath && $disk->exists($newVideoPath)) {
                $disk->delete($newVideoPath);
            }
            throw $e;
        }
    }

    private function assertBrokerListingEnabled(bool $requested): void
    {
        if ($requested && !Setting::isBrokerModuleEnabled()) {
            throw ValidationException::withMessages([
                'listing_type' => 'Broker listings are currently unavailable.',
            ]);
        }
    }

    /**
     * Soft delete room and clear city caches (media is preserved for paid unlock history).
     */
    public function deleteRoom(Room $room): void
    {
        $room->delete();

        Cache::forget('public_cities_list');
        Cache::forget('popular_cities_web');
    }
}
