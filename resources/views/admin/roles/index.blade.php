@extends('layouts.admin')
@section('title', 'Roles & Granular Permissions')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-misc.css') }}">
@endpush

@section('admin-content')
@php
    $firstRole = $roles->first()?->slug;
@endphp
<div class="space-y-6 p-5 lg:p-7" x-data="{ activeRole: @js($firstRole) }">
    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">Granular Access Control</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Roles & Permission Matrix</h1>
            <p class="mt-1 text-sm text-slate-500">Configure operational boundaries with action-level granularity (View, Create, Edit, Delete, Approve, Export).</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.staff.index') }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition">
                <i class="fas fa-users-gear admin-theme-text"></i>Manage Staff ({{ $roles->sum('staff_count') }})
            </a>
            <a href="{{ route('admin.roles.create') }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl admin-theme-bg px-4 text-xs font-bold text-white shadow-sm hover:opacity-95 transition">
                <i class="fas fa-plus"></i>Create Custom Role
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
            <i class="fas fa-circle-check text-emerald-600"></i>{{ session('success') }}
        </div>
    @endif

    @if(!empty($errors) && $errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-bold text-red-700 flex items-center gap-2">
            <i class="fas fa-circle-exclamation text-red-600"></i>{{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
        {{-- Roles Sidebar List --}}
        <aside class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden lg:sticky lg:top-20">
            <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Configured Roles</p>
                <p class="mt-0.5 text-xs text-slate-600 font-bold">{{ $roles->count() }} Profiles in Platform</p>
            </div>
            <div class="p-2 space-y-1">
                @foreach($roles as $role)
                    <button type="button" @click="activeRole='{{ $role->slug }}'" :class="activeRole==='{{ $role->slug }}' ? 'admin-theme-bg text-white shadow-sm font-bold' : 'text-slate-700 hover:bg-slate-50 font-semibold'" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-xs transition">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span :class="activeRole==='{{ $role->slug }}' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg">
                                <i class="fas {{ $role->slug === 'super_admin' ? 'fa-crown' : 'fa-user-shield' }} text-[10px]"></i>
                            </span>
                            <span class="truncate">{{ $role->name }}</span>
                        </div>
                        <span :class="activeRole==='{{ $role->slug }}' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'" class="rounded-full px-2 py-0.5 text-[10px] font-extrabold">
                            {{ $role->staff_count }}
                        </span>
                    </button>
                @endforeach
            </div>
            <div class="p-3 border-t border-slate-100 bg-slate-50 text-[11px] text-slate-500 leading-relaxed">
                <i class="fas fa-circle-info text-indigo-500 mr-1"></i>Select any role to view or adjust its exact action permissions.
            </div>
        </aside>

        {{-- Role Matrix Workspace --}}
        <section class="lg:col-span-3 min-w-0">
            @foreach($roles as $role)
                <form x-show="activeRole==='{{ $role->slug }}'" x-cloak method="POST" action="{{ route('admin.roles.update', $role) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Role Header --}}
                    <div class="border-b border-slate-100 bg-slate-50/80 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $role->slug === 'super_admin' ? 'bg-amber-100 text-amber-700' : 'bg-indigo-50 text-indigo-600' }}">
                                <i class="fas {{ $role->slug === 'super_admin' ? 'fa-crown text-lg' : 'fa-shield-halved text-lg' }}"></i>
                            </span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-950">{{ $role->name }}</h2>
                                <p class="text-xs text-slate-500">
                                    Slug: <code>{{ $role->slug }}</code> • 
                                    <span class="font-bold text-indigo-600">{{ $role->staff_count }} Staff Members Assigned</span>
                                </p>
                            </div>
                        </div>

                        <div>
                            @if($role->slug === 'super_admin')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">
                                    <i class="fas fa-crown"></i> Unrestricted System Master
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700">
                                    {{ $role->is_system ? 'System Preset' : 'Custom Defined' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="px-6 space-y-6">
                        {{-- Meta Details --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Role Title *</label>
                                <input type="text" name="name" value="{{ $role->name }}" @readonly($role->slug === 'super_admin') required class="w-full rounded-xl border-slate-200 text-xs px-3.5 py-2.5 font-bold text-slate-900 {{ $role->slug === 'super_admin' ? 'bg-slate-100 cursor-not-allowed' : 'bg-white' }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Scope / Operational Purpose</label>
                                <input type="text" name="description" value="{{ $role->description }}" @readonly($role->slug === 'super_admin') placeholder="e.g. Dedicated property moderation and verification" class="w-full rounded-xl border-slate-200 text-xs px-3.5 py-2.5 text-slate-700 bg-white">
                            </div>
                        </div>

                        @if($role->slug === 'super_admin')
                            <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 flex items-start gap-3.5">
                                <i class="fas fa-shield-halved text-amber-600 text-2xl mt-0.5"></i>
                                <div>
                                    <h4 class="font-extrabold text-amber-950 text-sm">Super Admin Master Access</h4>
                                    <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                                        Super Admin automatically holds complete, unrestricted authority over all existing modules, settings, staff credentials, database tools, and security controls. Its permissions cannot be reduced.
                                    </p>
                                </div>
                            </div>
                        @else
                            {{-- Granular Permission Matrix Grouped by Modules --}}
                            <div class="space-y-5">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <div>
                                        <h3 class="text-sm font-extrabold text-slate-950">Permission Matrix</h3>
                                        <p class="text-xs text-slate-500">Enable specific operations for this role. Sensitive actions are highlighted with warnings.</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="$el.closest('form').querySelectorAll('.perm-chk').forEach(c => c.checked = true)" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-2xs">
                                            <i class="fas fa-check-double text-indigo-500 mr-1"></i>Select All
                                        </button>
                                        <button type="button" @click="$el.closest('form').querySelectorAll('.perm-chk').forEach(c => c.checked = false)" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-2xs">
                                            <i class="fas fa-xmark text-red-500 mr-1"></i>Clear All
                                        </button>
                                    </div>
                                </div>

                                @foreach($modules as $moduleKey => $mod)
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 space-y-3">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2.5">
                                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-700 shadow-2xs">
                                                    <i class="fas {{ $mod['icon'] }} text-[11px]"></i>
                                                </span>
                                                <h4 class="font-extrabold text-slate-900 text-xs">{{ $mod['label'] }}</h4>
                                            </div>
                                            <button type="button" @click="$el.closest('.rounded-2xl').querySelectorAll('.perm-chk').forEach(c => c.checked = !c.checked)" class="text-[11px] font-bold text-indigo-600 hover:underline">
                                                Toggle Module
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                            @foreach($mod['permissions'] as $pKey => $pDef)
                                                @php
                                                    $has = in_array($pKey, $role->permissions ?? [], true);
                                                @endphp
                                                <label class="flex items-start gap-2.5 p-3 rounded-xl border {{ $pDef['sensitive'] ? 'border-amber-200/80 bg-amber-50/20' : 'border-slate-200 bg-white' }} hover:border-indigo-300 transition cursor-pointer shadow-2xs">
                                                    <input type="checkbox" name="permissions[]" value="{{ $pKey }}" class="perm-chk rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 mt-0.5" @checked($has)>
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="font-bold text-slate-900 text-xs truncate">{{ $pDef['label'] }}</span>
                                                            @if($pDef['sensitive'])
                                                                <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-amber-100 text-amber-800" title="Sensitive operational action">
                                                                    Sensitive
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1">{{ $pDef['desc'] }}</p>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Form Action Bar --}}
                            <div class="flex items-center justify-between border-t border-slate-100 pt-4 pb-6">
                                <div>
                                    @if(!$role->is_system && $role->slug !== 'super_admin')
                                        <button type="button" onclick="confirmDeleteRole('{{ $role->id }}', '{{ addslashes($role->name) }}', {{ $role->staff_count }})" class="rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-bold text-red-600 hover:bg-red-100 transition">
                                            <i class="fas fa-trash-can mr-1.5"></i>Delete Role
                                        </button>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="admin-theme-bg text-white px-6 py-2.5 rounded-xl text-xs font-bold shadow-sm hover:opacity-95 transition">
                                        <i class="fas fa-floppy-disk mr-1.5"></i>Save Role Matrix
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            @endforeach
        </section>
    </div>

    {{-- Hidden Delete Form --}}
    <form id="deleteRoleForm" method="POST" action="" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
function confirmDeleteRole(roleId, roleName, staffCount) {
    if (staffCount > 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Role is In Use',
            text: `Cannot delete "${roleName}" because ${staffCount} staff member(s) are assigned to it. Please reassign them in Staff Management first.`,
            confirmButtonText: 'Understood'
        });
        return;
    }
    Swal.fire({
        title: `Delete Role "${roleName}"?`,
        text: 'This will remove this custom access profile permanently.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete',
        confirmButtonColor: '#dc2626'
    }).then((res) => {
        if (res.isConfirmed) {
            const form = document.getElementById('deleteRoleForm');
            form.action = `{{ url('admin/roles') }}/${roleId}`;
            form.submit();
        }
    });
}
</script>
@endsection
