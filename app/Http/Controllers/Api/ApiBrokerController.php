<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\BrokerListingCredit;
use App\Models\BrokerPayment;
use App\Models\BrokerTransaction;
use App\Models\Enquiry;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApiBrokerController extends BaseApiController
{
    public function dashboard()
    {
        $broker = Auth::user();

        if (!$broker->isBrokerApproved()) {
            return $this->sendSuccess([
                'pending_approval' => true,
                'message' => 'Your broker account must be approved and active.',
            ], 'Pending approval');
        }

        $stats = [
            'total_properties'    => Room::where('broker_id', $broker->id)->count(),
            'active_properties'   => Room::where('broker_id', $broker->id)->where('status', 'active')->where('listing_status', 'approved')->count(),
            'pending_properties'  => Room::where('broker_id', $broker->id)->where('listing_status', 'pending')->count(),
            'rejected_properties' => Room::where('broker_id', $broker->id)->where('listing_status', 'rejected')->count(),
            'expired_properties'  => Room::where('broker_id', $broker->id)->where('expires_at', '<', now())->count(),
            'featured_properties' => Room::where('broker_id', $broker->id)->where('is_featured', true)->count(),
        ];

        $wallet = $broker->brokerWallet;
        $credits = BrokerListingCredit::where('broker_id', $broker->id)
            ->where('credits_remaining', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get();

        $recentProperties = Room::where('broker_id', $broker->id)
            ->with('rejectionReasons')
            ->latest()
            ->limit(5)
            ->get()
            ->each(fn (Room $room) => $room->makeHidden(['colony_id']));
        $recentTransactions = BrokerTransaction::where('broker_id', $broker->id)->latest()->limit(5)->get();
        $recentPayments = BrokerPayment::where('broker_id', $broker->id)->latest()->limit(5)->get();

        return $this->sendSuccess([
            'stats'               => $stats,
            'wallet'              => $wallet,
            'credits'             => $credits,
            'recent_properties'   => $recentProperties,
            'recent_transactions' => $recentTransactions,
            'recent_payments'     => $recentPayments,
        ]);
    }

    public function pending()
    {
        return $this->sendSuccess([
            'pending_approval' => ! Auth::user()->isBrokerApproved(),
            'broker' => Auth::user(),
        ], 'Broker approval status fetched successfully.');
    }

    /**
     * List broker's properties.
     * Supports: ?status=, ?listing_status=, ?purpose=rent|sell
     * (Matches web BrokerDashboardController@properties)
     */
    public function properties(Request $request)
    {
        $broker = Auth::user();
        $query = Room::where('broker_id', $broker->id)->with('rejectionReasons');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($listingStatus = $request->get('listing_status')) {
            $query->where('listing_status', $listingStatus);
        }
        // Purpose filter (rent / sell) — added to match web
        if ($purpose = $request->get('purpose')) {
            if (in_array($purpose, ['rent', 'sell'], true)) {
                $query->where('purpose', $purpose);
            }
        }
        $properties = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 20))));
        $properties->getCollection()->each(fn (Room $room) => $room->makeHidden(['colony_id']));

        $baseQ = Room::where('broker_id', $broker->id);
        $roomCounts = [
            'all'      => (clone $baseQ)->count(),
            'active'   => (clone $baseQ)->where('status', 'active')->where('listing_status', 'approved')->count(),
            'pending'  => (clone $baseQ)->where('listing_status', 'pending')->count(),
            'rejected' => (clone $baseQ)->where('listing_status', 'rejected')->count(),
            'booked'   => (clone $baseQ)->where('status', 'booked')->count(),
            'expired'  => (clone $baseQ)->where('expires_at', '<', now())->count(),
        ];

        return $this->sendSuccess([
            'properties' => $properties,
            'counts'     => $roomCounts,
        ]);
    }

    /**
     * List broker's enquiries / leads.
     * Supports: ?status= (unlocked filter), ?lead_status=, ?search=, ?view=pipeline
     * Returns: status_counts breakdown (matches web BrokerDashboardController@enquiries)
     */
    public function enquiries(Request $request)
    {
        $broker = Auth::user();
        $search = trim((string) $request->get('search', ''));

        $baseQueryFn = function () use ($broker, $search) {
            $q = Enquiry::whereHas('room', function ($rq) use ($broker) {
                $rq->where('broker_id', $broker->id)
                   ->orWhere('user_id', $broker->id);
            })->with(['user', 'room', 'payment']);

            if ($search !== '') {
                $q->where(function ($sq) use ($search) {
                    $sq->whereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                           ->orWhere('phone', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%");
                    })->orWhere('guest_name', 'like', "%{$search}%")
                        ->orWhere('guest_phone', 'like', "%{$search}%")
                        ->orWhere('guest_email', 'like', "%{$search}%")
                        ->orWhereHas('room', function ($rq) use ($search) {
                        $rq->where('title', 'like', "%{$search}%")
                           ->orWhere('city', 'like', "%{$search}%");
                    });
                });
            }

            return $q;
        };

        $query = $baseQueryFn();

        if ($request->filled('status')) {
            $query->where('unlocked', $request->boolean('status'));
        }

        // Lead status filter — field name is 'status' on the Enquiry model (matches web)
        if ($request->filled('lead_status')) {
            $query->where('status', $request->lead_status);
        }

        $enquiries = $query->latest()->paginate(max(1, min(50, $request->integer('limit', 20))));

        // Status counts (matches web's statusCounts)
        $statusCounts = [
            'all'              => $baseQueryFn()->count(),
            'new'              => $baseQueryFn()->where('status', 'new')->count(),
            'contacted'        => $baseQueryFn()->where('status', 'contacted')->count(),
            'visit_scheduled'  => $baseQueryFn()->where('status', 'visit_scheduled')->count(),
            'closed'           => $baseQueryFn()->where('status', 'closed')->count(),
            'lost'             => $baseQueryFn()->where('status', 'lost')->count(),
        ];

        $result = [
            'enquiries'     => $enquiries,
            'status_counts' => $statusCounts,
        ];

        // Pipeline / kanban view (matches web BrokerDashboardController@enquiries pipeline logic)
        if ($request->get('view') === 'pipeline') {
            $pipelineEnquiries = $baseQueryFn()->latest()->limit(150)->get()
                ->groupBy(function ($item) {
                    return $item->status ?: 'new';
                });
            $result['pipeline'] = $pipelineEnquiries;
        }

        return $this->sendSuccess($result);
    }

    /**
     * Update enquiry / lead status.
     * Uses 'status' field (matching web). Allowed: new, contacted, visit_scheduled, closed, lost
     * (Web BrokerDashboardController@updateEnquiryStatus)
     */
    public function updateEnquiryStatus(Request $request, Enquiry $enquiry)
    {
        $broker = Auth::user();

        // Verify ownership (matches web logic exactly)
        $room = $enquiry->room;
        if (!$room || ($room->broker_id !== $broker->id && $room->user_id !== $broker->id)) {
            return $this->sendError('Unauthorized', [], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,visit_scheduled,closed,lost',
            'notes'  => 'nullable|string|max:1000',
        ]);

        $enquiry->update([
            'status' => $validated['status'],
            'notes'  => array_key_exists('notes', $validated) ? $validated['notes'] : $enquiry->notes,
        ]);

        return $this->sendSuccess(
            $enquiry->fresh(['user', 'room']),
            'Lead status updated to ' . ucfirst(str_replace('_', ' ', $enquiry->status))
        );
    }

    public function duplicate(Room $room)
    {
        $broker = Auth::user();
        if ($room->user_id !== $broker->id && $room->broker_id !== $broker->id) {
            return $this->sendError('Unauthorized', [], 403);
        }

        $newRoom = $room->replicate([
            'slug',
            'is_featured',
            'listing_payment_id',
            'created_at',
            'updated_at',
        ]);

        $listingFeePaid = true;
        $brokerListingChargesEnabled = \App\Models\BrokerSetting::isEnabled('broker_listing_charges_enabled', false);
        if ($brokerListingChargesEnabled) {
            $freeQuota = (int) \App\Models\BrokerSetting::get('broker_free_listing_limit', 0);
            $existingBrokerRooms = Room::where('broker_id', $broker->id)->count();
            if ($existingBrokerRooms >= $freeQuota) {
                $credit = \App\Models\BrokerListingCredit::where('broker_id', $broker->id)
                    ->where('credits_remaining', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->whereIn('type', ['listing', 'paid'])
                    ->first();
                if ($credit) {
                    $credit->decrement('credits_remaining');
                    $listingFeePaid = true;
                } else {
                    $listingFeePaid = false;
                }
            }
        }

        $newRoom->title = '[Copy] ' . $room->title;
        $newRoom->slug = Room::generateUniqueSlug($newRoom->title);
        $newRoom->status = 'pending';
        $newRoom->listing_status = 'pending';
        $newRoom->is_featured = false;
        $newRoom->listing_fee_paid = $listingFeePaid;
        $newRoom->user_id = $broker->id;
        $newRoom->broker_id = $broker->id;
        $newRoom->listed_by = 'broker';
        $newRoom->listing_type = 'broker';
        $newRoom->colony_id = null;
        $newRoom->expires_at = null;
        $newRoom->save();

        return $this->sendSuccess(new \App\Http\Resources\RoomResource($newRoom), 'Property duplicated successfully.');
    }

    public function payments(Request $request)
    {
        $payments = BrokerPayment::where('broker_id', Auth::id())
            ->latest()
            ->paginate($request->get('limit', 20));

        return $this->sendSuccess($payments);
    }

    public function transactions(Request $request)
    {
        $transactions = BrokerTransaction::where('broker_id', Auth::id())
            ->latest()
            ->paginate($request->get('limit', 20));

        return $this->sendSuccess($transactions);
    }

    public function profile()
    {
        $broker = Auth::user();
        return $this->sendSuccess(new \App\Http\Resources\UserResource($broker));
    }

    /**
     * Update broker profile.
     * Includes: name, phone, city, agency_name, agency_address, agency_gst, broker_license, avatar
     * (Matches web BrokerDashboardController@updateProfile)
     */
    public function updateProfile(Request $request)
    {
        $broker = Auth::user();

        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'city'           => 'nullable|string|max:100',    // Added to match web
            'agency_name'    => 'nullable|string|max:255',
            'agency_address' => 'nullable|string|max:500',
            'agency_gst'     => 'nullable|string|max:50',
            'broker_license' => 'nullable|string|max:100',
            'avatar'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Added to match web
        ]);

        // Handle avatar upload (matches web BrokerDashboardController logic)
        if ($request->hasFile('avatar')) {
            if ($broker->avatar && Storage::disk('public')->exists($broker->avatar)) {
                Storage::disk('public')->delete($broker->avatar);
            }
            if (class_exists(\App\Services\ImageOptimizer::class)) {
                $data['avatar'] = \App\Services\ImageOptimizer::optimize($request->file('avatar'), 'avatar');
            } else {
                $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }
        } else {
            unset($data['avatar']);
        }

        $broker->update($data);

        return $this->sendSuccess($broker->fresh(), 'Profile updated successfully.');
    }
}
