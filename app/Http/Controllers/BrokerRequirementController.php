<?php

namespace App\Http\Controllers;

use App\Models\BrokerRequirement;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrokerRequirementController extends Controller
{
    /**
     * Display a listing of client requirements in the broker network.
     */
    public function index(Request $request)
    {
        $broker = Auth::user();
        abort_unless($broker && $broker->role === 'broker', 403);

        $tab = $request->get('tab', 'all');
        $query = BrokerRequirement::with('user');

        if ($tab === 'my') {
            $query->where('user_id', $broker->id);
        } else {
            $query->where('status', 'open');
        }

        // Filter by City
        if ($city = trim((string) $request->get('city'))) {
            $query->where('city', 'like', "%{$city}%");
        }

        // Filter by Purpose (rent / buy)
        if ($purpose = $request->get('purpose')) {
            if (in_array($purpose, ['rent', 'buy'], true)) {
                $query->where('purpose', $purpose);
            }
        }

        // Filter by Property Type
        if ($propertyType = $request->get('property_type')) {
            $query->where('property_type', $propertyType);
        }

        // Keyword search (locality or description)
        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('locality', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('agency_name', 'like', "%{$search}%")
                         ->orWhere('name', 'like', "%{$search}%");
                  });
            });
        }

        $requirements = $query->latest()->paginate(15)->withQueryString();

        // Statistical counts for the quick tiles
        $stats = [
            'total_open' => BrokerRequirement::where('status', 'open')->count(),
            'my_total'   => BrokerRequirement::where('user_id', $broker->id)->count(),
            'my_active'  => BrokerRequirement::where('user_id', $broker->id)->where('status', 'open')->count(),
            'cities_count' => BrokerRequirement::where('status', 'open')->distinct('city')->count('city'),
        ];

        // Available active cities in requirements
        $availableCities = BrokerRequirement::where('status', 'open')
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city')
            ->filter()
            ->values();

        return view('broker.requirements.index', compact('requirements', 'stats', 'tab', 'availableCities'));
    }

    /**
     * Store a newly created buyer/tenant requirement.
     */
    public function store(Request $request)
    {
        $broker = Auth::user();
        abort_unless($broker && $broker->role === 'broker', 403);

        $validated = $request->validate([
            'purpose'             => 'required|in:rent,buy',
            'property_type'       => 'required|string|max:100',
            'city'                => 'required|string|max:100',
            'locality'            => 'required|string|max:255',
            'budget_min'          => 'nullable|numeric|min:0',
            'budget_max'          => 'required|numeric|min:1',
            'tenant_type'         => 'nullable|string|max:100',
            'possession_timeline' => 'required|in:immediate,within_15_days,within_month,flexible',
            'commission_split'    => 'required|in:50_50,standard,negotiable',
            'description'         => 'nullable|string|max:1000',
            'phone'               => 'nullable|string|max:20',
            'whatsapp'            => 'nullable|string|max:20',
        ]);

        $validated['user_id'] = $broker->id;
        $validated['status'] = 'open';
        $validated['phone'] = $validated['phone'] ?: $broker->phone;
        $validated['whatsapp'] = $validated['whatsapp'] ?: ($broker->phone ?: $validated['phone']);
        $validated['expires_at'] = now()->addDays(30);

        BrokerRequirement::create($validated);

        return redirect()->route('agent.requirements.index', ['tab' => 'my'])
            ->with('success', 'Client requirement posted to B2B Broker Network! Other brokers can now connect with matching properties.');
    }

    /**
     * Update the status of the requirement (e.g. mark fulfilled / closed).
     */
    public function updateStatus(Request $request, BrokerRequirement $requirement)
    {
        $broker = Auth::user();
        abort_unless($broker && $broker->id === $requirement->user_id, 403);

        $validated = $request->validate([
            'status' => 'required|in:open,fulfilled,closed',
        ]);

        $requirement->update(['status' => $validated['status']]);

        $msg = $validated['status'] === 'fulfilled'
            ? 'Requirement marked as Closed / Fulfilled! Congratulations on the deal.'
            : 'Requirement status updated.';

        return back()->with('success', $msg);
    }

    /**
     * Remove the requirement.
     */
    public function destroy(BrokerRequirement $requirement)
    {
        $broker = Auth::user();
        abort_unless($broker && $broker->id === $requirement->user_id, 403);

        $requirement->delete();

        return back()->with('success', 'Requirement deleted successfully.');
    }
}
