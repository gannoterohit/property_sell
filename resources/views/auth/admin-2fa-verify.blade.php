@php
    $websiteName = \App\Models\Setting::get('website_name', 'ApnaNest');
@endphp
@extends('layouts.base')

@section('title', 'Two-Factor Verification | ' . $websiteName)

@section('layout-top-banner')@endsection
@section('layout-navigation')@endsection
@section('layout-loading')@endsection
@section('layout-footer')@endsection
@section('layout-bottom-navigation')@endsection
@section('layout-popup')@endsection

@section('content')
<div style="min-height:100svh; display:flex; align-items:center; justify-content:center; padding:24px 16px; background:var(--bg-primary, #FAF9F6);">
    <div style="width:100%; max-width:440px; background:#FFFFFF; border:1px solid var(--border-subtle, #E6E2D8); border-top:4px solid var(--accent-gold, #C8A45D); padding:36px 32px; box-shadow:0 20px 50px rgba(20,24,31,0.1);">
        <div style="width:48px; height:48px; background:var(--dark-primary, #14181F); color:var(--accent-gold, #C8A45D); display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:18px;">
            <i class="fas fa-shield-halved"></i>
        </div>

        <p style="margin:0 0 6px; font-size:11px; font-weight:800; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent-gold, #C8A45D);">
            Two-Factor Authentication
        </p>
        <h1 style="margin:0 0 8px; font-size:24px; font-weight:900; color:var(--dark-primary, #14181F);">
            Verify Your Identity
        </h1>
        <p style="margin:0 0 22px; font-size:13px; line-height:1.55; color:var(--text-secondary, #5A626E);">
            Open your authenticator app (Google Authenticator / Authy) and enter the 6-digit code to access the admin panel.
        </p>

        @if($errors->any())
            <div style="margin-bottom:16px; padding:11px 14px; background:#FEF2F2; border:1px solid #DC2626; color:#991B1B; font-size:12.5px; font-weight:700;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.2fa.verify.submit') }}" method="POST" style="display:flex; flex-direction:column; gap:16px;">
            @csrf

            <div id="totp-box">
                <label for="totp-code" style="display:block; margin-bottom:6px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--dark-primary, #14181F);">
                    6-Digit Authenticator Code
                </label>
                <input id="totp-code" type="text" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus
                       placeholder="000000"
                       style="width:100%; height:52px; padding:0 14px; text-align:center; letter-spacing:0.4em; font-size:22px; font-weight:900; background:var(--bg-primary, #FAF9F6); border:1px solid var(--border-subtle, #E6E2D8); color:var(--dark-primary, #14181F); box-sizing:border-box; outline:none;">
            </div>

            @if($hasRecoveryCodes)
                <div id="recovery-box" style="display:none;">
                    <label for="recovery-code" style="display:block; margin-bottom:6px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--dark-primary, #14181F);">
                        One-Time Recovery Code
                    </label>
                    <input id="recovery-code" type="text" name="recovery_code" autocomplete="off"
                           placeholder="XXXXX-XXXXX"
                           style="width:100%; height:48px; padding:0 14px; text-align:center; letter-spacing:0.12em; font-size:15px; font-weight:800; text-transform:uppercase; background:var(--bg-primary, #FAF9F6); border:1px solid var(--border-subtle, #E6E2D8); color:var(--dark-primary, #14181F); box-sizing:border-box; outline:none;">
                </div>
            @endif

            <button type="submit"
                    style="width:100%; height:48px; background:var(--dark-primary, #14181F); color:#FAF9F6; border:1px solid var(--dark-primary, #14181F); font-size:13px; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; cursor:pointer;">
                Verify &amp; Enter Admin
            </button>
        </form>

        <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border-subtle, #E6E2D8); display:flex; align-items:center; justify-content:space-between; gap:12px; font-size:12px;">
            @if($hasRecoveryCodes)
                <button type="button" id="toggle-recovery-btn"
                        style="background:transparent; border:0; padding:0; font-size:12px; font-weight:700; color:var(--dark-primary, #14181F); text-decoration:underline; cursor:pointer;">
                    Use a recovery code
                </button>
            @else
                <span></span>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background:transparent; border:0; padding:0; font-size:12px; font-weight:700; color:#B91C1C; text-decoration:underline; cursor:pointer;">
                    Sign out
                </button>
            </form>
        </div>
    </div>
</div>

@if($hasRecoveryCodes)
<script>
(function () {
    const toggleBtn = document.getElementById('toggle-recovery-btn');
    const totpBox = document.getElementById('totp-box');
    const recBox = document.getElementById('recovery-box');
    const totpInput = document.getElementById('totp-code');
    const recInput = document.getElementById('recovery-code');
    let usingRecovery = false;

    toggleBtn?.addEventListener('click', function () {
        usingRecovery = !usingRecovery;
        totpBox.style.display = usingRecovery ? 'none' : 'block';
        recBox.style.display = usingRecovery ? 'block' : 'none';
        if (usingRecovery) {
            totpInput.value = '';
            recInput.focus();
            toggleBtn.textContent = 'Use authenticator code';
        } else {
            recInput.value = '';
            totpInput.focus();
            toggleBtn.textContent = 'Use a recovery code';
        }
    });
})();
</script>
@endif
@endsection
