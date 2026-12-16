<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ColonyResource;
use App\Http\Resources\RoomResource;
use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ApiColonyController extends BaseApiController
{
    /**
     * List active colonies / townships with filters (Public)
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $query = Colony::query()->active()->withCount(['rooms', 'enquiries']);

        // City filter
        if ($request->filled('city')) {
            $query->forCity($request->city);
        }

        // Project Type filter
        if ($request->filled('project_type')) {
            $query->forType($request->project_type);
        }

        // Keyword Search
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('developer_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('landmark', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Price Filters
        if ($request->filled('min_price')) {
            $query->where('price_starting_from', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_starting_from', '<=', (float) $request->max_price);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price_starting_from', 'asc');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(price_max, price_starting_from) DESC');
                break;
            case 'popular':
                $query->orderByDesc('views_count');
                break;
            default:
                $query->orderByDesc('is_featured')->latest();
                break;
        }

        $colonies = $query->paginate(max(1, min(50, $request->integer('limit', 12))));

        $availableCities = Colony::active()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->pluck('city')
            ->sort()
            ->values();

        $featuredColonies = Colony::active()->featured()->take(6)->get();

        $projectTypes = app(\App\Services\ColonyManagementService::class)->getProjectTypesList();

        return $this->sendSuccess([
            'colonies'          => ColonyResource::collection($colonies),
            'pagination'        => [
                'total'        => $colonies->total(),
                'per_page'     => $colonies->perPage(),
                'current_page' => $colonies->currentPage(),
                'last_page'    => $colonies->lastPage(),
            ],
            'available_cities'  => $availableCities,
            'featured_colonies' => ColonyResource::collection($featuredColonies),
            'project_types'     => $projectTypes,
        ]);
    }

    /**
     * Get single colony details by slug or id
     */
    public function show(Request $request, $slugOrId)
    {
        if (!Setting::isColoniesEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }

        $query = Colony::where(fn ($q) => $q->where('id', $slugOrId)->orWhere('slug', $slugOrId))
            ->withCount(['rooms', 'enquiries']);
        if (Setting::isBrokerModuleEnabled()) {
            $query->with('activeBrokers');
        }
        $colony = $query->first();

        if (!$colony) {
            return $this->sendError('Colony not found.', [], 404);
        }

        $user = $request->user('sanctum');
        $isAdmin = $user && $user->role === 'admin';
        $isOwner = $user && ($user->id === $colony->user_id);

        if ($colony->status !== 'active' && !$isAdmin && !$isOwner) {
            return $this->sendError('This colony is not currently active.', [], 404);
        }

        $colony->increment('views_count');

        // Properties listed inside this society
        $societyRooms = Room::query()
            ->where('colony_id', $colony->id)
            ->publicVisible()
            ->with(['propertyType', 'propertyCategory', 'owner', 'broker'])
            ->latest()
            ->take(12)
            ->get();

        // Similar colonies in same city or project type
        $similarColonies = Colony::active()
            ->where('id', '!=', $colony->id)
            ->where(function ($q) use ($colony) {
                $q->where('city', $colony->city)
                  ->orWhere('project_type', $colony->project_type);
            })
            ->take(4)
            ->get();

        return $this->sendSuccess([
            'colony'           => new ColonyResource($colony),
            'society_rooms'    => RoomResource::collection($societyRooms),
            'rent_rooms'       => RoomResource::collection($societyRooms->where('purpose', 'rent')->values()),
            'sell_rooms'       => RoomResource::collection($societyRooms->where('purpose', 'sell')->values()),
            'similar_colonies' => ColonyResource::collection($similarColonies),
        ]);
    }

    /**
     * Submit an enquiry or lead for a colony
     */
    public function enquire(Request $request, $id)
    {
        if (!Setting::isColoniesEnabled()) {
            return $this->sendError('Colonies module is currently inactive.', [], 404);
        }
        if ($request->filled('broker_id') && !Setting::isBrokerModuleEnabled()) {
            return $this->sendError('Broker enquiries are currently unavailable.', [], 503);
        }

        $colony = Colony::find($id);
        if (!$colony) {
            return $this->sendError('Colony not found.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'           => 'required|string|max:100',
            'phone'          => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email'          => 'nullable|email|max:150',
            'intent'         => 'nullable|string|in:brochure,site_visit,callback,price_quote',
            'preferred_unit' => 'nullable|string|max:150',
            'broker_id'      => 'nullable|integer|exists:users,id',
            'message'        => 'nullable|string|max:500',
        ], [
            'phone.regex'    => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $validated = $validator->validated();

        $selectedBroker = null;
        if (!empty($validated['broker_id'])) {
            $selectedBroker = User::find($validated['broker_id']);
        }

        $enquiry = ColonyEnquiry::create([
            'colony_id'      => $colony->id,
            'broker_id'      => $selectedBroker?->id,
            'user_id'        => Auth::guard('sanctum')->id(),
            'name'           => $validated['name'],
            'phone'          => $validated['phone'],
            'email'          => $validated['email'] ?? null,
            'intent'         => $validated['intent'] ?? 'brochure',
            'preferred_unit' => $validated['preferred_unit'] ?? null,
            'message'        => $validated['message'] ?? null,
            'source'         => 'mobile_api',
            'ip_address'     => $request->ip(),
            'user_agent'     => substr((string) $request->userAgent(), 0, 500),
        ]);

        $colony->increment('leads_count');

        try {
            \App\Services\NotificationService::notifyColonyLeadReceived($colony, $enquiry);
        } catch (\Throwable $ex) {
            report($ex);
        }

        // Build WhatsApp direct message link
        $whatsappMsg = "Namaste, I am interested in {$colony->name}";
        if (!empty($validated['preferred_unit'])) {
            $whatsappMsg .= " ({$validated['preferred_unit']})";
        }
        $whatsappMsg .= ". My name is {$validated['name']} ({$validated['phone']}). Please share the details/brochure.";

        $targetNumber = ($selectedBroker && $selectedBroker->phone)
            ? $selectedBroker->phone
            : ($colony->developer_whatsapp ?: ($colony->developer_phone ?: ($colony->contact_whatsapp ?: ($colony->contact_phone ?: '919876543210'))));

        $contactPhone = preg_replace('/[^0-9]/', '', (string)$targetNumber);
        if (!str_starts_with($contactPhone, '91') && strlen($contactPhone) === 10) {
            $contactPhone = '91' . $contactPhone;
        }

        $whatsappUrl = 'https://wa.me/' . $contactPhone . '?text=' . rawurlencode($whatsappMsg);

        $brochureUrl = $colony->brochure_file
            ? (str_starts_with($colony->brochure_file, 'http') ? $colony->brochure_file : Storage::disk('public')->url($colony->brochure_file))
            : null;

        return $this->sendSuccess([
            'enquiry_id'   => $enquiry->id,
            'whatsapp_url' => $whatsappUrl,
            'brochure_url' => $brochureUrl,
        ], 'Thank you! Your enquiry has been submitted. Our team will contact you shortly.');
    }

    /**
     * Download or retrieve brochure URL for a colony
     */
    public function downloadBrochure($id)
    {
        $colony = Colony::find($id);
        if (!$colony || !$colony->brochure_file) {
            return $this->sendError('Brochure not available for this colony.', [], 404);
        }

        $brochureUrl = str_starts_with($colony->brochure_file, 'http')
            ? $colony->brochure_file
            : Storage::disk('public')->url($colony->brochure_file);

        return $this->sendSuccess([
            'brochure_url' => $brochureUrl,
            'filename'     => basename($colony->brochure_file),
        ], 'Brochure URL fetched successfully.');
    }

    /**
     * Get paginated properties inside a colony for mobile app.
     */
    public function properties(Request $request, $slugOrId)
    {
        $colony = Colony::where(fn ($q) => $q->where('id', $slugOrId)->orWhere('slug', $slugOrId))->first();
        if (!$colony) {
            return $this->sendError('Colony not found.', [], 404);
        }

        $query = Room::query()
            ->where('colony_id', $colony->id)
            ->publicVisible()
            ->with(['propertyType', 'propertyCategory', 'owner', 'broker']);

        if ($request->filled('purpose')) {
            $query->where('purpose', $request->purpose);
        }

        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', $request->property_type_id);
        }

        $properties = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 12))));

        return $this->sendSuccess([
            'properties' => RoomResource::collection($properties),
            'pagination' => [
                'total'        => $properties->total(),
                'per_page'     => $properties->perPage(),
                'current_page' => $properties->currentPage(),
                'last_page'    => $properties->lastPage(),
            ],
        ]);
    }

    /**
     * Fetch colonies by city for mobile dropdowns.
     */
    public function byCity(Request $request)
    {
        $city = $request->query('city');
        $cityId = $request->query('city_id');

        $colonies = app(\App\Services\ColonyManagementService::class)->getColoniesForCity($city, $cityId ? (int)$cityId : null);

        return $this->sendSuccess([
            'colonies' => $colonies,
        ]);
    }
}
