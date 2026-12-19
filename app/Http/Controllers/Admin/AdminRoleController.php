<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AdminRoleController extends Controller
{
    public function index()
    {
        return view('admin.roles.index', [
            'roles' => AdminRole::withCount('staff')->orderBy('name')->get(),
            'modules' => config('admin_permissions.modules', []),
            'catalog' => config('admin_permissions.catalog', []),
            'presetRoles' => config('admin_permissions.roles', []),
        ]);
    }

    public function create()
    {
        return view('admin.roles.create', [
            'modules' => config('admin_permissions.modules', []),
            'catalog' => config('admin_permissions.catalog', []),
            'presetRoles' => config('admin_permissions.roles', []),
            'existingRoles' => AdminRole::withCount('staff')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $baseSlug = Str::slug($data['name'], '_') ?: 'custom_role';
        $slug = $baseSlug;
        $counter = 2;
        while (AdminRole::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . $counter++;
        }
        $data['slug'] = $slug;
        $data['is_system'] = false;
        AdminRole::create($data);

        Cache::forget('admin_roles_all');

        return redirect()->route('admin.roles.index')->with('success', "Role '{$data['name']}' created successfully.");
    }

    public function update(Request $request, AdminRole $role)
    {
        if ($role->slug === 'super_admin') {
            return back()->withErrors(['role' => 'Super Admin permissions cannot be reduced.']);
        }

        $data = $this->validated($request, $role);
        $role->update($data);

        Cache::forget('admin_roles_all');

        return back()->with('success', "Role '{$role->name}' updated successfully.");
    }

    public function destroy(AdminRole $role)
    {
        if ($role->is_system || $role->slug === 'super_admin') {
            return back()->withErrors(['role' => 'System roles cannot be deleted.']);
        }

        if ($role->staff()->count() > 0) {
            return back()->withErrors(['role' => "Cannot delete '{$role->name}' because {$role->staff()->count()} staff member(s) are assigned to it. Please reassign them in Staff Management first."]);
        }

        $name = $role->name;
        $role->delete();

        Cache::forget('admin_roles_all');

        return redirect()->route('admin.roles.index')->with('success', "Role '{$name}' deleted successfully.");
    }

    private function validated(Request $request, ?AdminRole $role = null): array
    {
        $nameRule = $role
            ? ['required', 'string', 'max:80', \Illuminate\Validation\Rule::unique('admin_roles', 'name')->ignore($role->id)]
            : ['required', 'string', 'max:80', 'unique:admin_roles,name'];

        $data = $request->validate([
            'name' => $nameRule,
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['in:' . implode(',', array_keys(config('admin_permissions.catalog')))],
        ]);

        $permissions = $data['permissions'] ?? [];
        if ($permissions && !in_array('dashboard.view', $permissions, true)) {
            $permissions[] = 'dashboard.view';
        }

        $data['permissions'] = array_values(array_unique($permissions));
        return $data;
    }
}
