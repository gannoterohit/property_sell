<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPermission
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin' || !$user->is_staff_active || $user->is_blocked) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'This admin account is inactive or disabled.'], 403);
            }
            abort(403, 'This admin account is inactive or disabled.');
        }

        // Force logout check (Session revocation by Super Admin)
        if ($user->force_logout_at) {
            $sessionLoginAt = session('admin_logged_in_at');
            if (!$sessionLoginAt || $sessionLoginAt < $user->force_logout_at->timestamp) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                if ($request->expectsJson()) {
                    return response()->json(['status' => 'error', 'message' => 'Your admin session has been terminated by Super Admin. Please log in again.'], 401);
                }
                return redirect()->route('admin.login-access')->withErrors(['email' => 'Your session has been terminated by Super Admin. Please log in again.']);
            }
        }

        if ($user->currentAccessToken() && !$user->tokenCan('admin')) {
            abort(403, 'This token is not authorized for the admin API.');
        }

        // If Super Admin, bypass all module checks
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $routeName = (string) $request->route()?->getName();
        if (str_starts_with($routeName, 'admin.2fa.')) {
            return $next($request);
        }
        if (in_array($routeName, ['admin.colony-owners.create', 'admin.colony-owners.store'], true)) {
            if ($user->hasAdminPermission('colonies.create') || $user->hasAdminPermission('colonies.edit')) {
                return $next($request);
            }
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'success' => false,
                    'message' => "Access Denied: You do not have 'colonies.create' or 'colonies.edit' permission.",
                ], 403);
            }
            abort(403, "Access Denied: You do not have permission for [colonies.create].");
        }

        $permission = $this->permissionFor($request);
        if (!$permission || !$user->hasAdminPermission($permission)) {
            $label = $permission ?: $request->route()?->getName() ?: 'this action';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'success' => false,
                    'message' => "Access Denied: You do not have '{$label}' permission.",
                ], 403);
            }
            abort(403, "Access Denied: You do not have permission for [{$label}].");
        }

        return $next($request);
    }

    private function permissionFor(Request $request): ?string
    {
        $route = (string) $request->route()?->getName();
        $write = !in_array($request->method(), ['GET', 'HEAD'], true);

        // Granular Properties operations
        if ($route === 'admin.rooms.create' || $route === 'admin.rooms.store') return 'properties.create';
        if ($route === 'admin.rooms.edit' || $route === 'admin.rooms.update') return 'properties.edit';
        if ($route === 'admin.rooms.approve') return 'properties.approve';
        if ($route === 'admin.rooms.reject') return 'properties.reject';
        if ($route === 'admin.rooms.toggle-status') return 'properties.publish';
        if ($route === 'admin.rooms.moderation-action') return 'properties.approve';
        if ($route === 'admin.rooms.destroy' || $route === 'admin.rooms.restore') return 'properties.delete';
        if ($route === 'admin.rooms.bulk') {
            $action = $request->input('action', $request->input('bulk_action'));
            if ($action === 'approve') return 'properties.approve';
            if ($action === 'reject') return 'properties.reject';
            if ($action === 'delete') return 'properties.delete';
            if (in_array($action, ['suspend', 'activate'], true)) return 'properties.publish';
            return 'properties.edit';
        }
        if ($route === 'admin.rooms.list' || $route === 'admin.all-rooms' || $route === 'admin.rooms.show') return 'properties.view';
        if (str_starts_with($route, 'admin.rooms') || str_starts_with($route, 'admin.room-options') || str_starts_with($route, 'admin.property-types') || str_starts_with($route, 'admin.property-categories') || str_starts_with($route, 'admin.rejection-reasons')) {
            return $write ? 'properties.edit' : 'properties.view';
        }

        // Granular Colonies operations
        if ($route === 'admin.colony-owners.toggle') return 'users.block';
        if ($route === 'admin.colony-owners.destroy') return 'users.delete';
        if (str_starts_with($route, 'admin.colony-owners')) return $write ? 'colonies.edit' : 'colonies.view';
        if ($route === 'admin.colonies.create' || $route === 'admin.colonies.store') return 'colonies.create';
        if ($route === 'admin.colonies.edit' || $route === 'admin.colonies.update') return 'colonies.edit';
        if ($route === 'admin.colonies.approve') return 'colonies.approve';
        if ($route === 'admin.colonies.reject') return 'colonies.reject';
        if ($route === 'admin.colonies.toggle-status') return 'colonies.publish';
        if ($route === 'admin.colonies.destroy' || $route === 'admin.colonies.restore') return 'colonies.delete';
        if ($route === 'admin.colonies.bulk') {
            $action = $request->input('bulk_action');
            if ($action === 'approve') return 'colonies.approve';
            if ($action === 'reject') return 'colonies.reject';
            if ($action === 'archive') return 'colonies.delete';
            return 'colonies.edit';
        }
        if ($route === 'admin.colonies.toggle-featured') return 'colonies.publish';
        if (in_array($route, ['admin.colonies.leads.store', 'admin.colonies.leads.status', 'admin.colonies.leads.destroy'], true)) return 'leads.manage';
        if ($route === 'admin.colonies.leads.export') return 'leads.export';
        if ($route === 'admin.colonies.leads') return 'leads.view';
        if (str_starts_with($route, 'admin.colonies')) return $write ? 'colonies.edit' : 'colonies.view';

        // Granular Users & Owners operations
        if ($route === 'admin.users.create' || $route === 'admin.users.store' || $route === 'admin.owners.create' || $route === 'admin.owners.store') return 'users.create';
        if ($route === 'admin.users.edit' || $route === 'admin.users.update' || $route === 'admin.owners.edit' || $route === 'admin.owners.update') return 'users.edit';
        if ($route === 'admin.users.toggleBlock' || $route === 'admin.owners.toggleBlock') return 'users.block';
        if ($route === 'admin.members.walletAdjust') return 'users.edit';
        if ($route === 'admin.members.notes' || $route === 'admin.members.restore') return 'users.edit';
        if ($route === 'admin.members.sendDirectMessage') return 'support.manage';
        if ($route === 'admin.owners.remind-kyc') return 'users.verify';
        if ($route === 'admin.users.destroy' || $route === 'admin.owners.destroy') return 'users.delete';
        if ($route === 'admin.users' || $route === 'admin.owners' || $route === 'admin.members.index' || str_starts_with($route, 'admin.users.detail') || str_starts_with($route, 'admin.owners.detail') || str_starts_with($route, 'admin.members')) return $write ? 'users.edit' : 'users.view';

        // Granular Brokers operations
        if ($route === 'admin.brokers.approve') return 'brokers.approve';
        if ($route === 'admin.brokers.reject') return 'brokers.reject';
        if ($route === 'admin.brokers.suspend') return 'brokers.suspend';
        if ($route === 'admin.brokers.destroy') return 'brokers.delete';
        if (str_starts_with($route, 'admin.broker-settings')) return 'brokers.settings';
        if (str_starts_with($route, 'admin.broker-plans')) return 'brokers.plans';
        if (str_starts_with($route, 'admin.brokers') || str_starts_with($route, 'admin.broker-reviews')) return $write ? 'brokers.edit' : 'brokers.view';

        // Granular Leads & Contact Unlocks
        if ($route === 'admin.unlocks.export') return 'leads.export';
        if (str_starts_with($route, 'admin.unlocks')) return $write ? 'leads.manage' : 'leads.view';

        // Granular Payments & Finance
        if ($route === 'admin.payments.export') return 'payments.export';
        if (str_starts_with($route, 'admin.plans')) return 'payments.manage';
        if (str_starts_with($route, 'admin.payments')) return 'payments.view';

        // Granular Administration & Staff
        if ($route === 'admin.staff.store') return 'staff.create';
        if ($route === 'admin.staff.update' || $route === 'admin.staff.toggle' || $route === 'admin.staff.updateScope') return $route === 'admin.staff.updateScope' ? 'staff.assign' : 'staff.edit';
        if ($route === 'admin.staff.destroy') return 'staff.delete';
        if (str_starts_with($route, 'admin.staff.assign')) return 'staff.assign';
        if (str_starts_with($route, 'admin.staff')) return 'staff.view';
        if (str_starts_with($route, 'admin.roles')) return 'roles.manage';
        if (str_starts_with($route, 'admin.security')) return 'security.manage';
        if (str_starts_with($route, 'admin.tasks')) return 'tasks.manage';

        // Activity Logs (separate view vs delete so view-only staff cannot purge audit trail)
        if (str_starts_with($route, 'admin.activity')) {
            return $write ? 'activity.delete' : 'activity.view';
        }

        // Support & Broadcast
        if (str_starts_with($route, 'admin.broadcast')) return 'support.broadcast';
        if (str_starts_with($route, 'admin.notifications')) return $write ? 'support.manage' : 'support.view';
        if (str_starts_with($route, 'admin.complaints') || str_starts_with($route, 'admin.contact-messages') || str_starts_with($route, 'admin.city-alerts') || str_starts_with($route, 'admin.subscribers')) return $write ? 'support.manage' : 'support.view';

        // Content
        if (str_starts_with($route, 'admin.blogs') || str_starts_with($route, 'admin.offers') || str_starts_with($route, 'admin.pages') || str_starts_with($route, 'admin.cms-pages') || str_starts_with($route, 'admin.home-features') || str_starts_with($route, 'admin.how-it-works') || str_starts_with($route, 'admin.testimonials')) return $write ? 'content.manage' : 'content.view';

        // Reports & Analytics
        if ($route === 'admin.reports' || str_starts_with($route, 'admin.analytics')) return $write ? 'reports.manage' : 'reports.view';

        // Settings & Maintenance
        if ($route === 'admin.system-health.clear-cache') return 'settings.general';
        if (str_starts_with($route, 'admin.cookies.policy')) return $write ? 'cookie-policy.manage' : 'cookie-settings.view';
        if (str_starts_with($route, 'admin.cookies.categories') || str_starts_with($route, 'admin.cookies.entries')) return 'cookie-categories.manage';
        if ($route === 'admin.cookies.consents' || $route === 'admin.cookies.export') return 'cookie-consents.view';
        if ($route === 'admin.cookies.logs.prune') return 'cookie-settings.edit';
        if ($route === 'admin.cookies.settings.update') return 'cookie-settings.edit';
        if (str_starts_with($route, 'admin.cookies')) return $write ? 'cookie-settings.edit' : 'cookie-settings.view';
        if ($route === 'admin.data-maintenance.backup') return 'data.backup';
        if ($route === 'admin.maintenance.update') return 'settings.maintenance';
        if (str_starts_with($route, 'admin.maintenance')) return 'settings.maintenance';
        if (str_starts_with($route, 'admin.data-maintenance') || str_starts_with($route, 'admin.data-tools')) return $write ? 'data.backup' : 'settings.view';
        if (str_starts_with($route, 'admin.cities')) return $write ? 'settings.general' : 'settings.view';
        if (str_starts_with($route, 'admin.settings') || str_starts_with($route, 'admin.settings-history')) return $write ? 'settings.general' : 'settings.view';

        if ($route === 'admin.dashboard' || $route === 'admin.search' || $route === 'admin.system-health.index') return 'dashboard.view';

        return null;
    }
}
