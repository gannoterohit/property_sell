@extends('layouts.admin')

@section('title', 'Two-Factor Authentication (2FA)')

@section('admin-content')
<div style="padding:24px; max-width:980px; margin:0 auto; display:flex; flex-direction:column; gap:20px;">
    <!-- Top Header -->
    <div style="background:#FFFFFF; border:1px solid #E6E2D8; border-top:3px solid var(--accent-gold, #C8A45D); padding:22px 24px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
        <div style="min-width:240px; flex:1;">
            <div style="display:inline-flex; align-items:center; gap:7px; font-size:11px; font-weight:800; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent-gold, #C8A45D); margin-bottom:6px;">
                <i class="fas fa-shield-halved"></i>
                <span>Account Security</span>
            </div>
            <h1 style="margin:0; font-size:22px; font-weight:900; color:#14181F; line-height:1.2;">Two-Factor Authentication (2FA)</h1>
            <p style="margin:6px 0 0; font-size:13px; color:#5A626E; line-height:1.5;">
                Add an extra layer of protection to your admin account using Google Authenticator, Authy, or Microsoft Authenticator.
            </p>
        </div>

        <span style="display:inline-flex; align-items:center; gap:8px; padding:8px 14px; font-size:11.5px; font-weight:800; letter-spacing:0.06em; text-transform:uppercase; border:1px solid {{ $twoFactor->is_enabled ? '#A7F3D0' : '#E2E8F0' }}; background:{{ $twoFactor->is_enabled ? '#ECFDF5' : '#F8FAFC' }}; color:{{ $twoFactor->is_enabled ? '#065F46' : '#475569' }};">
            <i class="fas {{ $twoFactor->is_enabled ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
            <span>{{ $twoFactor->is_enabled ? '2FA Enabled' : '2FA Disabled' }}</span>
        </span>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div style="padding:13px 16px; background:#ECFDF5; border:1px solid #A7F3D0; border-left:4px solid #059669; color:#065F46; font-size:13px; font-weight:700; display:flex; align-items:center; gap:10px;">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div style="padding:13px 16px; background:#FEF2F2; border:1px solid #FECACA; border-left:4px solid #DC2626; color:#991B1B; font-size:13px; font-weight:700; display:flex; align-items:center; gap:10px;">
            <i class="fas fa-triangle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- One-Time Recovery Codes Banner -->
    @if(!empty($newRecoveryCodes))
        <div style="background:#FFFBEB; border:1px solid #FCD34D; border-left:4px solid #D97706; padding:20px 24px;">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px;">
                <h2 style="margin:0; font-size:14px; font-weight:900; text-transform:uppercase; letter-spacing:0.06em; color:#78350F;">
                    <i class="fas fa-key" style="margin-right:6px;"></i> Save Your 8 Backup Recovery Codes
                </h2>
                <button type="button" id="copyAllRecoveryBtn"
                        style="padding:6px 12px; font-size:11.5px; font-weight:800; background:#14181F; color:#FAF9F6; border:0; cursor:pointer;">
                    <i class="fas fa-copy" style="margin-right:5px;"></i> Copy All
                </button>
            </div>
            <p style="margin:0 0 14px; font-size:12.5px; color:#92400E; line-height:1.5;">
                Each code can be used <strong>once</strong> if you lose access to your authenticator app. Store them safely — they will not be shown again.
            </p>
            <div id="recoveryCodesGrid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px;">
                @foreach($newRecoveryCodes as $rc)
                    <code style="display:block; padding:10px 12px; background:#FFFFFF; border:1px solid #FDE68A; text-align:center; font-family:monospace; font-size:13px; font-weight:800; color:#14181F; letter-spacing:0.06em;">{{ $rc }}</code>
                @endforeach
            </div>
        </div>
    @endif

    @if(!$twoFactor->is_enabled)
        <!-- Setup Card -->
        <div style="background:#FFFFFF; border:1px solid #E6E2D8; display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));">
            <!-- Left: QR Code -->
            <div style="padding:28px; background:#FAF9F6; border-right:1px solid #E6E2D8; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; gap:14px;">
                <span style="font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#5A626E;">Step 1 &middot; Add Setup Key</span>
                <div style="width:180px; height:180px; padding:16px; background:#FFFFFF; border:1px solid #E6E2D8; box-shadow:0 4px 14px rgba(20,24,31,0.06); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px;">
                    <i class="fas fa-shield-halved" style="font-size:44px; color:#C8A45D;"></i>
                    <span style="font-size:11px; font-weight:800; color:#14181F; line-height:1.4;">Private Local Setup</span>
                    <span style="font-size:10px; color:#5A626E; line-height:1.35;">Secret key is never sent to any external QR service.</span>
                </div>
                <p style="margin:0; max-width:240px; font-size:12px; color:#5A626E; line-height:1.5;">
                    Open <strong>Google Authenticator</strong>, <strong>Authy</strong>, or <strong>Microsoft Authenticator</strong>, tap <strong>Enter a setup key</strong>, and paste the key on the right (Time-based / TOTP).
                </p>
            </div>

            <!-- Right: Secret + Verify Form -->
            <div style="padding:28px; display:flex; flex-direction:column; justify-content:space-between; gap:22px;">
                <div>
                    <span style="display:block; font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#5A626E; margin-bottom:8px;">Or Enter Setup Key Manually</span>
                    <div style="display:flex; align-items:stretch; gap:8px;">
                        <code id="manualSecretKey" style="flex:1; padding:11px 13px; background:#FAF9F6; border:1px solid #E6E2D8; font-family:monospace; font-size:12.5px; font-weight:800; color:#14181F; letter-spacing:0.08em; word-break:break-all; display:flex; align-items:center;">{{ $twoFactor->secret }}</code>
                        <button type="button" id="copySecretBtn"
                                style="padding:0 14px; background:#FFFFFF; border:1px solid #CBD5E1; color:#14181F; font-size:12px; font-weight:800; cursor:pointer; white-space:nowrap;">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>

                <form action="{{ route('admin.2fa.enable') }}" method="POST" style="padding-top:20px; border-top:1px solid #E6E2D8; display:flex; flex-direction:column; gap:16px;">
                    @csrf
                    <div>
                        <label for="enable-code" style="display:block; font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; color:#14181F; margin-bottom:8px;">
                            Step 2 &middot; Enter 6-Digit Code from App
                        </label>
                        <input id="enable-code" type="text" name="code" inputmode="numeric" maxlength="6" required autocomplete="one-time-code" placeholder="000000"
                               style="width:100%; max-width:220px; height:48px; padding:0 14px; background:#FAF9F6; border:1px solid #CBD5E1; font-family:monospace; font-size:20px; font-weight:900; text-align:center; letter-spacing:0.35em; color:#14181F; box-sizing:border-box;">
                    </div>

                    <label style="display:flex; align-items:center; gap:9px; font-size:12.5px; color:#334155; cursor:pointer;">
                        <input type="checkbox" name="generate_recovery_codes" value="1" checked style="width:16px; height:16px; accent-color:#14181F;">
                        <span>Generate 8 one-time backup recovery codes (recommended)</span>
                    </label>

                    <div>
                        <button type="submit" class="admin-theme-btn" style="padding:12px 22px; font-size:12.5px; font-weight:800; letter-spacing:0.04em; text-transform:uppercase; cursor:pointer;">
                            <i class="fas fa-shield-halved" style="margin-right:6px;"></i> Verify &amp; Enable 2FA
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <!-- Active 2FA Card -->
        <div style="background:#FFFFFF; border:1px solid #E6E2D8; padding:26px 28px; display:flex; flex-direction:column; gap:22px;">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px; padding-bottom:18px; border-bottom:1px solid #E6E2D8;">
                <div style="display:flex; align-items:flex-start; gap:14px;">
                    <span style="width:44px; height:44px; flex-shrink:0; display:flex; align-items:center; justify-content:center; background:#ECFDF5; border:1px solid #A7F3D0; color:#059669; font-size:18px;">
                        <i class="fas fa-lock"></i>
                    </span>
                    <div>
                        <h2 style="margin:0; font-size:16px; font-weight:900; color:#14181F;">Two-Factor Authentication is Active</h2>
                        <p style="margin:4px 0 0; font-size:12.5px; color:#5A626E;">
                            Your admin login at <code>/portal/login</code> now requires a 6-digit authenticator code after your password.
                            @if($twoFactor->enabled_at)
                                <br>Enabled on <strong>{{ $twoFactor->enabled_at->format('d M Y, H:i') }}</strong>.
                            @endif
                        </p>
                    </div>
                </div>
                <div style="padding:10px 16px; background:#FAF9F6; border:1px solid #E6E2D8; text-align:center;">
                    <div style="font-size:20px; font-weight:900; color:#14181F; line-height:1;">{{ $recoveryCount }}</div>
                    <div style="font-size:10px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:#5A626E; margin-top:4px;">Recovery Codes Left</div>
                </div>
            </div>

            <form action="{{ route('admin.2fa.disable') }}" method="POST" style="max-width:440px; display:flex; flex-direction:column; gap:12px;" onsubmit="return confirm('Disable Two-Factor Authentication for your admin account?');">
                @csrf
                <label for="disable-password" style="display:block; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:#991B1B;">
                    Disable 2FA &middot; Confirm Current Password
                </label>
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                    <input id="disable-password" type="password" name="current_password" required placeholder="Enter current password"
                           style="flex:1; min-width:200px; height:42px; padding:0 13px; background:#FAF9F6; border:1px solid #CBD5E1; font-size:13px; color:#14181F; box-sizing:border-box;">
                    <button type="submit" style="height:42px; padding:0 18px; background:#DC2626; color:#FFFFFF; border:0; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:0.04em; cursor:pointer;">
                        <i class="fas fa-ban" style="margin-right:5px;"></i> Disable 2FA
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

<script>
(function () {
    const copySecret = document.getElementById('copySecretBtn');
    const secretEl = document.getElementById('manualSecretKey');
    if (copySecret && secretEl) {
        copySecret.addEventListener('click', function () {
            navigator.clipboard?.writeText(secretEl.textContent.trim()).then(() => {
                copySecret.innerHTML = '<i class="fas fa-check"></i> Copied';
                setTimeout(() => { copySecret.innerHTML = '<i class="fas fa-copy"></i> Copy'; }, 1800);
            });
        });
    }

    const copyAll = document.getElementById('copyAllRecoveryBtn');
    const grid = document.getElementById('recoveryCodesGrid');
    if (copyAll && grid) {
        copyAll.addEventListener('click', function () {
            const text = Array.from(grid.querySelectorAll('code')).map(c => c.textContent.trim()).join('\n');
            navigator.clipboard?.writeText(text).then(() => {
                copyAll.innerHTML = '<i class="fas fa-check" style="margin-right:5px;"></i> Copied!';
                setTimeout(() => { copyAll.innerHTML = '<i class="fas fa-copy" style="margin-right:5px;"></i> Copy All'; }, 1800);
            });
        });
    }
})();
</script>
@endsection
