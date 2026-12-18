<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Setting;

class RoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $coloniesEnabled = Setting::isColoniesEnabled() && $request->user()?->role !== 'broker';
        $data = [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'property_type_id' => $this->property_type_id,
            'property_category_id' => $this->property_category_id,
            'property_type' => $this->whenLoaded('propertyType', fn () => $this->propertyType ? [
                'id' => $this->propertyType->id,
                'name' => $this->propertyType->name,
                'slug' => $this->propertyType->slug,
            ] : null),
            'property_category' => $this->whenLoaded('propertyCategory', fn () => $this->propertyCategory ? [
                'id' => $this->propertyCategory->id,
                'property_type_id' => $this->propertyCategory->property_type_id,
                'name' => $this->propertyCategory->name,
                'slug' => $this->propertyCategory->slug,
            ] : null),
            'room_type_option_id' => $this->room_type_option_id,
            'furnishing_option_id' => $this->furnishing_option_id,
            'tenant_option_id' => $this->tenant_option_id,
            // Backward-compatible aliases for existing mobile clients.
            'room_type' => $this->room_type_option_id,
            'furnishing_type' => $this->furnishing_option_id,
            'tenant_type' => $this->tenant_option_id,
            'room_type_label' => $this->roomTypeLabel(),
            'furnishing_type_label' => $this->furnishingTypeLabel(),
            'tenant_type_label' => $this->tenantTypeLabel(),
            'amenities' => $this->publicAmenities(),
            // Purpose & Pricing (sell module)
            'purpose' => $this->purpose ?? 'rent',
            'is_for_sell' => $this->isForSell(),
            'rent' => $this->isForSell() ? null : (float) $this->rent,
            'price' => $this->isForSell() ? (int) $this->price : null,
            'display_price' => $this->displayPrice(),
            'deposit' => $this->isForSell() ? null : (float) $this->deposit,
            'possession_status' => $this->possession_status,
            'possession_status_label' => $this->possessionLabel(),
            'ownership_type' => $this->ownership_type,
            'area_sqft' => $this->area_sqft !== null ? (float) $this->area_sqft : null,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'photo_url' => $this->photo_url,
            'photo_urls' => $this->photo_urls,
            'video_url' => $this->video ? asset('storage/' . $this->video) : $this->video_url,
            'is_featured' => (bool) $this->is_featured,
            'listing_fee_paid' => (bool) $this->listing_fee_paid,
            'status' => $this->status,
            'listing_status' => $this->listing_status,
            'rejection_reason' => $this->rejection_reason,
            'available_from' => $this->available_from,
            'owner' => $this->whenLoaded('owner', fn () => $this->owner ? [
                'id' => $this->owner->id,
                'name' => $this->owner->name,
                'avatar' => $this->owner->avatar ? asset('storage/' . $this->owner->avatar) : null,
                'is_verified' => (bool) $this->owner->is_verified,
                'verification_status' => $this->owner->verification_status,
            ] : null),
            'broker' => $this->when(Setting::isBrokerModuleEnabled(), fn () => $this->whenLoaded('broker', fn () => $this->broker ? [
                'id' => $this->broker->id,
                'name' => $this->broker->name,
                'agency_name' => $this->broker->agency_name,
                'avatar' => $this->broker->avatar ? asset('storage/' . $this->broker->avatar) : null,
                'is_verified' => (bool) $this->broker->is_verified,
            ] : null)),
            'rejection_reasons' => $this->whenLoaded('rejectionReasons', fn () => $this->rejectionReasons->pluck('reason')),
            'landmarks' => $this->landmarks ?? [],
            'listing_type' => $this->when(Setting::isBrokerModuleEnabled(), $this->listing_type),
            'broker_fee' => $this->when(Setting::isBrokerModuleEnabled(), (float) ($this->broker_fee ?? 0)),
            'colony_id' => $this->when($coloniesEnabled, fn () => $this->colony_id),
            'colony' => $this->when($coloniesEnabled, function () {
                $colony = $this->colony;

                return $colony ? [
                    'id' => $colony->id,
                    'name' => $colony->name,
                    'slug' => $colony->slug,
                    'tagline' => $colony->tagline,
                    'project_type' => $colony->project_type,
                    'project_type_label' => $colony->type_label,
                    'is_verified' => (bool) $colony->is_verified,
                    'cover_image_url' => $colony->cover_image_url,
                    'city' => $colony->city,
                    'locality' => $colony->locality,
                ] : null;
            }),
            'created_at' => $this->created_at,
        ];

        if (!$coloniesEnabled) {
            unset($data['colony_id'], $data['colony']);
        }

        return $data;
    }
}
