<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class ColonyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $coverImageUrl = null;
        if ($this->cover_image) {
            $coverImageUrl = str_starts_with($this->cover_image, 'http')
                ? $this->cover_image
                : Storage::disk('public')->url($this->cover_image);
        }

        $layoutImageUrl = null;
        if ($this->master_layout_image) {
            $layoutImageUrl = str_starts_with($this->master_layout_image, 'http')
                ? $this->master_layout_image
                : Storage::disk('public')->url($this->master_layout_image);
        }

        $developerLogoUrl = null;
        if ($this->developer_logo) {
            $developerLogoUrl = str_starts_with($this->developer_logo, 'http')
                ? $this->developer_logo
                : Storage::disk('public')->url($this->developer_logo);
        }

        $brochureUrl = null;
        if ($this->brochure_file) {
            $brochureUrl = str_starts_with($this->brochure_file, 'http')
                ? $this->brochure_file
                : Storage::disk('public')->url($this->brochure_file);
        }

        $galleryUrls = [];
        if (!empty($this->gallery_images) && is_array($this->gallery_images)) {
            foreach ($this->gallery_images as $img) {
                $galleryUrls[] = str_starts_with($img, 'http')
                    ? $img
                    : Storage::disk('public')->url($img);
            }
        }

        $floorPlanUrls = [];
        if (!empty($this->floor_plan_images) && is_array($this->floor_plan_images)) {
            foreach ($this->floor_plan_images as $img) {
                $floorPlanUrls[] = str_starts_with($img, 'http')
                    ? $img
                    : Storage::disk('public')->url($img);
            }
        }

        return [
            'id'                     => $this->id,
            'name'                   => $this->name,
            'slug'                   => $this->slug,
            'tagline'                => $this->tagline,
            'project_type'           => $this->project_type,
            'project_type_label'     => match ($this->project_type) {
                'residential_plots'   => 'Residential Plots',
                'commercial_plots'    => 'Commercial Plots',
                'gated_township'      => 'Gated Township',
                'integrated_society'  => 'Integrated Society',
                'farm_house'          => 'Farm House',
                'industrial_park'     => 'Industrial Park',
                default               => ucwords(str_replace('_', ' ', $this->project_type ?? 'Township')),
            },
            'city'                   => $this->city,
            'state'                  => $this->state,
            'locality'               => $this->locality,
            'address'                => $this->address,
            'landmark'               => $this->landmark,
            'latitude'               => $this->latitude ? (float) $this->latitude : null,
            'longitude'              => $this->longitude ? (float) $this->longitude : null,
            'google_map_embed_url'   => $this->google_map_embed_url,
            'total_area'             => $this->total_area,
            'total_units'            => $this->total_units,
            'available_units'        => $this->available_units,
            'road_width_ft'          => $this->road_width_ft,
            'plot_min_size'          => $this->plot_min_size ? (float) $this->plot_min_size : null,
            'plot_max_size'          => $this->plot_max_size ? (float) $this->plot_max_size : null,
            'price_starting_from'    => $this->price_starting_from ? (float) $this->price_starting_from : null,
            'price_max'              => $this->price_max ? (float) $this->price_max : null,
            'price_prefix'           => $this->price_prefix ?: '₹',
            'display_price'          => $this->display_price,
            'rate_per_sqft'          => $this->rate_per_sqft ? (float) $this->rate_per_sqft : null,
            'possession_status'      => $this->possession_status,
            'possession_date'        => $this->possession_date,
            'rera_number'            => $this->rera_number,
            'rera_approved'          => (bool) $this->rera_approved,
            'tncp_approved'          => (bool) $this->tncp_approved,
            'bank_approved'          => (bool) $this->bank_approved,
            'approved_banks'         => $this->approved_banks,
            'cover_image_url'        => $coverImageUrl,
            'master_layout_image_url'=> $layoutImageUrl,
            'gallery_image_urls'     => $galleryUrls,
            'floor_plan_image_urls'  => $floorPlanUrls,
            'video_url'              => $this->video_url,
            'brochure_url'           => $brochureUrl,
            'amenities'              => $this->amenities ?: [],
            'highlights'             => $this->highlights ?: [],
            'unit_configurations'    => $this->unit_configurations ?: [],
            'specifications'         => $this->specifications ?: [],
            'developer_name'         => $this->developer_name,
            'developer_logo_url'     => $developerLogoUrl,
            'developer_phone'        => $this->developer_phone,
            'developer_whatsapp'     => $this->developer_whatsapp,
            'developer_email'        => $this->developer_email,
            'contact_person'         => $this->contact_person,
            'description'            => $this->description,
            'status'                 => $this->status,
            'is_featured'            => (bool) $this->is_featured,
            'views_count'            => (int) ($this->views_count ?? 0),
            'leads_count'            => (int) ($this->leads_count ?? 0),
            'rooms_count'            => $this->whenCounted('rooms'),
            'enquiries_count'        => $this->whenCounted('enquiries'),
            'active_brokers'         => $this->when(Setting::isBrokerModuleEnabled(), fn () => $this->whenLoaded('activeBrokers', fn () => $this->activeBrokers->map(fn ($b) => [
                'id'                   => $b->id,
                'name'                 => $b->name,
                'agency_name'          => $b->agency_name,
                'avatar'               => $b->avatar ? asset('storage/' . $b->avatar) : null,
                'phone'                => $b->phone,
                'city'                 => $b->city,
                'broker_license'       => $b->broker_license,
                'is_featured_agency'   => (bool) $b->is_featured_agency,
                'broker_rating'        => (float) ($b->broker_rating ?? 5.0),
                'broker_reviews_count' => (int) ($b->broker_reviews_count ?? 0),
            ]))),
            'created_at'             => $this->created_at,
        ];
    }
}
