<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\RoomOption;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ColonyController extends Controller
{
    public function __construct(
        protected \App\Services\ColonyMediaService $colonyMediaService
    ) {}

    /**
     * Display a listing of all colonies
     */
    public function index(Request $request)
    {
        $query = Colony::with(['city', 'user'])->withCount(['rooms', 'enquiries'])->forStaff();

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        } elseif ($request->filled('city')) {
            $cityName = trim((string) $request->city);
            $query->where('city', 'like', "%{$cityName}%");
        }

        if ($request->filled('project_type')) {
            $query->where('project_type', $request->project_type);
        }

        if ($request->filled('status')) {
            $query->forCanonicalStatus($request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('developer_name', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%");
            });
        }

        $colonies = $query->latest()->paginate(15);
        $cities = City::where('is_active', true)->orderBy('name')->get();

        $scopedColonies = fn () => Colony::query()->forStaff();
        $scopedColonyIds = fn () => Colony::query()->forStaff()->select('colonies.id');
        $stats = [
            'total'       => $scopedColonies()->count(),
            'active'      => $scopedColonies()->where('status', 'active')
                ->where('is_verified', true)->where('verification_status', 'verified')->count(),
            'pending'     => $scopedColonies()->where('status', 'pending_verification')->count(),
            'featured'    => $scopedColonies()->where('is_featured', true)->count(),
            'total_units' => $scopedColonies()->sum('total_units'),
            'total_leads' => ColonyEnquiry::whereIn('colony_id', $scopedColonyIds())->count(),
        ];

        return view('admin.colonies.index', compact('colonies', 'cities', 'stats'));
    }

    /**
     * Show the form for creating a new colony
     */
    public function create()
    {
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $users = User::whereIn('role', ['admin', 'colony_owner'])
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();
        $projectTypes = app(\App\Services\ColonyManagementService::class)->getProjectTypesList();
        return view('admin.colonies.create', compact('cities', 'users', 'amenityOptions', 'projectTypes'));
    }

    /**
     * Store a newly created colony
     */
    public function store(Request $request)
    {
        $validated = $this->validateColonyRequest($request);

        // Upload Colony Media using ColonyMediaService
        $validated = $this->colonyMediaService->handleMediaUploads($request, $validated);

        // Process Unit Configurations from dynamic table
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights, Amenities & Nearby Places
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));
        $validated['specifications'] = $this->cleanKeyValueInput($request->input('specifications'));
        $validated['nearby_places'] = $this->processNearbyPlaces($request);

        // Assign current user if not provided
        if (empty($validated['user_id'])) {
            $validated['user_id'] = Auth::id();
        }

        // Sync City string from City model if city_id provided
        if (!empty($validated['city_id'])) {
            $cityObj = City::find($validated['city_id']);
            if ($cityObj) {
                $validated['city'] = $cityObj->name;
                if (empty($validated['state']) && !empty($cityObj->state)) {
                    $validated['state'] = $cityObj->state;
                }
            }
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['gated_campus'] = $request->boolean('gated_campus', true);
        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');
        $validated['status'] = 'pending_verification';
        $validated['is_verified'] = false;
        $validated['verification_status'] = 'pending';
        $validated['approved_by'] = null;
        $validated['approved_at'] = null;
        $validated['verified_by'] = null;
        $validated['verified_at'] = null;
        $validated['rejection_reason'] = null;

        $colony = Colony::create($validated);

        return redirect()->route('admin.colonies.show', $colony)->with('success', "Colony '{$colony->name}' created successfully.");
    }

    /**
     * Show the full detail of the specified colony (Admin view)
     */
    public function show(Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        $colony->load(['user', 'rooms']);
        $user = auth()->user();
        $canViewLeads = $user?->isSuperAdmin() || $user?->hasAdminPermission('leads.view');
        $enquiries = $canViewLeads
            ? $colony->enquiries()->latest()->take(10)->get()
            : collect();
        return view('admin.colonies.show', compact('colony', 'enquiries', 'canViewLeads'));
    }

    /**
     * Show the form for editing the specified colony
     */
    public function edit(Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $users = User::withTrashed()->where(function ($query) use ($colony) {
                $query->where(function ($active) {
                    $active->whereNull('deleted_at')->whereIn('role', ['admin', 'colony_owner']);
                })->orWhere('id', $colony->user_id);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'deleted_at']);
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();
        $projectTypes = app(\App\Services\ColonyManagementService::class)->getProjectTypesList();
        return view('admin.colonies.edit', compact('colony', 'cities', 'users', 'amenityOptions', 'projectTypes'));
    }

    /**
     * Update the specified colony
     */
    public function update(Request $request, Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        $validated = $this->validateColonyRequest($request, $colony->id);

        // Update Colony Media using ColonyMediaService
        $validated = $this->colonyMediaService->handleMediaUploads($request, $validated, $colony);

        // Process Unit Configurations
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights, Amenities & Nearby Places
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));
        $validated['specifications'] = $this->cleanKeyValueInput($request->input('specifications'));
        $validated['nearby_places'] = $this->processNearbyPlaces($request);

        // Sync City string from City model if city_id provided
        if (!empty($validated['city_id'])) {
            $cityObj = City::find($validated['city_id']);
            if ($cityObj) {
                $validated['city'] = $cityObj->name;
                if (empty($validated['state']) && !empty($cityObj->state)) {
                    $validated['state'] = $cityObj->state;
                }
            }
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['gated_campus'] = $request->boolean('gated_campus', true);
        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');

        // Publication and verification state can only change through moderation routes.
        unset($validated['status'], $validated['is_verified'], $validated['verification_status'], $validated['approved_by'], $validated['approved_at']);

        $colony->update($validated);

        return redirect()->route('admin.colonies.show', $colony)->with('success', "Colony '{$colony->name}' updated successfully.");
    }

    /**
     * Perform bulk approve, reject, or archive on selected colonies
     * within the current admin's staff scope and permissions.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'bulk_action' => 'required|in:approve,reject,archive',
            'colony_ids' => 'required|array|min:1|max:100',
            'colony_ids.*' => 'integer',
            'rejection_reason' => 'required_if:bulk_action,reject|nullable|string|min:5|max:1000',
        ]);

        $action = $validated['bulk_action'];
        $ids = array_values(array_unique(array_map('intval', $validated['colony_ids'])));
        $admin = auth()->user();

        $requiredPerm = match ($action) {
            'approve' => 'colonies.approve',
            'reject' => 'colonies.reject',
            'archive' => 'colonies.delete',
        };
        abort_unless($admin?->isSuperAdmin() || $admin?->hasAdminPermission($requiredPerm), 403);

        $scopedColonies = Colony::query()->forStaff($admin)->whereIn('id', $ids)->get()->keyBy('id');
        $processed = 0;
        $skipped = 0;
        $unauthorized = count($ids) - $scopedColonies->count();
        $reason = trim((string) ($validated['rejection_reason'] ?? ''));

        foreach ($scopedColonies as $colony) {
            try {
                if ($action === 'approve') {
                    if ($colony->status !== 'pending_verification' || $colony->is_verified || $colony->verification_status !== 'pending') {
                        $skipped++;
                        continue;
                    }
                    $colony->forceFill([
                        'status' => 'active',
                        'is_verified' => true,
                        'verification_status' => 'verified',
                        'rejection_reason' => null,
                        'approved_by' => $admin->id,
                        'approved_at' => now(),
                        'verified_by' => $admin->id,
                        'verified_at' => now(),
                    ])->save();
                    try {
                        \App\Services\NotificationService::notifyColonyApproved($colony);
                    } catch (\Throwable $e) {
                        report($e);
                    }
                    $this->logBulkColonyAction($request, $colony, 'approved', "Bulk approved colony: {$colony->name}");
                    $processed++;
                } elseif ($action === 'reject') {
                    if ($colony->status === 'rejected') {
                        $skipped++;
                        continue;
                    }
                    $colony->forceFill([
                        'status' => 'rejected',
                        'is_verified' => false,
                        'verification_status' => 'rejected',
                        'rejection_reason' => $reason,
                        'approved_by' => null,
                        'approved_at' => null,
                        'verified_by' => null,
                        'verified_at' => null,
                    ])->save();
                    try {
                        \App\Services\NotificationService::notifyColonyRejected($colony);
                    } catch (\Throwable $e) {
                        report($e);
                    }
                    $this->logBulkColonyAction($request, $colony, 'rejected', "Bulk rejected colony: {$colony->name}");
                    $processed++;
                } elseif ($action === 'archive') {
                    if ($colony->rooms()->count() > 0) {
                        $colony->status = 'inactive';
                        $colony->save();
                        $this->logBulkColonyAction($request, $colony, 'deactivated', "Bulk archive marked colony inactive (has attached properties): {$colony->name}");
                    } else {
                        $this->logBulkColonyAction($request, $colony, 'archived', "Bulk archived colony: {$colony->name}");
                        $colony->delete();
                    }
                    $processed++;
                }
            } catch (\Throwable $e) {
                report($e);
                $skipped++;
            }
        }

        $parts = ["Bulk {$action} complete: {$processed} processed"];
        if ($skipped > 0) $parts[] = "{$skipped} skipped (invalid status)";
        if ($unauthorized > 0) $parts[] = "{$unauthorized} skipped (out of scope)";

        return redirect()->route('admin.colonies.index')
            ->with($processed > 0 ? 'success' : 'warning', implode(', ', $parts) . '.');
    }

    private function logBulkColonyAction(Request $request, Colony $colony, string $verb, string $description): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('admin_activity_logs')) {
            return;
        }
        \App\Models\AdminActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'colony.bulk_' . $verb,
            'description' => $description,
            'route_name' => $request->route()?->getName(),
            'method' => $request->method(),
            'subject_type' => Colony::class,
            'subject_id' => $colony->id,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'metadata' => ['bulk' => true],
        ]);
    }

    /**
     * Remove the specified colony (with property protection)
     */
    public function destroy(Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        $name = $colony->name;

        // Prevent accidental deletion if colony has properties attached
        if ($colony->rooms()->count() > 0) {
            $colony->status = 'inactive';
            $colony->save();
            return redirect()->back()->with('warning', "Colony '{$name}' has active properties attached. It has been marked Inactive instead of deleting to protect property data.");
        }

        // Soft delete the colony (keeps media safe)
        $colony->delete();

        return redirect()->route('admin.colonies.index')->with('success', "Colony '{$name}' archived successfully.");
    }

    /**
     * Restore a soft-deleted colony.
     */
    public function restore(int $id)
    {
        $colony = Colony::onlyTrashed()->forStaff()->findOrFail($id);
        $colony->restore();

        return redirect()->route('admin.colonies.show', $colony)
            ->with('success', "Colony '{$colony->name}' restored successfully.");
    }

    /**
     * Approve and verify a pending colony
     */
    public function approve(Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        abort_unless(
            $colony->status === 'pending_verification'
                && !$colony->is_verified
                && $colony->verification_status === 'pending',
            409,
            'Only a pending colony submission can be approved.'
        );

        $colony->status = 'active';
        $colony->is_verified = true;
        $colony->verification_status = 'verified';
        $colony->rejection_reason = null;
        $colony->approved_by = auth()->id();
        $colony->approved_at = now();
        $colony->verified_by = auth()->id();
        $colony->verified_at = now();
        $colony->save();

        try {
            \App\Services\NotificationService::notifyColonyApproved($colony);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', "Colony '{$colony->name}' has been verified and published live!");
    }

    public function reject(Request $request, Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:5|max:1000',
        ]);

        $colony->forceFill([
            'status' => 'rejected',
            'is_verified' => false,
            'verification_status' => 'rejected',
            'rejection_reason' => trim($validated['rejection_reason']),
            'approved_by' => null,
            'approved_at' => null,
            'verified_by' => null,
            'verified_at' => null,
        ])->save();

        try {
            \App\Services\NotificationService::notifyColonyRejected($colony);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', "Colony '{$colony->name}' was rejected. The owner can correct the details and resubmit.");
    }

    public function toggleStatus(Colony $colony)
    {
        $colony = $this->scopedColony($colony);

        if ($colony->status === 'active') {
            $colony->status = 'inactive';
            $message = "Colony '{$colony->name}' was paused.";
        } elseif ($colony->status === 'inactive' && $colony->is_verified && $colony->verification_status === 'verified') {
            $colony->status = 'active';
            $message = "Colony '{$colony->name}' was republished.";
        } else {
            return redirect()->back()->with('error', 'Only an approved colony can be published. Review and approve it first.');
        }

        $colony->save();
        return redirect()->back()->with('success', $message);
    }

    /**
     * Check for potential duplicate colonies (AJAX endpoint)
     */
    public function checkDuplicate(Request $request)
    {
        $rawName = trim((string)$request->query('name', ''));
        $cityId = $request->query('city_id') ? (int)$request->query('city_id') : null;
        $cityName = trim((string)$request->query('city', ''));
        $excludeId = $request->query('exclude_id') ? (int)$request->query('exclude_id') : null;

        $duplicates = app(\App\Services\ColonyManagementService::class)->findDuplicates($rawName, $cityName, $cityId, $excludeId);

        return response()->json([
            'found' => !empty($duplicates),
            'count' => count($duplicates),
            'duplicates' => $duplicates,
        ]);
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Colony $colony)
    {
        $colony = $this->scopedColony($colony);
        $colony->is_featured = !$colony->is_featured;
        $colony->save();

        return redirect()->back()->with('success', "Colony '{$colony->name}' spotlight status updated.");
    }

    /**
     * View Leads / Inquiries
     */
    public function leads(Request $request, ?Colony $colony = null)
    {
        $allowedColonies = Colony::query()->forStaff()->select('colonies.id');
        $query = ColonyEnquiry::with(['colony', 'user'])->whereIn('colony_id', $allowedColonies);

        if ($colony) {
            $colony = $this->scopedColony($colony);
            $query->where('colony_id', $colony->id);
        } elseif ($request->filled('colony')) {
            $query->whereIn('colony_id', $allowedColonies)->where('colony_id', $request->colony);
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

        $leads = $query->latest()->paginate(20)->withQueryString();
        $coloniesList = Colony::forStaff()->orderBy('name')->get();

        $statsQuery = ColonyEnquiry::whereIn('colony_id', $allowedColonies);
        if ($colony) {
            $statsQuery->where('colony_id', $colony->id);
        } elseif ($request->filled('colony')) {
            $statsQuery->where('colony_id', $request->colony);
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'new' => (clone $statsQuery)->where('status', 'new')->count(),
            'site_visits' => (clone $statsQuery)->forCanonicalStatus('site_visit_scheduled')->count(),
            'converted' => (clone $statsQuery)->where('status', 'converted')->count(),
        ];

        return view('admin.colonies.leads', compact('leads', 'colony', 'coloniesList', 'stats'));
    }

    /**
     * Store a manual walk-in or offline lead
     */
    public function storeLead(Request $request)
    {
        $validated = $request->validate([
            'colony_id' => 'required|exists:colonies,id',
            'name' => 'required|string|max:150',
            'phone' => ['required', 'string', 'max:25'],
            'email' => 'nullable|email|max:150',
            'intent' => 'required|string|in:site_visit,price_quote,callback,brochure,walk_in',
            'preferred_unit' => 'nullable|string|max:150',
            'message' => 'nullable|string|max:500',
            'status' => 'required|in:new,contacted,site_visit_scheduled,converted,lost',
            'notes' => 'nullable|string|max:500',
        ]);

        $this->scopedColony(Colony::findOrFail($validated['colony_id']));

        $validated['source'] = 'admin_manual_entry';
        $lead = ColonyEnquiry::create($validated);

        Colony::where('id', $validated['colony_id'])->increment('leads_count');

        return redirect()->back()->with('success', "Lead for '{$lead->name}' recorded successfully.");
    }

    /**
     * Update status and remarks for a specific lead
     */
    public function updateLeadStatus(Request $request, ColonyEnquiry $enquiry)
    {
        $this->ensureEnquiryInStaffScope($enquiry);
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,site_visit_scheduled,converted,lost',
            'notes' => 'nullable|string|max:500',
        ]);

        $enquiry->update($validated);

        return redirect()->back()->with('success', 'Lead status & notes updated successfully.');
    }

    /**
     * Delete a specific lead
     */
    public function destroyLead(ColonyEnquiry $enquiry)
    {
        $this->ensureEnquiryInStaffScope($enquiry);
        $name = $enquiry->name;
        $enquiry->delete();

        return redirect()->back()->with('success', "Lead '{$name}' deleted successfully.");
    }

    /**
     * Export Leads to CSV for Telecalling
     */
    public function exportLeads(Request $request)
    {
        $allowedColonies = Colony::query()->forStaff()->select('colonies.id');
        $query = ColonyEnquiry::with('colony')->whereIn('colony_id', $allowedColonies);

        if ($request->filled('colony')) {
            $query->where('colony_id', $request->colony);
        }
        if ($request->filled('status')) {
            $query->forCanonicalStatus($request->status);
        }
        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $leads = $query->latest()->lazy(500);
        $filename = 'colony_leads_' . date('Y_m_d_His') . '.csv';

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

    protected function scopedColony(Colony $colony): Colony
    {
        return Colony::query()->forStaff()->whereKey($colony->getKey())->firstOrFail();
    }

    protected function ensureEnquiryInStaffScope(ColonyEnquiry $enquiry): void
    {
        abort_unless(
            $enquiry->colony_id && Colony::query()->forStaff()->whereKey($enquiry->colony_id)->exists(),
            404
        );
    }

    /**
     * Validation helper for Colony requests
     */
    protected function validateColonyRequest(Request $request, ?int $colonyId = null): array
    {
        return $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->whereIn('role', ['admin', 'colony_owner'])),
            ],
            'city_id' => 'nullable|exists:cities,id',
            'name' => 'required|string|max:190',
            'slug' => 'nullable|string|max:190|unique:colonies,slug,' . ($colonyId ?: 'NULL'),
            'developer_name' => 'nullable|string|max:190',
            'developer_phone' => 'nullable|string|max:25',
            'developer_logo' => 'nullable|image|max:2048',
            'project_type' => 'required|in:' . implode(',', array_keys(\App\Services\ColonyManagementService::PROJECT_TYPES)),
            'tagline' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'locality' => 'nullable|string|max:150',
            'sub_locality' => 'nullable|string|max:150',
            'address' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:190',
            'pincode' => 'nullable|string|max:10',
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
            'launch_year' => 'nullable|integer|min:1990|max:2035',
            'possession_date' => 'nullable|string|max:100',
            'status' => 'nullable|in:draft,active,inactive,sold_out,pending_verification,rejected',
            'is_featured' => 'nullable|boolean',
            'is_verified' => 'nullable|boolean',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'price_prefix' => 'nullable|string|max:20',
            'price_per_sqft_min' => 'nullable|numeric|min:0',
            'price_per_sqft_max' => 'nullable|numeric|min:0',
            'plot_min_size' => 'nullable|numeric|min:0',
            'plot_max_size' => 'nullable|numeric|min:0',
            'size_unit' => 'nullable|string|max:30',
            'total_plots' => 'nullable|integer|min:0',
            'available_plots' => 'nullable|integer|min:0',
            'road_width_ft' => 'nullable|integer|min:0',
            'total_acres' => 'nullable|numeric|min:0',
            'overview' => 'nullable|string',
            'video_tour_url' => 'nullable|url|max:255',
            'cover_image' => 'nullable|image|max:4096',
            'master_layout_image' => 'nullable|image|max:8192',
            'gallery_images.*' => 'nullable|image|max:4096',
            'floor_plan_images.*' => 'nullable|image|max:4096',
            'brochure_file' => 'nullable|file|mimes:pdf|max:15360',
            'contact_person' => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:25',
            'contact_whatsapp' => 'nullable|string|max:25',
            'contact_email' => 'nullable|email|max:150',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
        ]);
    }

    /**
     * Process unit configurations from dynamic form
     */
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
                'carpet_area' => trim((string)($unit['carpet_area'] ?? '')),
                'dimension' => trim((string)($unit['dimension'] ?? '')), // e.g. 20x40 or 25x50
                'price' => trim((string)($unit['price'] ?? '')),
                'price_num' => (float)($unit['price_num'] ?? 0),
                'facing' => trim((string)($unit['facing'] ?? '')),
                'status' => trim((string)($unit['status'] ?? 'Available')),
            ];
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    /**
     * Clean array input (tags / list items)
     */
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

    /**
     * Clean key-value input (specifications)
     */
    protected function cleanKeyValueInput($input): ?array
    {
        if (!is_array($input)) return null;

        $cleaned = [];
        foreach ($input as $row) {
            if (isset($row['key'], $row['value']) && trim((string)$row['key']) !== '') {
                $cleaned[trim((string)$row['key'])] = trim((string)$row['value']);
            }
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    /**
     * Process nearby places / connectivity from dynamic form
     */
    protected function processNearbyPlaces(Request $request): ?array
    {
        $places = $request->input('nearby_places');
        if (!is_array($places) || empty($places)) {
            return null;
        }

        $cleaned = [];
        foreach ($places as $item) {
            $name = trim((string)($item['name'] ?? ''));
            if ($name === '') continue;

            $cleaned[] = [
                'category' => trim((string)($item['category'] ?? 'Landmark')),
                'name'     => $name,
                'distance' => trim((string)($item['distance'] ?? '')),
            ];
        }

        return !empty($cleaned) ? $cleaned : null;
    }

    private function spreadsheetSafeCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^(?:[\x00-\x20]|\xEF\xBB\xBF)*[=+\-@]/', $value)
            ? "'" . $value
            : $value;
    }
}
