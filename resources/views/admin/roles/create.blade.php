@extends('layouts.admin')
@section('title', 'Create Custom Role')

@section('admin-content')
@php
    $totalPermissions = collect($modules)->sum(fn ($mod) => count($mod['permissions'] ?? []));
    $usablePresets = collect($presetRoles ?? [])->except(['super_admin']);
    $oldPerms = old('permissions', []);
@endphp

<div class="space-y-6 p-5 lg:p-7">
    {{-- Navigation Breadcrumb & Title Bar --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 pb-5">
        <div>
            <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-indigo-600 transition">
                <i class="fas fa-arrow-left"></i> Roles & Permissions
            </a>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-950 flex items-center gap-3">
                <span>Create Custom Role</span>
                <span class="rounded-full bg-indigo-50 border border-indigo-100 px-3 py-1 text-[11px] font-bold text-indigo-700">Granular Access Profile</span>
            </h1>
            <p class="mt-1 text-xs text-slate-500">Assign exact action-level permissions (Properties, Colonies, Users, Brokers, Leads, Payments, Support, Settings &amp; Staff).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.roles.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-xs transition">
                <i class="fas fa-times mr-1.5 text-slate-400"></i> Cancel
            </a>
            <button type="button" onclick="document.getElementById('createRoleForm').requestSubmit()" class="inline-flex h-10 items-center justify-center rounded-xl admin-theme-bg px-5 text-xs font-bold text-white shadow-sm hover:opacity-95 transition gap-2">
                <i class="fas fa-plus"></i> Create Role
            </button>
        </div>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs font-bold text-red-700 flex items-center gap-3 shadow-xs">
            <i class="fas fa-circle-exclamation text-red-600 text-base"></i>
            <div>
                <p class="font-extrabold">Please check the form for errors:</p>
                <p class="mt-0.5 font-normal">{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    {{-- Fast Role Presets Bar (directly from config/admin_permissions.php) --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-indigo-700 flex items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 text-xs"><i class="fas fa-wand-magic-sparkles"></i></span>
                    1-Click Role Presets (Fast Setup)
                </h2>
                <p class="text-xs text-slate-500 mt-1">Select a preset template to auto-fill role details and granular permissions matching the Role Matrix.</p>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" onclick="selectAllPermissions()" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-slate-700 hover:bg-slate-100 transition shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-check-double text-indigo-600"></i> Select All
                </button>
                <button type="button" onclick="selectNonSensitivePermissions()" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-slate-700 hover:bg-slate-100 transition shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-shield-check text-emerald-600"></i> Safe Only
                </button>
                <button type="button" onclick="clearAllPermissions()" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-slate-700 hover:bg-slate-100 transition shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-xmark text-red-500"></i> Clear All
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($usablePresets as $presetKey => $preset)
                @php
                    $presetPermCount = count(array_filter($preset['permissions'] ?? [], fn ($k) => $k !== 'dashboard.view'));
                    $presetIcon = match ($presetKey) {
                        'admin' => 'fa-user-tie',
                        'property_manager' => 'fa-building',
                        'colony_manager' => 'fa-map-marked-alt',
                        'broker_manager' => 'fa-handshake',
                        'verification_staff' => 'fa-id-card',
                        'finance_officer' => 'fa-wallet',
                        'support_executive' => 'fa-headset',
                        default => 'fa-user-shield',
                    };
                @endphp
                <button type="button" onclick="applyRolePreset('{{ $presetKey }}', this)" class="preset-card text-left p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-indigo-500 hover:shadow-sm transition group">
                    <div class="flex items-center justify-between">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 text-xs">
                            <i class="fas {{ $presetIcon }}"></i>
                        </span>
                        <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">{{ $presetPermCount }} Perms</span>
                    </div>
                    <strong class="block text-xs font-extrabold text-slate-900 group-hover:text-indigo-600 mt-2.5">{{ $preset['name'] }}</strong>
                    <p class="text-[10px] text-slate-500 mt-0.5 leading-snug line-clamp-2">{{ $preset['desc'] }}</p>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Main Workspace Form with Sticky Side Summary --}}
    <form method="POST" action="{{ route('admin.roles.store') }}" id="createRoleForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] gap-6 items-start">
            {{-- Left Column: Role Details & Granular Permissions Matrix --}}
            <div class="space-y-6 min-w-0">
                {{-- Role Basic Info Card --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-id-card-clip text-indigo-600"></i> Role Identification
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Name this access profile clearly so admins can assign it when creating staff accounts.</p>

                    <div class="grid gap-4 sm:grid-cols-2 mt-4">
                        <div>
                            <label for="roleNameInput" class="block text-xs font-bold text-slate-700">Role Title <span class="text-red-500">*</span></label>
                            <input type="text" id="roleNameInput" name="name" value="{{ old('name') }}" required placeholder="e.g. Colony Verification Officer" oninput="updateLiveSummary()" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs font-bold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none shadow-xs transition">
                            <p class="text-[10px] text-slate-400 mt-1">Appears in Staff Management dropdowns and activity logs.</p>
                        </div>
                        <div>
                            <label for="roleDescInput" class="block text-xs font-bold text-slate-700">Purpose / Department Scope</label>
                            <input type="text" id="roleDescInput" name="description" value="{{ old('description') }}" placeholder="What this staff member handles" oninput="updateLiveSummary()" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none shadow-xs transition">
                            <p class="text-[10px] text-slate-400 mt-1"><code>dashboard.view</code> is automatically included when any permission is selected.</p>
                        </div>
                    </div>
                </div>

                {{-- Granular Permissions Matrix Grouped by Modules --}}
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Granular Permission Matrix</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Exact same permission keys used in Role Matrix and enforced by Admin middleware.</p>
                        </div>
                        <span class="rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-[10px] font-bold text-amber-800">
                            <i class="fas fa-triangle-exclamation mr-1"></i>Highlighted actions are sensitive
                        </span>
                    </div>

                    @foreach($modules as $moduleKey => $mod)
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs space-y-3 perm-module-card">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-700 text-xs">
                                        <i class="fas {{ $mod['icon'] }}"></i>
                                    </span>
                                    <h3 class="font-extrabold text-slate-900 text-xs">{{ $mod['label'] }}</h3>
                                </div>
                                <button type="button" onclick="toggleModule(this)" class="text-[11px] font-bold text-indigo-600 hover:underline">
                                    Toggle Module
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                @foreach($mod['permissions'] as $pKey => $pDef)
                                    <label class="flex items-start gap-2.5 p-3 rounded-xl border {{ $pDef['sensitive'] ? 'border-amber-200/80 bg-amber-50/20' : 'border-slate-200 bg-white' }} hover:border-indigo-300 transition cursor-pointer shadow-2xs">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $pKey }}"
                                            data-key="{{ $pKey }}"
                                            data-sensitive="{{ $pDef['sensitive'] ? '1' : '0' }}"
                                            class="perm-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 mt-0.5"
                                            onchange="updateLiveSummary()"
                                            @checked(in_array($pKey, $oldPerms, true))
                                        >
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="font-bold text-slate-900 text-xs">{{ $pDef['label'] }}</span>
                                                @if($pDef['sensitive'])
                                                    <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-amber-100 text-amber-800" title="Sensitive operational action">
                                                        Sensitive
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-slate-400 mt-0.5 leading-snug">{{ $pDef['desc'] }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right Column: Sticky Summary & Action Panel --}}
            <aside class="sticky top-20 space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Live Role Summary</h3>
                        <span id="summaryBadge" class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-600">Custom</span>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Role Title</p>
                        <p id="summaryName" class="text-base font-extrabold text-slate-900 truncate mt-0.5">Untitled Role</p>
                        <p id="summaryDesc" class="text-xs text-slate-500 mt-1 line-clamp-2 leading-snug italic">No description provided</p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-3.5 border border-slate-100">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-700">Access Coverage</span>
                            <span id="summaryPermCount" class="text-xs font-extrabold text-indigo-700">0 / {{ $totalPermissions }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-200 mt-2 overflow-hidden">
                            <div id="summaryProgressBar" class="h-full bg-indigo-600 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                        <p id="summaryCoverageText" class="text-[10px] text-slate-400 mt-1.5">No permissions assigned yet</p>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl admin-theme-bg py-3 text-xs font-bold text-white shadow-sm hover:opacity-95 transition">
                            <i class="fas fa-check"></i> Save &amp; Create Role
                        </button>
                        <a href="{{ route('admin.roles.index') }}" class="w-full mt-2 flex items-center justify-center rounded-xl border border-slate-200 bg-white py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                            Cancel
                        </a>
                    </div>
                </div>

                @if(isset($existingRoles) && $existingRoles->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-2">Existing Roles ({{ $existingRoles->count() }})</h4>
                        <div class="space-y-1.5 max-h-56 overflow-y-auto pr-1">
                            @foreach($existingRoles as $r)
                                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 text-xs">
                                    <span class="font-bold text-slate-700 truncate max-w-[180px]">{{ $r->name }}</span>
                                    <span class="text-[10px] font-semibold text-slate-400">{{ $r->staff_count }} staff</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </form>
</div>

@push('styles')
<style>
.preset-card.active-preset {
    border-color: #4f46e5 !important;
    background: #ffffff !important;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.12) !important;
}
</style>
@endpush

@push('scripts')
<script>
const TOTAL_PERMISSIONS = {{ $totalPermissions }};
const ROLE_PRESETS = @json($usablePresets);

function updateLiveSummary() {
    const nameInput = document.getElementById('roleNameInput');
    const descInput = document.getElementById('roleDescInput');
    const summaryName = document.getElementById('summaryName');
    const summaryDesc = document.getElementById('summaryDesc');
    const summaryCount = document.getElementById('summaryPermCount');
    const progressBar = document.getElementById('summaryProgressBar');
    const coverageText = document.getElementById('summaryCoverageText');

    if (summaryName) summaryName.textContent = nameInput.value.trim() || 'Untitled Role';
    if (summaryDesc) summaryDesc.textContent = descInput.value.trim() || 'No description provided';

    const checkedBoxes = document.querySelectorAll('.perm-checkbox:checked');
    const count = checkedBoxes.length;
    const percent = TOTAL_PERMISSIONS > 0 ? Math.min(100, Math.round((count / TOTAL_PERMISSIONS) * 100)) : 0;

    if (summaryCount) summaryCount.textContent = `${count} / ${TOTAL_PERMISSIONS}`;
    if (progressBar) progressBar.style.width = `${percent}%`;
    if (coverageText) {
        if (count === 0) coverageText.textContent = 'No permissions assigned yet';
        else if (count >= TOTAL_PERMISSIONS) coverageText.textContent = 'Full platform coverage';
        else coverageText.textContent = `${percent}% operational coverage`;
    }
}

function toggleModule(buttonEl) {
    const card = buttonEl.closest('.perm-module-card');
    if (!card) return;
    const boxes = card.querySelectorAll('.perm-checkbox');
    const allChecked = Array.from(boxes).every(cb => cb.checked);
    boxes.forEach(cb => cb.checked = !allChecked);
    updateLiveSummary();
}

function selectAllPermissions() {
    document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = true);
    document.querySelectorAll('.preset-card').forEach(p => p.classList.remove('active-preset'));
    updateLiveSummary();
}

function selectNonSensitivePermissions() {
    document.querySelectorAll('.perm-checkbox').forEach(cb => {
        cb.checked = cb.dataset.sensitive !== '1';
    });
    document.querySelectorAll('.preset-card').forEach(p => p.classList.remove('active-preset'));
    updateLiveSummary();
}

function clearAllPermissions() {
    document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.preset-card').forEach(p => p.classList.remove('active-preset'));
    updateLiveSummary();
}

function applyRolePreset(presetKey, buttonEl) {
    clearAllPermissions();
    const data = ROLE_PRESETS[presetKey];
    if (!data) return;

    document.getElementById('roleNameInput').value = data.name || '';
    document.getElementById('roleDescInput').value = data.desc || '';

    const keys = Array.isArray(data.permissions) ? data.permissions : [];
    document.querySelectorAll('.perm-checkbox').forEach(cb => {
        if (keys.includes(cb.dataset.key)) {
            cb.checked = true;
        }
    });

    document.querySelectorAll('.preset-card').forEach(p => p.classList.remove('active-preset'));
    if (buttonEl) buttonEl.classList.add('active-preset');

    updateLiveSummary();
}

document.addEventListener('DOMContentLoaded', () => {
    updateLiveSummary();
});
</script>
@endpush
@endsection
