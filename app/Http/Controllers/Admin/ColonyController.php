<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\RoomOption;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $query = Colony::with(['city', 'user'])->withCount(['rooms', 'enquiries']);

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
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

        $stats = [
            'total'       => Colony::count(),
            'active'      => Colony::where('status', 'active')->count(),
            'pending'     => Colony::where('status', 'pending_verification')->count(),
            'total_units' => Colony::sum('total_units'),
            'total_leads' => ColonyEnquiry::count(),
        ];

        return view('admin.colonies.index', compact('colonies', 'cities', 'stats'));
    }

    /**
     * Show the form for creating a new colony
     */
    public function create()
    {
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $users = User::whereIn('role', ['admin', 'broker', 'owner'])
            ->orderBy('name')
            ->limit(50)
            ->get();
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();
        $availableBrokers = User::where('role', 'broker')->orderBy('name')->get();

        return view('admin.colonies.create', compact('cities', 'users', 'amenityOptions', 'availableBrokers'));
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
        $validated['is_verified'] = $request->boolean('is_verified');
        $validated['gated_campus'] = $request->boolean('gated_campus', true);
        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');

        $colony = Colony::create($validated);

        if ($request->has('broker_ids')) {
            $syncData = [];
            foreach ((array)$request->input('broker_ids', []) as $bId) {
                $syncData[$bId] = [
                    'status' => 'active',
                    'designation' => $request->input("broker_designation.{$bId}", 'Authorized Channel Partner'),
                ];
            }
            $colony->brokers()->sync($syncData);
        }

        return redirect()->route('admin.colonies.show', $colony)->with('success', "Colony '{$colony->name}' created successfully.");
    }

    /**
     * Show the full detail of the specified colony (Admin view)
     */
    public function show(Colony $colony)
    {
        $colony->load(['user', 'rooms', 'enquiries', 'activeBrokers']);
        $enquiries = $colony->enquiries()->latest()->take(10)->get();
        return view('admin.colonies.show', compact('colony', 'enquiries'));
    }

    /**
     * Show the form for editing the specified colony
     */
    public function edit(Colony $colony)
    {
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $users = User::whereIn('role', ['admin', 'broker', 'owner'])
            ->orderBy('name')
            ->limit(50)
            ->get();
        $amenityOptions = RoomOption::where('group', 'colony_amenity')->active()->orderBy('sort_order')->get();
        $availableBrokers = User::where('role', 'broker')->orderBy('name')->get();
        $assignedBrokerIds = $colony->brokers()->pluck('users.id')->toArray();

        return view('admin.colonies.edit', compact('colony', 'cities', 'users', 'amenityOptions', 'availableBrokers', 'assignedBrokerIds'));
    }

    /**
     * Update the specified colony
     */
    public function update(Request $request, Colony $colony)
    {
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
        $validated['is_verified'] = $request->boolean('is_verified');
        $validated['gated_campus'] = $request->boolean('gated_campus', true);
        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');

        $colony->update($validated);

        if ($request->has('broker_ids')) {
            $syncData = [];
            foreach ((array)$request->input('broker_ids', []) as $bId) {
                $syncData[$bId] = [
                    'status' => 'active',
                    'designation' => $request->input("broker_designation.{$bId}", 'Authorized Channel Partner'),
                ];
            }
            $colony->brokers()->sync($syncData);
        } else {
            $colony->brokers()->detach();
        }

        return redirect()->route('admin.colonies.show', $colony)->with('success', "Colony '{$colony->name}' updated successfully.");
    }

    /**
     * Remove the specified colony (with property protection)
     */
    public function destroy(Colony $colony)
    {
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
     * Approve and verify a pending colony
     */
    public function approve(Colony $colony)
    {
        $colony->status = 'active';
        $colony->is_verified = true;
        $colony->save();

        return redirect()->back()->with('success', "Colony '{$colony->name}' has been verified and published live!");
    }

    /**
     * Check for potential duplicate colonies (AJAX endpoint)
     */
    public function checkDuplicate(Request $request)
    {
        $rawName = trim((string)$request->query('name', ''));
        if (strlen($rawName) < 3) {
            return response()->json(['found' => false, 'duplicates' => []]);
        }

        $cityId = $request->query('city_id');
        $cityName = trim((string)$request->query('city', ''));
        $excludeId = $request->query('exclude_id');

        // Clean common noise words
        $cleanName = preg_replace('/\b(colony|township|society|enclave|residency|city|phase|scheme|nagar|heights|plots)\b/i', '', $rawName);
        $cleanName = trim(preg_replace('/[^a-zA-Z0-9\s]/', '', $cleanName));

        $query = Colony::query()
            ->withCount('rooms')
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId));

        if ($cityId) {
            $query->where(function ($q) use ($cityId, $cityName) {
                $q->where('city_id', $cityId)
                  ->when($cityName, fn($sub) => $sub->orWhere('city', 'like', "%{$cityName}%"));
            });
        } elseif ($cityName) {
            $query->where('city', 'like', "%{$cityName}%");
        }

        $duplicates = $query->where(function ($q) use ($rawName, $cleanName) {
            $q->where('name', 'like', "%{$rawName}%");
            if (strlen($cleanName) >= 3) {
                $q->orWhere('name', 'like', "%{$cleanName}%");
            }
        })
        ->take(4)
        ->get(['id', 'slug', 'name', 'locality', 'city', 'status', 'is_verified']);

        return response()->json([
            'found' => $duplicates->isNotEmpty(),
            'count' => $duplicates->count(),
            'duplicates' => $duplicates->map(fn($d) => [
                'id' => $d->id,
                'name' => $d->name,
                'locality' => $d->locality ?? $d->city,
                'city' => $d->city,
                'status' => $d->status,
                'is_verified' => (bool)$d->is_verified,
                'properties_count' => $d->rooms_count,
                'url' => route('colonies.show', $d->slug ?: $d->id),
            ]),
        ]);
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Colony $colony)
    {
        $colony->is_featured = !$colony->is_featured;
        $colony->save();

        return redirect()->back()->with('success', "Colony '{$colony->name}' spotlight status updated.");
    }

    /**
     * View Leads / Inquiries
     */
    public function leads(Request $request, ?Colony $colony = null)
    {
        $query = ColonyEnquiry::with(['colony', 'user']);

        if ($colony) {
            $query->where('colony_id', $colony->id);
        } elseif ($request->filled('colony')) {
            $query->where('colony_id', $request->colony);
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

        $leads = $query->latest()->paginate(20)->withQueryString();
        $coloniesList = Colony::orderBy('name')->get();

        $stats = [
            'total' => ColonyEnquiry::count(),
            'new' => ColonyEnquiry::where('status', 'new')->count(),
            'site_visits' => ColonyEnquiry::where('status', 'site_visit_scheduled')->count(),
            'converted' => ColonyEnquiry::where('status', 'converted')->count(),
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
        $name = $enquiry->name;
        $enquiry->delete();

        return redirect()->back()->with('success', "Lead '{$name}' deleted successfully.");
    }

    /**
     * Export Leads to CSV for Telecalling
     */
    public function exportLeads(Request $request)
    {
        $query = ColonyEnquiry::with('colony');

        if ($request->filled('colony')) {
            $query->where('colony_id', $request->colony);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leads = $query->latest()->get();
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
     * Validation helper for Colony requests
     */
    protected function validateColonyRequest(Request $request, ?int $colonyId = null): array
    {
        return $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'city_id' => 'nullable|exists:cities,id',
            'name' => 'required|string|max:190',
            'slug' => 'nullable|string|max:190|unique:colonies,slug,' . ($colonyId ?: 'NULL'),
            'developer_name' => 'nullable|string|max:190',
            'developer_phone' => 'nullable|string|max:25',
            'developer_logo' => 'nullable|image|max:2048',
            'project_type' => 'required|in:plotted_development,built_houses,multistorey_apartments,mixed_township',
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
            'status' => 'required|in:draft,active,inactive,sold_out,pending_verification',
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
            'video_tour_url' => 'nullable|string|max:255',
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
}
