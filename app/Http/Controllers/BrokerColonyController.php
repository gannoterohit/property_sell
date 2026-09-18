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
    /**
     * List all colonies managed by this broker
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('agent.dashboard')->with('error', 'Colonies module is currently inactive.');
        }

        $broker = Auth::user();

        // Show colonies the broker owns OR is assigned to as a channel partner
        $colonies = Colony::where(function ($q) use ($broker) {
                $q->where('user_id', $broker->id)
                  ->orWhereHas('brokers', fn ($bq) => $bq->where('user_id', $broker->id)->where('is_active', true));
            })
            ->withCount(['rooms', 'enquiries'])
            ->latest()
            ->paginate(10);

        $assignedColonyIds = $broker->assignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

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
            $gallery = [];
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('colonies/gallery', 'public');
            }
            $validated['gallery_images'] = $gallery;
        }

        // Upload Floor Plan Images
        if ($request->hasFile('floor_plan_images')) {
            $floorPlans = [];
            foreach ($request->file('floor_plan_images') as $file) {
                $floorPlans[] = $file->store('colonies/floorplans', 'public');
            }
            $validated['floor_plan_images'] = $floorPlans;
        }

        // Process Unit Configurations
        $validated['unit_configurations'] = $this->processUnitConfigurations($request);

        // Process Highlights & Amenities
        $validated['highlights'] = $this->cleanArrayInput($request->input('highlights'));
        $validated['amenities'] = $this->cleanArrayInput($request->input('amenities'));

        $validated['user_id'] = Auth::id();
        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');
        $validated['status'] = $request->input('status', 'active');

        $colony = Colony::create($validated);

        return redirect()->route('agent.colonies.edit', $colony)->with('success', "Colony '{$colony->name}' created successfully and is now live!");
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

        // Gallery Images management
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

        // Floor Plan Images management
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

        $validated['rera_approved'] = $request->boolean('rera_approved');
        $validated['tncp_approved'] = $request->boolean('tncp_approved');
        $validated['bank_approved'] = $request->boolean('bank_approved');
        $validated['approved_banks'] = $request->input('approved_banks');

        $colony->update($validated);

        return redirect()->route('agent.colonies.edit', $colony)->with('success', "Colony '{$colony->name}' updated successfully.");
    }

    /**
     * Delete broker's colony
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
        $assignedColonyIds = $broker->assignedColonies()->pluck('colonies.id');
        $ownedColonyIds    = Colony::where('user_id', $broker->id)->pluck('id');
        $allColonyIds      = $ownedColonyIds->merge($assignedColonyIds)->unique();

        $query = ColonyEnquiry::whereIn('colony_id', $allColonyIds)->with('colony');

        // If broker is a channel partner (not owner), only show leads assigned to them
        if (!$broker->assignedColonies()->isEmpty()) {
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
        $assignedColonyIds = $broker->assignedColonies()->pluck('colonies.id');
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
            'slug' => 'nullable|string|max:190|unique:colonies,slug,' . ($colonyId ?: 'NULL'),
            'developer_name' => 'nullable|string|max:190',
            'project_type' => 'required|in:plotted_development,built_houses,multistorey_apartments,mixed_township',
            'tagline' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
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
