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
    $authPageImage = \App\Models\Setting::mediaUrl(\App\Models\Setting::get('registration_image'));
    $userModuleEnabled = \App\Models\Setting::isUserPanelEnabled();
    $ownerModuleEnabled = \App\Models\Setting::isOwnerModuleEnabled();
    $brokerModuleEnabled = \App\Models\Setting::isBrokerModuleEnabled();
    $colonyOwnerModuleEnabled = \App\Models\Setting::isColoniesEnabled();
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
    $showRoleSelector = $roleCount > 1;
    $audiences = [];
    $roleActions = [];
    if ($userModuleEnabled) {
        $audiences[] = 'renters';
        $roleActions[] = 'find a room';
    }
    if ($ownerModuleEnabled) {
        $audiences[] = 'owners';
        $roleActions[] = 'list a property';
    }
    if ($brokerModuleEnabled) {
        $audiences[] = 'brokers';
        $roleActions[] = 'manage property leads';
    }
    if ($colonyOwnerModuleEnabled) {
        $audiences[] = 'colony owners';
        $roleActions[] = 'manage colonies';
    }
    $audienceText = count($audiences) > 2
        ? implode(', ', array_slice($audiences, 0, -1)) . ' and ' . end($audiences)
        : implode(' and ', $audiences);
    $roleActionText = count($roleActions) > 2
        ? implode(', ', array_slice($roleActions, 0, -1)) . ', or ' . end($roleActions)
        : implode(' or ', $roleActions);
    $requestedRole = request('role');
    $selectedRole = isset($registrationRoles[$requestedRole])
        ? $requestedRole
        : array_key_first($registrationRoles);
@endphp
<section class="auth-page">
    <div class="auth-shell auth-shell-register">
        <aside
            class="auth-story{{ $authPageImage ? ' auth-story-has-image' : '' }}"
            @if($authPageImage) style="background-image: url('{{ $authPageImage }}');" @endif
        >
            <a href="{{ route('home') }}" class="auth-brand">
                @php $authLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo'); @endphp
                @if($authLogo)
                    <img src="{{ \App\Models\Setting::mediaUrl($authLogo) }}" alt="{{ \App\Models\Setting::get('website_name', 'ApnaNest') }}" class="auth-brand-img">
                @else
                    Apna<span>Nest</span>
                @endif
            </a>
            <span class="auth-kicker"><i class="fas fa-home"></i> Built for {{ $audienceText ?: 'your next move' }}</span>
            <h1>Start your next move with ApnaNest.</h1>
            <p>{{ $registrationAvailable ? 'Create one secure account to ' . $roleActionText . '.' : 'Account registration is currently unavailable. Please try again later or sign in to an existing account.' }}</p>
            <div class="auth-trust-tags">
                @if($userModuleEnabled)<span class="auth-badge"><i class="fas fa-search"></i> Search smart</span>@endif
                @if($ownerModuleEnabled || $brokerModuleEnabled || $colonyOwnerModuleEnabled)<span class="auth-badge"><i class="fas fa-building"></i> List fast</span>@endif
                @if($brokerModuleEnabled)<span class="auth-badge"><i class="fas fa-chart-line"></i> Grow leads</span>@endif
            </div>
            <div class="auth-benefits">
                @if($userModuleEnabled)<div><i class="fas fa-check"></i><span><strong>Browse verified listings</strong><small>Compare rooms, locations, and price</small></span></div>@endif
                @if($ownerModuleEnabled || $brokerModuleEnabled)
                    <div><i class="fas fa-check"></i><span><strong>Manage property listings</strong><small>@if($ownerModuleEnabled && $brokerModuleEnabled)Owners and brokers manage everything in one place.@elseif($ownerModuleEnabled)Manage rooms and enquiries from one place.@else Manage listings and leads in one place.@endif</small></span></div>
                @endif
                <div><i class="fas fa-check"></i><span><strong>Fast verification</strong><small>Secure OTP confirms your identity quickly</small></span></div>
            </div>
        </aside>

        <div class="auth-panel">
            <div class="auth-panel-head"><span class="auth-step">Create account</span><h2>Join ApnaNest</h2><p>{{ $registrationAvailable ? ($showRoleSelector ? 'Choose your role and set up your account in under a minute.' : 'Set up your account in under a minute.') . ' We will verify your email before activation.' : 'No account types are currently open for registration.' }}</p></div>
            @if($registrationAvailable)
            <div id="status-message" class="auth-alert hidden" role="alert"><i></i><span></span></div>

            <div id="details-step">
                <form id="details-form" novalidate>@csrf
                    <div class="auth-grid">
                        <div class="auth-field-group"><label class="auth-label" for="name">Full name</label><input class="auth-field" type="text" id="name" name="name" autocomplete="name" required placeholder="Your full name"></div>
                        <div class="auth-field-group"><label class="auth-label" for="phone">Phone number <span style="font-weight:500;color:#94a3b8">(optional)</span></label><input class="auth-field" type="tel" id="phone" name="phone" autocomplete="tel" placeholder="+91 98765 43210"></div>
                    </div>
                    <div class="auth-field-group"><label class="auth-label" for="email">Email address</label><div class="auth-input-wrap"><i class="far fa-envelope"></i><input type="email" id="email" name="email" autocomplete="email" required placeholder="name@example.com"></div></div>
                    @if($showRoleSelector)
                        <div class="auth-field-group"><label class="auth-label">How will you use ApnaNest?</label><div class="role-options role-options-count-{{ $roleCount }}">
                            @if(isset($registrationRoles['user']))
                                <label class="role-card"><input type="radio" name="role" value="user" {{ $selectedRole === 'user' ? 'checked' : '' }}><span><i class="fas fa-search"></i><span><b>Find a room</b><small>Browse and contact owners</small></span></span></label>
                            @endif
                            @if(isset($registrationRoles['owner']))
                                <label class="role-card"><input type="radio" name="role" value="owner" {{ $selectedRole === 'owner' ? 'checked' : '' }}><span><i class="fas fa-building"></i><span><b>List a property</b><small>Manage rooms and enquiries</small></span></span></label>
                            @endif
                            @if(isset($registrationRoles['broker']))
                                <label class="role-card"><input type="radio" name="role" value="broker" {{ $selectedRole === 'broker' ? 'checked' : '' }}><span><i class="fas fa-handshake"></i><span><b>Broker / Agent</b><small>List multiple properties and manage leads</small></span></span></label>
                            @endif
                            @if(isset($registrationRoles['colony_owner']))
                                <label class="role-card"><input type="radio" name="role" value="colony_owner" {{ $selectedRole === 'colony_owner' ? 'checked' : '' }}><span><i class="fas fa-map-location-dot"></i><span><b>Colony Owner</b><small>Create and manage colony profiles</small></span></span></label>
                            @endif
                        </div></div>
                    @else
                        <input type="hidden" name="role" value="{{ $selectedRole }}">
                    @endif
                    @if(isset($registrationRoles['broker']))
                    <div id="broker-fields" class="{{ $selectedRole === 'broker' ? '' : 'hidden' }} space-y-4">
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
            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Login instead</a></p>
        </div>
    </div>
</section>
@include('auth.partials.auth-styles')
@include('auth.partials.otp-script', ['mode' => 'register'])
<script>
document.querySelectorAll('input[name="role"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        const brokerFields = document.getElementById('broker-fields');
        if (brokerFields) {
            brokerFields.classList.toggle('hidden', this.value !== 'broker');
        }
    });
});
</script>
@endsection
