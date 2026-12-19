<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Colony;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class AdminSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $results = [];

        // 1. Properties
        $rooms = Room::query()
            ->where('title', 'like', "%{$q}%")
            ->orWhere('city', 'like', "%{$q}%")
            ->orWhere('id', $q)
            ->limit(5)
            ->get(['id', 'title', 'city', 'purpose', 'rent', 'price', 'listing_status']);

        foreach ($rooms as $r) {
            $amount = $r->purpose === 'sell' ? '₹' . number_format($r->price) : '₹' . number_format($r->rent) . '/mo';
            $results[] = [
                'category' => 'Properties',
                'title' => '#' . $r->id . ' ' . $r->title,
                'subtitle' => strtoupper($r->purpose) . ' • ' . $r->city . ' • ' . $amount . ' • [' . $r->listing_status . ']',
                'url' => route('admin.rooms.show', $r->id),
                'icon' => 'fa-building',
            ];
        }

        // 2. Colonies
        $colonies = Colony::query()
            ->where('name', 'like', "%{$q}%")
            ->orWhere('city', 'like', "%{$q}%")
            ->orWhere('id', $q)
            ->limit(5)
            ->get(['id', 'name', 'city', 'status']);

        foreach ($colonies as $c) {
            $results[] = [
                'category' => 'Colonies',
                'title' => $c->name,
                'subtitle' => $c->city . ' • Status: ' . $c->status,
                'url' => route('admin.colonies.show', $c->id),
                'icon' => 'fa-map-marked-alt',
            ];
        }

        // 3. Users & Owners
        $users = User::query()
            ->whereIn('role', ['user', 'owner', 'colony_owner'])
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%")
                      ->orWhere('id', $q);
            })
            ->limit(5)
            ->get(['id', 'name', 'email', 'phone', 'role', 'verification_status']);

        foreach ($users as $u) {
            $results[] = [
                'category' => 'Members',
                'title' => $u->name,
                'subtitle' => str_replace('_', ' ', ucfirst($u->role)) . ' • ' . ($u->phone ?: $u->email) . ' • KYC: ' . $u->verification_status,
                'url' => match ($u->role) {
                    'owner' => route('admin.owners.detail', $u->id),
                    'colony_owner' => route('admin.colony-owners.show', $u->id),
                    default => route('admin.users.detail', $u->id),
                },
                'icon' => 'fa-user',
            ];
        }

        // 4. Brokers
        $brokers = User::query()
            ->where('role', 'broker')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('agency_name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%")
                      ->orWhere('id', $q);
            })
            ->limit(5)
            ->get(['id', 'name', 'agency_name', 'phone', 'broker_verification_status']);

        foreach ($brokers as $b) {
            $results[] = [
                'category' => 'Brokers',
                'title' => $b->agency_name ?: $b->name,
                'subtitle' => 'Agent: ' . $b->name . ' • ' . $b->phone . ' • Verification: ' . $b->broker_verification_status,
                'url' => route('admin.brokers.show', $b->id),
                'icon' => 'fa-handshake',
            ];
        }

        // 5. Payments
        $payments = Payment::query()
            ->where(function ($query) use ($q) {
                $query->where('gateway_order_id', 'like', "%{$q}%")
                      ->orWhere('transaction_id', 'like', "%{$q}%")
                      ->orWhere('reference_id', 'like', "%{$q}%");
                if (is_numeric($q)) {
                    $query->orWhere('id', (int) $q);
                }
            })
            ->limit(5)
            ->get(['id', 'amount', 'status', 'created_at']);

        foreach ($payments as $p) {
            $results[] = [
                'category' => 'Transactions',
                'title' => 'Payment #' . $p->id . ' (₹' . number_format($p->amount) . ')',
                'subtitle' => 'Status: ' . strtoupper($p->status) . ' • ' . $p->created_at->format('d M Y'),
                'url' => route('admin.payments.index', ['search' => $q]),
                'icon' => 'fa-credit-card',
            ];
        }

        // 6. Staff
        $staff = User::query()
            ->where('role', 'admin')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%");
            })
            ->with('adminRole')
            ->limit(3)
            ->get();

        foreach ($staff as $s) {
            $results[] = [
                'category' => 'Staff Employees',
                'title' => $s->name,
                'subtitle' => 'Role: ' . ($s->adminRole?->name ?? 'Super Admin') . ' • ' . $s->email,
                'url' => route('admin.staff.index', ['search' => $s->email]),
                'icon' => 'fa-user-shield',
            ];
        }

        return response()->json(['results' => $results]);
    }
}
