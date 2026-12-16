<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $baseRooms = Room::where('user_id', Auth::id());
        $rentEnabled = \App\Models\Setting::isRentEnabled();
        $sellEnabled = \App\Models\Setting::isSellEnabled();
        if (!$rentEnabled && !$sellEnabled) {
            $baseRooms->whereRaw('1 = 0');
        } elseif (!$rentEnabled) {
            $baseRooms->where('purpose', 'sell');
        } elseif (!$sellEnabled) {
            $baseRooms->where('purpose', 'rent');
        }

        $rooms = (clone $baseRooms)->count();
        $contactUnlocks = \App\Models\Enquiry::where('unlocked', true)->whereHas('room', function ($q) {
            $q->where('user_id', Auth::id());
        })->count();
        $featuredRooms = (clone $baseRooms)
            ->where('is_featured', true)
            ->count();
        $activeRooms = (clone $baseRooms)
            ->where('status', 'active')
            ->where('listing_status', 'approved')
            ->count();
        $pendingRooms = (clone $baseRooms)
            ->where('listing_status', 'pending')
            ->count();
        $recentRooms = (clone $baseRooms)
            ->with('rejectionReasons')
            ->latest()
            ->take(3)
            ->get();

        // Active subscription plan
        $activePlan = \App\Models\Subscription::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('plan')
            ->latest()
            ->first();

        return view('owner.dashboard', compact('rooms', 'activeRooms', 'pendingRooms', 'contactUnlocks', 'featuredRooms', 'recentRooms', 'activePlan'));
    }

    public function rooms(Request $request)
    {
        $query = Room::where('user_id', Auth::id());
        $rentEnabled = \App\Models\Setting::isRentEnabled();
        $sellEnabled = \App\Models\Setting::isSellEnabled();
        if (!$rentEnabled && !$sellEnabled) {
            $query->whereRaw('1 = 0');
        } elseif (!$rentEnabled) {
            $query->where('purpose', 'sell');
        } elseif (!$sellEnabled) {
            $query->where('purpose', 'rent');
        }

        if ($filter = $request->get('status')) {
            if ($filter === 'active') {
                $query->where('status', 'active')->where('listing_status', 'approved');
            } elseif ($filter === 'pending') {
                $query->where('listing_status', 'pending');
            } elseif ($filter === 'rejected') {
                $query->where('listing_status', 'rejected');
            } elseif ($filter === 'booked') {
                $query->whereIn('status', ['booked', 'rented', 'sold', 'under_offer']);
            }
        }

        $myRooms = $query->with('rejectionReasons')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $countBase = Room::where('user_id', Auth::id());
        if (!$rentEnabled && !$sellEnabled) {
            $countBase->whereRaw('1 = 0');
        } elseif (!$rentEnabled) {
            $countBase->where('purpose', 'sell');
        } elseif (!$sellEnabled) {
            $countBase->where('purpose', 'rent');
        }
        $roomCounts = [
            'all'      => (clone $countBase)->count(),
            'active'   => (clone $countBase)->where('status', 'active')->where('listing_status', 'approved')->count(),
            'pending'  => (clone $countBase)->where('listing_status', 'pending')->count(),
            'rejected' => (clone $countBase)->where('listing_status', 'rejected')->count(),
            'booked'   => (clone $countBase)->whereIn('status', ['booked', 'rented', 'sold', 'under_offer'])->count(),
        ];

        return view('owner.rooms.index', compact('myRooms', 'roomCounts'));
    }

    public function enquiries()
    {
        $roomIds = Room::where('user_id', Auth::id())->pluck('id');

        $enquiries = \App\Models\Enquiry::whereIn('room_id', $roomIds)
            ->with(['user:id,name,phone,email', 'room:id,title,slug,city,photo,photos,status,user_id,purpose,price,rent', 'payment:id,gateway,amount,status'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total'       => \App\Models\Enquiry::whereIn('room_id', $roomIds)->count(),
            'site_visits' => \App\Models\Enquiry::whereIn('room_id', $roomIds)->where('enquiry_type', 'site_visit')->count(),
            'today'       => \App\Models\Enquiry::whereIn('room_id', $roomIds)->whereDate('created_at', today())->count(),
            'rooms'       => \App\Models\Enquiry::whereIn('room_id', $roomIds)->distinct('room_id')->count('room_id'),
        ];

        return view('owner.enquiries.index', compact('enquiries', 'stats'));
    }
}
