<?php

namespace App\Services;

use App\Models\BrokerPayment;
use App\Models\BrokerReview;
use App\Models\Complaint;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\Payment;
use App\Models\Room;
use App\Models\SearchLog;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    /**
     * Build the entire dashboard view payload for the given admin user.
     */
    public function getDashboardData(?User $admin): array
    {
        $allowed = fn (string $permission) => $admin?->hasAdminPermission($permission) ?? false;

        $access = [
            'listings'        => $allowed('listings.view'),
            'people'          => $allowed('people.view'),
            'support'         => $allowed('support.view'),
            'finance'         => $allowed('finance.view'),
            'content'         => $allowed('content.view'),
            'reports'         => $allowed('reports.view'),
            'settings'        => $allowed('settings.manage'),
            'staff'           => $allowed('staff.manage'),
            'activity'        => $allowed('activity.view'),
            'listings_manage' => $allowed('listings.manage'),
            'people_manage'   => $allowed('people.manage'),
            'support_manage'  => $allowed('support.manage'),
            'finance_manage'  => $allowed('finance.manage'),
            'content_manage'  => $allowed('content.manage'),
            'reports_manage'  => $allowed('reports.manage'),
            'brokers'         => \App\Models\Setting::isBrokerModuleEnabled() && $allowed('brokers.view'),
            'brokers_manage'  => \App\Models\Setting::isBrokerModuleEnabled() && $allowed('brokers.manage'),
        ];

        $data = ['access' => $access, 'revenueData' => array_fill(0, 12, 0)];
        $actionQueues = [];
        $quickLinks = [];

        if ($access['listings']) {
            $roomBase = Room::query()->forStaff();
            $pendingRooms = (clone $roomBase)->where('listing_status', 'pending')->count();
            $reportedRooms = (clone $roomBase)->where('moderation_status', 'reported')->count();
            $data = array_merge($data, [
                'rooms'           => (clone $roomBase)->count(),
                'activeRooms'     => (clone $roomBase)->where('status', 'active')->where('listing_status', 'approved')->where('listing_fee_paid', true)->count(),
                'activeRentRooms' => (clone $roomBase)->where('status', 'active')->where('listing_status', 'approved')->where('purpose', 'rent')->count(),
                'activeSellRooms' => (clone $roomBase)->where('status', 'active')->where('listing_status', 'approved')->where('purpose', 'sell')->count(),
                'approvedRooms'   => (clone $roomBase)->where('listing_status', 'approved')->count(),
                'pendingRooms'    => $pendingRooms,
                'reportedRooms'   => $reportedRooms,
                'rejectedRooms'   => (clone $roomBase)->where('listing_status', 'rejected')->count(),
                'recentRooms'     => (clone $roomBase)->with('owner')->latest()->limit(5)->get(),
            ]);

            $actionQueues[] = [
                'label' => 'Pending room approvals',
                'count' => $pendingRooms,
                'route' => route('admin.all-rooms', ['listing_status' => 'pending']),
                'icon'  => 'fa-house-circle-exclamation',
            ];

            if ($reportedRooms > 0) {
                $actionQueues[] = [
                    'label' => 'Reported / Flagged listings',
                    'count' => $reportedRooms,
                    'route' => route('admin.all-rooms', ['moderation_status' => 'reported']),
                    'icon'  => 'fa-flag text-red-500',
                ];
            }

            $quickLinks[] = ['label' => 'All listings', 'route' => route('admin.all-rooms'), 'icon' => 'fa-building'];
            $quickLinks[] = ['label' => 'Contact Unlocks (Leads)', 'route' => route('admin.unlocks.index'), 'icon' => 'fa-unlock-keyhole'];
            if ($access['listings_manage']) {
                $quickLinks[] = ['label' => 'Add room', 'route' => route('admin.rooms.create'), 'icon' => 'fa-plus'];
            }
        }

        $coloniesOn = \App\Models\Setting::isColoniesEnabled();
        $brokerOn = \App\Models\Setting::isBrokerModuleEnabled();
        $ownerOn = \App\Models\Setting::isOwnerModuleEnabled();

        if ($access['people']) {
            $data = array_merge($data, [
                'users'           => User::where('role', 'user')->count(),
                'owners'          => $ownerOn ? User::where('role', 'owner')->count() : 0,
                'colonyOwners'    => $coloniesOn ? User::where('role', 'colony_owner')->count() : 0,
                'blockedAccounts' => User::whereIn('role', ['user', 'owner', 'broker', 'colony_owner'])->where('is_blocked', true)->count(),
                'recentUsers'     => User::where('role', 'user')->latest()->limit(5)->get(),
                'recentOwners'    => $ownerOn ? User::where('role', 'owner')->withCount('rooms')->latest()->limit(5)->get() : collect(),
            ]);

            if ($ownerOn) {
                $actionQueues[] = [
                    'label' => 'Pending owner KYC',
                    'count' => User::where('role', 'owner')->where('verification_status', 'pending')->count(),
                    'route' => route('admin.owners', ['verification_status' => 'pending']),
                    'icon'  => 'fa-id-card',
                ];
            }

            $quickLinks[] = ['label' => 'Users & members', 'route' => route('admin.members.index'), 'icon' => 'fa-users'];
            if ($ownerOn && $access['people_manage']) {
                $quickLinks[] = ['label' => 'Add owner', 'route' => route('admin.owners.create'), 'icon' => 'fa-user-plus'];
            }
        }

        if ($access['brokers']) {
            $pendingBrokers = User::where('role', 'broker')->where('broker_verification_status', 'pending')->count();
            $data = array_merge($data, [
                'brokers'         => User::where('role', 'broker')->count(),
                'pendingBrokers'  => $pendingBrokers,
                'approvedBrokers' => User::where('role', 'broker')->where('broker_verification_status', 'approved')->count(),
                'recentBrokers'   => User::where('role', 'broker')->latest()->limit(5)->get(),
            ]);

            $actionQueues[] = [
                'label' => 'Pending broker verification',
                'count' => $pendingBrokers,
                'route' => route('admin.brokers.index', ['verification_status' => 'pending']),
                'icon'  => 'fa-user-tie',
            ];

            $pendingReviews = BrokerReview::where('status', 'pending')->count();
            if ($pendingReviews > 0) {
                $actionQueues[] = [
                    'label' => 'Pending broker reviews',
                    'count' => $pendingReviews,
                    'route' => route('admin.broker-reviews.index', ['status' => 'pending']),
                    'icon'  => 'fa-star',
                ];
            }

            $expiringSpotlights = User::where('role', 'broker')
                ->where('is_featured_agency', true)
                ->whereNotNull('featured_agency_expires_at')
                ->whereBetween('featured_agency_expires_at', [now(), now()->addDays(7)])
                ->get(['id', 'name', 'agency_name', 'phone', 'featured_agency_expires_at']);

            $data['expiringSpotlights'] = $expiringSpotlights;
            if ($expiringSpotlights->isNotEmpty()) {
                $actionQueues[] = [
                    'label' => 'Spotlights expiring in 7 days',
                    'count' => $expiringSpotlights->count(),
                    'route' => route('admin.brokers.index', ['featured' => '1']),
                    'icon'  => 'fa-crown',
                ];
            }

            $quickLinks[] = ['label' => 'Brokers', 'route' => route('admin.brokers.index'), 'icon' => 'fa-user-tie'];
            $quickLinks[] = ['label' => 'Broker Reviews', 'route' => route('admin.broker-reviews.index'), 'icon' => 'fa-star'];
        }

        if ($access['support']) {
            $openComplaints = Complaint::whereNotIn('status', ['resolved', 'rejected', 'closed'])->count();
            $unreadContacts = ContactMessage::where('is_read', false)->count();

            $data['openComplaints'] = $openComplaints;
            $data['unreadContacts'] = $unreadContacts;
            $data['recentComplaints'] = Complaint::with('assignee:id,name')->latest()->limit(5)->get();

            $actionQueues[] = [
                'label' => 'Unresolved complaints',
                'count' => $openComplaints,
                'route' => route('admin.complaints.index', ['status' => 'open']),
                'icon'  => 'fa-shield-halved',
            ];
            $actionQueues[] = [
                'label' => 'Unread contact enquiries',
                'count' => $unreadContacts,
                'route' => route('admin.contact-messages.index'),
                'icon'  => 'fa-envelope',
            ];

            $quickLinks[] = ['label' => 'Support tickets', 'route' => route('admin.complaints.index'), 'icon' => 'fa-headset'];
            $quickLinks[] = ['label' => 'Contact enquiries', 'route' => route('admin.contact-messages.index'), 'icon' => 'fa-envelope'];
        }

        if ($access['finance']) {
            $types = ['listing', 'broker_listing', 'featured', 'broker_featured', 'unlock', 'subscription'];
            $completed = Payment::where('status', 'completed')->whereIn('type', $types);
            $brokerCompleted = BrokerPayment::where('status', 'completed');

            $totalEarnings = (clone $completed)->sum('amount') + (clone $brokerCompleted)->sum('amount');
            $todayEarnings = (clone $completed)->whereDate('created_at', today())->sum('amount') + (clone $brokerCompleted)->whereDate('created_at', today())->sum('amount');
            $currentMonthEarnings = (clone $completed)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->sum('amount') + (clone $brokerCompleted)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->sum('amount');
            $lastMonthEarnings = (clone $completed)->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('amount') + (clone $brokerCompleted)->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('amount');

            $data = array_merge($data, [
                'totalEarnings'        => $totalEarnings,
                'todayEarnings'        => $todayEarnings,
                'currentMonthEarnings' => $currentMonthEarnings,
                'lastMonthEarnings'    => $lastMonthEarnings,
                'recentPayments'       => Payment::with('user')->latest()->limit(5)->get(),
            ]);

            $monthSql = DB::getDriverName() === 'sqlite' ? "CAST(strftime('%m', created_at) AS INTEGER)" : 'MONTH(created_at)';
            $monthly = (clone $completed)->selectRaw("{$monthSql} month, SUM(amount) total")->whereYear('created_at', now()->year)->groupByRaw($monthSql)->pluck('total', 'month');
            $brokerMonthly = (clone $brokerCompleted)->selectRaw("{$monthSql} month, SUM(amount) total")->whereYear('created_at', now()->year)->groupByRaw($monthSql)->pluck('total', 'month');
            $data['revenueData'] = collect(range(1, 12))->map(fn ($month) => (float) (($monthly[$month] ?? 0) + ($brokerMonthly[$month] ?? 0)))->all();
            $data['percentageChange'] = $lastMonthEarnings > 0 ? (($currentMonthEarnings - $lastMonthEarnings) / $lastMonthEarnings) * 100 : 0;

            $actionQueues[] = [
                'label' => 'Failed / pending payments',
                'count' => Payment::whereIn('status', ['failed', 'pending'])->count() + BrokerPayment::whereIn('status', ['failed', 'pending'])->count(),
                'route' => route('admin.payments.index', ['status' => 'pending']),
                'icon'  => 'fa-credit-card',
            ];

            $quickLinks[] = ['label' => 'Payments', 'route' => route('admin.payments.index'), 'icon' => 'fa-credit-card'];
            $quickLinks[] = ['label' => 'Plans', 'route' => route('admin.plans.index'), 'icon' => 'fa-tags'];
            if ($access['finance_manage']) {
                $quickLinks[] = ['label' => 'Payments', 'route' => route('admin.payments.index'), 'icon' => 'fa-credit-card'];
            }
        }

        if ($access['content']) {
            $data['contentStats'] = [
                'blogs'         => \App\Models\Blog::count(),
                'offers'        => \App\Models\Offer::count(),
                'pages'         => \App\Models\CmsPage::where('slug', '!=', 'how-it-works')->count(),
                'home_features' => \App\Models\HomeFeature::count(),
                'how_it_works'  => \App\Models\HowItWorksItem::count(),
                'testimonials'  => \App\Models\Testimonial::count(),
            ];

            $quickLinks[] = ['label' => 'Blogs', 'route' => route('admin.blogs.index'), 'icon' => 'fa-newspaper'];
            $quickLinks[] = ['label' => 'Offers', 'route' => route('admin.offers.index'), 'icon' => 'fa-bullhorn'];
            $quickLinks[] = ['label' => 'Why Choose Us', 'route' => route('admin.home-features.index'), 'icon' => 'fa-circle-check'];
            $quickLinks[] = ['label' => 'How It Works', 'route' => route('admin.how-it-works.index'), 'icon' => 'fa-route'];
            $quickLinks[] = ['label' => 'Testimonials', 'route' => route('admin.testimonials.index'), 'icon' => 'fa-star'];
        }

        if ($access['reports']) {
            $data['reportStats'] = [
                'searches_today' => SearchLog::whereDate('created_at', today())->count(),
                'unlocks_today'  => Enquiry::where('unlocked', true)->whereDate('unlocked_at', today())->count(),
            ];

            $marketOpportunities = collect();
            try {
                $topSearchLogs = SearchLog::whereNotNull('city')
                    ->where('city', '!=', '')
                    ->select('city', DB::raw('count(*) as searches'))
                    ->groupBy('city')
                    ->orderByDesc('searches')
                    ->limit(10)
                    ->get();

                if ($topSearchLogs->isNotEmpty()) {
                    $searchCities = $topSearchLogs->pluck('city')->all();
                    $roomsByCity = Room::whereIn('city', $searchCities)
                        ->where('status', 'active')
                        ->select('city', DB::raw('count(*) as total'))
                        ->groupBy('city')
                        ->pluck('total', 'city');

                    $marketOpportunities = $topSearchLogs->map(function ($log) use ($roomsByCity) {
                        $roomsCount = (int) ($roomsByCity[$log->city] ?? 0);
                        return [
                            'city'     => $log->city,
                            'searches' => $log->searches,
                            'rooms'    => $roomsCount,
                            'ratio'    => $roomsCount > 0 ? round($log->searches / $roomsCount, 1) : $log->searches,
                            'status'   => $roomsCount === 0 ? 'Zero Supply' : ($roomsCount <= 2 ? 'High Demand' : 'Healthy'),
                        ];
                    })
                    ->sortByDesc('ratio')
                    ->take(4)
                    ->values();
                }
            } catch (\Throwable $e) {
                report($e);
            }
            $data['marketOpportunities'] = $marketOpportunities;

            $quickLinks[] = ['label' => 'Business reports', 'route' => route('admin.reports'), 'icon' => 'fa-chart-pie'];
        }

        if ($access['settings']) {
            $quickLinks[] = ['label' => 'Business settings', 'route' => route('admin.settings'), 'icon' => 'fa-gear'];
            $quickLinks[] = ['label' => 'Data maintenance', 'route' => route('admin.data-maintenance.index'), 'icon' => 'fa-database'];
        }
        if ($access['staff']) {
            $quickLinks[] = ['label' => 'Staff & roles', 'route' => route('admin.staff.index'), 'icon' => 'fa-users-gear'];
        }
        if ($access['activity']) {
            $quickLinks[] = ['label' => 'Activity logs', 'route' => route('admin.activity.index'), 'icon' => 'fa-clock-rotate-left'];
        }

        // Today's Operational Business Snapshot (scoped per staff restrictions)
        $snapshotCacheKey = 'admin_today_snapshot_' . ($admin?->id ?? 'guest') . '_' . ($brokerOn ? 'b1' : 'b0');
        $todaySnapshot = Cache::remember($snapshotCacheKey, 60, function () use ($brokerOn) {
            $todayUsers = User::where('role', 'user')->whereDate('created_at', today())->count();
            $yesterdayUsers = User::where('role', 'user')->whereDate('created_at', today()->subDay())->count();

            $roomBase = Room::query()->forStaff();
            $todayRooms = (clone $roomBase)->whereDate('created_at', today())->count();
            $yesterdayRooms = (clone $roomBase)->whereDate('created_at', today()->subDay())->count();

            $todayUnlocks = Enquiry::where('unlocked', true)->whereDate('unlocked_at', today())->count();
            $yesterdayUnlocks = Enquiry::where('unlocked', true)->whereDate('unlocked_at', today()->subDay())->count();

            $todayRevenue = Payment::where('status', 'completed')->whereDate('created_at', today())->sum('amount')
                + ($brokerOn ? BrokerPayment::where('status', 'completed')->whereDate('created_at', today())->sum('amount') : 0);
            $yesterdayRevenue = Payment::where('status', 'completed')->whereDate('created_at', today()->subDay())->sum('amount')
                + ($brokerOn ? BrokerPayment::where('status', 'completed')->whereDate('created_at', today()->subDay())->sum('amount') : 0);

            return [
                'users'   => ['today' => $todayUsers, 'yesterday' => $yesterdayUsers, 'diff' => $todayUsers - $yesterdayUsers],
                'rooms'   => ['today' => $todayRooms, 'yesterday' => $yesterdayRooms, 'diff' => $todayRooms - $yesterdayRooms],
                'unlocks' => ['today' => $todayUnlocks, 'yesterday' => $yesterdayUnlocks, 'diff' => $todayUnlocks - $yesterdayUnlocks],
                'revenue' => ['today' => $todayRevenue, 'yesterday' => $yesterdayRevenue, 'diff' => $todayRevenue - $yesterdayRevenue],
            ];
        });

        $data['todaySnapshot'] = $todaySnapshot;

        // Stale SLA Alerts (scoped for staff)
        $staleComplaints = Complaint::whereNull('assigned_to')
            ->whereNotIn('status', ['resolved', 'rejected', 'closed'])
            ->where('created_at', '<', now()->subHours(24))
            ->count();
        $staleRooms = Room::query()->forStaff()->where('listing_status', 'pending')
            ->where('created_at', '<', now()->subHours(24))
            ->count();
        $overdueComplaints = Complaint::whereNotIn('status', ['resolved', 'rejected', 'closed'])
            ->where('due_at', '<', now())
            ->count();

        $data['slaAlerts'] = [
            'staleComplaints'   => $staleComplaints,
            'staleRooms'        => $staleRooms,
            'overdueComplaints' => $overdueComplaints,
            'totalAlerts'       => $staleComplaints + $staleRooms + $overdueComplaints,
        ];

        if ($staleComplaints > 0) {
            $actionQueues[] = [
                'label' => 'Complaints unassigned >24h',
                'count' => $staleComplaints,
                'route' => route('admin.complaints.index', ['assigned' => 'unassigned']),
                'icon'  => 'fa-triangle-exclamation',
            ];
        }
        if ($staleRooms > 0) {
            $actionQueues[] = [
                'label' => 'Rooms pending approval >24h',
                'count' => $staleRooms,
                'route' => route('admin.all-rooms', ['listing_status' => 'pending']),
                'icon'  => 'fa-clock-rotate-left',
            ];
        }

        $data['actionQueues'] = $actionQueues;
        $data['quickLinks'] = $quickLinks;

        return $data;
    }
}
