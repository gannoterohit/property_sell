<?php

namespace App\Http\Controllers\ColonyOwner;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\RoomOption;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColonyOwnerController extends Controller
{
    public function __construct(
        protected \App\Services\ColonyMediaService $colonyMediaService
    ) {}

    public function dashboard()
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        $colonies = Colony::where('user_id', Auth::id());
        $stats = [
            'total' => (clone $colonies)->count(),
            'active' => (clone $colonies)->where('status', 'active')
                ->where('is_verified', true)->where('verification_status', 'verified')->count(),
            'pending' => (clone $colonies)->where('status', 'pending_verification')->count(),
            'rejected' => (clone $colonies)->where('status', 'rejected')->count(),
            'total_leads' => ColonyEnquiry::whereIn('colony_id', (clone $colonies)->select('id'))->count(),
            'total_views' => (clone $colonies)->sum('views_count'),
        ];
        $rejectedColonies = Colony::where('user_id', Auth::id())
            ->where('status', 'rejected')
            ->latest('updated_at')
            ->take(10)
            ->get(['id', 'name', 'slug', 'rejection_reason', 'updated_at']);

        $recentActivities = \App\Models\AdminActivityLog::where('actor_id', Auth::id())
            ->where('action', 'like', 'colony_owner.%')
            ->latest()
            ->take(8)
            ->get();

        $unreadNotificationsCount = \App\Models\UserNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        $recentEnquiries = ColonyEnquiry::whereIn('colony_id', (clone $colonies)->select('id'))
            ->with('colony:id,name,city')
            ->latest()
            ->take(5)
            ->get();

        return view('colony-owner.dashboard', compact('stats', 'rejectedColonies', 'recentActivities', 'recentEnquiries', 'unreadNotificationsCount'));
    }

    public function profile()
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        return view('colony-owner.profile');
    }

    public function updateProfile(Request $request)
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:users,phone,' . Auth::id(),
        ]);
        Auth::user()->update($validated);

        return back()->with('success', 'Colony Owner profile updated.');
    }

    public function notifications()
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        $notifications = \App\Models\UserNotification::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('colony-owner.notifications', compact('notifications'));
    }

    public function markNotificationRead(\App\Models\UserNotification $notification)
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        abort_unless((int) $notification->user_id === (int) Auth::id(), 403);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function activities()
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        $activities = \App\Models\AdminActivityLog::where('actor_id', Auth::id())
            ->where('action', 'like', 'colony_owner.%')
            ->latest()
            ->paginate(20);

        return view('colony-owner.activities', compact('activities'));
    }

    public function checkDuplicate(Request $request)
    {
        abort_unless(Setting::isColoniesEnabled() && Setting::isColonyOwnerModuleEnabled(), 404);
        $request->validate(['name' => 'required|string|max:190', 'city' => 'nullable|string|max:100', 'city_id' => 'nullable|integer|exists:cities,id']);
        $duplicates = app(\App\Services\ColonyManagementService::class)->findDuplicates(
            $request->string('name')->toString(),
            $request->input('city'),
            $request->integer('city_id') ?: null
        );

        return response()->json(['duplicates' => $duplicates]);
    }

    /**
     * List colonies owned by the authenticated Colony Owner.
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $owner = Auth::user();
        $ownedColonies = Colony::where('user_id', $owner->id);
        $query = (clone $ownedColonies)->withCount(['rooms', 'enquiries']);

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('city', 'like', "%{$term}%")
                  ->orWhere('address', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->forCanonicalStatus($request->status);
        }

        $colonies = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'       => (clone $ownedColonies)->count(),
            'active'      => (clone $ownedColonies)->where('status', 'active')
                ->where('is_verified', true)->where('verification_status', 'verified')->count(),
            'total_leads' => ColonyEnquiry::whereIn('colony_id', (clone $ownedColonies)->select('id'))->count(),
            'total_views' => (clone $ownedColonies)->sum('views_count'),
        ];

        return view('colony-owner.colonies.index', compact('colonies', 'stats'));
    }

    /**
     * Show form to add a new colony
     */
    public function create()
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $cities = City::where('is_active', true)->orderBy('name')->get();
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();
        $projectTypes = app(\App\Services\ColonyManagementService::class)->getProjectTypesList();

        $owner = Auth::user();
        return view('colony-owner.colonies.create', compact('cities', 'owner', 'amenityOptions', 'projectTypes'));
    }

    /**
     * Store a new colony under this Colony Owner.
     */
    public function store(Request $request)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $validated = $this->validateColonyRequest($request);

        // Upload Colony Media using ColonyMediaService
        $validated = $this->colonyMediaService->handleMediaUploads($request, $validated);

        // Process Unit Configurations
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights & Amenities
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));

        $validated['user_id'] = Auth::id();
        if (!empty($validated['city_id'])) {
            $cityObj = City::find($validated['city_id']);
            if ($cityObj) {
                $validated['city'] = $cityObj->name;
                if (empty($validated['state']) && !empty($cityObj->state)) {
                    $validated['state'] = $cityObj->state;
                }
            }
        }
        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');
        $validated['status'] = 'pending_verification';
        $validated['is_verified'] = false;
        $validated['verification_status'] = 'pending';

        $colony = Colony::create($validated);
        app(\App\Services\ColonyOwnerActivityLogger::class)->record($request, 'created', $colony);

        try {
            \App\Services\NotificationService::notifyAdminNewColonySubmitted($colony);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('colony-owner.colonies.index')->with('success', "Colony '{$colony->name}' submitted successfully! It is currently under review by admin and will go live once verified.");
    }

    /**
     * Show dedicated colony details page for its Colony Owner.
     */
    public function show(Colony $colony)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        abort_unless($colony->user_id === Auth::id(), 403, 'Unauthorized.');

        $colony->loadCount(['rooms', 'enquiries']);
        $recentEnquiries = $colony->enquiries()->latest()->take(10)->get();

        return view('colony-owner.colonies.show', compact('colony', 'recentEnquiries'));
    }

    /**
     * Show form to edit colony
     */
    public function edit(Colony $colony)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        abort_unless($colony->user_id === Auth::id(), 403, 'Unauthorized.');

        $cities = City::where('is_active', true)->orderBy('name')->get();
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();
        $projectTypes = app(\App\Services\ColonyManagementService::class)->getProjectTypesList();

        $owner = Auth::user();
        return view('colony-owner.colonies.edit', compact('colony', 'cities', 'owner', 'amenityOptions', 'projectTypes'));
    }

    /**
     * Update a colony owned by the authenticated Colony Owner.
     */
    public function update(Request $request, Colony $colony)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        if ($colony->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $this->validateColonyRequest($request, $colony->id);
        $wasRejected = $colony->status === 'rejected';
        $wasVerifiedActive = $colony->status === 'active' && (bool) $colony->is_verified && $colony->verification_status === 'verified';

        // Update Colony Media using ColonyMediaService
        $validated = $this->colonyMediaService->handleMediaUploads($request, $validated, $colony);

        // Process Unit Configurations
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights & Amenities
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));

        // Sync city & state strings from City model if city_id provided
        if (!empty($validated['city_id'])) {
            $cityObj = City::find($validated['city_id']);
            if ($cityObj) {
                $validated['city'] = $cityObj->name;
                if (empty($validated['state']) && !empty($cityObj->state)) {
                    $validated['state'] = $cityObj->state;
                }
            }
        }

        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');

        $requestedStatus = $request->input('status', $colony->status);
        $originalStatus = $colony->status;
        $originalVerified = (bool) $colony->is_verified;
        $originalVerificationStatus = $colony->verification_status;

        $colony->fill($validated);
        $needsReverification = !$wasRejected && $wasVerifiedActive && $colony->hasCriticalChanges();

        if ($wasRejected || $needsReverification) {
            // Editing a rejected submission or modifying critical fields on a live colony triggers moderation.
            $colony->status = 'pending_verification';
            $colony->is_verified = false;
            $colony->verification_status = 'pending';
            $colony->rejection_reason = null;
            $colony->approved_by = null;
            $colony->approved_at = null;
            $colony->verified_by = null;
            $colony->verified_at = null;
        } elseif ($originalStatus === 'pending_verification') {
            $colony->status = 'pending_verification';
        } elseif ($originalStatus === 'inactive' || !$originalVerified || $originalVerificationStatus !== 'verified') {
            // Owners cannot reactivate a suspended or unapproved colony by editing it.
            $colony->status = $originalStatus;
        } else {
            $colony->status = in_array($requestedStatus, ['active', 'draft', 'sold_out'], true) ? $requestedStatus : $originalStatus;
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

        return redirect()->route('colony-owner.colonies.edit', $colony)->with('success', $wasRejected
            ? 'Colony corrections were resubmitted and are pending admin review.'
            : ($needsReverification
                ? 'Critical colony details were changed. Your colony has been sent back to Admin for re-verification.'
                : 'Colony updated successfully!'));
    }

    /**
     * Delete a colony
     */
    public function destroy(Colony $colony)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        if ($colony->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $name = $colony->name;

        // Check if properties/plots are listed under this colony
        if ($colony->rooms()->exists()) {
        return redirect()->route('colony-owner.colonies.index')->with('error', "Cannot delete colony '{$name}' because there are active property or plot listings attached to it. Please delete or reassign those listings first.");
        }

        // Delete associated files
        $this->colonyMediaService->deleteColonyMedia($colony);

        app(\App\Services\ColonyOwnerActivityLogger::class)->record(request(), 'deleted', $colony);
        $colony->delete();

        return redirect()->route('colony-owner.colonies.index')->with('success', "Colony '{$name}' deleted.");
    }

    /**
     * View buyer leads for colonies owned by the authenticated Colony Owner.
     */
    public function leads(Request $request)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $ownedColonyIds = Colony::where('user_id', Auth::id())->select('id');
        $query = ColonyEnquiry::whereIn('colony_id', $ownedColonyIds)->with('colony');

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

        $leads      = $query->latest()->paginate(15)->withQueryString();
        $myColonies = Colony::whereIn('id', $ownedColonyIds)->orderBy('name')->get();

        $baseLeads = fn () => ColonyEnquiry::whereIn('colony_id', $ownedColonyIds);
        $leadStats = [
            'total' => $baseLeads()->count(),
            'new' => $baseLeads()->where('status', 'new')->count(),
            'contacted' => $baseLeads()->forCanonicalStatus('contacted')->count(),
            'site_visit_scheduled' => $baseLeads()->forCanonicalStatus('site_visit_scheduled')->count(),
            'converted' => $baseLeads()->where('status', 'converted')->count(),
            'lost' => $baseLeads()->where('status', 'lost')->count(),
        ];

        return view('colony-owner.colonies.leads', compact('leads', 'myColonies', 'leadStats'));
    }

    /**
     * Update lead follow-up status & notes
     */
    public function updateLeadStatus(Request $request, ColonyEnquiry $enquiry)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $colony = $enquiry->colony;
        abort_unless($colony && $colony->user_id === Auth::id(), 403, 'Unauthorized.');

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,site_visit_scheduled,converted,lost',
            'notes'  => 'nullable|string|max:500',
        ]);

        $enquiry->update($validated);
        app(\App\Services\ColonyOwnerActivityLogger::class)->record($request, 'updated_lead', $colony);

        return redirect()->back()->with('success', 'Lead follow-up status updated.');
    }

    /**
     * Export leads for colonies owned by the authenticated Colony Owner.
     */
    public function exportLeads(Request $request)
    {
        if (!Setting::isColoniesEnabled() || !Setting::isColonyOwnerModuleEnabled()) {
            return redirect()->route('colony-owner.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $ownedColonyIds = Colony::where('user_id', Auth::id())->select('id');
        $query = ColonyEnquiry::whereIn('colony_id', $ownedColonyIds)->with('colony');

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

        $leads = $query->latest()->lazy(500);
        $filename = 'my_township_leads_' . date('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($file, ['Lead ID', 'Buyer Name', 'Phone', 'Email', 'Colony Name', 'City', 'Interested Unit', 'Intent', 'Status', 'Notes', 'Received Date']);

            foreach ($leads as $l) {
                $row = [
                    $l->id,
                    $l->name,
                    $l->phone,
                    $l->email,
                    $l->colony?->name ?? 'N/A',
                    $l->colony?->city ?? 'N/A',
                    $l->preferred_unit ?? '',
                    str_replace('_', ' ', $l->intent ?? ''),
                    $l->status ?? 'new',
                    $l->notes ?? '',
                    $l->created_at ? $l->created_at->format('Y-m-d H:i') : '',
                ];
                fputcsv($file, array_map(fn ($value) => $this->spreadsheetSafeCell($value), $row));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Request validation helper
     */
    protected function validateColonyRequest(Request $request, ?int $colonyId = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:190',
            'city_id' => 'nullable|exists:cities,id',
            'slug' => 'nullable|string|max:190|unique:colonies,slug,' . ($colonyId ?: 'NULL'),
            'developer_name' => 'nullable|string|max:190',
            'project_type' => 'required|in:' . implode(',', array_keys(\App\Services\ColonyManagementService::PROJECT_TYPES)),
            'tagline' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'locality' => 'nullable|string|max:150',
            'sub_locality' => 'nullable|string|max:150',
            'pincode' => 'nullable|string|max:10',
            'address' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:190',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'google_map_embed_url' => 'nullable|string|max:1000',
            'rera_number' => 'nullable|string|max:100',
            'rera_approved' => 'nullable|boolean',
            'tncp_approved' => 'nullable|boolean',
            'bank_approved' => 'nullable|boolean',
            'approved_banks' => 'nullable|string|max:500',
            'gated_campus' => 'nullable|boolean',
            'road_type' => 'nullable|string|max:50',
            'internal_road_width_ft' => 'nullable|integer|min:0',
            'water_supply' => 'nullable|string|max:120',
            'electricity_type' => 'nullable|string|max:80',
            'drainage_type' => 'nullable|string|max:80',
            'maintenance_charges' => 'nullable|string|max:100',
            'possession_date' => 'nullable|string|max:100',
            'status' => 'required|in:active,draft,sold_out,pending_verification,rejected,inactive',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'price_prefix' => 'nullable|string|max:20',
            'price_per_sqft_min' => 'nullable|numeric|min:0',
            'price_per_sqft_max' => 'nullable|numeric|min:0',
            'plot_min_size' => 'nullable|numeric|min:0',
            'plot_max_size' => 'nullable|numeric|min:0',
            'total_plots' => 'nullable|integer|min:0',
            'available_plots' => 'nullable|integer|min:0',
            'road_width_ft' => 'nullable|integer|min:0',
            'total_acres' => 'nullable|numeric|min:0',
            'overview' => 'nullable|string',
            'video_tour_url' => 'nullable|url|max:255',
            'developer_logo' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:4096',
            'master_layout_image' => 'nullable|image|max:8192',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|image|max:4096',
            'remove_gallery_images' => 'nullable|array',
            'remove_gallery_images.*' => 'string|max:500',
            'floor_plan_images' => 'nullable|array',
            'floor_plan_images.*' => 'nullable|image|max:4096',
            'remove_floor_plan_images' => 'nullable|array',
            'remove_floor_plan_images.*' => 'string|max:500',
            'brochure_file' => 'nullable|file|mimes:pdf|max:15360',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:25',
            'contact_whatsapp' => 'nullable|string|max:25',
            'contact_email' => 'nullable|email|max:150',
        ]);
    }

    protected function processUnitConfigurations(Request $request): ?array
    {
        $units = $request->input('unit_configurations');
        if (!is_array($units) || empty($units)) {
            return null;
        }

        $cleaned = [];
        foreach ($units as $unit) {
            $name = trim((string)($unit['name'] ?? ''));
            if ($name === '') continue;

            $cleaned[] = [
                'type' => trim((string)($unit['type'] ?? 'Plot')),
                'name' => $name,
                'size' => trim((string)($unit['size'] ?? '')),
                'dimension' => trim((string)($unit['dimension'] ?? '')),
                'price' => trim((string)($unit['price'] ?? '')),
                'facing' => trim((string)($unit['facing'] ?? '')),
                'status' => trim((string)($unit['status'] ?? 'Available')),
            ];
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    protected function cleanArrayInput($input): ?array
    {
        if (is_string($input)) {
            $items = array_map('trim', explode(',', $input));
        } elseif (is_array($input)) {
            $items = array_map('trim', $input);
        } else {
            return null;
        }

        $items = array_values(array_filter($items, fn ($val) => $val !== ''));
        return !empty($items) ? $items : null;
    }

    private function spreadsheetSafeCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^(?:[\x00-\x20]|\xEF\xBB\xBF)*[=+\-@]/', $value)
            ? "'" . $value
            : $value;
    }
}
