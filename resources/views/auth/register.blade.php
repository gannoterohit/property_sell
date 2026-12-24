@extends('layouts.auth')
@section('title', 'Create Account | ApnaNest')
@section('description', 'Create an ApnaNest account to find a room or manage property listings.')

@section('content')
@php
    try {
        $publishedCmsSlugs = \App\Models\CmsPage::published()->pluck('slug')->flip();
    } catch (\Throwable $exception) {
        $publishedCmsSlugs = collect();
    }
    $termsLive = $publishedCmsSlugs->has('terms-and-conditions');
    $privacyLive = $publishedCmsSlugs->has('privacy-policy');
    $userModuleEnabled = \App\Models\Setting::isUserPanelEnabled();
    $ownerModuleEnabled = \App\Models\Setting::isOwnerModuleEnabled();
    $brokerModuleEnabled = \App\Models\Setting::isBrokerModuleEnabled();
    $colonyOwnerModuleEnabled = \App\Models\Setting::isColoniesEnabled() && \App\Models\Setting::isColonyOwnerModuleEnabled();
    $registrationRoles = [];
    if ($userModuleEnabled) {
        $registrationRoles['user'] = true;
    }
    if ($ownerModuleEnabled) {
        $registrationRoles['owner'] = true;
    }
    if ($brokerModuleEnabled) {
        $registrationRoles['broker'] = true;
    }
    if ($colonyOwnerModuleEnabled) {
        $registrationRoles['colony_owner'] = true;
    }
    $registrationAvailable = count($registrationRoles) > 0;
    $roleCount = count($registrationRoles);
    $requestedRole = request('role');
    $requestedRoleIsAvailable = isset($registrationRoles[$requestedRole]);
    $selectedRole = isset($registrationRoles[$requestedRole])
        ? $requestedRole
        : array_key_first($registrationRoles);
    $hasManagementRoles = isset($registrationRoles['owner']) || isset($registrationRoles['broker']) || isset($registrationRoles['colony_owner']);
    $showAccountStep = $roleCount > 1 && !$requestedRoleIsAvailable;
    $selectedRoleLabel = match ($selectedRole) {
        'owner' => 'Property owner',
        'broker' => 'Broker / agent',
        'colony_owner' => 'Project / colony manager',
        default => 'Home seeker',
    };
@endphp
@section('layout-top-banner')@endsection
@section('layout-navigation')
    <header class="auth-register-nav">
        <a href="{{ route('home') }}" class="auth-register-brand" aria-label="ApnaNest home">Apna<span>Nest</span></a>
        <div class="auth-register-nav-actions"><span>Already a member?</span><a href="{{ route('login') }}">Log in</a></div>
    </header>
@endsection
@section('layout-footer')@endsection
@section('layout-bottom-navigation')@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<style>
    .auth-register-nav,.auth-register-nav *,.auth-page,.auth-page *{box-sizing:border-box}
    .auth-register-nav{height:68px;padding:0 clamp(18px,5vw,72px);display:flex;align-items:center;justify-content:space-between;background:#fff;border-bottom:1px solid #e2e8f0}
    .auth-register-brand{font-size:23px;font-weight:900;letter-spacing:-.8px;color:#0f172a;text-decoration:none}
    .auth-register-brand span{color:var(--primary,#f97316)}
    .auth-register-nav-actions{display:flex;align-items:center;gap:14px;color:#64748b;font-size:13px}
    .auth-register-nav-actions a{padding:9px 16px;border-radius:10px;background:#fff7ed;color:#c2410c;font-weight:800;text-decoration:none}
    .auth-register-nav-actions a:hover{background:#ffedd5}
    .auth-register-paths{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px}
    .auth-register-path{position:relative;cursor:pointer}
    .auth-register-path input,.auth-register-role input{position:absolute;opacity:0;pointer-events:none}
    .auth-register-path>span{min-height:94px;padding:15px;border:1px solid #cbd5e1;border-radius:14px;display:flex;align-items:flex-start;gap:12px;color:#475569;transition:.18s}
    .auth-register-path>span>i{width:38px;height:38px;flex:0 0 38px;border-radius:11px;background:#f1f5f9;color:#64748b;display:grid;place-items:center}
    .auth-register-path b,.auth-register-role b{display:block;color:#0f172a;font-size:13px}
    .auth-register-path small,.auth-register-role small{display:block;margin-top:4px;color:#64748b;font-size:11px;line-height:1.45}
    .auth-register-path input:checked+span,.auth-register-role input:checked+span{border-color:var(--primary,#f97316);background:rgba(var(--primary-rgb,249,115,22),.07);box-shadow:0 0 0 3px rgba(var(--primary-rgb,249,115,22),.08)}
    .auth-register-path input:checked+span>i,.auth-register-role input:checked+span>i{background:var(--primary,#f97316);color:#fff}
    .auth-register-role-list{display:grid;gap:8px;margin:-3px 0 18px}
    .auth-register-role{position:relative;cursor:pointer}
    .auth-register-role>span{min-height:62px;padding:10px 12px;border:1px solid #dbe3ee;border-radius:11px;display:flex;align-items:center;gap:11px}
    .auth-register-role>span>i{width:34px;height:34px;flex:0 0 34px;border-radius:10px;background:#f1f5f9;color:#64748b;display:grid;place-items:center}
    .auth-register-next{width:100%;min-height:48px;border:0;border-radius:11px;background:var(--primary,#f97316);color:#fff;font-weight:800;cursor:pointer}
    .auth-register-next:hover{filter:brightness(.96)}
    .auth-register-back{border:0;background:transparent;color:#64748b;font-size:12px;font-weight:700;cursor:pointer}
    .auth-register-selected{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:-8px 0 18px;padding:10px 12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;color:#475569;font-size:12px}
    .auth-register-selected strong{color:#0f172a}
    main{padding-top:0!important}
    .auth-page{position:relative;isolation:isolate;display:flex;justify-content:center;min-height:calc(100svh - 68px);padding:clamp(28px,4vh,44px) 20px 42px;align-items:center;overflow:hidden;background-image:linear-gradient(rgba(148,163,184,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(148,163,184,.045) 1px,transparent 1px),radial-gradient(ellipse at 0% 12%,rgba(249,115,22,.24),transparent 37%),radial-gradient(ellipse at 100% 90%,rgba(99,102,241,.17),transparent 34%),radial-gradient(ellipse at 52% 42%,rgba(255,255,255,.92),transparent 57%),linear-gradient(135deg,#fff4e9 0%,#f8f8fc 50%,#eef2ff 100%);background-size:38px 38px,38px 38px,auto,auto,auto,auto}
    .auth-page:before,.auth-page:after{content:"";position:absolute;z-index:0;pointer-events:none;border-radius:50%}
    .auth-page:before{width:440px;height:440px;top:-260px;right:5%;border:1px solid rgba(249,115,22,.19);box-shadow:0 0 0 34px rgba(249,115,22,.035),0 0 0 78px rgba(249,115,22,.025)}
    .auth-page:after{width:320px;height:320px;bottom:-205px;left:7%;border:1px solid rgba(79,70,229,.18);box-shadow:0 0 0 32px rgba(79,70,229,.04),0 0 0 68px rgba(79,70,229,.025)}
    .auth-page>.auth-shell-register{position:relative;z-index:1}
    .auth-shell-register{flex:0 1 820px;width:100%;max-width:820px;min-height:0;display:block;overflow:visible;margin:0 auto;border:0;border-radius:0;background:transparent;box-shadow:none}
    .auth-shell-register .auth-story{display:none}
    .auth-shell-register .auth-panel{position:relative;overflow:hidden;width:100%;padding:clamp(28px,5vw,52px);border:1px solid rgba(226,232,240,.95);border-radius:22px;background:rgba(255,255,255,.97);box-shadow:0 28px 80px rgba(15,23,42,.13),0 4px 14px rgba(249,115,22,.045)}
    .auth-shell-register .auth-panel:before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#f97316,#fb923c 45%,#818cf8)}
    .auth-shell-register .auth-panel-head{text-align:center;margin-bottom:28px}
    .auth-shell-register .auth-step{font-size:10px;margin-bottom:8px}
    .auth-shell-register .auth-panel h2{font-size:clamp(27px,3vw,34px);letter-spacing:-.8px}
    .auth-shell-register .auth-panel-head p{max-width:480px;margin:0 auto;font-size:14px;line-height:1.6}
    .auth-shell-register .auth-label{font-size:13px;margin-bottom:10px}
    .auth-shell-register .auth-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .auth-shell-register .auth-field-group{margin-bottom:16px}
    .auth-shell-register .auth-label{display:block;color:#334155;font-size:13px;font-weight:750;margin-bottom:8px}
    .auth-shell-register .auth-field,.auth-shell-register .auth-input-wrap input{display:block;width:100%;height:50px;padding:0 14px;border:1px solid #cbd5e1;border-radius:11px;background:#fff;color:#0f172a;font-size:14px;outline:none}
    .auth-shell-register .auth-input-wrap{position:relative}
    .auth-shell-register .auth-input-wrap>i{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#94a3b8}
    .auth-shell-register .auth-input-wrap input{padding-left:44px}
    .auth-shell-register .auth-field:focus,.auth-shell-register .auth-input-wrap input:focus{border-color:var(--primary,#f97316);box-shadow:0 0 0 3px rgba(var(--primary-rgb,249,115,22),.12)}
    .auth-shell-register .auth-primary{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;margin-top:16px;border:0;border-radius:11px;background:var(--primary,#f97316);color:#fff;font-weight:800;text-decoration:none;cursor:pointer;box-shadow:0 9px 20px rgba(var(--primary-rgb,249,115,22),.2)}
    .auth-shell-register .terms-row{display:flex;align-items:flex-start;gap:9px;color:#64748b;font-size:12px;line-height:1.55}
    .auth-shell-register .terms-row input{flex:0 0 auto;margin-top:3px;accent-color:var(--primary,#f97316)}
    .auth-shell-register .terms-row a{color:var(--primary,#f97316);font-weight:700}
    .auth-shell-register .auth-register-paths{gap:14px;margin-bottom:20px}
    .auth-shell-register .auth-register-path>span{min-height:112px;padding:18px}
    .auth-shell-register .auth-register-path b,.auth-shell-register .auth-register-role b{font-size:14px}
    .auth-shell-register .auth-register-path small,.auth-shell-register .auth-register-role small{font-size:12px}
    .auth-shell-register .auth-register-role>span{min-height:70px;padding:13px 15px}
    .auth-shell-register .auth-register-next,.auth-shell-register .auth-primary{min-height:50px;height:50px;font-size:14px}
    .auth-shell-register [hidden]{display:none!important}
    .auth-shell-register .auth-field-group{margin-bottom:16px}
    .auth-shell-register .auth-input-wrap input,.auth-shell-register .auth-field{height:50px;border-radius:11px;font-size:14px}
    .auth-shell-register .terms-row{font-size:12px}
    @media(max-width:650px){
        .auth-register-nav{height:60px;padding:0 18px}
        .auth-register-brand{font-size:21px}
        .auth-register-nav-actions{gap:9px;font-size:12px}
        .auth-register-nav-actions a{padding:8px 12px}
        .auth-page{min-height:calc(100svh - 60px);padding:24px 14px 34px;background:radial-gradient(ellipse at 0% 5%,rgba(249,115,22,.2),transparent 43%),radial-gradient(ellipse at 100% 95%,rgba(99,102,241,.13),transparent 42%),linear-gradient(145deg,#fff5eb,#f4f6fc 75%)}
        .auth-page{align-items:flex-start}
        .auth-shell-register{width:100%}
        .auth-shell-register .auth-panel{padding:26px 20px;border-radius:18px}
        .auth-shell-register .auth-panel-head{margin-bottom:22px}
        .auth-shell-register .auth-register-paths{grid-template-columns:1fr;gap:9px}
        .auth-shell-register .auth-register-path>span{min-height:78px;padding:13px}
        .auth-shell-register .auth-grid{grid-template-columns:1fr;gap:0}
    }
</style>
@endpush
<section class="auth-page">
    <div class="auth-shell auth-shell-register">
        <div class="auth-panel">
            <div class="auth-panel-head"><span class="auth-step">Create account</span><h2>Join ApnaNest</h2><p>{{ $registrationAvailable ? 'We will guide you to the right account, then verify your email.' : 'No account types are currently open for registration.' }}</p></div>
            @if($registrationAvailable)
            <div id="status-message" class="auth-alert hidden" role="alert"><i></i><span></span></div>

            @if($showAccountStep)
            <div id="account-step">
                <label class="auth-label">What brings you here?</label>
                <div class="auth-register-paths">
                    @if(isset($registrationRoles['user']))
                    <label class="auth-register-path"><input type="radio" name="signup_path" value="home"><span><i class="fas fa-magnifying-glass"></i><span><b>I'm looking for a place</b><small>Browse homes and find the right room.</small></span></span></label>
                    @endif
                    @if($hasManagementRoles)
                    <label class="auth-register-path"><input type="radio" name="signup_path" value="manage" {{ !isset($registrationRoles['user']) ? 'checked' : '' }}><span><i class="fas fa-building"></i><span><b>I manage property or a project</b><small>For owners, agents, and project teams.</small></span></span></label>
                    @endif
                </div>
                @if($hasManagementRoles)
                <div id="management-role-picker" hidden>
                    <label class="auth-label">Choose the closest match</label>
                    <div class="auth-register-role-list">
                        @if(isset($registrationRoles['owner']))
                        <label class="auth-register-role"><input type="radio" name="role_choice" value="owner"><span><i class="fas fa-house"></i><span><b>Property owner</b><small>List and manage your own property.</small></span></span></label>
                        @endif
                        @if(isset($registrationRoles['broker']))
                        <label class="auth-register-role"><input type="radio" name="role_choice" value="broker"><span><i class="fas fa-handshake"></i><span><b>Broker / agent</b><small>Manage property listings and client leads.</small></span></span></label>
                        @endif
                        @if(isset($registrationRoles['colony_owner']))
                        <label class="auth-register-role"><input type="radio" name="role_choice" value="colony_owner"><span><i class="fas fa-map-location-dot"></i><span><b>Project / colony manager</b><small>Manage a colony or township profile and enquiries.</small></span></span></label>
                        @endif
                    </div>
                </div>
                @endif
                <button type="button" id="continue-account-btn" class="auth-register-next">Continue</button>
            </div>
            @endif

            <div id="details-step" {{ $showAccountStep ? 'hidden' : '' }}>
                <div class="auth-register-selected"><span>Account type: <strong id="selected-role-label">{{ $showAccountStep ? 'Choose an account type' : $selectedRoleLabel }}</strong></span><button type="button" id="change-account-btn" class="auth-register-back" {{ $showAccountStep ? '' : 'hidden' }}>Change</button></div>
                <form id="details-form" novalidate>@csrf
                    <input type="hidden" id="selected-role" name="role" value="{{ $showAccountStep ? '' : $selectedRole }}">
                    <div class="auth-grid">
                        <div class="auth-field-group"><label class="auth-label" for="name">Full name</label><input class="auth-field" type="text" id="name" name="name" autocomplete="name" required placeholder="Your full name"></div>
                        <div class="auth-field-group"><label class="auth-label" for="phone">Phone number <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="tel" id="phone" name="phone" autocomplete="tel" placeholder="+91 98765 43210"></div>
                    </div>
                    <div class="auth-field-group"><label class="auth-label" for="email">Email address</label><div class="auth-input-wrap"><i class="far fa-envelope"></i><input type="email" id="email" name="email" autocomplete="email" required placeholder="name@example.com"></div></div>
                    @if(isset($registrationRoles['broker']))
                    <div id="broker-fields" {{ $selectedRole === 'broker' ? '' : 'hidden' }} class="space-y-4">
                        <div class="auth-grid">
                            <div class="auth-field-group"><label class="auth-label" for="agency_name">Agency Name <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="text" id="agency_name" name="agency_name" placeholder="Your agency name"></div>
                            <div class="auth-field-group"><label class="auth-label" for="broker_license">RERA / License No. <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="text" id="broker_license" name="broker_license" placeholder="License / RERA number"></div>
                        </div>
                        <div class="auth-field-group"><label class="auth-label" for="agency_address">Agency Address <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="text" id="agency_address" name="agency_address" placeholder="123, MG Road, Indore, MP"></div>
                        <div class="auth-field-group"><label class="auth-label" for="agency_gst">GST Number <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="text" id="agency_gst" name="agency_gst" placeholder="23AABCU9603R1ZX"></div>
                        <div style="background:rgba(99,102,241,0.07);border:1px solid rgba(99,102,241,0.18);border-radius:12px;padding:12px 14px;font-size:.8rem;color:#94a3b8;">
                            <i class="fas fa-info-circle" style="color:#818cf8;margin-right:6px;"></i>
                            Your broker account will require <strong style="color:#cbd5e1;">admin approval</strong> before you can list properties. You'll see your status after logging in.
                        </div>
                    </div>
                    @endif
                    @if(\App\Models\Setting::isEnabled('referral_enabled', true))
                        <div class="auth-field-group"><label class="auth-label" for="referral_code_input">Referral code <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="text" id="referral_code_input" name="referral_code" autocomplete="off" value="{{ old('referral_code', session('referral_code')) }}" placeholder="Enter referral code"></div>
                    @endif
                    <label class="terms-row">
                        <input type="checkbox" id="terms_checkbox" required>
                        <span>
                            I agree to the
                            @if($termsLive)<a href="{{ url('/page/terms-and-conditions') }}" target="_blank">Terms and Conditions</a>@else<span>Terms and Conditions</span>@endif
                            and acknowledge the
                            @if($privacyLive)<a href="{{ url('/page/privacy-policy') }}" target="_blank">Privacy Policy</a>@else<span>Privacy Policy</span>@endif.
                        </span>
                    </label>
                     <button type="submit" id="send-otp-btn" class="auth-primary"><span>Continue to email verification</span><i class="fas fa-arrow-right"></i></button>

                    @php
                        $googleEnabled = \App\Models\Setting::isEnabled('google_login_enabled', false);
                        $facebookEnabled = \App\Models\Setting::isEnabled('facebook_login_enabled', false);
                    @endphp

                    @if($googleEnabled || $facebookEnabled)
                        <div class="auth-divider"><span>or sign up with</span></div>
                        <div class="auth-social">
                            @if($googleEnabled)
                                <a href="{{ route('social.redirect', 'google') }}" class="auth-social-btn auth-social-google">
                                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                                    <span>Google</span>
                                </a>
                            @endif
                            @if($facebookEnabled)
                                <a href="{{ route('social.redirect', 'facebook') }}" class="auth-social-btn auth-social-facebook">
                                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#1877F2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    <span>Facebook</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </form>
            </div>

            <div id="otp-step" class="hidden">
                <div class="otp-heading"><div class="otp-icon"><i class="fas fa-envelope-open-text"></i></div><h3>Verify your email</h3><p>Enter the code sent to <strong id="email-display"></strong></p></div>
                <form id="otp-form" novalidate>@csrf
                    <label class="auth-label" for="otp">Verification code</label><input class="otp-input" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" type="text" id="otp" name="otp" maxlength="6" required placeholder="000000">
                    <div class="otp-actions"><span>Expires in 10 minutes</span><button type="button" id="resend-otp-btn">Resend code</button></div>
                    <button type="submit" id="verify-otp-btn" class="auth-primary"><span>Verify and create account</span><i class="fas fa-arrow-right"></i></button>
                    <button type="button" id="back-to-details-btn" class="auth-secondary"><i class="fas fa-arrow-left"></i>Edit account details</button>
                </form>
            </div>
            @else
                <div class="auth-alert" role="status">
                    <strong>Registration is unavailable.</strong>
                    <span>No account types are currently open for registration.</span>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 mt-5">
                    <a href="{{ route('login') }}" class="auth-primary text-center no-underline">Login to your account</a>
                    <a href="{{ route('home') }}" class="auth-secondary text-center no-underline">Back to home</a>
                </div>
            @endif
        </div>
    </div>
</section>
@include('auth.partials.otp-script', ['mode' => 'register'])
<script>
(() => {
    const accountStep = document.getElementById('account-step');
    const detailsStep = document.getElementById('details-step');
    const roleInput = document.getElementById('selected-role');
    const roleLabel = document.getElementById('selected-role-label');
    const rolePicker = document.getElementById('management-role-picker');
    const brokerFields = document.getElementById('broker-fields');
    const status = document.getElementById('status-message');
    const roleNames = {
        user: 'Home seeker',
        owner: 'Property owner',
        broker: 'Broker / agent',
        colony_owner: 'Project / colony manager'
    };

    const chosenPath = () => document.querySelector('[name="signup_path"]:checked')?.value;
    const chosenManagedRole = () => document.querySelector('[name="role_choice"]:checked')?.value;
    const updateSelectedRole = () => {
        const path = chosenPath();
        if (rolePicker) rolePicker.hidden = path !== 'manage';

        let role = path === 'home' ? 'user' : (path === 'manage' ? chosenManagedRole() : (accountStep ? null : roleInput?.value));
        if (roleInput && role) roleInput.value = role;
        if (roleLabel && role) roleLabel.textContent = roleNames[role] || 'ApnaNest member';
        if (brokerFields) brokerFields.hidden = role !== 'broker';
        return role;
    };

    document.querySelectorAll('[name="signup_path"], [name="role_choice"]').forEach((input) => {
        input.addEventListener('change', () => {
            updateSelectedRole();
            status?.classList.add('hidden');
        });
    });

    document.getElementById('continue-account-btn')?.addEventListener('click', () => {
        const role = updateSelectedRole();
        if (!role) {
            if (status) {
                status.className = 'auth-alert error';
                status.classList.remove('hidden');
                status.querySelector('i').className = 'fas fa-exclamation-circle';
                status.querySelector('span').textContent = 'Choose the option that best describes you to continue.';
            }
            return;
        }
        if (accountStep) accountStep.hidden = true;
        if (detailsStep) detailsStep.hidden = false;
        document.getElementById('change-account-btn')?.removeAttribute('hidden');
        status?.classList.add('hidden');
        document.getElementById('name')?.focus();
    });

    document.getElementById('change-account-btn')?.addEventListener('click', () => {
        if (detailsStep) detailsStep.hidden = true;
        if (accountStep) accountStep.hidden = false;
        status?.classList.add('hidden');
    });

    updateSelectedRole();
})();
</script>
@endsection
