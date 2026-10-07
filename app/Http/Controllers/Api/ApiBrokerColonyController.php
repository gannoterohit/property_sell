<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ColonyResource;
use App\Models\City;
use App\Models\Colony;
use App\Models\ColonyBroker;
use App\Models\ColonyEnquiry;
use App\Models\RoomOption;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ApiBrokerColonyController extends BaseApiController
{
    /**
     * List all colonies managed by the authenticated broker
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $broker = Auth::user();

        $assignedColonyIds = $broker->activeAssignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

        $query = Colony::whereIn('id', $allColonyIds)->withCount(['rooms', 'enquiries']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        $colonies = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 15))));

        $stats = [
            'total'       => $allColonyIds->count(),
            'active'      => Colony::whereIn('id', $allColonyIds)->where('status', 'active')->count(),
            'total_leads' => ColonyEnquiry::whereIn('colony_id', $allColonyIds)->count(),
            'total_views' => (int) Colony::whereIn('id', $allColonyIds)->sum('views_count'),
        ];

        return $this->sendSuccess([
            'colonies'   => ColonyResource::collection($colonies),
            'stats'      => $stats,
            'pagination' => [
                'total'        => $colonies->total(),
                'per_page'     => $colonies->perPage(),
                'current_page' => $colonies->currentPage(),
                'last_page'    => $colonies->lastPage(),
            ],
        ]);
    }

    /**
     * Helper to get dropdown options for colony creation / editing
     */
    public function options()
    {
        $cities = City::where('is_active', true)->orderBy('name')->get(['id', 'name', 'state']);
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get(['id', 'label', 'icon']);
        $projectTypes = [
            ['key' => 'residential_plots',   'label' => 'Residential Plots'],
            ['key' => 'commercial_plots',    'label' => 'Commercial Plots'],
            ['key' => 'gated_township',      'label' => 'Gated Township'],
            ['key' => 'integrated_society',  'label' => 'Integrated Society'],
            ['key' => 'farm_house',          'label' => 'Farm House'],
            ['key' => 'industrial_park',     'label' => 'Industrial Park'],
        ];

        return $this->sendSuccess([
            'cities'        => $cities,
            'amenities'     => $amenityOptions,
            'project_types' => $projectTypes,
        ]);
    }

    /**
     * Store a new colony
     */
    public function store(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'                => 'required|string|max:150',
            'tagline'             => 'nullable|string|max:255',
            'project_type'        => 'required|string|in:plotted_development,built_houses,multistorey_apartments,mixed_township,residential_plots,commercial_plots,gated_township,integrated_society,farm_house,industrial_park',
            'city'                => 'required|string|max:100',
            'state'               => 'nullable|string|max:100',
            'locality'            => 'nullable|string|max:150',
            'address'             => 'nullable|string|max:500',
            'landmark'            => 'nullable|string|max:200',
            'latitude'            => 'nullable|numeric|between:-90,90',
            'longitude'           => 'nullable|numeric|between:-180,180',
            'total_area'          => 'nullable|string|max:100',
            'total_units'         => 'nullable|integer|min:0',
            'available_units'     => 'nullable|integer|min:0',
            'road_width_ft'       => 'nullable|integer|min:0',
            'plot_min_size'       => 'nullable|numeric|min:0',
            'plot_max_size'       => 'nullable|numeric|min:0',
            'price_starting_from' => 'nullable|numeric|min:0',
            'price_max'           => 'nullable|numeric|min:0',
            'rate_per_sqft'       => 'nullable|numeric|min:0',
            'possession_status'   => 'nullable|string|in:ready_to_move,under_construction,immediate_registry,ready_possession,under_development,booking_open',
            'possession_date'     => 'nullable|date',
            'rera_number'         => 'nullable|string|max:100',
            'rera_approved'       => 'nullable|boolean',
            'tncp_approved'       => 'nullable|boolean',
            'bank_approved'       => 'nullable|boolean',
            'developer_name'      => 'nullable|string|max:150',
            'developer_phone'     => 'nullable|string|max:30',
            'developer_whatsapp'  => 'nullable|string|max:30',
            'developer_email'     => 'nullable|email|max:100',
            'contact_person'      => 'nullable|string|max:100',
            'description'         => 'nullable|string',
            'amenities'           => 'nullable|array',
            'highlights'          => 'nullable|array',
            'cover_image'         => 'nullable|image|max:5120',
            'master_layout_image' => 'nullable|image|max:5120',
            'developer_logo'      => 'nullable|image|max:2048',
            'brochure_file'       => 'nullable|file|mimes:pdf,jpg,png|max:10240',
            'gallery_images'      => 'nullable|array',
            'gallery_images.*'    => 'image|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $broker = Auth::user();
        $data = $validator->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('colonies/covers', 'public');
        }
        if ($request->hasFile('master_layout_image')) {
            $data['master_layout_image'] = $request->file('master_layout_image')->store('colonies/layouts', 'public');
        }
        if ($request->hasFile('developer_logo')) {
            $data['developer_logo'] = $request->file('developer_logo')->store('colonies/logos', 'public');
        }
        if ($request->hasFile('brochure_file')) {
            $data['brochure_file'] = $request->file('brochure_file')->store('colonies/brochures', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            $gallery = [];
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('colonies/gallery', 'public');
            }
            $data['gallery_images'] = $gallery;
        }

        $data['user_id']     = $broker->id;
        $data['status']      = 'pending_verification';
        $data['is_verified'] = false;

        // Auto developer details from broker if not provided
        if (empty($data['developer_name'])) {
            $data['developer_name'] = $broker->agency_name ?: $broker->name;
        }
        if (empty($data['developer_phone'])) {
            $data['developer_phone'] = $broker->phone;
        }

        $colony = Colony::create($data);

        try {
            \App\Services\NotificationService::notifyAdminNewColonySubmitted($colony);
        } catch (\Throwable $e) {
            report($e);
        }

        // Link broker as authorized channel partner automatically
        ColonyBroker::firstOrCreate([
            'colony_id' => $colony->id,
            'broker_id' => $broker->id,
        ], [
            'status'      => 'active',
            'designation' => 'Lead Broker & Colonizer',
        ]);

        return $this->sendSuccess(new ColonyResource($colony), 'Colony registered successfully.');
    }

    /**
     * Show a broker's colony
     */
    public function show($id)
    {
        $broker = Auth::user();
        $colony = Colony::where('id', $id)
            ->where(function ($q) use ($broker) {
                $q->where('user_id', $broker->id)
                  ->orWhereHas('activeBrokers', fn ($sq) => $sq->where('users.id', $broker->id));
            })
            ->withCount(['rooms', 'enquiries'])
            ->first();

        if (!$colony) {
            return $this->sendError('Colony not found or unauthorized.', [], 404);
        }

        return $this->sendSuccess(new ColonyResource($colony));
    }

    /**
     * Update a broker's colony
     */
    public function update(Request $request, $id)
    {
        $broker = Auth::user();
        $colony = Colony::where('id', $id)->where('user_id', $broker->id)->first();

        if (!$colony) {
            return $this->sendError('Colony not found or you do not have permission to edit it.', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'name'                => 'sometimes|required|string|max:150',
            'tagline'             => 'nullable|string|max:255',
            'project_type'        => 'sometimes|required|string|in:plotted_development,built_houses,multistorey_apartments,mixed_township,residential_plots,commercial_plots,gated_township,integrated_society,farm_house,industrial_park',
            'city'                => 'sometimes|required|string|max:100',
            'state'               => 'nullable|string|max:100',
            'locality'            => 'nullable|string|max:150',
            'address'             => 'nullable|string|max:500',
            'landmark'            => 'nullable|string|max:200',
            'latitude'            => 'nullable|numeric|between:-90,90',
            'longitude'           => 'nullable|numeric|between:-180,180',
            'total_area'          => 'nullable|string|max:100',
            'total_units'         => 'nullable|integer|min:0',
            'available_units'     => 'nullable|integer|min:0',
            'road_width_ft'       => 'nullable|integer|min:0',
            'plot_min_size'       => 'nullable|numeric|min:0',
            'plot_max_size'       => 'nullable|numeric|min:0',
            'price_starting_from' => 'nullable|numeric|min:0',
            'price_max'           => 'nullable|numeric|min:0',
            'rate_per_sqft'       => 'nullable|numeric|min:0',
            'possession_status'   => 'nullable|string|in:ready_to_move,under_construction,immediate_registry,ready_possession,under_development,booking_open',
            'possession_date'     => 'nullable|date',
            'rera_number'         => 'nullable|string|max:100',
            'rera_approved'       => 'nullable|boolean',
            'tncp_approved'       => 'nullable|boolean',
            'bank_approved'       => 'nullable|boolean',
            'developer_name'      => 'nullable|string|max:150',
            'developer_phone'     => 'nullable|string|max:30',
            'developer_whatsapp'  => 'nullable|string|max:30',
            'developer_email'     => 'nullable|email|max:100',
            'contact_person'      => 'nullable|string|max:100',
            'description'         => 'nullable|string',
            'amenities'           => 'nullable|array',
            'highlights'          => 'nullable|array',
            'status'              => 'nullable|in:active,inactive,draft,sold_out',
            'cover_image'         => 'nullable|image|max:5120',
            'master_layout_image' => 'nullable|image|max:5120',
            'developer_logo'      => 'nullable|image|max:2048',
            'brochure_file'       => 'nullable|file|mimes:pdf,jpg,png|max:10240',
            'gallery_images'      => 'nullable|array',
            'gallery_images.*'    => 'image|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $data = $validator->validated();

        if (isset($data['status'])) {
            // Security check: Broker cannot promote unverified or rejected colony to 'active'
            if (in_array($colony->status, ['pending_verification', 'rejected'], true) && $data['status'] === 'active') {
                $data['status'] = 'pending_verification';
            } elseif (!in_array($data['status'], ['active', 'draft', 'sold_out', 'inactive'], true)) {
                unset($data['status']);
            }
        }

        if ($request->hasFile('cover_image')) {
            if ($colony->cover_image) {
                Storage::disk('public')->delete($colony->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('colonies/covers', 'public');
        }
        if ($request->hasFile('master_layout_image')) {
            if ($colony->master_layout_image) {
                Storage::disk('public')->delete($colony->master_layout_image);
            }
            $data['master_layout_image'] = $request->file('master_layout_image')->store('colonies/layouts', 'public');
        }
        if ($request->hasFile('developer_logo')) {
            if ($colony->developer_logo) {
                Storage::disk('public')->delete($colony->developer_logo);
            }
            $data['developer_logo'] = $request->file('developer_logo')->store('colonies/logos', 'public');
        }
        if ($request->hasFile('brochure_file')) {
            if ($colony->brochure_file) {
                Storage::disk('public')->delete($colony->brochure_file);
            }
            $data['brochure_file'] = $request->file('brochure_file')->store('colonies/brochures', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            $existingGallery = is_array($colony->gallery_images) ? $colony->gallery_images : [];
            foreach ($request->file('gallery_images') as $file) {
                $existingGallery[] = $file->store('colonies/gallery', 'public');
            }
            $data['gallery_images'] = $existingGallery;
        }

        $colony->update($data);

        return $this->sendSuccess(new ColonyResource($colony->fresh()), 'Colony updated successfully.');
    }

    /**
     * Delete a broker's colony
     */
    public function destroy($id)
    {
        $broker = Auth::user();
        $colony = Colony::where('id', $id)->where('user_id', $broker->id)->first();

        if (!$colony) {
            return $this->sendError('Colony not found or you do not have permission to delete it.', [], 403);
        }

        // Delete uploaded files
        if ($colony->cover_image) Storage::disk('public')->delete($colony->cover_image);
        if ($colony->master_layout_image) Storage::disk('public')->delete($colony->master_layout_image);
        if ($colony->developer_logo) Storage::disk('public')->delete($colony->developer_logo);
        if ($colony->brochure_file) Storage::disk('public')->delete($colony->brochure_file);
        if (is_array($colony->gallery_images)) {
            foreach ($colony->gallery_images as $img) Storage::disk('public')->delete($img);
        }

        $colony->delete();

        return $this->sendSuccess([], 'Colony deleted successfully.');
    }

    /**
     * List all leads/enquiries across broker's colonies
     */
    public function leads(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $broker = Auth::user();

        $assignedColonyIds = $broker->activeAssignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

        $query = ColonyEnquiry::whereIn('colony_id', $allColonyIds)->with('colony:id,name,slug,city');

        if ($assignedColonyIds->isNotEmpty()) {
            $query->where(function ($q) use ($broker, $ownedColonyIds) {
                $q->whereIn('colony_id', $ownedColonyIds)
                  ->orWhere('broker_id', $broker->id);
            });
        }

        if ($request->filled('colony_id')) {
            $query->where('colony_id', $request->colony_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $leads = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 15))));

        return $this->sendSuccess([
            'leads'      => $leads,
            'pagination' => [
                'total'        => $leads->total(),
                'per_page'     => $leads->perPage(),
                'current_page' => $leads->currentPage(),
                'last_page'    => $leads->lastPage(),
            ],
        ]);
    }

    /**
     * Update lead follow-up status & broker notes
     */
    public function updateLeadStatus(Request $request, $enquiryId)
    {
        $broker = Auth::user();

        $enquiry = ColonyEnquiry::with('colony')->find($enquiryId);
        if (!$enquiry) {
            return $this->sendError('Lead not found.', [], 404);
        }

        $colony = $enquiry->colony;
        $isOwner = $colony && $colony->user_id === $broker->id;
        $isAssigned = $enquiry->broker_id === $broker->id;

        if (!$isOwner && !$isAssigned) {
            return $this->sendError('Unauthorized to update this lead.', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'status'       => 'required|string|in:new,contacted,interested,visit_scheduled,converted,lost',
            'broker_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $enquiry->update([
            'status'       => $request->status,
            'broker_notes' => $request->broker_notes ?? $enquiry->broker_notes,
            'broker_id'    => $broker->id,
        ]);

        return $this->sendSuccess($enquiry, 'Lead status updated successfully.');
    }
}
