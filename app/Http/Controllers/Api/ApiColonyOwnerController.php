<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ColonyResource;
use App\Models\City;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\RoomOption;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ApiColonyOwnerController extends BaseApiController
{
    /**
     * List colonies owned by the authenticated Colony Owner.
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $ownedColonyIds = Colony::where('user_id', Auth::id())->select('id');
        $query = Colony::whereIn('id', $ownedColonyIds)->withCount(['rooms', 'enquiries']);

        if ($request->filled('status')) {
            $query->forCanonicalStatus($request->status);
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        $colonies = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 15))));

        $stats = [
            'total'       => (clone $ownedColonyIds)->count(),
            'active'      => Colony::whereIn('id', $ownedColonyIds)
                ->where('status', 'active')->where('is_verified', true)->where('verification_status', 'verified')->count(),
            'total_leads' => ColonyEnquiry::whereIn('colony_id', $ownedColonyIds)->count(),
            'total_views' => (int) Colony::whereIn('id', $ownedColonyIds)->sum('views_count'),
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
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $cities = City::where('is_active', true)->orderBy('name')->get(['id', 'name', 'state']);
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get(['id', 'label', 'icon']);
        $projectTypes = app(\App\Services\ColonyManagementService::class)->getProjectTypesList();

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
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'                => 'required|string|max:150',
            'tagline'             => 'nullable|string|max:255',
            'project_type'        => ['required', 'string', Rule::in(array_keys(\App\Services\ColonyManagementService::PROJECT_TYPES))],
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
            'video_tour_url'      => 'nullable|url|max:255',
            'description'         => 'nullable|string',
            'amenities'           => 'nullable|array',
            'highlights'          => 'nullable|array',
            'cover_image'         => 'nullable|image|max:4096',
            'master_layout_image' => 'nullable|image|max:8192',
            'developer_logo'      => 'nullable|image|max:2048',
            'brochure_file'       => 'nullable|file|mimes:pdf|max:15360',
            'gallery_images'      => 'nullable|array',
            'gallery_images.*'    => 'image|max:4096',
            'floor_plan_images'   => 'nullable|array',
            'floor_plan_images.*' => 'image|max:4096',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $owner = Auth::user();
        $data = $validator->validated();
        $data = app(\App\Services\ColonyMediaService::class)->handleMediaUploads($request, $data);

        $data['user_id']     = $owner->id;
        $data['status']      = 'pending_verification';
        $data['is_verified'] = false;
        $data['verification_status'] = 'pending';

        // Use the Colony Owner's account details as defaults.
        if (empty($data['developer_name'])) {
            $data['developer_name'] = $owner->name;
        }
        if (empty($data['developer_phone'])) {
            $data['developer_phone'] = $owner->phone;
        }

        $colony = Colony::create($data);
        app(\App\Services\ColonyOwnerActivityLogger::class)->record($request, 'created', $colony);

        try {
            \App\Services\NotificationService::notifyAdminNewColonySubmitted($colony);
        } catch (\Throwable $e) {
            report($e);
        }

        return $this->sendSuccess(new ColonyResource($colony), 'Colony registered successfully.');
    }

    /**
     * Show a colony owned by the authenticated Colony Owner.
     */
    public function show($id)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $owner = Auth::user();
        $colony = Colony::where('id', $id)
            ->where('user_id', $owner->id)
            ->withCount(['rooms', 'enquiries'])
            ->first();

        if (!$colony) {
            return $this->sendError('Colony not found or unauthorized.', [], 404);
        }

        return $this->sendSuccess(new ColonyResource($colony));
    }

    /**
     * Update a Colony Owner's colony.
     */
    public function update(Request $request, $id)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $owner = Auth::user();
        $colony = Colony::where('id', $id)->where('user_id', $owner->id)->first();

        if (!$colony) {
            return $this->sendError('Colony not found or you do not have permission to edit it.', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'name'                => 'sometimes|required|string|max:150',
            'tagline'             => 'nullable|string|max:255',
            'project_type'        => ['sometimes', 'required', 'string', Rule::in(array_keys(\App\Services\ColonyManagementService::PROJECT_TYPES))],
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
            'video_tour_url'      => 'nullable|url|max:255',
            'description'         => 'nullable|string',
            'amenities'           => 'nullable|array',
            'highlights'          => 'nullable|array',
            'status'              => 'nullable|in:active,inactive,draft,sold_out',
            'cover_image'         => 'nullable|image|max:4096',
            'master_layout_image' => 'nullable|image|max:8192',
            'developer_logo'      => 'nullable|image|max:2048',
            'brochure_file'       => 'nullable|file|mimes:pdf|max:15360',
            'gallery_images'      => 'nullable|array',
            'gallery_images.*'    => 'image|max:4096',
            'floor_plan_images'   => 'nullable|array',
            'floor_plan_images.*' => 'image|max:4096',
            'remove_gallery_images' => 'nullable|array',
            'remove_gallery_images.*' => 'string|max:500',
            'remove_floor_plan_images' => 'nullable|array',
            'remove_floor_plan_images.*' => 'string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $data = $validator->validated();
        $wasRejected = $colony->status === 'rejected';
        $wasVerifiedActive = $colony->status === 'active' && (bool) $colony->is_verified && $colony->verification_status === 'verified';
        $data = app(\App\Services\ColonyMediaService::class)->handleMediaUploads($request, $data, $colony);

        if (!empty($data['city_id'])) {
            $cityObj = City::find($data['city_id']);
            if ($cityObj) {
                $data['city'] = $cityObj->name;
                if (empty($data['state']) && !empty($cityObj->state)) {
                    $data['state'] = $cityObj->state;
                }
            }
        }

        $colony->fill($data);
        $needsReverification = !$wasRejected && $wasVerifiedActive && $colony->hasCriticalChanges();

        if ($wasRejected || $needsReverification) {
            $colony->status = 'pending_verification';
            $colony->is_verified = false;
            $colony->verification_status = 'pending';
            $colony->rejection_reason = null;
            $colony->approved_by = null;
            $colony->approved_at = null;
            $colony->verified_by = null;
            $colony->verified_at = null;
        } elseif (isset($data['status'])) {
            if ($colony->getOriginal('status') === 'pending_verification') {
                $colony->status = 'pending_verification';
            } elseif (!in_array($colony->getOriginal('status'), ['active', 'draft', 'sold_out'], true)
                || !$colony->getOriginal('is_verified')
                || $colony->getOriginal('verification_status') !== 'verified') {
                $colony->status = $colony->getOriginal('status');
            } elseif (!in_array($data['status'], ['active', 'draft', 'sold_out', 'inactive'], true)) {
                $colony->status = $colony->getOriginal('status');
            }
        }

        $colony->save();
        app(\App\Services\ColonyOwnerActivityLogger::class)->record(
            $request,
            ($wasRejected || $needsReverification) ? 'resubmitted' : 'updated',
            $colony
        );

        if ($wasRejected || $needsReverification) {
            try {
                \App\Services\NotificationService::notifyAdminNewColonySubmitted($colony);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $message = $wasRejected
            ? 'Colony corrections were resubmitted and are pending admin review.'
            : ($needsReverification
                ? 'Critical colony details were updated. Your colony has been sent back for admin re-verification.'
                : 'Colony updated successfully.');

        return $this->sendSuccess(new ColonyResource($colony->fresh()), $message);
    }

    /**
     * Delete a Colony Owner's colony.
     */
    public function destroy($id)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $owner = Auth::user();
        $colony = Colony::where('id', $id)->where('user_id', $owner->id)->first();

        if (!$colony) {
            return $this->sendError('Colony not found or you do not have permission to delete it.', [], 403);
        }

        if ($colony->rooms()->exists()) {
            return $this->sendError('This colony has linked property listings and cannot be deleted yet.', [], 409);
        }

        // Keep API and web deletion in sync, including floor plans and legacy
        // public-disk brochures.
        app(\App\Services\ColonyMediaService::class)->deleteColonyMedia($colony);

        app(\App\Services\ColonyOwnerActivityLogger::class)->record(request(), 'deleted', $colony);
        $colony->delete();

        return $this->sendSuccess([], 'Colony deleted successfully.');
    }

    /**
     * List enquiries across the owner's colonies.
     */
    public function leads(Request $request)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $ownedColonyIds = Colony::where('user_id', Auth::id())->select('id');
        $query = ColonyEnquiry::whereIn('colony_id', $ownedColonyIds)->with('colony:id,name,slug,city');

        if ($request->filled('colony_id')) {
            $query->where('colony_id', $request->colony_id);
        }

        if ($request->filled('status')) {
            $query->forCanonicalStatus($request->status);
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
     * Update lead follow-up status and notes.
     */
    public function updateLeadStatus(Request $request, $enquiryId)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $owner = Auth::user();

        $enquiry = ColonyEnquiry::with('colony')->find($enquiryId);
        if (!$enquiry) {
            return $this->sendError('Lead not found.', [], 404);
        }

        $colony = $enquiry->colony;
        if (!$colony || $colony->user_id !== $owner->id) {
            return $this->sendError('Unauthorized to update this lead.', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'status'       => 'required|string|in:new,contacted,site_visit_scheduled,converted,lost',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $enquiry->update([
            'status'       => $request->status,
            'notes' => $request->notes ?? $enquiry->notes,
        ]);
        app(\App\Services\ColonyOwnerActivityLogger::class)->record($request, 'updated_lead', $colony);

        return $this->sendSuccess($enquiry, 'Lead status updated successfully.');
    }
}
