<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Room;
use App\Models\Enquiry;
use App\Models\Wishlist;
use App\Support\ReferralReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiDashboardController extends BaseApiController
{
    /**
     * Get dashboard statistics
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $stats = [];
        if (\App\Models\Setting::isEnabled('wallet_enabled', true)) {
            $stats['wallet_balance'] = (float) ($user->wallet_balance ?? 0);
        }

        if ($user->role === 'owner') {
            $stats['role_stats'] = [
                'total_rooms'     => Room::where('user_id', $user->id)->count(),
                'active_rooms'    => Room::where('user_id', $user->id)->where('status', 'active')->where('listing_status', 'approved')->count(),
                'pending_rooms'   => Room::where('user_id', $user->id)->where('listing_status', 'pending')->count(),
                'rejected_rooms'  => Room::where('user_id', $user->id)->where('listing_status', 'rejected')->count(),
                'booked_rooms'    => Room::where('user_id', $user->id)->where('status', 'booked')->count(),
                'featured_rooms'  => Room::where('user_id', $user->id)->where('is_featured', true)->count(),
                'total_enquiries' => Enquiry::whereIn('room_id', Room::where('user_id', $user->id)->pluck('id'))->count(),
            ];
        } elseif ($user->role === 'broker') {
            $stats['role_stats'] = [
                'total_properties'    => Room::where('broker_id', $user->id)->count(),
                'active_properties'   => Room::where('broker_id', $user->id)->where('status', 'active')->where('listing_status', 'approved')->count(),
                'pending_properties'  => Room::where('broker_id', $user->id)->where('listing_status', 'pending')->count(),
                'rejected_properties' => Room::where('broker_id', $user->id)->where('listing_status', 'rejected')->count(),
                'featured_properties' => Room::where('broker_id', $user->id)->where('is_featured', true)->count(),
                'total_leads'         => Enquiry::whereIn('room_id', Room::where('broker_id', $user->id)->pluck('id'))->count(),
                'is_broker_active'    => (bool) $user->is_broker_active,
            ];
        } elseif ($user->role === 'colony_owner') {
            $colonies = \App\Models\Colony::where('user_id', $user->id);
            $stats['role_stats'] = [
                'total_colonies' => (clone $colonies)->count(),
                'active_colonies' => (clone $colonies)->where('status', 'active')->count(),
                'total_leads' => \App\Models\ColonyEnquiry::whereIn('colony_id', (clone $colonies)->select('id'))->count(),
                'total_views' => (int) (clone $colonies)->sum('views_count'),
            ];
        } else {
            $stats['role_stats'] = [
                'unlocked_contacts' => Enquiry::where('user_id', $user->id)->where('unlocked', true)->count(),
                'wishlist_count'    => Wishlist::where('user_id', $user->id)->count(),
            ];
        }

        return $this->sendSuccess($stats, 'Dashboard data fetched successfully');
    }

    /**
     * Get referral stats and link
     */
    public function referralStats()
    {
        if (!\App\Models\Setting::isEnabled('referral_enabled', true)) {
            return $this->sendError('Referral program is currently disabled.', [], 503);
        }

        $user = Auth::user();
        
        $referrals = \App\Models\User::where('referred_by_id', $user->id)
            ->select('name', 'email', 'created_at')
            ->latest()
            ->get();

        return $this->sendSuccess([
            'referral_code' => $user->referral_code,
            'referral_link' => route('referral.track', ['code' => $user->referral_code]),
            'total_referrals' => $referrals->count(),
            'referrals' => $referrals,
            'rewards' => [
                'refer_reward' => ReferralReward::forReferrer(),
                'join_reward' => ReferralReward::forNewUser(),
            ]
        ]);
    }
}
