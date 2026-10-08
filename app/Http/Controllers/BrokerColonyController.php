<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\RoomOption;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrokerColonyController extends Controller
{
    public function __construct(
        protected \App\Services\ColonyMediaService $colonyMediaService
    ) {}

    /**
     * List all colonies managed by this broker
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $broker = Auth::user();

        $assignedColonyIds = $broker->activeAssignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

        // Show colonies the broker owns OR is assigned to as an active channel partner
        $colonies = Colony::whereIn('id', $allColonyIds)
            ->withCount(['rooms', 'enquiries'])
            ->latest()
            ->paginate(10);

        $stats = [
            'total'       => $allColonyIds->count(),
            'active'      => Colony::whereIn('id', $allColonyIds)->where('status', 'active')->count(),
            'total_leads' => ColonyEnquiry::whereIn('colony_id', $allColonyIds)->count(),
            'total_views' => Colony::whereIn('id', $allColonyIds)->sum('views_count'),
        ];

        return view('broker.colonies.index', compact('colonies', 'stats'));
    }

    /**
     * Show form to add a new colony
     */
    public function create()
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $cities = City::where('is_active', true)->orderBy('name')->get();
        $broker = Auth::user();
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();

        return view('broker.colonies.create', compact('cities', 'broker', 'amenityOptions'));
    }

    /**
     * Store a new colony under this broker
     */
    public function store(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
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

        $colony = Colony::create($validated);

        try {
            \App\Services\NotificationService::notifyAdminNewColonySubmitted($colony);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('agent.colonies.index')->with('success', "Colony '{$colony->name}' submitted successfully! It is currently under review by admin and will go live once verified.");
    }

    /**
     * Check for potential duplicate colonies (AJAX)
     */
    public function checkDuplicate(Request $request)
    {
        return app(\App\Http\Controllers\Admin\ColonyController::class)->checkDuplicate($request);
    }

    /**
     * Show form to edit colony
     */
    public function edit(Colony $colony)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        if ($colony->user_id !== Auth::id()) {
            abort(403, 'Unauthorized. You do not own this colony showcase.');
        }

        $cities = City::where('is_active', true)->orderBy('name')->get();
        $broker = Auth::user();
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();

        return view('broker.colonies.edit', compact('colony', 'cities', 'broker', 'amenityOptions'));
    }

    /**
     * Update broker's colony
     */
    public function update(Request $request, Colony $colony)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        if ($colony->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $this->validateColonyRequest($request, $colony->id);

        // Update Colony Media using ColonyMediaService
        $validated = $this->colonyMediaService->handleMediaUploads($request, $validated, $colony);

        // Process Unit Configurations
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights & Amenities
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));

        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');

        // Security check: Broker cannot promote unverified or rejected colony to 'active'
        $requestedStatus = $request->input('status', $colony->status);
        if (in_array($colony->status, ['pending_verification', 'rejected'], true) && $requestedStatus === 'active') {
            $validated['status'] = 'pending_verification';
        } else {
            $validated['status'] = in_array($requestedStatus, ['active', 'draft', 'sold_out'], true) ? $requestedStatus : $colony->status;
        }

        $colony->update($validated);

        return redirect()->route('agent.colonies.edit', $colony)->with('success', 'Colony updated successfully!');
    }

    /**
     * Delete a colony
     */
    public function destroy(Colony $colony)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        if ($colony->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $name = $colony->name;

        // Check if properties/plots are listed under this colony
        if ($colony->rooms()->exists()) {
            return redirect()->route('agent.colonies.index')->with('error', "Cannot delete colony '{$name}' because there are active property or plot listings attached to it. Please delete or reassign those listings first.");
        }

        // Delete associated files
        $this->colonyMediaService->deleteColonyMedia($colony);

        $colony->delete();

        return redirect()->route('agent.colonies.index')->with('success', "Colony '{$name}' deleted.");
    }

    /**
     * View all buyer leads received for this broker's colonies
     */
    public function leads(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $broker = Auth::user();

        // Get IDs of colonies this broker owns OR is assigned to
        $assignedColonyIds = $broker->activeAssignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

        $query = ColonyEnquiry::whereIn('colony_id', $allColonyIds)->with('colony');

        // If broker is a channel partner (not owner), only show leads assigned to them
        if ($assignedColonyIds->isNotEmpty()) {
            $query->where(function ($q) use ($broker, $ownedColonyIds) {
                $q->whereIn('colony_id', $ownedColonyIds)         // all leads for owned colonies
                  ->orWhere('broker_id', $broker->id);            // or leads specifically routed to this broker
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

        $leads      = $query->latest()->paginate(15)->withQueryString();
        $myColonies = Colony::whereIn('id', $allColonyIds)->orderBy('name')->get();

        return view('broker.colonies.leads', compact('leads', 'myColonies'));
    }

    /**
     * Update lead follow-up status & notes
     */
    public function updateLeadStatus(Request $request, ColonyEnquiry $enquiry)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $broker = Auth::user();

        // Security check: lead must belong to a colony owned by this broker
        // OR this broker is an assigned channel partner AND the lead is routed to them
        $colony = $enquiry->colony;
        $isOwner    = $colony && $colony->user_id === $broker->id;
        $isAssigned = $enquiry->broker_id === $broker->id;
        abort_unless($isOwner || $isAssigned, 403, 'Unauthorized.');

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,site_visit_scheduled,converted,lost',
            'notes'  => 'nullable|string|max:500',
        ]);

        $enquiry->update($validated);

        return redirect()->back()->with('success', 'Lead follow-up status updated.');
    }

    /**
     * Export broker's township leads to CSV
     */
    public function exportLeads(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $broker = Auth::user();

        // Export leads from all colonies this broker owns OR is assigned to
        $assignedColonyIds = $broker->activeAssignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

        $query = ColonyEnquiry::whereIn('colony_id', $allColonyIds)->with('colony');

        // Channel partners only see their own assigned leads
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

        $leads = $query->latest()->get();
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
                fputcsv($file, [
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
                ]);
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
            'project_type' => 'required|in:plotted_development,built_houses,multistorey_apartments,mixed_township',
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
            'status' => 'required|in:active,draft,sold_out',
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
            'video_tour_url' => 'nullable|string|max:255',
            'developer_logo' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:4096',
            'master_layout_image' => 'nullable|image|max:8192',
            'gallery_images.*' => 'nullable|image|max:4096',
            'floor_plan_images.*' => 'nullable|image|max:4096',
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
}
