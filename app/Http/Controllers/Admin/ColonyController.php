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
    /**
     * Display a listing of colonies / townships
     */
    public function index(Request $request)
    {
        $query = Colony::query()
            ->with(['user'])
            ->withCount(['rooms', 'enquiries']);

        // Filter: Search
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('developer_name', 'like', "%{$term}%")
                  ->orWhere('city', 'like', "%{$term}%")
                  ->orWhere('address', 'like', "%{$term}%");
            });
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: Project Type
        if ($request->filled('project_type')) {
            $query->where('project_type', $request->project_type);
        }

        // Filter: City
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $colonies = $query->latest()->paginate(15)->withQueryString();
        $cities = City::where('is_active', true)->orderBy('name')->get();

        $stats = [
            'total' => Colony::count(),
            'active' => Colony::where('status', 'active')->count(),
            'featured' => Colony::where('is_featured', true)->count(),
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

        // Upload Cover Image
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('colonies/covers', 'public');
        }

        // Upload Master Layout Image (Naksha)
        if ($request->hasFile('master_layout_image')) {
            $validated['master_layout_image'] = $request->file('master_layout_image')->store('colonies/layouts', 'public');
        }

        // Upload Developer Logo
        if ($request->hasFile('developer_logo')) {
            $validated['developer_logo'] = $request->file('developer_logo')->store('colonies/logos', 'public');
        }

        // Upload Brochure PDF
        if ($request->hasFile('brochure_file')) {
            $validated['brochure_file'] = $request->file('brochure_file')->store('colonies/brochures', 'public');
        }

        // Upload Gallery Images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $file) {
                $galleryPaths[] = $file->store('colonies/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        // Upload Floor Plan Images
        if ($request->hasFile('floor_plan_images')) {
            $floorPlanPaths = [];
            foreach ($request->file('floor_plan_images') as $file) {
                $floorPlanPaths[] = $file->store('colonies/floorplans', 'public');
            }
            $validated['floor_plan_images'] = $floorPlanPaths;
        }

        // Process Unit Configurations from dynamic table
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights & Amenities
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));
        $validated['specifications'] = $this->cleanKeyValueInput($request->input('specifications'));

        // Assign current user if not provided
        if (empty($validated['user_id'])) {
            $validated['user_id'] = Auth::id();
        }

        $validated['is_featured'] = $request->boolean('is_featured');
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

        // Upload Cover Image
        if ($request->hasFile('cover_image')) {
            if ($colony->cover_image) {
                Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->cover_image, '/')));
            }
            $validated['cover_image'] = $request->file('cover_image')->store('colonies/covers', 'public');
        }

        // Upload Master Layout Image (Naksha)
        if ($request->hasFile('master_layout_image')) {
            if ($colony->master_layout_image) {
                Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->master_layout_image, '/')));
            }
            $validated['master_layout_image'] = $request->file('master_layout_image')->store('colonies/layouts', 'public');
        }

        // Upload Developer Logo
        if ($request->hasFile('developer_logo')) {
            if ($colony->developer_logo) {
                Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->developer_logo, '/')));
            }
            $validated['developer_logo'] = $request->file('developer_logo')->store('colonies/logos', 'public');
        }

        // Upload Brochure PDF
        if ($request->hasFile('brochure_file')) {
            if ($colony->brochure_file) {
                Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->brochure_file, '/')));
            }
            $validated['brochure_file'] = $request->file('brochure_file')->store('colonies/brochures', 'public');
        }

        // Upload New Gallery Images (append to existing)
        $existingGallery = is_array($colony->gallery_images) ? $colony->gallery_images : [];
        if ($request->filled('remove_gallery_images')) {
            $toRemove = (array) $request->input('remove_gallery_images');
            $existingGallery = array_values(array_filter($existingGallery, function ($img) use ($toRemove) {
                if (in_array($img, $toRemove, true)) {
                    Storage::disk('public')->delete(str_replace('storage/', '', ltrim($img, '/')));
                    return false;
                }
                return true;
            }));
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $existingGallery[] = $file->store('colonies/gallery', 'public');
            }
        }
        $validated['gallery_images'] = $existingGallery;

        // Upload New Floor Plan Images
        $existingFloorPlans = is_array($colony->floor_plan_images) ? $colony->floor_plan_images : [];
        if ($request->filled('remove_floor_plan_images')) {
            $toRemovePlans = (array) $request->input('remove_floor_plan_images');
            $existingFloorPlans = array_values(array_filter($existingFloorPlans, function ($img) use ($toRemovePlans) {
                if (in_array($img, $toRemovePlans, true)) {
                    Storage::disk('public')->delete(str_replace('storage/', '', ltrim($img, '/')));
                    return false;
                }
                return true;
            }));
        }
        if ($request->hasFile('floor_plan_images')) {
            foreach ($request->file('floor_plan_images') as $file) {
                $existingFloorPlans[] = $file->store('colonies/floorplans', 'public');
            }
        }
        $validated['floor_plan_images'] = $existingFloorPlans;

        // Process Unit Configurations
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights & Amenities
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));
        $validated['specifications'] = $this->cleanKeyValueInput($request->input('specifications'));

        $validated['is_featured'] = $request->boolean('is_featured');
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
     * Remove the specified colony
     */
    public function destroy(Colony $colony)
    {
        $name = $colony->name;

        // Delete all associated files
        if ($colony->cover_image) {
            Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->cover_image, '/')));
        }
        if ($colony->master_layout_image) {
            Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->master_layout_image, '/')));
        }
        if ($colony->developer_logo) {
            Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->developer_logo, '/')));
        }
        if ($colony->brochure_file) {
            Storage::disk('public')->delete(str_replace('storage/', '', ltrim($colony->brochure_file, '/')));
        }
        if (is_array($colony->gallery_images)) {
            foreach ($colony->gallery_images as $img) {
                Storage::disk('public')->delete(str_replace('storage/', '', ltrim($img, '/')));
            }
        }
        if (is_array($colony->floor_plan_images)) {
            foreach ($colony->floor_plan_images as $img) {
                Storage::disk('public')->delete(str_replace('storage/', '', ltrim($img, '/')));
            }
        }

        $colony->delete();

        return redirect()->route('admin.colonies.index')->with('success', "Colony '{$name}' deleted successfully.");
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
            'name' => 'required|string|max:190',
            'slug' => 'nullable|string|max:190|unique:colonies,slug,' . ($colonyId ?: 'NULL'),
            'developer_name' => 'nullable|string|max:190',
            'developer_phone' => 'nullable|string|max:25',
            'developer_logo' => 'nullable|image|max:2048',
            'project_type' => 'required|in:plotted_development,built_houses,multistorey_apartments,mixed_township',
            'tagline' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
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
            'launch_year' => 'nullable|integer|min:1990|max:2035',
            'possession_date' => 'nullable|string|max:100',
            'status' => 'required|in:draft,active,inactive,sold_out',
            'is_featured' => 'nullable|boolean',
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
}
