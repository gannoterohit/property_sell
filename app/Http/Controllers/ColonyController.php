<?php

namespace App\Http\Controllers;

use App\Models\Colony;
use App\Models\ColonyEnquiry;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ColonyController extends Controller
{
    /**
     * Browse all colonies / townships
     */
    public function index(Request $request)
    {
        if (!Setting::isColoniesEnabled()) {
            return redirect()->route('home');
        }

        $query = Colony::query()->active();

        // City filter
        if ($request->filled('city')) {
            $query->forCity($request->city);
        }

        // Project Type filter
        if ($request->filled('project_type')) {
            $query->forType($request->project_type);
        }

        // Search by keyword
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

        // Budget filters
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

        $colonies = $query->paginate(12)->withQueryString();

        // Get distinct cities with colonies for filter tabs/dropdown
        $availableCities = Colony::active()->distinct()->whereNotNull('city')->pluck('city')->sort()->values();

        // Featured colonies for spotlight carousel if available
        $featuredColonies = Colony::active()->featured()->take(6)->get();

        // Dynamically compute popular localities from active colonies
        $selectedCity = $request->get('city', session('user_city'));
        $popularLocalities = Colony::active()
            ->when($selectedCity, fn($q) => $q->where('city', $selectedCity))
            ->whereNotNull('locality')
            ->where('locality', '!=', '')
            ->distinct()
            ->pluck('locality')
            ->filter()
            ->values();

        // If localities in DB are sparse, supplement with prominent landmarks from active colonies
        if ($popularLocalities->count() < 5) {
            $colonyLandmarks = Colony::active()
                ->when($selectedCity, fn($q) => $q->where('city', $selectedCity))
                ->whereNotNull('landmark')
                ->where('landmark', '!=', '')
                ->distinct()
                ->pluck('landmark')
                ->map(fn($lm) => trim(explode('&', explode(',', $lm)[0])[0]))
                ->filter()
                ->values();

            $popularLocalities = $popularLocalities->concat($colonyLandmarks)->unique()->take(6)->values();
        }

        // System contact info for site visits
        $supportPhone = Setting::get('contact_phone', config('app.support_phone', '9826011223'));
        $supportWhatsapp = Setting::get('whatsapp_number', $supportPhone);

        return view('colonies.index', compact('colonies', 'availableCities', 'featuredColonies', 'popularLocalities', 'supportPhone', 'supportWhatsapp'));
    }

    /**
     * Display a specific colony / township showcase page
     */
    public function show(string $slug)
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';

        if (!Setting::isColoniesEnabled() && !$isAdmin) {
            abort(404, 'Colonies module is currently inactive.');
        }

        $colony = Colony::where('slug', $slug)->firstOrFail();

        // If inactive, only allow preview if owner or admin
        if ($colony->status !== 'active') {
            $isOwner = $user && $user->id === $colony->user_id;

            if (!$isAdmin && !$isOwner) {
                abort(404, 'Colony is not available.');
            }
        }

        // Increment view count
        $colony->increment('views_count');

        // Fetch resale and rental properties listed inside this colony
        $societyRooms = Room::query()
            ->where('colony_id', $colony->id)
            ->publicVisible()
            ->with(['propertyType', 'propertyCategory', 'roomTypeOption', 'furnishingOption', 'owner', 'broker'])
            ->latest()
            ->take(24)
            ->get();

        $rentRooms = $societyRooms->where('purpose', 'rent')->values();
        $sellRooms = $societyRooms->where('purpose', 'sell')->values();
        $societyRoomsCount = Room::where('colony_id', $colony->id)->publicVisible()->count();

        if (Setting::isBrokerModuleEnabled()) {
            $colony->load(['activeBrokers' => function ($q) {
                $q->select('users.id', 'users.name', 'users.agency_name', 'users.avatar', 'users.phone', 'users.city', 'users.broker_license', 'users.is_featured_agency', 'users.broker_rating', 'users.broker_reviews_count');
            }]);
        }

        // Similar colonies nearby or in same city
        $colonyCityName = is_string($colony->city) ? $colony->city : ($colony->cityRelation?->name ?? $colony->city?->name);
        $similarColonies = Colony::active()
            ->where('id', '!=', $colony->id)
            ->where(function ($q) use ($colony, $colonyCityName) {
                if ($colonyCityName) {
                    $q->where('city', $colonyCityName);
                }
                $q->orWhere('project_type', $colony->project_type);
            })
            ->take(4)
            ->get();

        return view('colonies.show', compact('colony', 'societyRooms', 'rentRooms', 'sellRooms', 'societyRoomsCount', 'similarColonies'));
    }

    /**
     * Handle lead enquiry / brochure request
     */
    public function enquire(Request $request, Colony $colony)
    {
        if (!\App\Models\Setting::isPropertyEnquiryEnabled()) {
            abort(503, 'Property enquiries are currently disabled.');
        }
        if ($request->filled('broker_id') && !Setting::isBrokerModuleEnabled()) {
            abort(503, 'Broker enquiries are currently unavailable.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'intent' => 'nullable|string|max:50',
            'preferred_unit' => 'nullable|string|max:150',
            'broker_id' => 'nullable|integer|exists:users,id',
            'message' => 'nullable|string|max:500',
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $selectedBroker = null;
        if (!empty($validated['broker_id'])) {
            $selectedBroker = \App\Models\User::find($validated['broker_id']);
        }

        $enquiry = ColonyEnquiry::create([
            'colony_id' => $colony->id,
            'broker_id' => $selectedBroker?->id,
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'intent' => $validated['intent'] ?? 'brochure',
            'preferred_unit' => $validated['preferred_unit'] ?? null,
            'message' => $validated['message'] ?? null,
            'source' => $request->header('referer') ? 'website_showcase' : 'direct',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string)$request->userAgent(), 0, 500),
        ]);

        $colony->increment('leads_count');

        // Notify Broker and Admin of the new lead
        \App\Services\NotificationService::notifyColonyLeadReceived($colony, $enquiry);

        // Generate WhatsApp link for instant contact (Broker or Colonizer)
        $whatsappMsg = "Namaste, I am interested in {$colony->name}";
        if (!empty($validated['preferred_unit'])) {
            $whatsappMsg .= " ({$validated['preferred_unit']})";
        }
        $whatsappMsg .= ". My name is {$validated['name']} ({$validated['phone']}). Please share the details/brochure.";

        $targetNumber = ($selectedBroker && $selectedBroker->phone)
            ? $selectedBroker->phone
            : ($colony->developer_whatsapp ?: ($colony->developer_phone ?: ($colony->contact_whatsapp ?: ($colony->contact_phone ?: config('app.support_phone', '919876543210')))));

        $contactPhone = preg_replace('/[^0-9]/', '', $targetNumber);
        if (!str_starts_with($contactPhone, '91') && strlen($contactPhone) === 10) {
            $contactPhone = '91' . $contactPhone;
        }

        $whatsappUrl = 'https://wa.me/' . $contactPhone . '?text=' . rawurlencode($whatsappMsg);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been submitted. Our team will contact you shortly.',
                'whatsapp_url' => $whatsappUrl,
                'brochure_url' => $colony->brochure_url,
            ]);
        }

        return redirect()->back()->with('success', 'Your enquiry has been received! We will reach out to you shortly.');
    }

    /**
     * Download or view the official PDF brochure
     */
    public function downloadBrochure(Colony $colony)
    {
        if ($colony->brochure_file) {
            $filePath = str_replace('storage/', '', ltrim($colony->brochure_file, '/'));
            if (Storage::disk('public')->exists($filePath)) {
                return response()->download(Storage::disk('public')->path($filePath), $colony->slug . '-brochure.pdf');
            }
        }

        if ($colony->brochure_url) {
            return redirect()->away($colony->brochure_url);
        }

        return redirect()->route('colonies.show', $colony->slug)->with('error', 'Brochure is not currently available for this colony.');
    }

    /**
     * Dynamic AJAX endpoint to fetch colonies by city for property creation & filters.
     */
    public function coloniesByCity(Request $request)
    {
        $city = $request->query('city');
        $cityId = $request->query('city_id');

        $colonies = app(\App\Services\ColonyManagementService::class)->getColoniesForCity($city, $cityId ? (int)$cityId : null);

        return response()->json([
            'success' => true,
            'colonies' => $colonies,
        ]);
    }
}
