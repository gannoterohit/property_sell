@php
    $cookieConfig = \App\Models\CookieCategory::publicConfig();
    $visibleCategories = collect($cookieConfig['categories'])->filter(fn ($c) => $c->is_essential || $c->is_enabled)->values();
@endphp

@if($cookieConfig['enabled'])
<!-- Bottom-Left Floating Cookie Consent Card (Compact, Dynamic Theme) -->
<div id="apnaCookieBanner" role="dialog" aria-modal="false" aria-label="{{ $cookieConfig['heading'] }}"
     style="display:none; position:fixed; bottom:calc(16px + env(safe-area-inset-bottom, 0px)); left:16px; z-index:9999; width:calc(100% - 32px); max-width:340px; background:var(--dark-primary, #0F1D32); color:var(--text-on-dark, #F6F3EC); border:1px solid rgba(var(--accent-gold-rgb, 212, 175, 106), 0.35); border-top:2px solid var(--accent-gold, #D4AF6A); padding:14px 16px; box-shadow:0 12px 32px rgba(0,0,0,0.28);">
    <button type="button" onclick="apnaCookieDismiss()" aria-label="Close cookie notice without accepting"
            title="Close without consenting"
            style="position:absolute; top:8px; right:8px; width:24px; height:24px; display:flex; align-items:center; justify-content:center; background:transparent; border:1px solid rgba(246,243,236,0.22); color:var(--text-on-dark, #F6F3EC); font-size:15px; line-height:1; cursor:pointer;">&times;</button>

    <div style="padding-right:24px; margin-bottom:10px;">
        <strong style="display:block; font-size:12.5px; color:var(--text-on-dark, #F6F3EC); margin-bottom:4px;">
            {{ $cookieConfig['heading'] }}
        </strong>
        <p style="margin:0; font-size:11.5px; line-height:1.45; color:rgba(246,243,236,0.8);">
            {{ $cookieConfig['description'] }}
            <a href="{{ $cookieConfig['policy_url'] }}" style="color:var(--accent-gold, #D4AF6A); text-decoration:underline; margin-left:4px;">Cookie Policy</a>
        </p>
    </div>

    <div style="display:flex; flex-direction:column; gap:6px;">
        <button type="button" onclick="apnaCookieAcceptAll()"
                style="width:100%; padding:8px 12px; font-size:11.5px; font-weight:700; background:var(--accent-gold, #D4AF6A); color:var(--dark-primary, #0F1D32); border:1px solid var(--accent-gold, #D4AF6A); cursor:pointer;">
            {{ $cookieConfig['accept_text'] }}
        </button>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px;">
            <button type="button" onclick="apnaCookieRejectOptional()"
                    style="padding:7px 8px; font-size:11px; font-weight:700; background:var(--dark-secondary, #222F42); color:var(--text-on-dark, #F6F3EC); border:1px solid rgba(246,243,236,0.2); cursor:pointer;">
                {{ $cookieConfig['reject_text'] }}
            </button>
            <button type="button" onclick="apnaCookieOpenModal()"
                    style="padding:7px 8px; font-size:11px; font-weight:700; background:transparent; color:var(--text-on-dark, #F6F3EC); border:1px solid rgba(246,243,236,0.28); cursor:pointer;">
                {{ $cookieConfig['customize_text'] }}
            </button>
        </div>
    </div>
</div>
@endif

<!-- Cookie Preferences Modal (always available for Footer "Cookie Settings" link) -->
<div id="apnaCookieModal" role="dialog" aria-modal="true" aria-label="Cookie Preferences"
     style="display:none; position:fixed; inset:0; z-index:10000; background:rgba(0,0,0,0.65); align-items:center; justify-content:center; padding:16px;">
    <div style="width:100%; max-width:540px; max-height:90vh; overflow-y:auto; background:var(--surface-secondary, #FFFFFF); color:var(--text-primary, #14181F); border:1px solid var(--border-subtle, #E6E2D8); border-top:3px solid var(--accent-gold, #C8A45D); padding:24px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
            <h3 style="margin:0; font-size:17px; font-weight:800; color:var(--text-primary, #14181F);">{{ $cookieConfig['customize_text'] }}</h3>
            <button type="button" onclick="apnaCookieCloseModal()" aria-label="Close modal"
                    style="background:transparent; border:1px solid var(--border-subtle, #E6E2D8); width:28px; height:28px; font-size:18px; line-height:1; cursor:pointer; color:var(--text-secondary, #5A626E);">&times;</button>
        </div>
        <p style="margin:0 0 14px; font-size:12px; color:var(--text-secondary, #5A626E); line-height:1.5;">
            Manage your privacy preferences below. Essential cookies remain active so the site works securely.
            <a href="{{ $cookieConfig['policy_url'] }}" style="color:var(--dark-primary, #14181F); text-decoration:underline; font-weight:700;">Read Cookie Policy</a>
        </p>

        <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:18px; font-size:12.5px;">
            @foreach($visibleCategories as $cat)
                <label style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding:12px; border:1px solid var(--border-subtle, #E6E2D8); background:{{ $cat->is_essential ? 'var(--bg-primary, #FAF9F6)' : '#FFFFFF' }}; cursor:{{ $cat->is_essential ? 'default' : 'pointer' }};">
                    <span>
                        <strong style="color:var(--text-primary, #14181F);">{{ $cat->name }}</strong>
                        @if($cat->is_essential)
                            <span style="display:inline-block; margin-left:6px; padding:1px 6px; font-size:10px; font-weight:700; text-transform:uppercase; background:var(--dark-primary, #14181F); color:var(--text-on-dark, #FAF9F6);">Always Active</span>
                        @endif
                        <br>
                        <small style="color:var(--text-secondary, #5A626E); line-height:1.45; display:block; margin-top:3px;">{{ $cat->description }}</small>
                    </span>
                    @if($cat->is_essential)
                        <input type="checkbox" checked disabled style="margin-top:3px; flex-shrink:0;">
                    @else
                        <input type="checkbox" class="apna-ck-toggle" data-key="{{ $cat->key }}" style="margin-top:3px; flex-shrink:0; width:16px; height:16px;">
                    @endif
                </label>
            @endforeach
        </div>

        <div style="display:flex; flex-wrap:wrap; justify-content:flex-end; gap:8px; padding-top:12px; border-top:1px solid var(--border-subtle, #E6E2D8);">
            <button type="button" onclick="apnaCookieCloseModal()"
                    style="padding:9px 14px; font-size:12px; font-weight:700; background:transparent; color:var(--text-secondary, #5A626E); border:1px solid var(--border-subtle, #E6E2D8); cursor:pointer;">
                Cancel
            </button>
            <button type="button" onclick="apnaCookieRejectOptional()"
                    style="padding:9px 14px; font-size:12px; font-weight:700; background:transparent; color:var(--text-primary, #14181F); border:1px solid var(--border-subtle, #E6E2D8); cursor:pointer;">
                {{ $cookieConfig['reject_text'] }}
            </button>
            <button type="button" onclick="apnaCookieAcceptAll()"
                    style="padding:9px 14px; font-size:12px; font-weight:700; background:var(--dark-primary, #14181F); color:var(--text-on-dark, #FAF9F6); border:1px solid var(--dark-primary, #14181F); cursor:pointer;">
                {{ $cookieConfig['accept_text'] }}
            </button>
            <button type="button" onclick="apnaCookieSaveCustom()"
                    style="padding:9px 16px; font-size:12px; font-weight:700; background:var(--accent-gold, #C8A45D); color:var(--dark-primary, #14181F); border:1px solid var(--accent-gold, #C8A45D); cursor:pointer;">
                {{ $cookieConfig['save_text'] }}
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const STORAGE_KEY = 'apnanest_cookie_consent';
    const BANNER_ENABLED = @json((bool) $cookieConfig['enabled']);
    const VERSION = @json((string) $cookieConfig['policy_version']);
    const EXPIRY_DAYS = @json((int) $cookieConfig['consent_days']);
    const STORE_URL = @json(route('cookie-consent.store'));

    function readConsentFromCookie() {
        try {
            const match = document.cookie.match(new RegExp('(?:^|; )' + STORAGE_KEY + '=([^;]*)'));
            return match ? JSON.parse(decodeURIComponent(match[1])) : null;
        } catch (_) { return null; }
    }

    function readConsent() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : readConsentFromCookie();
            if (!parsed || parsed.version !== VERSION) return null;
            if (parsed.expires_at && new Date(parsed.expires_at).getTime() < Date.now()) {
                return null;
            }
            return parsed;
        } catch (_) { return null; }
    }

    function writeLocalAndCookie(obj) {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(obj)); } catch (_) {}
        const maxAge = Math.max(86400, EXPIRY_DAYS * 86400);
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = STORAGE_KEY + '=' + encodeURIComponent(JSON.stringify(obj))
            + '; Max-Age=' + maxAge + '; Path=/; SameSite=Lax' + secure;
    }

    window.apnaCookieConsent = readConsent();
    window.apnaHasConsent = function (category) {
        if (category === 'essential') return true;
        const c = window.apnaCookieConsent || readConsent();
        return !!(c && c[category] === true);
    };

    window.apnaCookieDismiss = function () {
        // Closing with X hides the card for this view only; NEVER assumes consent.
        const b = document.getElementById('apnaCookieBanner');
        if (b) b.style.display = 'none';
    };

    window.apnaCookieSave = function (prefs) {
        const existing = readConsent();
        const now = new Date();
        const expires = new Date(now.getTime() + EXPIRY_DAYS * 86400 * 1000);
        const record = {
            essential: true,
            functional: !!prefs.functional,
            analytics: !!prefs.analytics,
            marketing: !!prefs.marketing,
            performance: !!prefs.performance,
            version: VERSION,
            consent_id: (existing && existing.consent_id) ? existing.consent_id : undefined,
            updated_at: now.toISOString(),
            expires_at: expires.toISOString()
        };

        window.apnaCookieConsent = record;
        writeLocalAndCookie(record);

        const banner = document.getElementById('apnaCookieBanner');
        const modal = document.getElementById('apnaCookieModal');
        if (banner) banner.style.display = 'none';
        if (modal) modal.style.display = 'none';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            fetch(STORE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    functional: record.functional,
                    analytics: record.analytics,
                    marketing: record.marketing,
                    performance: record.performance,
                    consent_id: record.consent_id || null
                })
            })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (data && data.consent) {
                    window.apnaCookieConsent = data.consent;
                    writeLocalAndCookie(data.consent);
                }
            })
            .catch(() => {});
        }

        window.dispatchEvent(new CustomEvent('apna:cookie-consent-updated', { detail: record }));
    };

    window.apnaCookieAcceptAll = function () {
        window.apnaCookieSave({ essential: true, functional: true, analytics: true, marketing: true, performance: true });
    };

    window.apnaCookieRejectOptional = function () {
        window.apnaCookieSave({ essential: true, functional: false, analytics: false, marketing: false, performance: false });
    };

    window.apnaCookieOpenModal = function () {
        const cur = readConsent() || { functional: false, analytics: false, marketing: false };
        document.querySelectorAll('.apna-ck-toggle').forEach(function (el) {
            const key = el.getAttribute('data-key');
            el.checked = !!cur[key];
        });
        const modal = document.getElementById('apnaCookieModal');
        if (modal) modal.style.display = 'flex';
    };

    window.apnaCookieCloseModal = function () {
        const modal = document.getElementById('apnaCookieModal');
        if (modal) modal.style.display = 'none';
    };

    window.apnaCookieSaveCustom = function () {
        const prefs = { essential: true, functional: false, analytics: false, marketing: false, performance: false };
        document.querySelectorAll('.apna-ck-toggle').forEach(function (el) {
            const key = el.getAttribute('data-key');
            if (key in prefs) prefs[key] = el.checked;
        });
        window.apnaCookieSave(prefs);
    };

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-cookie-open-prefs]');
        if (trigger) {
            e.preventDefault();
            window.apnaCookieOpenModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (BANNER_ENABLED && !readConsent()) {
            const b = document.getElementById('apnaCookieBanner');
            if (b) b.style.display = 'block';
        }
    });
})();
</script>
