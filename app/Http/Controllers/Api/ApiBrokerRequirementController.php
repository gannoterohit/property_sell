<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\RoomResource;
use App\Models\BrokerRequirement;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApiBrokerRequirementController extends BaseApiController
{
    /**
     * List broker network requirements
     */
    public function index(Request $request)
    {
        $broker = Auth::user();

        $tab = $request->get('tab', 'all');
        $query = BrokerRequirement::with(['user:id,name,agency_name,avatar,phone,city,broker_license,is_featured_agency,broker_rating']);

        if ($tab === 'my') {
            $query->where('user_id', $broker->id);
        } else {
            $query->where('status', 'open');
        }

        if ($city = trim((string) $request->get('city'))) {
            $query->where('city', 'like', "%{$city}%");
        }

        if ($purpose = $request->get('purpose')) {
            if (in_array($purpose, ['rent', 'buy'], true)) {
                $query->where('purpose', $purpose);
            }
        }

        if ($propertyType = $request->get('property_type')) {
            $query->where('property_type', $propertyType);
        }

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

        $requirements = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 15))));

        $stats = [
            'total_open'   => BrokerRequirement::where('status', 'open')->count(),
            'my_total'     => BrokerRequirement::where('user_id', $broker->id)->count(),
            'my_active'    => BrokerRequirement::where('user_id', $broker->id)->where('status', 'open')->count(),
            'cities_count' => BrokerRequirement::where('status', 'open')->distinct('city')->count('city'),
        ];

        $availableCities = BrokerRequirement::where('status', 'open')
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city')
            ->filter()
            ->values();

        return $this->sendSuccess([
            'requirements'     => $requirements,
            'stats'            => $stats,
            'available_cities' => $availableCities,
            'tab'              => $tab,
        ]);
    }

    /**
     * Post a new client requirement to the broker network
     */
    public function store(Request $request)
    {
        $broker = Auth::user();

        $validator = Validator::make($request->all(), [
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

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $data = $validator->validated();
        $data['user_id']    = $broker->id;
        $data['status']     = 'open';
        $data['phone']      = $data['phone'] ?: $broker->phone;
        $data['whatsapp']   = $data['whatsapp'] ?: ($broker->phone ?: $data['phone']);
        $data['expires_at'] = now()->addDays(30);

        $requirement = BrokerRequirement::create($data);

        return $this->sendSuccess($requirement, 'Client requirement posted successfully to Broker Network.');
    }

    /**
     * Update requirement status (open, fulfilled, closed)
     */
    public function updateStatus(Request $request, $id)
    {
        $broker = Auth::user();
        $requirement = BrokerRequirement::where('id', $id)->where('user_id', $broker->id)->first();

        if (!$requirement) {
            return $this->sendError('Requirement not found or unauthorized.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:open,fulfilled,closed',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        $requirement->update(['status' => $request->status]);

        return $this->sendSuccess($requirement, 'Requirement status updated successfully.');
    }

    /**
     * Delete requirement
     */
    public function destroy($id)
    {
        $broker = Auth::user();
        $requirement = BrokerRequirement::where('id', $id)->where('user_id', $broker->id)->first();

        if (!$requirement) {
            return $this->sendError('Requirement not found or unauthorized.', [], 404);
        }

        $requirement->delete();

        return $this->sendSuccess([], 'Requirement deleted successfully.');
    }

    /**
     * Find matching properties for this requirement
     */
    public function matches($id)
    {
        $requirement = BrokerRequirement::findOrFail($id);

        $query = Room::query()->publicVisible();

        // City match
        $query->where('city', 'like', "%{$requirement->city}%");

        // Purpose match
        if ($requirement->purpose === 'buy') {
            $query->where('purpose', 'sell');
            if ($requirement->budget_max) {
                $query->where('price', '<=', $requirement->budget_max);
            }
            if ($requirement->budget_min) {
                $query->where('price', '>=', $requirement->budget_min);
            }
        } else {
            $query->where('purpose', 'rent');
            if ($requirement->budget_max) {
                $query->where('rent', '<=', $requirement->budget_max);
            }
            if ($requirement->budget_min) {
                $query->where('rent', '>=', $requirement->budget_min);
            }
        }

        $matches = $query->with(['owner', 'broker', 'propertyType', 'propertyCategory'])
            ->latest()
            ->take(20)
            ->get();

        return $this->sendSuccess([
            'requirement' => $requirement,
            'matches'     => RoomResource::collection($matches),
            'count'       => $matches->count(),
        ]);
    }
}
