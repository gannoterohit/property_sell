<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $rooms = Room::where('user_id', Auth::id())->count();
        $contactUnlocks = \App\Models\Enquiry::where('unlocked', true)->whereHas('room', function ($q) {
            $q->where('user_id', Auth::id());
        })->count();
        $featuredRooms = Room::where('user_id', Auth::id())
            ->where('is_featured', true)
            ->count();
        $activeRooms = Room::where('user_id', Auth::id())
            ->where('status', 'active')
            ->where('listing_status', 'approved')
            ->count();
        $pendingRooms = Room::where('user_id', Auth::id())
            ->where('listing_status', 'pending')
            ->count();
        $recentRooms = Room::where('user_id', Auth::id())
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

        $roomCounts = [
            'all'      => Room::where('user_id', Auth::id())->count(),
            'active'   => Room::where('user_id', Auth::id())->where('status', 'active')->where('listing_status', 'approved')->count(),
            'pending'  => Room::where('user_id', Auth::id())->where('listing_status', 'pending')->count(),
            'rejected' => Room::where('user_id', Auth::id())->where('listing_status', 'rejected')->count(),
            'booked'   => Room::where('user_id', Auth::id())->whereIn('status', ['booked', 'rented', 'sold', 'under_offer'])->count(),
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
