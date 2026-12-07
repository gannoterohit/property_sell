@extends('layouts.admin')
@section('title', 'Admin Staff')

@section('admin-content')
<div class="space-y-6 p-5 lg:p-7" x-data="{
    open: false,
    edit: null,
    scopeOpen: false,
    scopeData: { id: null, name: '', team: '', cities: [], colony_ids: [], action_url: '' },
    resetForm() { this.open = true; this.edit = null; },
    editStaff(payload) { this.edit = payload; this.open = true; },
    openScope(payload) { this.scopeData = payload; this.scopeOpen = true; }
}" @if(!empty($errors) && $errors->any()) x-init="open = true" @endif>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest admin-theme-text">Access control</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Admin Staff</h1>
            <p class="mt-1 text-sm text-slate-500">Create staff accounts, assign roles, pause access and restore deleted staff.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin.data-actions dataset="staff" />
            <x-admin.button type="button" variant="primary" icon="fa-user-plus" @click="resetForm">Add staff member</x-admin.button>
        </div>
    </div>

    @if(!empty($errors) && $errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="grid gap-3 sm:grid-cols-5">
        @foreach([
            ['Total staff', $staffStats['total'], 'fa-users-gear', 'admin-theme-soft'],
            ['Active', $staffStats['active'], 'fa-user-check', 'bg-emerald-50 text-emerald-600'],
            ['Disabled', $staffStats['disabled'], 'fa-user-lock', 'bg-amber-50 text-amber-600'],
            ['Deleted', $staffStats['deleted'], 'fa-trash-arrow-up', 'bg-red-50 text-red-600'],
            ['Assigned queues', $staffStats['total_assigned_open'], 'fa-headset', 'bg-indigo-50 text-indigo-600'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-2xs">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $tone }}"><i class="fas {{ $icon }}"></i></span>
                <div><p class="text-[10px] font-bold uppercase text-slate-400">{{ $label }}</p><p class="text-xl font-extrabold text-slate-900">{{ $value }}</p></div>
            </div>
        @endforeach
    </div>

    <form method="GET" class="staff-filters rounded-2xl border bg-white p-4 shadow-sm">
        <input name="search" value="{{ request('search') }}" placeholder="Search name, email or phone..." class="h-10 rounded-xl text-xs">
        <select name="admin_role_id" class="h-10 rounded-xl text-xs">
            <option value="">All roles</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(request('admin_role_id')==$role->id)>{{ $role->name }}</option>
            @endforeach
        </select>
        <select name="status" class="h-10 rounded-xl text-xs">
            <option value="">All status</option>
            <option value="active" @selected(request('status')==='active')>Active</option>
            <option value="disabled" @selected(request('status')==='disabled')>Disabled</option>
            <option value="deleted" @selected(request('status')==='deleted')>Deleted</option>
        </select>
        <x-admin.button type="submit" variant="primary">Apply</x-admin.button>
        <x-admin.button :href="route('admin.staff.index')">Reset</x-admin.button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <div>
                <h2 class="text-sm font-extrabold">Staff directory & performance</h2>
                <p class="text-xs text-slate-500">{{ $staff->total() }} staff accounts match the current filters</p>
            </div>
            <span class="rounded-full admin-theme-soft px-3 py-1.5 text-[10px] font-extrabold">Page {{ $staff->currentPage() }} / {{ max(1, $staff->lastPage()) }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="staff-table admin-table-base">
                <thead><tr><th>Staff member</th><th>Role & Team</th><th>Scope Coverage</th><th>Status</th><th>Workload & Activity</th><th>Last admin login</th><th>Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($staff as $member)
                    @php
                        $editPayload = [
                            'id' => $member->id,
                            'name' => $member->name,
                            'email' => $member->email,
                            'phone' => $member->phone,
                            'admin_role_id' => $member->admin_role_id,
                        ];
                        $scopePayload = [
                            'id' => $member->id,
                            'name' => $member->name,
                            'team' => $member->team ?? '',
                            'cities' => $member->staffAssignments->where('scope_type', 'city')->pluck('scope_value')->values()->all(),
                            'colony_ids' => $member->staffAssignments->where('scope_type', 'colony')->pluck('scope_value')->map(fn($v)=>(int)$v)->values()->all(),
                            'action_url' => route('admin.staff.updateScope', $member),
                        ];
                        $assignedCities = $member->staffAssignments->where('scope_type', 'city')->pluck('scope_value');
                        $assignedColonies = $member->staffAssignments->where('scope_type', 'colony');
                    @endphp
                    <tr class="{{ $member->trashed() ? 'bg-slate-50 opacity-75' : '' }}">
                        <td>
                            <div class="font-bold text-slate-900">{{ $member->name }} @if(auth()->id() === $member->id)<span class="text-xs admin-theme-text font-bold">(You)</span>@endif</div>
                            <div class="text-xs text-slate-500">{{ $member->email }} - {{ $member->phone ?: 'No phone' }}</div>
                        </td>
                        <td>
                            <span class="rounded-full admin-theme-soft px-2.5 py-1 text-xs font-bold admin-theme-text">{{ $member->adminRole?->name ?? 'Legacy Super Admin' }}</span>
                            @if($member->team)
                                <span class="mt-1 block text-[11px] font-semibold text-slate-500"><i class="fas fa-users-viewfinder text-[9px] mr-1 text-indigo-500"></i>{{ $member->team }}</span>
                            @endif
                        </td>
                        <td>
                            @if($member->isSuperAdmin())
                                <span class="inline-flex items-center gap-1 rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-bold text-purple-700 border border-purple-200">
                                    <i class="fas fa-globe text-[9px]"></i> Global (Full)
                                </span>
                            @elseif($assignedCities->isNotEmpty() || $assignedColonies->isNotEmpty())
                                <div class="space-y-1">
                                    @if($assignedCities->isNotEmpty())
                                        <div class="flex items-center gap-1 flex-wrap">
                                            @foreach($assignedCities->take(2) as $c)
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-700">{{ $c }}</span>
                                            @endforeach
                                            @if($assignedCities->count() > 2)
                                                <span class="text-[10px] font-bold text-slate-400">+{{ $assignedCities->count() - 2 }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if($assignedColonies->isNotEmpty())
                                        <p class="text-[10px] font-bold text-indigo-600 flex items-center gap-1">
                                            <i class="fas fa-tree-city text-[9px]"></i> {{ $assignedColonies->count() }} colonies
                                        </p>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">All regions</span>
                            @endif
                        </td>
                        <td>
                            @if($member->trashed())
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Deleted</span>
                            @elseif(auth()->id() === $member->id)
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $member->is_staff_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $member->is_staff_active ? 'Active' : 'Disabled' }}</span>
                            @else
                                <x-admin.status-toggle :active="$member->is_staff_active" active-label="Active" inactive-label="Disabled" :action="route('admin.staff.toggle', $member)" :data-label="$member->name" method="POST" />
                            @endif
                        </td>
                        <td>
                            <div class="space-y-1 min-w-[160px]">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <a href="{{ route('admin.complaints.index', ['assigned_to' => $member->id]) }}" class="inline-flex items-center gap-1 text-[11px] font-bold {{ ($staffWorkload[$member->id]['open_tickets'] ?? 0) > 0 ? 'text-amber-800 bg-amber-50 border border-amber-200 hover:bg-amber-100' : 'text-slate-500 bg-slate-100' }} px-2 py-0.5 rounded-md transition" title="Open tickets assigned">
                                        <i class="fas fa-headset text-[9px]"></i> {{ $staffWorkload[$member->id]['open_tickets'] ?? 0 }} open
                                    </a>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md" title="Resolved tickets">
                                        <i class="fas fa-circle-check text-[9px]"></i> {{ $staffWorkload[$member->id]['resolved_tickets'] ?? 0 }}
                                    </span>
                                </div>
                                <p class="text-[10px] text-slate-400 font-semibold flex items-center gap-1">
                                    <i class="fas fa-bolt text-indigo-500 text-[9px]"></i> {{ $staffWorkload[$member->id]['weekly_actions'] ?? 0 }} actions (7d)
                                </p>
                            </div>
                        </td>
                        <td class="text-xs text-slate-500">{{ $member->last_admin_login_at?->format('d M Y, h:i A') ?? 'Not recorded' }}</td>
                        <td>
                            <div class="flex justify-end gap-1.5">
                                @if($member->trashed())
                                    <form method="POST" action="{{ route('admin.staff.restore', $member->id) }}" class="admin-confirm" data-confirm-title="Restore {{ $member->name }}?" data-confirm-text="This staff account will regain access if it is active." data-confirm-button="Yes, restore">
                                        @csrf
                                        <x-admin.action-icon variant="view" icon="fa-rotate-left" type="submit" title="Restore" />
                                    </form>
                                @else
                                    <button type="button" 
                                            @click='openScope({{ \Illuminate\Support\Js::from($scopePayload) }})' 
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition shadow-2xs text-xs" 
                                            title="Assign Scope (Cities, Colonies & Team)">
                                        <i class="fas fa-map-location-dot"></i>
                                    </button>

                                    <x-admin.action-icon variant="edit" type="button" @click='editStaff({{ \Illuminate\Support\Js::from($editPayload) }})' />
                                    @if(auth()->id() !== $member->id)
                                        <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" class="admin-confirm" data-confirm-title="Delete {{ $member->name }}?" data-confirm-text="This staff account will be soft deleted and can be restored later." data-confirm-button="Yes, delete staff">
                                            @csrf
                                            @method('DELETE')
                                            <x-admin.action-icon variant="delete" type="submit" />
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-12 text-center text-sm text-slate-500">No staff accounts found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($staff->hasPages())<div class="border-t p-4">{{ $staff->links() }}</div>@endif
    </div>

    <!-- Edit/Create Staff Modal -->
    <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
        <div @click.outside="open = false" class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl admin-theme-soft"><i class="fas" :class="edit ? 'fa-user-pen' : 'fa-user-plus'"></i></span><div><h2 class="text-lg font-extrabold" x-text="edit ? 'Edit staff member' : 'Create staff member'"></h2><p class="text-xs text-slate-500" x-text="edit ? 'Update profile, role or password.' : 'Create secure access for a team member.'"></p></div></div><button type="button" @click="open = false" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-lg text-slate-500">&times;</button></div>
            <form method="POST" :action="edit ? '{{ url('/admin/staff') }}/' + edit.id : '{{ route('admin.staff.store') }}'" class="max-h-[75vh] overflow-y-auto">
                @csrf
                <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
                <div class="space-y-5 p-5">
                    <section><div class="mb-3"><h3 class="text-sm font-extrabold text-slate-900">Basic information</h3><p class="text-[11px] text-slate-500">Use the employee's real contact details.</p></div><div class="grid gap-4 sm:grid-cols-2"><div><label class="text-xs font-bold">Full name *</label><input name="name" required :value="(edit && edit.name) || ''" placeholder="Employee name" class="mt-1 w-full rounded-xl"></div><div><label class="text-xs font-bold">Phone number</label><input name="phone" :value="(edit && edit.phone) || ''" placeholder="+91 98765 43210" class="mt-1 w-full rounded-xl"></div></div><div class="mt-4"><label class="text-xs font-bold">Official email *</label><input type="email" name="email" required :value="(edit && edit.email) || ''" placeholder="staff@apnanest.com" class="mt-1 w-full rounded-xl"></div></section>
                    <section class="border-t border-slate-100 pt-5"><div class="mb-3"><h3 class="text-sm font-extrabold text-slate-900">Access role</h3><p class="text-[11px] text-slate-500">The role decides which admin modules this person can open.</p></div><select name="admin_role_id" required class="w-full rounded-xl bg-slate-50">@foreach($roles as $role)<option value="{{ $role->id }}" :selected="(edit && edit.admin_role_id) == {{ $role->id }}">{{ $role->name }} - {{ $role->description }}</option>@endforeach</select><a href="{{ route('admin.roles.index') }}" class="mt-2 inline-flex text-[11px] font-bold admin-theme-text"><i class="fas fa-arrow-up-right-from-square mr-1"></i>Review role permissions</a></section>
                    <section class="border-t border-slate-100 pt-5"><div class="mb-3"><h3 class="text-sm font-extrabold text-slate-900" x-text="edit ? 'Change password' : 'Set initial password'"></h3><p class="text-[11px] text-slate-500" x-text="edit ? 'Leave both fields blank to keep the current password.' : 'Use at least 8 characters and share it securely.'"></p></div><div class="grid gap-4 sm:grid-cols-2"><div><label class="text-xs font-bold">Password <span x-show="edit" class="text-slate-400">(optional)</span></label><input type="password" name="password" :required="!edit" autocomplete="new-password" class="mt-1 w-full rounded-xl"></div><div><label class="text-xs font-bold">Confirm password</label><input type="password" name="password_confirmation" :required="!edit" autocomplete="new-password" class="mt-1 w-full rounded-xl"></div></div></section>
                </div>
                <div class="sticky bottom-0 flex justify-end gap-3 border-t border-slate-200 bg-white px-5 py-4"><x-admin.button type="button" @click="open = false">Cancel</x-admin.button><x-admin.button type="submit" variant="primary" icon="fa-floppy-disk"><span x-text="edit ? 'Save changes' : 'Create staff account'"></span></x-admin.button></div>
            </form>
        </div>
    </div>

    <!-- Staff Scope Assignment Modal -->
    <div x-show="scopeOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
        <div @click.outside="scopeOpen = false" class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="fas fa-map-location-dot"></i>
                    </span>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Assign Data Scope & Operations</h2>
                        <p class="text-xs text-slate-500">Configure City, Colony and Department boundaries for <span class="font-bold text-slate-800" x-text="scopeData.name"></span></p>
                    </div>
                </div>
                <button type="button" @click="scopeOpen = false" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-lg text-slate-500">&times;</button>
            </div>

            <form method="POST" :action="scopeData.action_url" class="max-h-[75vh] overflow-y-auto">
                @csrf
                <div class="space-y-5 p-5">
                    <!-- Impact Notice -->
                    <div class="rounded-xl border border-indigo-100 bg-indigo-50/50 p-3.5 text-xs text-indigo-900 flex items-start gap-2.5">
                        <i class="fas fa-shield-alt text-indigo-600 mt-0.5 text-sm"></i>
                        <div>
                            <span class="font-bold">Scoping Security Policy:</span>
                            When cities or colonies are assigned, this staff member will only view and process listings and broker data inside these boundaries. Leaving them unchecked grants unrestricted regional view (within their role permissions).
                        </div>
                    </div>

                    <!-- Department / Team -->
                    <div>
                        <label class="text-xs font-bold text-slate-800">Operational Team / Department</label>
                        <input type="text" name="team" x-model="scopeData.team" placeholder="e.g. Operations, Verification Cell, Quality Audit, Indore Field Ops" class="mt-1 w-full rounded-xl border border-slate-200 text-xs py-2 px-3 focus:ring-indigo-500">
                        <p class="text-[11px] text-slate-400 mt-1">Organizes staff into logical business squads.</p>
                    </div>

                    <!-- Assigned Cities -->
                    <div class="border-t border-slate-100 pt-4">
                        <label class="text-xs font-bold text-slate-800 block mb-2">Assigned Cities (Geographic Scope)</label>
                        @if(empty($availableCities))
                            <p class="text-xs text-slate-400 italic">No cities found in database.</p>
                        @else
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 max-h-40 overflow-y-auto p-1 border rounded-xl bg-slate-50/50">
                                @foreach($availableCities as $cityName)
                                    <label class="flex items-center gap-2 text-xs font-medium text-slate-700 bg-white p-2 rounded-lg border border-slate-200 cursor-pointer hover:border-indigo-300">
                                        <input type="checkbox" name="cities[]" value="{{ $cityName }}" :checked="scopeData.cities && scopeData.cities.includes('{{ $cityName }}')" class="rounded text-indigo-600 focus:ring-indigo-500">
                                        <span>{{ $cityName }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Assigned Colonies -->
                    <div class="border-t border-slate-100 pt-4">
                        <label class="text-xs font-bold text-slate-800 block mb-2">Assigned Colonies / Micro-markets</label>
                        @if($availableColonies->isEmpty())
                            <p class="text-xs text-slate-400 italic">No colonies found in database.</p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-1 border rounded-xl bg-slate-50/50">
                                @foreach($availableColonies as $colony)
                                    <label class="flex items-center gap-2 text-xs font-medium text-slate-700 bg-white p-2 rounded-lg border border-slate-200 cursor-pointer hover:border-indigo-300">
                                        <input type="checkbox" name="colony_ids[]" value="{{ $colony->id }}" :checked="scopeData.colony_ids && scopeData.colony_ids.includes({{ $colony->id }})" class="rounded text-indigo-600 focus:ring-indigo-500">
                                        <div class="truncate">
                                            <span class="font-bold text-slate-800">{{ $colony->name }}</span>
                                            <span class="text-[10px] text-slate-400">({{ $colony->city }})</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="sticky bottom-0 flex justify-end gap-3 border-t border-slate-200 bg-white px-5 py-4">
                    <x-admin.button type="button" @click="scopeOpen = false">Cancel</x-admin.button>
                    <x-admin.button type="submit" variant="primary" icon="fa-floppy-disk">Save Staff Scope</x-admin.button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}?v={{ filemtime(public_path('css/admin-shared.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-list.css') }}?v={{ filemtime(public_path('css/admin-list.css')) }}">

@endpush
