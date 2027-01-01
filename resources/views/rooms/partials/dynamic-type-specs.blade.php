@php
    $pfSections = config('property_fields.sections', []);
    $pfRoom = $room ?? null;
    $pfInputPrefix = $prefix ?? 'dyn_specs';
    $pfInitialSlug = strtolower((string) ($pfRoom?->propertyType?->slug ?? ''));
    $pfVariant = $variant ?? 'admin'; // 'admin' or 'owner'
    $pfFieldClass = $pfVariant === 'owner'
        ? 'w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition text-sm font-semibold text-slate-800'
        : 'w-full h-11 rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800';
@endphp

<div id="{{ $pfInputPrefix }}_wrapper" class="space-y-4">
    <div id="{{ $pfInputPrefix }}_empty" class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-4 py-6 text-center text-xs font-semibold text-slate-500 {{ $pfInitialSlug ? 'hidden' : '' }}">
        <i class="fas fa-sliders mr-1.5 text-slate-400"></i>
        Select a <strong>Property Type</strong> above to load relevant specifications automatically.
    </div>

    @foreach($pfSections as $slug => $section)
        @php $isInitialActive = ($pfInitialSlug === $slug); @endphp
        <div class="dynamic-type-section rounded-2xl border p-4 sm:p-5 transition-all {{ $isInitialActive ? '' : 'hidden' }}"
             data-type-section="{{ $slug }}"
             style="background: {{ $pfVariant === 'owner' ? 'var(--bg-primary, #F6F3EC)' : '#f8fafc' }}; border-color: {{ $pfVariant === 'owner' ? 'var(--border-subtle, #E4DDD0)' : '#e2e8f0' }};">
            <div class="flex items-center justify-between gap-2 mb-4 pb-2.5 border-b" style="border-color: {{ $pfVariant === 'owner' ? 'var(--border-subtle, #E4DDD0)' : '#e2e8f0' }};">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                          style="background: {{ $pfVariant === 'owner' ? 'var(--dark-primary, #0F1D32)' : '#1e293b' }}; color: {{ $pfVariant === 'owner' ? 'var(--accent-gold, #D4AF6A)' : '#ffffff' }};">
                        <i class="fas {{ $section['icon'] ?? 'fa-sliders' }} text-xs"></i>
                    </span>
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900 leading-tight">{{ $section['label'] }}</h4>
                        <p class="text-[11px] text-slate-500 font-medium">Showing fields relevant to {{ ucfirst(str_replace('-', ' / ', $slug)) }} listings only</p>
                    </div>
                </div>
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white border border-slate-200 text-slate-600">
                    {{ count($section['fields'] ?? []) }} fields
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach(($section['fields'] ?? []) as $field)
                    @php
                        $fKey = $field['key'];
                        $fType = $field['type'] ?? 'text';
                        $fLabel = $field['label'] ?? $fKey;
                        $fVal = old($fKey, $pfRoom ? $pfRoom->feature($fKey) : null);
                        if ($fType === 'boolean_select') {
                            $fVal = is_null($fVal) ? '' : ($fVal ? '1' : '0');
                        }
                    @endphp
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wide mb-1.5">{{ $fLabel }}</label>

                        @if($fType === 'select')
                            <select name="{{ $fKey }}" class="{{ $pfFieldClass }}" @disabled(!$isInitialActive)>
                                <option value="">Select {{ $fLabel }}</option>
                                @foreach(($field['options'] ?? []) as $opt)
                                    <option value="{{ $opt }}" @selected((string) $fVal === (string) $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        @elseif($fType === 'boolean_select')
                            <select name="{{ $fKey }}" class="{{ $pfFieldClass }}" @disabled(!$isInitialActive)>
                                <option value="">Select</option>
                                <option value="1" @selected((string) $fVal === '1')>Yes</option>
                                <option value="0" @selected((string) $fVal === '0')>No</option>
                            </select>
                        @elseif($fType === 'number')
                            <input type="number"
                                   name="{{ $fKey }}"
                                   value="{{ $fVal }}"
                                   @if(isset($field['min'])) min="{{ $field['min'] }}" @endif
                                   @if(isset($field['max'])) max="{{ $field['max'] }}" @endif
                                   placeholder="{{ $field['placeholder'] ?? '' }}"
                                   class="{{ $pfFieldClass }}"
                                   @disabled(!$isInitialActive)>
                        @else
                            <input type="text"
                                   name="{{ $fKey }}"
                                   value="{{ $fVal }}"
                                   placeholder="{{ $field['placeholder'] ?? '' }}"
                                   class="{{ $pfFieldClass }}"
                                   @disabled(!$isInitialActive)>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

@once
<script>
window.syncDynamicPropertyTypeSpecs = function(wrapperId, slug) {
    const wrapper = document.getElementById(wrapperId);
    if (!wrapper) return;

    const normalized = String(slug || '').toLowerCase().trim();
    const emptyBox = document.getElementById(wrapperId.replace(/_wrapper$/, '_empty'));
    const sections = wrapper.querySelectorAll('.dynamic-type-section');
    let matched = false;

    sections.forEach(sec => {
        const secSlug = (sec.getAttribute('data-type-section') || '').toLowerCase();
        const isActive = normalized !== '' && (
            secSlug === normalized ||
            (normalized.includes('plot') && secSlug === 'plot-land') ||
            (normalized.includes('land') && secSlug === 'plot-land')
        );
        if (isActive) matched = true;
        sec.classList.toggle('hidden', !isActive);
        sec.querySelectorAll('input, select, textarea').forEach(el => {
            el.disabled = !isActive;
        });
    });

    if (emptyBox) {
        emptyBox.classList.toggle('hidden', matched);
    }
};
</script>
@endonce
