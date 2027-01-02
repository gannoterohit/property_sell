<?php

namespace App\Http\Controllers;

use App\Mail\RoomApprovedMail;
use App\Mail\RoomRejectedMail;
use App\Models\Payment;
use App\Models\RejectionReason;
use App\Models\Room;
use App\Models\RoomOption;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct(
        protected \App\Services\AdminDashboardService $dashboardService,
        protected \App\Services\RoomManagementService $roomManagementService
    ) {}

    public function dashboard()
    {
        $admin = request()->user() ?? auth()->user();
        $data = $this->dashboardService->getDashboardData($admin);

        return view('admin.dashboard', $data);
    }

    public function rooms(Request $request)
    {
        $query = Room::with(['owner', 'roomTypeOption', 'propertyType', 'propertyCategory'])
            ->whereHas('owner')
            ->forStaff();

        $rentEnabled = \App\Models\Setting::isRentEnabled();
        $sellEnabled = \App\Models\Setting::isSellEnabled();
        if (!$rentEnabled && !$sellEnabled) {
            $query->whereRaw('1 = 0');
        } elseif (!$rentEnabled) {
            $query->where('purpose', 'sell');
        } elseif (!$sellEnabled) {
            $query->where('purpose', 'rent');
        }

        // Quick Tab Filters
        $tab = $request->input('tab');
        if ($tab === 'rent' && $rentEnabled) {
            $query->where('purpose', 'rent');
        } elseif ($tab === 'sell' && $sellEnabled) {
            $query->where('purpose', 'sell');
        } elseif ($tab === 'commercial') {
            $query->whereHas('propertyType', fn ($q) => $q->whereIn('slug', ['shop', 'office', 'showroom', 'warehouse']));
        } elseif ($tab === 'plots') {
            $query->whereHas('propertyType', fn ($q) => $q->where('slug', 'like', '%plot%')->orWhere('slug', 'like', '%land%'));
        } elseif ($tab === 'pending') {
            $query->where('listing_status', 'pending');
        }

        if ($request->filled('search')) {
            $query->where(fn ($q) => $q->where('title', 'like', '%'.$request->search.'%')->orWhere('city', 'like', '%'.$request->search.'%'));
        }
        if ($request->filled('listing_status')) {
            $query->where('listing_status', $request->listing_status);
        }
        if ($request->filled('moderation_status')) {
            $query->where('moderation_status', $request->moderation_status);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('purpose') && in_array($request->purpose, ['rent', 'sell'], true)) {
            $query->where('purpose', $request->purpose);
        }
        if ($request->filled('colony_id')) {
            $query->where('colony_id', $request->colony_id);
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('room_type')) {
            $query->where('room_type_option_id', $request->room_type);
        }
        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', $request->property_type_id);
        }
        if ($request->filled('property_category_id')) {
            $query->where('property_category_id', $request->property_category_id);
        }
        if ($request->filled('min_area_sqft')) {
            $query->where('area_sqft', '>=', $request->min_area_sqft);
        }
        if ($request->filled('max_area_sqft')) {
            $query->where('area_sqft', '<=', $request->max_area_sqft);
        }
        if ($request->filled('kyc')) {
            $query->whereHas('owner', fn ($q) => $q->where('verification_status', $request->kyc));
        }
        if ($request->filled('listed_by')) {
            if ($request->listed_by === 'owner') {
                $query->where(function ($q) {
                    $q->where('listing_type', 'owner')
                      ->orWhere(function ($sq) {
                          $sq->whereNull('listing_type')
                             ->whereHas('owner', fn ($u) => $u->where('role', 'owner'));
                      });
                });
            } elseif ($request->listed_by === 'broker') {
                $query->where(function ($q) {
                    $q->where('listing_type', 'broker')
                      ->orWhereNotNull('broker_id')
                      ->orWhereHas('owner', fn ($u) => $u->where('role', 'broker'));
                });
            }
        }
        $perPage = in_array((int) $request->input('per_page', 10), [10, 25, 50], true)
            ? (int) $request->input('per_page', 10)
            : 10;
        $allrooms = $query->latest()->paginate($perPage)->withQueryString();
        $rejectionReasons = RejectionReason::where('is_active', true)->get();
        $cities = Room::whereNotNull('city')->distinct()->orderBy('city')->pluck('city');
        $propertyTypes = \App\Models\PropertyType::cachedActive();
        $propertyCategories = \App\Models\PropertyCategory::with('propertyType:id,name')->where('status', true)->orderBy('property_type_id')->orderBy('name')->get(['id', 'property_type_id', 'name']);

        $commercialTypeIds = $propertyTypes->whereIn('slug', ['shop', 'office', 'showroom', 'warehouse'])->pluck('id')->all();
        $plotTypeIds = $propertyTypes->filter(fn ($t) => str_contains((string) $t->slug, 'plot') || str_contains((string) $t->slug, 'land'))->pluck('id')->all();

        $commercialSql = count($commercialTypeIds) ? 'property_type_id IN (' . implode(',', array_map('intval', $commercialTypeIds)) . ')' : '0 = 1';
        $plotSql = count($plotTypeIds) ? 'property_type_id IN (' . implode(',', array_map('intval', $plotTypeIds)) . ')' : '0 = 1';

        $aggQuery = Room::query()->forStaff();
        if (!\App\Models\Setting::isRentEnabled() && !\App\Models\Setting::isSellEnabled()) {
            $aggQuery->whereRaw('1 = 0');
        } elseif (!\App\Models\Setting::isRentEnabled()) {
            $aggQuery->where('purpose', 'sell');
        } elseif (!\App\Models\Setting::isSellEnabled()) {
            $aggQuery->where('purpose', 'rent');
        }
        $agg = $aggQuery->selectRaw("
            COUNT(*) as all_count,
            SUM(CASE WHEN purpose = 'rent' THEN 1 ELSE 0 END) as rent_count,
            SUM(CASE WHEN purpose = 'sell' THEN 1 ELSE 0 END) as sell_count,
            SUM(CASE WHEN {$commercialSql} THEN 1 ELSE 0 END) as commercial_count,
            SUM(CASE WHEN {$plotSql} THEN 1 ELSE 0 END) as plots_count,
            SUM(CASE WHEN listing_status = 'pending' THEN 1 ELSE 0 END) as pending_count
        ")->first();

        $counts = [
            'all'        => (int) ($agg->all_count ?? 0),
            'rent'       => (int) ($agg->rent_count ?? 0),
            'sell'       => \App\Models\Setting::isSellEnabled() ? (int) ($agg->sell_count ?? 0) : 0,
            'commercial' => (int) ($agg->commercial_count ?? 0),
            'plots'      => (int) ($agg->plots_count ?? 0),
            'pending'    => (int) ($agg->pending_count ?? 0),
        ];

        return view('admin.rooms.index', compact('allrooms', 'rejectionReasons', 'cities', 'propertyTypes', 'propertyCategories', 'counts'));
    }

    public function bulkRooms(Request $request)
    {
        $data = $request->validate([
            'room_ids' => 'required|array|min:1',
            'room_ids.*' => 'exists:rooms,id',
            'action' => 'required|in:approve,suspend,activate,mark_reported',
        ]);

        $ids = array_values(array_unique(array_map('intval', $data['room_ids'])));
        $scopedQuery = Room::forStaff()->whereIn('id', $ids);
        if ($scopedQuery->count() !== count($ids)) {
            abort(403, 'One or more selected listings are outside your assigned staff scope.');
        }

        $updates = match ($data['action']) {
            'approve' => [
                'listing_status' => 'approved',
                'status' => 'active',
                'moderation_status' => 'normal',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ],
            'suspend' => ['moderation_status' => 'suspended', 'status' => 'inactive'],
            'activate' => ['moderation_status' => 'normal', 'status' => 'active'],
            'mark_reported' => ['moderation_status' => 'reported'],
        };
        Room::forStaff()->whereIn('id', $ids)->update($updates);

        return back()->with('success', count($ids).' listings updated.');
    }

    private function authorizeRoomScope(Room $room): void
    {
        if (!$room->exists) {
            return;
        }

        if (!Room::withTrashed()->forStaff()->whereKey($room->id)->exists()) {
            abort(403, 'You do not have access to this listing.');
        }
    }

    public function approveRoom(Room $room)
    {
        $this->authorizeRoomScope($room);
        try {
            // Update room status and audit trail
            $room->listing_status = 'approved';
            $room->status = 'active';
            $room->approved_by = auth()->id();
            $room->approved_at = now();
            if (!$room->published_at) {
                $room->published_at = now();
            }
            $room->save();

            // Send email to owner or broker (try-catch to prevent failure if mail not configured)
            try {
                $recipient = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;
                if ($recipient?->email) {
                    Mail::to($recipient->email)->send(new RoomApprovedMail($room, $recipient));
                }

                // Trigger City Alerts (queued to prevent HTTP request timeouts with multiple subscribers)
                $canSendAlert = ($room->isForSell() && \App\Models\Setting::isSellEnabled()) || ($room->isForRent() && \App\Models\Setting::isRentEnabled());
                if ($canSendAlert) {
                    $alerts = \App\Models\CityAlert::with('user')->where('city', $room->city)->get();
                    foreach ($alerts as $alert) {
                        if ($alert->user && $alert->user->email) {
                            Mail::to($alert->user->email)->queue(new \App\Mail\NewRoomInCityAlert($room, $room->city));
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Mail queuing failed: '.$e->getMessage());
                // Continue execution even if mail fails
            }

            \App\Services\NotificationService::notifyRoomApproved($room);

            return response()->json(['success' => true, 'message' => 'Room approved successfully']);
        } catch (\Exception $e) {
            \Log::error('Room approval error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Unable to approve the room. Please try again.'], 500);
        }
    }

    public function rejectRoom(Request $request, Room $room)
    {
        $this->authorizeRoomScope($room);
        try {
            $request->validate([
                'reasons' => 'required_without:customReason|array|min:1',
                'reasons.*' => 'exists:rejection_reasons,id',
                'customReason' => 'nullable|string|max:500|required_without:reasons',
            ]);

            // Update room status
            $room->listing_status = 'rejected';
            $room->save();

            // Save rejection reasons
            if (! empty($request->reasons)) {
                $room->rejectionReasons()->sync($request->reasons);
            }

            // Get all rejection reasons for email
            $reasons = [];
            if (! empty($request->reasons)) {
                $selectedReasons = RejectionReason::whereIn('id', $request->reasons)->get();
                foreach ($selectedReasons as $reason) {
                    $reasons[] = $reason->reason;
                }
            }

            if (! empty($request->customReason)) {
                $reasons[] = $request->customReason;
            }

            // Send email to owner or broker
            $recipient = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;
            try {
                if ($recipient?->email) {
                    Mail::to($recipient->email)->send(new RoomRejectedMail($room, $recipient, $reasons));
                }
            } catch (\Exception $mailError) {
                \Log::warning('Room rejection email failed: '.$mailError->getMessage());
            }

            $reasonsText = implode(', ', $reasons);
            \App\Services\NotificationService::notifyRoomRejected($room, $reasonsText);

            return response()->json(['success' => true, 'message' => 'Room rejected successfully']);
        } catch (\Exception $e) {
            \Log::error('Room rejection error: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Unable to reject the room. Please try again.'], 500);
        }
    }

    public function deleteRoom(Room $room)
    {
        $this->authorizeRoomScope($room);
        try {
            $this->roomManagementService->deleteRoom($room);

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => true]);
            }

            return redirect()->back()->with('success', 'Room deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Room deletion error: '.$e->getMessage());

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unable to delete the room. Please try again.'], 500);
            }

            return redirect()->back()->with('error', 'Unable to delete the room. Please try again.');
        }
    }

    public function restoreRoom(int $id)
    {
        $room = Room::onlyTrashed()->findOrFail($id);
        $this->authorizeRoomScope($room);
        $room->restore();

        return redirect()->back()->with('success', "Room '{$room->title}' restored successfully.");
    }

    public function toggleRoomStatus(Request $request, Room $room)
    {
        $this->authorizeRoomScope($room);
        try {
            $room->update([
                'status' => $room->status === 'active' ? 'booked' : 'active',
            ]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => true, 'new_status' => $room->status]);
            }

            return redirect()->back()->with('success', 'Room status updated.');
        } catch (\Exception $e) {
            \Log::error('Room status toggle error: '.$e->getMessage());

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unable to update room status. Please try again.'], 500);
            }

            return redirect()->back()->with('error', 'Unable to update room status. Please try again.');
        }
    }

    public function reports(Request $request)
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now()->endOfDay();
        $paymentsBase = Payment::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()]);
        $revenueByType = (clone $paymentsBase)->where('status', 'completed')->selectRaw('type, SUM(amount) total')->groupBy('type')->pluck('total', 'type');
        $brokerRevenue = \App\Models\BrokerPayment::where('status', 'completed')->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->sum('amount');
        if ($brokerRevenue > 0) {
            $revenueByType['broker_plans'] = $brokerRevenue;
        }
        $dailyCollections = (clone $paymentsBase)->where('status', 'completed')->selectRaw('DATE(created_at) day, SUM(amount) total')->groupBy('day')->orderBy('day')->get();
        $failedPayments = (clone $paymentsBase)->where('status', 'failed')->count() + \App\Models\BrokerPayment::where('status', 'failed')->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->count();
        $totalUsers = User::where('role', 'user')->whereBetween('created_at', [$from, $to])->count();
        $unlocks = \App\Models\Enquiry::where('unlocked', true)->whereBetween('unlocked_at', [$from, $to])->count();
        $cityDemand = \App\Models\Enquiry::join('rooms', 'rooms.id', '=', 'enquiries.room_id')->whereBetween('enquiries.created_at', [$from, $to])->selectRaw('rooms.city, COUNT(*) total')->groupBy('rooms.city')->orderByDesc('total')->limit(10)->get();
        $ownerGrowth = User::where('role', 'owner')->whereBetween('created_at', [$from, $to])->count();
        $brokerGrowth = User::where('role', 'broker')->whereBetween('created_at', [$from, $to])->count();
        $colonyOwnerGrowth = User::where('role', 'colony_owner')->whereBetween('created_at', [$from, $to])->count();
        $listingGrowth = Room::whereBetween('created_at', [$from, $to])->count();
        $resolutionHours = \App\Models\Complaint::whereNotNull('closed_at')->whereBetween('closed_at', [$from, $to])->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, closed_at)) avg_hours')->value('avg_hours');

        return view('admin.analytics.reports', compact('from', 'to', 'revenueByType', 'dailyCollections', 'failedPayments', 'totalUsers', 'unlocks', 'cityDemand', 'ownerGrowth', 'brokerGrowth', 'colonyOwnerGrowth', 'listingGrowth', 'resolutionHours'));
    }


    public function users(Request $request)
    {
        $query = User::withTrashed()->where('role', 'user');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->status === 'blocked') {
            $query->where('is_blocked', true);
        }
        if ($request->status === 'active') {
            $query->where('is_blocked', false)->whereNull('deleted_at');
        }
        if ($request->status === 'deleted') {
            $query->onlyTrashed();
        }

        $users = $query->latest()->paginate(10);
        $memberStats = [
            'total' => User::where('role', 'user')->count(),
            'active' => User::where('role', 'user')->where('is_blocked', false)->count(),
            'blocked' => User::where('role', 'user')->where('is_blocked', true)->count(),
            'deleted' => User::onlyTrashed()->where('role', 'user')->count(),
        ];

        return view('admin.members.users', compact('users', 'memberStats'));
    }

    public function member360(Request $request)
    {
        $term = trim((string) $request->input('q'));
        $matches = collect();

        if ($term !== '') {
            $matches = User::withTrashed()
                ->whereIn('role', ['user', 'owner', 'broker', 'colony_owner'])
                ->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('referral_code', 'like', "%{$term}%");
                    if (ctype_digit($term)) {
                        $query->orWhere('id', (int) $term);
                    }
                })
                ->withCount(['rooms', 'payments', 'enquiries', 'complaints'])
                ->latest()
                ->limit(20)
                ->get();
        }

        $member = null;
        $history = [];
        if ($request->filled('member_id')) {
            $member = User::withTrashed()
                ->whereIn('role', ['user', 'owner', 'broker', 'colony_owner'])
                ->withCount(['rooms', 'payments', 'subscriptions', 'enquiries', 'wishlists', 'complaints', 'cityAlerts', 'referrals', 'colonies'])
                ->findOrFail($request->integer('member_id'));

            $history = [
                'rooms' => Room::where('user_id', $member->id)->latest()->limit(25)->get(),
                'colonies' => $member->role === 'colony_owner'
                    ? \App\Models\Colony::query()->forStaff()->where('user_id', $member->id)->latest()->limit(25)->get()
                    : collect(),
                'payments' => \App\Models\Payment::where('user_id', $member->id)->latest()->limit(25)->get(),
                'subscriptions' => \App\Models\Subscription::with('plan')->where('user_id', $member->id)->latest()->limit(25)->get(),
                'enquiries' => \App\Models\Enquiry::with('room')->where('user_id', $member->id)->latest()->limit(25)->get(),
                'complaints' => \App\Models\Complaint::with(['room', 'againstUser'])
                    ->where(fn ($query) => $query->where('user_id', $member->id)->orWhere('against_user_id', $member->id))
                    ->latest()->limit(25)->get(),
                'wishlists' => \App\Models\Wishlist::with('room')->where('user_id', $member->id)->latest()->limit(25)->get(),
                'city_alerts' => \App\Models\CityAlert::where('user_id', $member->id)->latest()->limit(25)->get(),
                'referrals' => User::withTrashed()->where('referred_by_id', $member->id)->latest()->limit(25)->get(),
                'activities' => \App\Models\AdminActivityLog::with('actor')
                    ->where('subject_type', User::class)->where('subject_id', $member->id)
                    ->latest()->limit(25)->get(),
            ];
        }

        return view('admin.members.index', compact('term', 'matches', 'member', 'history'));
    }

    public function owners(Request $request)
    {
        $query = User::withTrashed()->where('role', 'owner')->withCount('rooms');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->verification_status);
        }
        if ($request->status === 'active') {
            $query->where('is_blocked', false)->whereNull('deleted_at');
        }
        if ($request->status === 'blocked') {
            $query->where('is_blocked', true);
        }
        if ($request->status === 'deleted') {
            $query->onlyTrashed();
        }

        $owners = $query->latest()->paginate(10);
        $memberStats = [
            'total' => User::where('role', 'owner')->count(),
            'verified' => User::where('role', 'owner')->where('verification_status', 'verified')->count(),
            'blocked' => User::where('role', 'owner')->where('is_blocked', true)->count(),
            'deleted' => User::onlyTrashed()->where('role', 'owner')->count(),
        ];

        return view('admin.members.owners', compact('owners', 'memberStats'));
    }

    public function userDetail(User $user)
    {
        abort_unless($user->role === 'user', 404);
        $user->load(['payments', 'subscriptions.plan', 'complaints', 'enquiries.room', 'adminActivities.actor']);

        return view('admin.members.user-detail', compact('user'));
    }

    public function ownerDetail(User $owner)
    {
        abort_unless($owner->role === 'owner', 404);
        $owner->load(['rooms', 'payments', 'subscriptions.plan', 'complaints', 'adminActivities.actor']);
        $baseRooms = fn () => $owner->rooms();
        $propertyStats = [
            'total' => $baseRooms()->count(),
            'rent' => $baseRooms()->where('purpose', 'rent')->count(),
            'sell' => $baseRooms()->where('purpose', 'sell')->count(),
            'active' => $baseRooms()->where('status', 'active')->where('listing_status', 'approved')->count(),
            'pending' => $baseRooms()->where('listing_status', 'pending')->count(),
            'rejected' => $baseRooms()->where('listing_status', 'rejected')->count(),
        ];
        $rooms = $owner->rooms()->latest()->paginate(10);

        return view('admin.members.owner-detail', compact('owner', 'rooms', 'propertyStats'));
    }

    public function toggleBlock(Request $request, User $user)
    {
        $request->validate(['block_reason' => 'nullable|string|max:255']);
        $blocking = ! $user->is_blocked;
        $userUpdates = [
            'is_blocked' => $blocking,
            'block_reason' => $blocking ? ($request->block_reason ?: 'Blocked by administrator') : null,
        ];

        if ($user->role === 'broker') {
            $userUpdates['is_broker_active'] = !$blocking && $user->broker_verification_status === 'approved';
        }

        $user->update($userUpdates);

        if ($blocking) {
            // Automatically freeze/deactivate all active listings owned or handled by this user
            \App\Models\Room::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('broker_id', $user->id);
            })->where('status', 'active')->update(['status' => 'inactive']);

            $user->tokens()->delete();
            $user->forceFill(['force_logout_at' => now()])->save();

            \Illuminate\Support\Facades\Log::warning("User #{$user->id} blocked. All active listings automatically frozen.");
        }

        $status = $user->is_blocked ? 'blocked' : 'unblocked';

        return back()->with('success', "User {$status} successfully and listings updated.");
    }

    public function updateMemberNotes(Request $request, User $user)
    {
        $data = $request->validate(['admin_notes' => 'nullable|string|max:5000', 'verification_status' => 'required|in:pending,under_review,verified,rejected']);
        $data['is_verified'] = $data['verification_status'] === 'verified';
        $data['verified_at'] = $data['is_verified'] ? now() : null;
        $user->update($data);

        return back()->with('success', 'Member notes and verification updated.');
    }

    /**
     * Send 1-click KYC reminder notification to an Owner with pending KYC.
     */
    public function remindKyc(Request $request, User $owner)
    {
        $admin = $request->user();
        abort_if(!$admin->hasAdminPermission('people.manage'), 403);

        $title = "Action Required: Complete Your KYC Verification";
        $message = "Hello {$owner->name}, your property owner KYC verification is currently pending. Please complete your verification to keep your property listings active on " . config('app.name', 'ApnaNest') . ".";
        $link = route('dashboard');

        try {
            \App\Models\UserNotification::send(
                $owner->id,
                'announcement',
                $title,
                $message,
                $link,
                'fa-id-card'
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("KYC reminder notification failed for User #{$owner->id}: " . $e->getMessage());
        }

        return back()->with('success', "KYC reminder notification sent to {$owner->name}.");
    }


    /**
     * Send direct message / notification to an individual User or Owner via selected channels.
     */
    public function sendDirectMessage(Request $request, User $user)
    {
        $request->validate([
            'channels'     => 'required|array|min:1',
            'channels.*'   => 'in:bell,firebase,email,sms',
            'title'        => 'required|string|max:255',
            'message'      => 'required|string|max:2000',
            'link'         => 'nullable|url|max:500',
            'banner_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:3072',
        ], [
            'channels.required' => 'Please select at least one notification channel.',
        ]);

        $imageUrl = null;
        if ($request->hasFile('banner_image')) {
            $path = \App\Services\ImageOptimizer::optimize($request->file('banner_image'), 'banner');
            $imageUrl = asset('storage/' . $path);
            try {
                $destDir = public_path('storage/' . dirname($path));
                if (!is_dir($destDir)) { @mkdir($destDir, 0755, true); }
                @copy(storage_path('app/public/' . $path), public_path('storage/' . $path));
            } catch (\Exception $e) {}
        }

        $channels = $request->channels;
        $title    = $request->title;
        $message  = $request->message;
        $link     = $request->link ?: route('home');

        $sentChannels = [];

        // 1. In-App Bell Icon
        if (in_array('bell', $channels, true)) {
            try {
                \App\Models\UserNotification::send(
                    $user->id,
                    'announcement',
                    $title,
                    $message,
                    $link,
                    'fa-envelope-open-text',
                    $imageUrl
                );
                $sentChannels[] = 'Bell Icon';
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Direct Bell Notification failed for User #{$user->id}: " . $e->getMessage());
            }
        }

        // 2. Firebase Push Notification (Mobile + Web)
        if (in_array('firebase', $channels, true)) {
            try {
                \App\Services\FirebaseService::sendToUser(
                    $user,
                    $title,
                    $message,
                    ['type' => 'announcement', 'click_action' => 'FLUTTER_NOTIFICATION_CLICK'],
                    $link,
                    $imageUrl
                );
                $sentChannels[] = 'Firebase Push';
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Direct Push Notification failed for User #{$user->id}: " . $e->getMessage());
            }
        }

        // 3. Email Notification
        if (in_array('email', $channels, true) && !empty($user->email)) {
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\BrandedMessageMail(
                    $title,
                    $title,
                    $message,
                    'Direct Message from ApnaNest Support',
                    'View Details',
                    $link,
                    [],
                    'primary',
                    null,
                    $imageUrl
                ));
                $sentChannels[] = 'Email';
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Direct Email failed for User #{$user->id}: " . $e->getMessage());
            }
        }

        // 4. SMS Notification
        if (in_array('sms', $channels, true) && !empty($user->phone)) {
            try {
                $smsSuccess = \App\Services\SmsService::sendMessage($user->phone, "ApnaNest: {$title}\n{$message}");
                if ($smsSuccess) {
                    $sentChannels[] = 'SMS';
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Direct SMS failed for User #{$user->id}: " . $e->getMessage());
            }
        }

        if (empty($sentChannels)) {
            return back()->with('error', 'Could not deliver message. Please check user contact details or token.');
        }

        return back()->with('success', 'Direct message sent to ' . $user->name . ' via ' . implode(', ', $sentChannels) . '!');
    }


    public function restoreMember(int $user)
    {
        $member = User::withTrashed()->findOrFail($user);
        abort_unless(in_array($member->role, ['user', 'owner', 'broker', 'colony_owner'], true), 404);

        if (!$member->trashed()) {
            return back()->with('warning', "Account '{$member->name}' is already active.");
        }

        if ($member->role === 'colony_owner' && !auth()->user()?->isSuperAdmin()) {
            abort_unless(
                \App\Models\Colony::withTrashed()->forStaff()->where('user_id', $member->id)->exists(),
                404
            );
        }

        $member->restore();

        return back()->with('success', "Account '{$member->name}' restored successfully.");
    }

    public function createUser()
    {
        abort_unless(\App\Models\Setting::isUserPanelEnabled(), 503);
        return view('admin.members.form', ['member' => new User, 'memberRole' => 'user']);
    }

    public function storeUser(Request $request)
    {
        abort_unless(\App\Models\Setting::isUserPanelEnabled(), 503);
        $user = $this->createMember($request, 'user');

        return redirect()->route('admin.users.detail', $user)->with('success', 'User account created successfully.');
    }

    public function editUser(User $user)
    {
        abort_unless($user->role === 'user', 404);

        return view('admin.members.form', ['member' => $user, 'memberRole' => 'user']);
    }

    public function updateUser(Request $request, User $user)
    {
        abort_unless($user->role === 'user', 404);
        $this->updateMember($request, $user);

        return redirect()->route('admin.users.detail', $user)->with('success', 'User account updated successfully.');
    }

    public function destroyUser(User $user)
    {
        abort_unless($user->role === 'user', 404);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User account deleted. It can be restored from the Deleted filter.');
    }

    public function cityAlerts(Request $request)
    {
        $query = \App\Models\CityAlert::with('user');
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(fn ($q) => $q->where('city', 'like', "%{$term}%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")));
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }
        $alerts = $query->latest()->paginate(15)->withQueryString();
        $cities = \App\Models\CityAlert::whereNotNull('city')->distinct()->orderBy('city')->pluck('city');
        $cityStats = \App\Models\CityAlert::selectRaw('city,COUNT(*) total')->groupBy('city')->orderByDesc('total')->limit(4)->get();

        return view('admin.city-alerts.index', compact('alerts', 'cities', 'cityStats'));
    }

    public function deleteCityAlert($id)
    {
        $alert = \App\Models\CityAlert::findOrFail($id);
        $alert->delete();

        return back()->with('success', 'City alert subscription removed successfully!');
    }

    // New Owner Registration by Admin
    public function createOwner()
    {
        abort_unless(\App\Models\Setting::isOwnerModuleEnabled(), 403);

        return view('admin.members.form', ['member' => new User, 'memberRole' => 'owner']);
    }

    public function storeOwner(Request $request)
    {
        abort_unless(\App\Models\Setting::isOwnerModuleEnabled(), 403);

        $owner = $this->createMember($request, 'owner');

        return redirect()->route('admin.owners.detail', $owner)->with('success', 'Owner account created successfully.');
    }

    public function editOwner(User $owner)
    {
        abort_unless($owner->role === 'owner', 404);

        return view('admin.members.form', ['member' => $owner, 'memberRole' => 'owner']);
    }

    public function updateOwner(Request $request, User $owner)
    {
        abort_unless($owner->role === 'owner', 404);
        $this->updateMember($request, $owner);

        return redirect()->route('admin.owners.detail', $owner)->with('success', 'Owner account updated successfully.');
    }

    public function destroyOwner(User $owner)
    {
        abort_unless($owner->role === 'owner', 404);
        $owner->delete();

        return redirect()->route('admin.owners')->with('success', 'Owner account deleted. Listings are retained and the account can be restored.');
    }

    private function createMember(Request $request, string $role): User
    {
        $data = $this->validateMember($request);
        $referralCode = trim((string) $request->input('referral_code', ''));
        $referredBy = null;
        if ($referralCode && \App\Models\Setting::isEnabled('referral_enabled', true)) {
            $referredBy = User::where('referral_code', $referralCode)->value('id');
        }
        // Members authenticate with an email OTP. Keep an unusable random value only
        // because the legacy users table still requires a non-null password column.
        $data['password'] = Hash::make(Str::random(64));
        $data['role'] = $role;
        if ($referredBy) {
            $data['referred_by_id'] = $referredBy;
        }
        $data['is_verified'] = $data['verification_status'] === 'verified';
        $data['verified_at'] = $data['is_verified'] ? now() : null;
        $data['email_verified_at'] = $request->boolean('email_verified') ? now() : null;
        $data['is_blocked'] = $request->boolean('is_blocked');
        $data['block_reason'] = $data['is_blocked'] ? ($data['block_reason'] ?: 'Blocked by administrator') : null;
        unset($data['email_verified']);
        unset($data['referral_code']);

        return User::create($data);
    }

    private function updateMember(Request $request, User $member): void
    {
        $data = $this->validateMember($request, $member);
        $data['is_verified'] = $data['verification_status'] === 'verified';
        $data['verified_at'] = $data['is_verified'] ? ($member->verified_at ?: now()) : null;
        $data['email_verified_at'] = $request->boolean('email_verified') ? ($member->email_verified_at ?: now()) : null;
        $data['is_blocked'] = $request->boolean('is_blocked');
        $data['block_reason'] = $data['is_blocked'] ? ($data['block_reason'] ?: 'Blocked by administrator') : null;
        unset($data['email_verified']);
        unset($data['referral_code']);
        $member->update($data);
    }

    private function validateMember(Request $request, ?User $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member?->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($member?->id)],
            'referral_code' => ['nullable', 'string', 'max:20'],
            'verification_status' => ['required', Rule::in(['pending', 'under_review', 'verified', 'rejected'])],
            'wallet_balance' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'free_unlocks' => ['required', 'integer', 'min:0', 'max:100000'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'block_reason' => ['nullable', 'string', 'max:255'],
            'is_blocked' => ['nullable', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
        ]);
    }

    // Room Management by Admin
    public function createRoom()
    {
        if (!\App\Models\Setting::isRentEnabled() && !\App\Models\Setting::isSellEnabled()) {
            abort(503, 'Property listing modules are currently disabled.');
        }
        $allowedRoles = ['admin'];
        if (\App\Models\Setting::isOwnerModuleEnabled()) $allowedRoles[] = 'owner';
        if (\App\Models\Setting::isBrokerModuleEnabled()) $allowedRoles[] = 'broker';
        $owners = User::whereIn('role', $allowedRoles)->orderByRaw("FIELD(role, 'admin', 'owner', 'broker')")->orderBy('name')->get();
        $propertyTypes = \App\Models\PropertyType::with(['categories' => fn($q) => $q->where('status', true)])->where('status', true)->forCurrentModules()->orderBy('id')->get();

        return view('admin.rooms.create', compact('owners', 'propertyTypes'));
    }

    public function storeRoom(Request $request)
    {
        $allowedPurposes = [];
        if (\App\Models\Setting::isRentEnabled()) $allowedPurposes[] = 'rent';
        if (\App\Models\Setting::isSellEnabled()) $allowedPurposes[] = 'sell';
        if (empty($allowedPurposes)) {
            abort(503, 'No property purpose module is currently enabled.');
        }

        $data = $request->validate([
            'owner_id' => ['nullable', Rule::exists('users', 'id')->whereIn('role', ['admin', 'owner', 'broker'])],
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'property_type_id' => ['required', 'integer', Rule::exists('property_types', 'id')->where('status', true)],
            'property_category_id' => [
                'required',
                'integer',
                Rule::exists('property_categories', 'id')->where(fn ($query) => $query->where('status', true)->where('property_type_id', $request->property_type_id)),
            ],
            'purpose' => 'required|in:' . implode(',', $allowedPurposes),
            'rent' => 'required_if:purpose,rent|nullable|numeric|min:0',
            'price' => 'required_if:purpose,sell|nullable|numeric|min:0',
            'possession_status' => 'nullable|in:ready_to_move,under_construction',
            'ownership_type' => 'nullable|string|max:100',
            'deposit' => 'nullable|numeric|min:0',
            'area_sqft' => 'nullable|numeric|min:0',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'address' => 'required|string',
            'colony_id' => 'nullable|exists:colonies,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'furnishing_type' => ['required', Rule::in(RoomOption::validIdsFor('furnishing_type'))],
            'room_type' => ['nullable', Rule::in(RoomOption::validIdsFor('room_type'))],
            'tenant_type' => ['nullable', Rule::in(RoomOption::validIdsFor('tenant_type'))],
            'pincode' => 'nullable|string|max:12',
            'amenities' => 'nullable|array',
            'amenities.*' => ['string', Rule::in(RoomOption::activeLabelsFor('amenity')->all())],
            'landmarks' => 'nullable|array',
            'landmarks.*' => 'string',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'photos' => 'required|array|min:1|max:10',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:20480',
            'video_url' => 'nullable|url|max:255',
            'listing_type' => 'nullable|in:owner,broker',
            'broker_fee' => 'nullable|numeric|min:0',
            'is_featured' => 'nullable|boolean',
            'listing_fee_paid' => 'nullable|boolean',
        ]);

        $data['user_id'] = $request->filled('owner_id') ? $request->owner_id : auth()->id();
        if (!$request->filled('owner_id')) {
            $data['listed_by'] = 'admin';
        }
        unset($data['owner_id']);

        $adminUser = auth()->user();
        $canApprove = $adminUser->hasAdminPermission('properties.approve') || $adminUser->isSuperAdmin();
        $canPublish = $adminUser->hasAdminPermission('properties.publish') || $adminUser->isSuperAdmin();

        try {
            $this->roomManagementService->createRoom($adminUser, $data, $request, true, $canApprove, $canPublish);

            $msg = ($canApprove && $canPublish)
                ? 'Listing created and published successfully!'
                : 'Listing created and submitted for approval.';

            return redirect()->route('admin.all-rooms')->with('success', $msg);
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'The room could not be created. Please try again.');
        }
    }

    public function editRoom(Room $room)
    {
        $this->authorizeRoomScope($room);
        if ($room->isForSell() && !\App\Models\Setting::isSellEnabled()) {
            abort(403, 'Property sale module is currently disabled.');
        }
        if ($room->isForRent() && !\App\Models\Setting::isRentEnabled()) {
            abort(403, 'Property rental module is currently disabled.');
        }
        $allowedRoles = ['admin'];
        if (\App\Models\Setting::isOwnerModuleEnabled() || $room->owner?->role === 'owner') $allowedRoles[] = 'owner';
        if (\App\Models\Setting::isBrokerModuleEnabled() || $room->owner?->role === 'broker') $allowedRoles[] = 'broker';
        $owners = User::whereIn('role', $allowedRoles)->orderByRaw("FIELD(role, 'admin', 'owner', 'broker')")->orderBy('name')->get();
        $propertyTypes = \App\Models\PropertyType::with(['categories' => fn($q) => $q->where('status', true)])->where('status', true)->forCurrentModules()->orderBy('id')->get();

        return view('admin.rooms.edit', compact('room', 'owners', 'propertyTypes'));
    }

    public function updateRoom(Request $request, Room $room)
    {
        $this->authorizeRoomScope($room);
        $targetPurpose = $request->input('purpose', $room->purpose ?? 'rent');
        if (($targetPurpose === 'sell' || $room->isForSell()) && !\App\Models\Setting::isSellEnabled()) {
            abort(403, 'Property sale module is currently disabled.');
        }
        if (($targetPurpose === 'rent' || $room->isForRent()) && !\App\Models\Setting::isRentEnabled()) {
            abort(403, 'Property rental module is currently disabled.');
        }

        $data = $request->validate([
            'owner_id' => ['nullable', Rule::exists('users', 'id')->whereIn('role', ['admin', 'owner', 'broker'])],
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'property_type_id' => ['required', 'integer', Rule::exists('property_types', 'id')->where('status', true)],
            'property_category_id' => [
                'required',
                'integer',
                Rule::exists('property_categories', 'id')->where(fn ($query) => $query->where('status', true)->where('property_type_id', $request->property_type_id)),
            ],
            'purpose' => 'nullable|in:rent,sell',
            'rent' => 'required_if:purpose,rent|nullable|numeric|min:0',
            'price' => 'required_if:purpose,sell|nullable|numeric|min:0',
            'possession_status' => 'nullable|in:ready_to_move,under_construction',
            'ownership_type' => 'nullable|string|max:100',
            'deposit' => 'nullable|numeric|min:0',
            'area_sqft' => 'nullable|numeric|min:0',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'address' => 'required|string',
            'colony_id' => 'nullable|exists:colonies,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'furnishing_type' => ['required', Rule::in(RoomOption::validIdsFor('furnishing_type'))],
            'room_type' => ['nullable', Rule::in(RoomOption::validIdsFor('room_type'))],
            'tenant_type' => ['nullable', Rule::in(RoomOption::validIdsFor('tenant_type'))],
            'pincode' => 'nullable|string|max:12',
            'amenities' => 'nullable|array',
            'amenities.*' => ['string', Rule::in(RoomOption::activeLabelsFor('amenity')->all())],
            'landmarks' => 'nullable|array',
            'landmarks.*' => 'string',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'photos' => 'nullable|array|max:10',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:20480',
            'video_url' => 'nullable|url|max:255',
            'listing_type' => 'nullable|in:owner,broker',
            'broker_fee' => 'nullable|numeric|min:0',
            'is_featured' => 'nullable|boolean',
            'listing_fee_paid' => 'nullable|boolean',
            'listing_status' => 'nullable|in:pending,approved,rejected',
            'status' => 'nullable|in:active,booked',
        ]);

        $data['user_id'] = $request->filled('owner_id') ? $request->owner_id : ($room->user_id ?: auth()->id());
        unset($data['owner_id']);

        try {
            $this->roomManagementService->updateRoom($room, $data, $request, true);

            return redirect()->route('admin.rooms.edit', $room->fresh())->with('success', 'Room details and media updated successfully.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'The room could not be updated. Please try again.');
        }
    }

    public function showRoom(Room $room)
    {
        $this->authorizeRoomScope($room);
        $isUnlocked = true;
        $isOwner = true;
        $subscriptionRemaining = 0;
        $room->load([
            'owner',
            'broker',
            'rejectionReasons',
            'propertyType',
            'propertyCategory',
            'roomTypeOption',
            'furnishingOption',
            'tenantOption',
        ]);
        $rejectionReasons = RejectionReason::where('is_active', true)->orderBy('reason')->get();

        return view('admin.rooms.show', compact('room', 'isUnlocked', 'isOwner', 'subscriptionRemaining', 'rejectionReasons'));
    }

    public function paymentsIndex(Request $request)
    {
        $query = Payment::with('user');
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(fn ($q) => $q->where('transaction_id', 'like', "%{$term}%")
                ->orWhere('gateway_order_id', 'like', "%{$term}%")->orWhere('reference_id', 'like', "%{$term}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', (float) $request->min_amount);
        }
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', (float) $request->max_amount);
        }
        $filtered = (clone $query);
        $paymentStats = [
            'total' => $filtered->count(),
            'collected' => (clone $filtered)->where('status', 'completed')->sum('amount'),
            'completed' => (clone $filtered)->where('status', 'completed')->count(),
            'pending' => (clone $filtered)->where('status', 'pending')->count(),
            'failed' => (clone $filtered)->where('status', 'failed')->count(),
        ];
        $payments = $query->latest()->paginate(20)->withQueryString();
        $types = Payment::whereNotNull('type')->distinct()->orderBy('type')->pluck('type');
        $gateways = Payment::whereNotNull('gateway')->distinct()->orderBy('gateway')->pluck('gateway');

        return view('admin.payments.index', compact('payments', 'paymentStats', 'types', 'gateways'));
    }

    public function contactMessages()
    {
        $messages = \App\Models\ContactMessage::latest()->paginate(15);

        return view('admin.contact-messages.index', compact('messages'));
    }

    public function deleteContactMessage($id)
    {
        $message = \App\Models\ContactMessage::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Contact message deleted successfully!');
    }

    public function markMessageAsRead($id)
    {
        $message = \App\Models\ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);

        \App\Models\AdminNotification::where('type', 'contact_inquiry')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'Message marked as read.');
    }

    /**
     * Contact Unlocks & Leads CRM
     */
    public function unlocks(Request $request)
    {
        $query = \App\Models\Enquiry::with(['user', 'room.owner', 'room.broker', 'payment'])
            ->where('unlocked', true);

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"))
                    ->orWhereHas('room', fn ($r) => $r->where('title', 'like', "%{$term}%")->orWhere('city', 'like', "%{$term}%"))
                    ->orWhereHas('room.owner', fn ($o) => $o->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('city')) {
            $query->whereHas('room', fn ($r) => $r->where('city', $request->city));
        }

        if ($request->filled('from')) {
            $query->whereDate('unlocked_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('unlocked_at', '<=', $request->date('to'));
        }

        if ($request->filled('method')) {
            $unlockMethod = $request->input('method');
            if ($unlockMethod === 'paid') {
                $query->whereNotNull('payment_id');
            } elseif ($unlockMethod === 'wallet') {
                $query->where('notes', 'like', '%Wallet%');
            } elseif ($unlockMethod === 'subscription') {
                $query->where('notes', 'like', '%Subscription%');
            } elseif ($unlockMethod === 'free') {
                $query->where(fn ($q) => $q->whereNull('payment_id')->where('notes', 'like', '%free%'));
            }
        }

        $filtered = clone $query;
        $unlockStats = [
            'total' => $filtered->count(),
            'today' => (clone $query)->whereDate('unlocked_at', today())->count(),
            'unique_users' => (clone $filtered)->distinct('user_id')->count('user_id'),
            'unique_rooms' => (clone $filtered)->distinct('room_id')->count('room_id'),
        ];

        $unlocks = $query->latest('unlocked_at')->paginate(20)->withQueryString();
        $cities = Room::whereNotNull('city')->distinct()->orderBy('city')->pluck('city');

        return view('admin.unlocks.index', compact('unlocks', 'unlockStats', 'cities'));
    }

    /**
     * Export Contact Unlocks to CSV
     */
    public function exportUnlocks(Request $request)
    {
        $query = \App\Models\Enquiry::with(['user', 'room.owner', 'room.broker', 'payment'])
            ->where('unlocked', true);

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"))
                    ->orWhereHas('room', fn ($r) => $r->where('title', 'like', "%{$term}%")->orWhere('city', 'like', "%{$term}%"))
                    ->orWhereHas('room.owner', fn ($o) => $o->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('city')) {
            $query->whereHas('room', fn ($r) => $r->where('city', $request->city));
        }

        if ($request->filled('from')) {
            $query->whereDate('unlocked_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('unlocked_at', '<=', $request->date('to'));
        }

        if ($request->filled('method')) {
            $unlockMethod = $request->input('method');
            if ($unlockMethod === 'paid') {
                $query->whereNotNull('payment_id');
            } elseif ($unlockMethod === 'wallet') {
                $query->where('notes', 'like', '%Wallet%');
            } elseif ($unlockMethod === 'subscription') {
                $query->where('notes', 'like', '%Subscription%');
            } elseif ($unlockMethod === 'free') {
                $query->where(fn ($q) => $q->whereNull('payment_id')->where('notes', 'like', '%free%'));
            }
        }

        $filename = 'contact_unlocks_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Unlock ID', 'Date & Time', 'User Name', 'User Phone', 'User Email', 'Property Title', 'City', 'Host Name', 'Host Phone', 'Host Type', 'Unlock Method', 'Payment Ref']);

            $query->latest('unlocked_at')->chunk(200, function ($unlocks) use ($handle) {
                foreach ($unlocks as $u) {
                    $host = $u->room?->listing_type === 'broker' ? ($u->room?->broker ?: $u->room?->owner) : $u->room?->owner;
                    fputcsv($handle, [
                        $u->id,
                        $u->unlocked_at ? $u->unlocked_at->format('Y-m-d H:i:s') : $u->created_at->format('Y-m-d H:i:s'),
                        $u->user?->name ?? 'N/A',
                        $u->user?->phone ?? 'N/A',
                        $u->user?->email ?? 'N/A',
                        $u->room?->title ?? 'Deleted Property',
                        $u->room?->city ?? 'N/A',
                        $host?->name ?? 'N/A',
                        $host?->phone ?? 'N/A',
                        ucfirst($u->room?->listing_type ?? 'owner'),
                        $u->notes ?? ($u->payment_id ? 'Paid Gateway' : 'Free / Quota'),
                        $u->payment?->transaction_id ?? $u->payment?->gateway_order_id ?? 'N/A',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export Payments to CSV with active filters
     */
    public function exportPayments(Request $request)
    {
        $query = Payment::with('user');
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(fn ($q) => $q->where('transaction_id', 'like', "%{$term}%")
                ->orWhere('gateway_order_id', 'like', "%{$term}%")->orWhere('reference_id', 'like', "%{$term}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', (float) $request->min_amount);
        }
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', (float) $request->max_amount);
        }

        $filename = 'payments_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Payment ID', 'Date & Time', 'User Name', 'User Phone', 'User Email', 'Type', 'Amount (INR)', 'Status', 'Gateway', 'Transaction ID', 'Gateway Order ID', 'Reference ID']);

            $query->latest()->chunk(200, function ($payments) use ($handle) {
                foreach ($payments as $p) {
                    fputcsv($handle, [
                        $p->id,
                        $p->created_at->format('Y-m-d H:i:s'),
                        $p->user?->name ?? 'Guest / Deleted',
                        $p->user?->phone ?? 'N/A',
                        $p->user?->email ?? 'N/A',
                        ucfirst($p->type ?? 'N/A'),
                        $p->amount,
                        strtoupper($p->status),
                        ucfirst($p->gateway ?? 'Razorpay'),
                        $p->transaction_id ?? 'N/A',
                        $p->gateway_order_id ?? 'N/A',
                        $p->reference_id ?? 'N/A',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Handle quick moderation action on a reported room
     */
    public function handleRoomModeration(Request $request, Room $room)
    {
        $this->authorizeRoomScope($room);
        $request->validate([
            'action' => 'required|in:dismiss_report,suspend_listing,warn_host',
            'note'   => 'nullable|string|max:1000',
        ]);

        $admin = auth()->user();
        $timestamp = now()->format('d M Y, h:i A');

        if ($request->action === 'dismiss_report') {
            $note = "[{$timestamp}] Report dismissed by Admin {$admin->name}. Listing marked normal.";
            $room->update([
                'moderation_status' => 'normal',
                'moderation_note'   => trim($room->moderation_note . "\n" . $note),
            ]);
            return back()->with('success', 'Report flag dismissed. Listing is now marked normal.');
        }

        if ($request->action === 'suspend_listing') {
            $note = "[{$timestamp}] Listing suspended by Admin {$admin->name}. Note: " . ($request->note ?: 'Policy violation');
            $room->update([
                'moderation_status' => 'suspended',
                'status'            => 'inactive',
                'moderation_note'   => trim($room->moderation_note . "\n" . $note),
            ]);
            return back()->with('success', 'Listing suspended from search and discovery.');
        }

        if ($request->action === 'warn_host') {
            $host = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;
            if ($host) {
                try {
                    \App\Models\UserNotification::send(
                        $host->id,
                        'warning',
                        "Warning: Action Required on '{$room->title}'",
                        $request->note ?: "Your listing has been reported for quality or contact guidelines. Please review and update details promptly.",
                        route('dashboard'),
                        'fa-triangle-exclamation'
                    );
                } catch (\Throwable $e) {}
            }
            return back()->with('success', "Warning notification dispatched to host {$host?->name}.");
        }

        return back();
    }

    /**
     * Dispute resolution: 1-click adjust member wallet balance or bonus unlocks
     */
    public function adjustMemberWallet(Request $request, User $user)
    {
        $data = $request->validate([
            'adjustment_type' => 'required|in:credit_balance,debit_balance,grant_unlocks',
            'amount'          => 'required|numeric|min:0.01|max:50000',
            'reason'          => 'required|string|max:255',
        ]);

        $admin = auth()->user();
        $amount = (float) $data['amount'];
        $reason = $data['reason'];

        DB::beginTransaction();
        try {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($data['adjustment_type'] === 'credit_balance') {
                $lockedUser->increment('wallet_balance', $amount);
                $msg = "Wallet Credited: ₹" . number_format($amount, 2) . " credited to your wallet balance. Reason: {$reason}";
                try {
                    \App\Models\UserNotification::send($lockedUser->id, 'wallet', 'Wallet Balance Credited', $msg, route('wallet.index'), 'fa-wallet');
                } catch (\Throwable $e) {}
            } elseif ($data['adjustment_type'] === 'debit_balance') {
                $amountToDebit = min($amount, (float) $lockedUser->wallet_balance);
                $lockedUser->decrement('wallet_balance', $amountToDebit);
                $msg = "Wallet Debited: ₹" . number_format($amountToDebit, 2) . " debited from your wallet. Reason: {$reason}";
                try {
                    \App\Models\UserNotification::send($lockedUser->id, 'wallet', 'Wallet Balance Adjusted', $msg, route('wallet.index'), 'fa-wallet');
                } catch (\Throwable $e) {}
            } elseif ($data['adjustment_type'] === 'grant_unlocks') {
                $unlocksToAdd = (int) $amount;
                $lockedUser->increment('free_unlocks', $unlocksToAdd);
                $msg = "Bonus Unlocks: {$unlocksToAdd} free contact unlocks credited to your account. Reason: {$reason}";
                try {
                    \App\Models\UserNotification::send($lockedUser->id, 'reward', 'Free Contact Unlocks Granted', $msg, route('dashboard'), 'fa-key');
                } catch (\Throwable $e) {}
            }

            try {
                \App\Models\AdminActivityLog::log(
                    'wallet_adjustment',
                    User::class,
                    $lockedUser->id,
                    "Admin {$admin->name} applied {$data['adjustment_type']} (Value: {$amount}) to {$lockedUser->name}. Reason: {$reason}"
                );
            } catch (\Throwable $e) {}

            DB::commit();

            return back()->with('success', "Member wallet adjustment applied successfully!");
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', 'Failed to adjust wallet balance. Please try again.');
        }
    }
}
