@extends('layouts.auth')
@php
    $siteName = \App\Models\Setting::get('website_name', 'ApnaNest');
    $regLogo = \App\Models\Setting::mediaUrl(\App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo'));
    $regImage = \App\Models\Setting::mediaUrl(\App\Models\Setting::get('registration_image'));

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
    if ($userModuleEnabled) $registrationRoles['user'] = true;
    if ($ownerModuleEnabled) $registrationRoles['owner'] = true;
    if ($brokerModuleEnabled) $registrationRoles['broker'] = true;
    if ($colonyOwnerModuleEnabled) $registrationRoles['colony_owner'] = true;

    $registrationAvailable = count($registrationRoles) > 0;
    $roleCount = count($registrationRoles);
    $requestedRole = request('role');
    $requestedRoleIsAvailable = isset($registrationRoles[$requestedRole]);
    $selectedRole = $requestedRoleIsAvailable ? $requestedRole : array_key_first($registrationRoles);
    $hasManagementRoles = isset($registrationRoles['owner']) || isset($registrationRoles['broker']) || isset($registrationRoles['colony_owner']);
    $showAccountStep = $roleCount > 1 && !$requestedRoleIsAvailable;
    $selectedRoleLabel = match ($selectedRole) {
        'owner' => 'Property owner',
        'broker' => 'Broker / agent',
        'colony_owner' => 'Project / colony manager',
        default => 'Home seeker',
    };

    $googleEnabled = \App\Models\Setting::isEnabled('google_login_enabled', false);
    $facebookEnabled = \App\Models\Setting::isEnabled('facebook_login_enabled', false);
@endphp

@section('title', 'Create Account | ' . $siteName)
@section('description', 'Create an account on ' . $siteName . ' to find verified properties or manage listings.')

@section('layout-top-banner')@endsection
@section('layout-navigation')@endsection
@section('layout-footer')@endsection
@section('layout-bottom-navigation')@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<section class="apna-reg-page">
    <div class="apna-reg-shell">
        <!-- Left Full-Height Architectural Visual Panel -->
        <aside class="apna-reg-visual" @if($regImage) style="background-image: url('{{ $regImage }}');" @endif>
            <div class="apna-reg-visual-overlay"></div>
            <div class="apna-reg-visual-top">
                <a href="{{ route('home') }}" class="apna-reg-brand-light" aria-label="{{ $siteName }} home">
                    @if($regLogo)
                        <img src="{{ $regLogo }}" alt="{{ $siteName }}" height="36" style="height: 36px; width: auto;">
                    @else
                        <span class="apna-reg-brand-light-icon"><i class="fas fa-home"></i></span>
                        <span>{{ $siteName }}</span>
                    @endif
                </a>
                <span class="apna-reg-badge"><i class="fas fa-shield-halved"></i> Verified Platform</span>
            </div>
            <div class="apna-reg-visual-bottom">
                <div class="apna-reg-visual-copy">
                    <span class="apna-reg-visual-rule"></span>
                    <h2>Your Next Verified Home Starts Here</h2>
                    <p>Shortlist real photos, compare localities, and connect directly with verified hosts without brokerage clutter.</p>
                    <div class="apna-reg-trust-row">
                        <span><i class="fas fa-check"></i> Moderated Listings</span>
                        <span><i class="fas fa-check"></i> Secure OTP Login</span>
                        <span><i class="fas fa-check"></i> Direct Owner Access</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Right Spacious Form Panel -->
        <div class="apna-reg-panel">
            <div class="apna-reg-panel-top">
                <a href="{{ route('home') }}" class="apna-reg-mobile-brand">
                    <span class="apna-reg-brand-light-icon"><i class="fas fa-home"></i></span>
                    <span>{{ $siteName }}</span>
                </a>
                <a href="{{ route('home') }}" class="apna-reg-back-home">
                    <i class="fas fa-arrow-left"></i> Back to home
                </a>
                <div class="apna-reg-nav-actions">
                    <span>Already a member?</span>
                    <a href="{{ route('login') }}" class="apna-reg-login-btn">Log In</a>
                </div>
            </div>

            <div class="apna-reg-form-wrap">
                <div class="apna-reg-stepper">
                    <span class="is-active">01 Account Details</span>
                    <span>&rarr;</span>
                    <span>02 Email OTP</span>
                </div>

                <div class="apna-reg-head">
                    <h1>Join {{ $siteName }}</h1>
                    <p>{{ $registrationAvailable ? 'Create your free account in under a minute.' : 'No account types are currently open for registration.' }}</p>
                </div>

            @if($registrationAvailable)
                <div id="status-message" class="auth-alert hidden" role="alert"><i></i><span></span></div>

                @if($showAccountStep)
                    <div id="account-step">
                        <label class="apna-reg-label">What brings you here?</label>
                        <div class="apna-reg-paths">
                            @if(isset($registrationRoles['user']))
                                <label class="apna-reg-path">
                                    <input type="radio" name="signup_path" value="home">
                                    <span>
                                        <i class="fas fa-magnifying-glass"></i>
                                        <span><b>I'm looking for a place</b><small>Browse verified rooms, PGs &amp; flats.</small></span>
                                    </span>
                                </label>
                            @endif
                            @if($hasManagementRoles)
                                <label class="apna-reg-path">
                                    <input type="radio" name="signup_path" value="manage" {{ !isset($registrationRoles['user']) ? 'checked' : '' }}>
                                    <span>
                                        <i class="fas fa-building"></i>
                                        <span><b>I manage property</b><small>For owners, agents &amp; colony teams.</small></span>
                                    </span>
                                </label>
                            @endif
                        </div>

                        @if($hasManagementRoles)
                            <div id="management-role-picker" hidden>
                                <label class="apna-reg-label">Choose account type</label>
                                <div class="apna-reg-role-list">
                                    @if(isset($registrationRoles['owner']))
                                        <label class="apna-reg-role">
                                            <input type="radio" name="role_choice" value="owner">
                                            <span><i class="fas fa-house"></i><span><b>Property owner</b><small>List and manage your own property.</small></span></span>
                                        </label>
                                    @endif
                                    @if(isset($registrationRoles['broker']))
                                        <label class="apna-reg-role">
                                            <input type="radio" name="role_choice" value="broker">
                                            <span><i class="fas fa-handshake"></i><span><b>Broker / agent</b><small>Manage listings and client leads.</small></span></span>
                                        </label>
                                    @endif
                                    @if(isset($registrationRoles['colony_owner']))
                                        <label class="apna-reg-role">
                                            <input type="radio" name="role_choice" value="colony_owner">
                                            <span><i class="fas fa-map-location-dot"></i><span><b>Project / colony manager</b><small>Manage colony profiles and enquiries.</small></span></span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <button type="button" id="continue-account-btn" class="apna-reg-submit">
                            <span>Continue</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                @endif

                <div id="details-step" {{ $showAccountStep ? 'hidden' : '' }}>
                    @if($roleCount > 1)
                        <div class="apna-reg-selected">
                            <span>Account type: <strong id="selected-role-label">{{ $showAccountStep ? 'Choose an account type' : $selectedRoleLabel }}</strong></span>
                            <button type="button" id="change-account-btn" class="apna-reg-back-link" {{ $showAccountStep ? '' : 'hidden' }}>Change</button>
                        </div>
                    @endif

                    <form id="details-form" novalidate>
                        @csrf
                        <input type="hidden" id="selected-role" name="role" value="{{ $showAccountStep ? '' : $selectedRole }}">

                        <div class="apna-reg-grid-2">
                            <div class="apna-reg-field-group">
                                <label class="apna-reg-label" for="name">Full Name</label>
                                <input class="apna-reg-input" type="text" id="name" name="name" autocomplete="name" required placeholder="Your full name">
                            </div>
                            <div class="apna-reg-field-group">
                                <label class="apna-reg-label" for="phone">Phone <span style="font-weight:500;text-transform:none;color:var(--text-secondary,#5A626E);">(optional)</span></label>
                                <input class="apna-reg-input" type="tel" id="phone" name="phone" autocomplete="tel" placeholder="+91 98765 43210">
                            </div>
                        </div>

                        <div class="apna-reg-field-group">
                            <label class="apna-reg-label" for="email">Email Address</label>
                            <div class="apna-reg-input-wrap">
                                <i class="far fa-envelope"></i>
                                <input class="apna-reg-input" type="email" id="email" name="email" autocomplete="email" required placeholder="name@example.com">
                            </div>
                        </div>

                        @if(isset($registrationRoles['broker']))
                            <div id="broker-fields" {{ $selectedRole === 'broker' ? '' : 'hidden' }}>
                                <div class="apna-reg-grid-2">
                                    <div class="apna-reg-field-group">
                                        <label class="apna-reg-label" for="agency_name">Agency Name</label>
                                        <input class="apna-reg-input" type="text" id="agency_name" name="agency_name" placeholder="Your agency name">
                                    </div>
                                    <div class="apna-reg-field-group">
                                        <label class="apna-reg-label" for="broker_license">RERA / License No.</label>
                                        <input class="apna-reg-input" type="text" id="broker_license" name="broker_license" placeholder="License number">
                                    </div>
                                </div>
                                <div class="apna-reg-field-group">
                                    <label class="apna-reg-label" for="agency_address">Agency Address</label>
                                    <input class="apna-reg-input" type="text" id="agency_address" name="agency_address" placeholder="Office address">
                                </div>
                                <div class="apna-reg-field-group">
                                    <label class="apna-reg-label" for="agency_gst">GST Number</label>
                                    <input class="apna-reg-input" type="text" id="agency_gst" name="agency_gst" placeholder="Optional GSTIN">
                                </div>
                                <div class="apna-reg-note">
                                    <i class="fas fa-info-circle" style="color: var(--accent-gold, #C8A45D); margin-right: 6px;"></i>
                                    Your broker account will require <strong>admin approval</strong> before you can publish listings.
                                </div>
                            </div>
                        @endif

                        @if(\App\Models\Setting::isEnabled('referral_enabled', true))
                            <div class="apna-reg-field-group">
                                <label class="apna-reg-label" for="referral_code_input">Referral Code <span style="font-weight:500;text-transform:none;color:var(--text-secondary,#5A626E);">(optional)</span></label>
                                <input class="apna-reg-input" type="text" id="referral_code_input" name="referral_code" autocomplete="off" value="{{ old('referral_code', session('referral_code')) }}" placeholder="Enter referral code">
                            </div>
                        @endif

                        <label class="apna-reg-terms">
                            <input type="checkbox" id="terms_checkbox" required>
                            <span>
                                I agree to the
                                @if($termsLive)<a href="{{ url('/page/terms-and-conditions') }}" target="_blank">Terms &amp; Conditions</a>@else<span>Terms &amp; Conditions</span>@endif
                                and acknowledge the
                                @if($privacyLive)<a href="{{ url('/page/privacy-policy') }}" target="_blank">Privacy Policy</a>@else<span>Privacy Policy</span>@endif.
                            </span>
                        </label>

                        <button type="submit" id="send-otp-btn" class="apna-reg-submit">
                            <span>Continue to Email Verification</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>

                        @if($googleEnabled || $facebookEnabled)
                            <div class="apna-reg-divider"><span>Or sign up with</span></div>
                            <div class="apna-reg-social">
                                @if($googleEnabled)
                                    <a href="{{ route('social.redirect', 'google') }}" class="apna-reg-social-btn">
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                                        <span>Google</span>
                                    </a>
                                @endif
                                @if($facebookEnabled)
                                    <a href="{{ route('social.redirect', 'facebook') }}" class="apna-reg-social-btn">
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="#1877F2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                        <span>Facebook</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </form>

                    <p class="apna-reg-footer-link">
                        Already registered? <a href="{{ route('login') }}">Log in here</a>
                    </p>
                </div>

                <div id="otp-step" class="hidden">
                    <div class="apna-reg-otp-head">
                        <div class="apna-reg-otp-icon"><i class="fas fa-envelope-open-text"></i></div>
                        <h3>Verify Your Email</h3>
                        <p>Enter the 6-digit code sent to <strong id="email-display"></strong></p>
                    </div>
                    <form id="otp-form" novalidate>
                        @csrf
                        <label class="apna-reg-label" for="otp">Verification Code</label>
                        <input class="apna-reg-otp-input" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" type="text" id="otp" name="otp" maxlength="6" required placeholder="000000">
                        <div class="apna-reg-otp-meta">
                            <span>Expires in 10 minutes</span>
                            <button type="button" id="resend-otp-btn">Resend code</button>
                        </div>
                        <button type="submit" id="verify-otp-btn" class="apna-reg-submit">
                            <span>Verify &amp; Create Account</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="button" id="back-to-details-btn" class="apna-reg-secondary">
                            <i class="fas fa-arrow-left"></i> Edit account details
                        </button>
                    </form>
                </div>
            @else
                <div class="apna-reg-note">
                    <strong>Registration is currently unavailable.</strong> No account types are open for signup right now.
                </div>
                <a href="{{ route('login') }}" class="apna-reg-submit">Log In to Your Account</a>
                <a href="{{ route('home') }}" class="apna-reg-secondary">Back to Home</a>
            @endif
            </div>

            <div class="apna-reg-panel-foot">
                <span>&copy; {{ date('Y') }} {{ $siteName }}</span>
                <div style="display:flex; gap:14px;">
                    @if($privacyLive)<a href="{{ url('/page/privacy-policy') }}">Privacy</a>@endif
                    @if($termsLive)<a href="{{ url('/page/terms-and-conditions') }}">Terms</a>@endif
                    <a href="{{ route('cookie-policy') }}">Cookies</a>
                </div>
            </div>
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
        if (roleLabel && role) roleLabel.textContent = roleNames[role] || 'Member';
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
