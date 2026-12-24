<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Models\BrokerSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PlatformAvailability
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $disabledRentRoute = !$this->enabled('module_rent_enabled', true)
            && ($request->routeIs('rooms.rent', 'seo.city.rent')
                || $request->is('rent', 'properties-for-rent'));
        $disabledAdminPropertyMutation = !$this->enabled('module_rent_enabled', true)
            && !$this->enabled('module_sell_enabled', true)
            && $request->routeIs(
                'admin.rooms.create',
                'admin.rooms.store',
                'admin.rooms.edit',
                'admin.rooms.update'
            );
        $disabledSellRoute = !$this->enabled('module_sell_enabled', true)
            && ($request->routeIs('rooms.buy', 'seo.city.sell', 'seo.city.flats-sale', 'seo.city.plots-sale')
                || $request->is('buy', 'properties-for-sale'));
        $disabledColoniesRoute = !$this->enabled('module_colonies_enabled', true)
            && $this->isColonyRoute($request);

        $disabledBrokerPaymentVerification = $user?->role === 'broker'
            && !Setting::isBrokerModuleEnabled()
            && $request->is('payment/razorpay/verify', 'api/v1/payments/verify');

        if ($this->alwaysAllowed($request)
            && !$disabledBrokerPaymentVerification
            && !$disabledColoniesRoute
            && !$disabledSellRoute
            && !$disabledRentRoute
            && !$disabledAdminPropertyMutation) {
            return $next($request);
        }

        if ($user?->role === 'admin'
            && !$disabledColoniesRoute
            && !$disabledSellRoute
            && !$disabledRentRoute
            && !$disabledAdminPropertyMutation) {
            return $next($request);
        }

        if ($this->enabled('maintenance_mode')) {
            return $this->unavailable($request, 'maintenance');
        }

        // Support mobile API specific maintenance toggle (allow settings endpoint so app can fetch status/update info)
        if ($request->is('api/*') && !$this->enabled('mobile_api_enabled', true) && !$request->is('api/v1/settings')) {
            return $this->unavailable($request, 'mobile_api');
        }

        if (!$this->enabled('owner_module_enabled', true)
            && (($request->is('register') && $request->query('role') === 'owner')
                || ($request->is('verify-registration-otp') && $request->input('role') === 'owner')
                || ($request->is('api/v1/auth/register') && $request->input('role') === 'owner'))) {
            return $this->unavailable($request, 'owner_module');
        }

        if (!$this->enabled('colony_owner_module_enabled', true)
            && (($request->is('register') && $request->query('role') === 'colony_owner')
                || ($request->is('verify-registration-otp') && $request->input('role') === 'colony_owner')
                || ($request->is('api/v1/auth/register') && $request->input('role') === 'colony_owner'))) {
            return $this->unavailable($request, 'colony_owner_module');
        }

        if (!Setting::isBrokerModuleEnabled()
            && ($request->is('register/broker')
                || ($request->is('register') && $request->query('role') === 'broker'))) {
            return $this->unavailable($request, 'broker_module');
        }

        if (!$this->enabled('new_listings_enabled', true) && ($request->routeIs(
            'rooms.create', 'rooms.store', 'rooms.drafts.save',
            'owner.rooms.create', 'owner.rooms.store', 'owner.rooms.drafts.save',
            'agent.rooms.create', 'agent.rooms.store', 'agent.rooms.drafts.save',
            'agent.rooms.duplicate'
        ) || ($request->is(
            'api/v1/owner/rooms',
            'api/v1/broker/rooms',
            'api/v1/owner/rooms/drafts/save',
            'api/v1/broker/rooms/drafts/save'
        ) && $request->isMethod('post')))) {
            return $this->unavailable($request, 'listings');
        }

        if (!$this->enabled('property_enquiry_enabled', true) && ($request->routeIs('rooms.enquire', 'colonies.enquire')
            || $request->is('api/v1/rooms/*/enquire', 'api/v1/colonies/*/enquire'))) {
            return $this->unavailable($request, 'enquiries');
        }

        if (!$this->enabled('contact_unlock_enabled', true) && ($request->routeIs('unlock.contact')
            || $request->is('api/v1/unlock/*'))) {
            return $this->unavailable($request, 'unlock');
        }

        if (!$this->enabled('subscription_enabled', true) && ($request->routeIs('subscription.purchase', 'subscribe', 'plans')
            || $request->is('api/v1/subscriptions/*', 'api/v1/subscriptions'))) {
            return $this->unavailable($request, 'subscriptions');
        }

        if (!$this->enabled('payments_enabled', true) && ($request->routeIs(
            'unlock.contact', 'razorpay.createOrder', 'subscription.purchase', 'subscribe',
            'owner.rooms.featured', 'agent.rooms.featured', '*.rooms.featured'
        ) || $request->is('api/v1/unlock/*', 'api/v1/payments/*', 'api/v1/subscriptions/purchase'))) {
            return $this->unavailable($request, 'payments');
        }

        if (!$this->enabled('wallet_enabled', true) && ($request->routeIs('wallet', 'wallet.*')
            || $request->is('api/v1/wallet', 'api/v1/wallet/*')
            || $request->input('payment_method') === 'wallet')) {
            return $this->unavailable($request, 'wallet');
        }

        if (!$this->enabled('referral_enabled', true) && ($request->routeIs('referral.*')
            || $request->is('api/v1/referral-stats', 'api/v1/referral/*'))) {
            return $this->unavailable($request, 'referral');
        }

        if ($user?->role === 'owner' && !$this->enabled('owner_module_enabled', true)
            && $this->isOwnerWorkspace($request)) {
            return $this->unavailable($request, 'owner_module');
        }

        if (!$this->enabled('colony_owner_module_enabled', true)
            && $this->isColonyOwnerWorkspace($request, $user)) {
            return $this->unavailable($request, 'colony_owner_module');
        }

        if ($user?->role === 'user' && !$this->enabled('user_panel_enabled', true)
            && $this->isUserWorkspace($request)) {
            return $this->unavailable($request, 'user_panel');
        }

        if ($user?->role === 'broker' && !Setting::isBrokerModuleEnabled()
            && $this->isBrokerWorkspace($request)) {
            return $this->unavailable($request, 'broker_module');
        }

        if (!Setting::isBrokerModuleEnabled()
            && $this->isBrokerPublicRoute($request)) {
            return $this->unavailable($request, 'broker_module');
        }

        if ($disabledColoniesRoute) {
            return $this->unavailable($request, 'colonies');
        }

        if ($disabledAdminPropertyMutation) {
            return $this->unavailable($request, 'listings');
        }

        if ($disabledRentRoute) {
            return $this->unavailable($request, 'rent');
        }

        if (!$this->enabled('module_rent_enabled', true)
            && ($request->routeIs('rooms.rent', 'seo.city.rent')
                || ($request->routeIs('rooms.index') && $request->query('purpose') === 'rent')
                || $request->is('rent'))) {
            return $this->unavailable($request, 'rent');
        }

        if (!$this->enabled('module_sell_enabled', true)
            && ($request->routeIs('rooms.buy', 'seo.city.sell', 'seo.city.flats-sale', 'seo.city.plots-sale')
                || ($request->routeIs('rooms.index') && $request->query('purpose') === 'sell')
                || $request->is('buy'))) {
            return $this->unavailable($request, 'sell');
        }

        if (!$this->enabled('module_rent_enabled', true) && !$this->enabled('module_sell_enabled', true)
            && ($request->routeIs('rooms.*', 'api.localities.suggest')
                || $request->is('rooms', 'rooms/*', 'map-search', 'api/v1/rooms*', 'api/v1/localities/*'))) {
            return $this->unavailable($request, 'listings');
        }

        if (!$this->enabled('module_rent_enabled', true) && ($request->isMethod('post') && in_array($request->input('purpose'), ['rent'], true) && ($request->routeIs('rooms.store', 'owner.rooms.store', 'agent.rooms.store', '*.rooms.store') || $request->is('api/v1/owner/rooms', 'api/v1/broker/rooms')))) {
            return $this->unavailable($request, 'rent');
        }

        // Feature Toggle: Sell Module submission hard block
        if (!$this->enabled('module_sell_enabled', true) && ($request->isMethod('post') && in_array($request->input('purpose'), ['sell'], true) && ($request->routeIs('rooms.store', 'owner.rooms.store', 'agent.rooms.store', '*.rooms.store') || $request->is('api/v1/owner/rooms', 'api/v1/broker/rooms')))) {
            return $this->unavailable($request, 'sell');
        }

        return $next($request);
    }

    private function isColonyRoute(Request $request): bool
    {
        return $request->routeIs('colonies.*', 'colony.*', 'colony-owner.*', 'admin.colonies.*')
            || $request->is(
                'colonies', 'colonies/*', 'colony/*',
                'colony-owner', 'colony-owner/*',
                'admin/colonies', 'admin/colonies/*',
                'api/v1/colonies*', 'api/v1/colony-owner*'
            );
    }

    private function alwaysAllowed(Request $request): bool
    {
        return $request->is('admin', 'admin/*', 'portal/access-check', 'login', 'logout', 'up', 'storage/*', 'build/*')
            || $request->routeIs('login', 'logout', 'razorpay.verify', 'razorpay.webhook')
            || $request->is(
                'webhook/razorpay',
                'api/v1/webhook/razorpay',
                'api/v1/payments/verify',
                'api/v1/settings',
                'api/v1/auth/send-otp',
                'api/v1/auth/login',
                'api/v1/auth/logout'
            );
    }

    private function enabled(string $key, bool $default = false): bool
    {
        return Setting::isEnabled($key, $default);
    }

    private function isOwnerWorkspace(Request $request): bool
    {
        if ($request->is('owner', 'owner/*', 'dashboard', 'profile', 'profile/*', 'plans',
            'subscription/purchase', 'subscribe', 'wallet', 'wallet/*', 'referral', 'referral/*',
            'complaints', 'complaints/*', 'api/v1/dashboard', 'api/v1/owner', 'api/v1/owner/*', 'api/v1/profile*',
            'api/v1/wallet*', 'api/v1/payments*', 'api/v1/subscriptions*', 'api/v1/complaints*',
            'api/v1/complaint-options')) {
            return true;
        }

        if ($request->is('rooms') && $request->query('view') === 'mine') {
            return true;
        }

        $segments = explode('/', trim($request->path(), '/'));
        if (count($segments) === 2 && $segments[0] === 'rooms') {
            $room = $segments[1];
            $ownerId = (int) $request->user()?->id;

            return \App\Models\Room::where('user_id', $ownerId)
                ->where(fn ($query) => $query->where('slug', $room)->orWhere('id', $room))
                ->exists();
        }

        return $request->routeIs(
            'owner.*', 'dashboard', 'rooms.create', 'rooms.store', 'rooms.edit', 'rooms.update',
            'rooms.destroy', 'rooms.featured', 'rooms.markBooked', 'rooms.markAvailable',
            'profile.*', 'plans', 'subscription.purchase', 'subscribe', 'wallet', 'wallet.*',
            'referral.*', 'complaints.*'
        ) || $request->is('api/v1/owner', 'api/v1/owner/*', 'api/v1/profile*', 'api/v1/wallet*',
            'api/v1/payments*', 'api/v1/subscriptions*', 'api/v1/complaints*', 'api/v1/complaint-options')
            || $this->isUserWorkspace($request);
    }

    private function isUserWorkspace(Request $request): bool
    {
        return $request->is(
            'dashboard', 'profile', 'profile/*', 'wishlist', 'wishlist/*', 'complaints', 'complaints/*',
            'notifications', 'notifications/*', 'unlocked-contacts', 'coupon/*', 'plans',
            'subscription/purchase', 'subscribe', 'wallet', 'wallet/*', 'refer-and-earn',
            'city-alerts', 'city-alerts/*', 'unlock/*', 'payment/*', 'push-token',
            'rooms/*/enquire'
        )
            || $request->routeIs(
            'dashboard', 'profile.*', 'plans', 'subscription.purchase', 'subscribe',
            'wallet', 'wallet.*', 'referral.*', 'wishlist.*', 'complaints.*',
            'city-alerts.*', 'unlock.contact', 'user.notifications.*', 'unlocks.index'
        ) || $request->is('api/v1/dashboard', 'api/v1/profile*', 'api/v1/wallet*', 'api/v1/wishlist*',
            'api/v1/city-alerts*', 'api/v1/unlock*', 'api/v1/payments*', 'api/v1/subscriptions*',
            'api/v1/referral-stats', 'api/v1/complaints*', 'api/v1/complaint-options',
            'api/v1/auth/me', 'api/v1/notifications*', 'api/v1/fcm-token',
            'api/v1/agency/*/reviews', 'api/v1/plans', 'api/v1/coupon*',
            'api/v1/rooms/set-city', 'api/v1/rooms/*/enquire', 'api/v1/rooms/*/report');
    }

    private function isBrokerWorkspace(Request $request): bool
    {
        if ($request->is('rooms') && $request->query('view') === 'mine') {
            return true;
        }

        if ($request->is('agent', 'agent/*', 'api/v1/broker*')
            || $request->routeIs('agent.*', 'register.broker')
            || $this->isUserWorkspace($request)) {
            return true;
        }

        $segments = explode('/', trim($request->path(), '/'));
        if ($request->method() !== 'GET'
            || $segments[0] !== 'rooms'
            || (count($segments) !== 2 && !(count($segments) === 3 && $segments[2] === 'brochure'))
            || in_array($segments[1] ?? '', ['compare', 'create', 'map'], true)) {
            return false;
        }

        $identifier = $segments[1];

        return \App\Models\Room::where(function ($query) use ($request) {
            $query->where('user_id', $request->user()->id)
                ->orWhere('broker_id', $request->user()->id);
        })->where(function ($query) use ($identifier) {
            $query->where('slug', $identifier);
            if (is_numeric($identifier)) {
                $query->orWhere('id', $identifier);
            }
        })->exists();
    }

    private function isColonyOwnerWorkspace(Request $request, $user): bool
    {
        if ($request->routeIs('colony-owner.*')
            || $request->is('colony-owner', 'colony-owner/*', 'api/v1/colony-owner*')) {
            return true;
        }

        return $user?->role === 'colony_owner' && $this->isUserWorkspace($request);
    }

    private function isBrokerPublicRoute(Request $request): bool
    {
        return $request->routeIs('register.broker', 'agencies.index', 'agency.*')
            || $request->is('register/broker', 'agencies', 'agencies-list', 'agency/*');
    }

    private function unavailable(Request $request, string $reason): Response
    {
        $messages = [
            'registration' => ['Registration is temporarily unavailable', 'New registrations are paused for a short time. Existing members can still log in.'],
            'listings' => ['New listings are temporarily paused', 'Owners can manage existing properties, but new property submission is currently unavailable.'],
            'payments' => ['Payments are temporarily unavailable', 'Purchases and contact unlocks are paused. No amount has been charged for this attempt.'],
            'wallet' => ['Wallet is temporarily unavailable', 'Wallet balance and wallet payments are currently disabled by the administrator.'],
            'referral' => ['Referral system is temporarily unavailable', 'Referral rewards and referral statistics are currently disabled by the administrator.'],
            'owner_module' => ['Owner module is disabled', 'Owner registration, login, and workspace access are currently disabled. Existing public listings remain available.'],
            'colony_owner_module' => ['Colony Owner module is disabled', 'Colony Owner registration, login, and workspace access are currently disabled. Public colonies and admin colony management remain available.'],
            'user_panel' => ['User panel is temporarily unavailable', 'User workspace access is paused while we complete essential maintenance.'],
            'broker_module' => ['Broker module is temporarily unavailable', 'Broker registration, dashboard, agencies directory and listings are currently disabled by the administrator.'],
            'mobile_api' => ['Mobile API is temporarily unavailable', 'Mobile API service is currently paused for scheduled maintenance.'],
            'colonies' => ['Colonies & Townships module is disabled', 'Colony projects, layouts and inquiries are currently disabled by the administrator. Existing colony records remain safe in the database.'],
            'rent' => ['Rent module is disabled', 'Rental property submissions are currently disabled by the administrator. Existing rent listings remain safe.'],
            'sell' => ['Sell / Buy module is disabled', 'Property sale submissions are currently disabled by the administrator. Existing sale listings remain safe.'],
            'login' => ['Login is temporarily unavailable', 'New login sessions are paused. Existing sessions remain unchanged.'],
            'guest_access' => ['Guest access is disabled', 'Please sign in to continue. Public guest browsing is currently unavailable.'],
            'enquiries' => ['Property enquiries are disabled', 'New property enquiries are currently paused.'],
            'unlock' => ['Contact unlock is disabled', 'Contact unlock purchases are currently unavailable.'],
            'subscriptions' => ['Subscriptions are disabled', 'New subscriptions are currently unavailable. Existing records remain safe.'],
        ];

        $title = $reason === 'maintenance'
            ? Setting::get('maintenance_title', 'Website is currently under maintenance')
            : $messages[$reason][0];
        $message = $reason === 'maintenance'
            ? Setting::get('maintenance_message', 'We are improving your experience and will be back soon.')
            : $messages[$reason][1];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'unavailable',
                'success' => false,
                'message' => $message,
                'reason' => $reason,
                'data' => null,
                'errors' => (object) [],
            ], 503);
        }

        return response()->view('maintenance', [
            'title' => $title,
            'message' => $message,
            'reopeningAt' => $reason === 'maintenance' ? Setting::get('maintenance_reopening_at') : null,
            'reason' => $reason,
        ], 503);
    }
}
