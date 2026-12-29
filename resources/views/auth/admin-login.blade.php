@php
    $websiteName = \App\Models\Setting::get('website_name', 'ApnaNest');
    $navbarLogo = \App\Models\Setting::get('navbar_logo') ?: \App\Models\Setting::get('website_logo');
@endphp
@extends('layouts.base')

@section('title', 'Admin Login | ' . $websiteName)
@section('description', 'Secure admin login portal.')

@section('layout-top-banner')@endsection
@section('layout-navigation')@endsection
@section('layout-loading')@endsection
@section('layout-footer')@endsection
@section('layout-bottom-navigation')@endsection
@section('layout-popup')@endsection

@section('content')
<div style="min-height:100svh; display:flex; align-items:center; justify-content:center; padding:32px 16px; background:var(--bg-primary, #FAF9F6);">
    <div style="width:100%; max-width:920px; display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); background:#FFFFFF; border:1px solid var(--border-subtle, #E6E2D8); border-top:4px solid var(--accent-gold, #C8A45D); box-shadow:0 20px 60px rgba(20,24,31,0.1);">
        <!-- Left Security Panel -->
        <div style="background:var(--dark-primary, #14181F); color:var(--text-on-dark, #FAF9F6); padding:44px 38px; display:flex; flex-direction:column; justify-content:space-between;">
            <div>
                <a href="{{ route('home') }}" style="display:inline-flex; align-items:center; gap:10px; text-decoration:none; color:#FAF9F6; font-weight:900; font-size:20px;">
                    @if($navbarLogo)
                        <img src="{{ \App\Models\Setting::mediaUrl($navbarLogo) }}" alt="{{ $websiteName }}" style="height:36px; width:auto;">
                    @else
                        <span style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent-gold, #C8A45D); color:var(--dark-primary, #14181F); font-size:15px;">
                            <i class="fas fa-home"></i>
                        </span>
                        <span>{{ $websiteName }}</span>
                    @endif
                </a>

                <p style="margin:36px 0 8px; font-size:11px; font-weight:800; letter-spacing:0.14em; text-transform:uppercase; color:var(--accent-gold, #C8A45D);">
                    Administration Portal
                </p>
                <h1 style="margin:0 0 12px; font-size:30px; font-weight:900; line-height:1.15; color:#FAF9F6;">
                    Restricted Admin Sign In
                </h1>
                <p style="margin:0; font-size:13.5px; line-height:1.6; color:rgba(250,249,246,0.74);">
                    Authorized personnel only. Protected by password verification, rate limiting, and optional Two-Factor Authentication (TOTP).
                </p>
            </div>

            <div style="margin-top:36px; padding-top:20px; border-top:1px solid rgba(250,249,246,0.14); display:flex; flex-direction:column; gap:10px; font-size:12px; color:rgba(250,249,246,0.85);">
                <span style="display:flex; align-items:center; gap:9px;"><i class="fas fa-shield-halved" style="color:var(--accent-gold, #C8A45D);"></i> 2FA / Google Authenticator Ready</span>
                <span style="display:flex; align-items:center; gap:9px;"><i class="fas fa-clock-rotate-left" style="color:var(--accent-gold, #C8A45D);"></i> All Login Attempts Audited</span>
                <span style="display:flex; align-items:center; gap:9px;"><i class="fas fa-lock" style="color:var(--accent-gold, #C8A45D);"></i> Role-Based Permission Matrix</span>
            </div>
        </div>

        <!-- Right Login Form -->
        <div style="padding:44px 38px; display:flex; flex-direction:column; justify-content:center; background:#FFFFFF;">
            <p style="margin:0 0 6px; font-size:11px; font-weight:800; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent-gold, #C8A45D);">
                Sign In
            </p>
            <h2 style="margin:0 0 6px; font-size:24px; font-weight:900; color:var(--dark-primary, #14181F);">
                Admin Login
            </h2>
            <p style="margin:0 0 24px; font-size:13px; color:var(--text-secondary, #5A626E);">
                Enter your administrator email and password to continue.
            </p>

            @if(session('status'))
                <div style="margin-bottom:16px; padding:11px 14px; background:#EBF5EF; border:1px solid #2F6F4E; color:#2F6F4E; font-size:12.5px; font-weight:700;">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div style="margin-bottom:16px; padding:11px 14px; background:#FEF2F2; border:1px solid #DC2626; color:#991B1B; font-size:12.5px; font-weight:700;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" style="display:flex; flex-direction:column; gap:16px;">
                @csrf
                <div>
                    <label for="admin-email" style="display:block; margin-bottom:6px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--dark-primary, #14181F);">
                        Email Address
                    </label>
                    <input id="admin-email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="admin@example.com"
                           style="width:100%; height:46px; padding:0 13px; background:var(--bg-primary, #FAF9F6); border:1px solid var(--border-subtle, #E6E2D8); font-size:14px; color:var(--dark-primary, #14181F); box-sizing:border-box; outline:none;">
                </div>

                <div>
                    <label for="admin-password" style="display:block; margin-bottom:6px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--dark-primary, #14181F);">
                        Password
                    </label>
                    <input id="admin-password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Enter your password"
                           style="width:100%; height:46px; padding:0 13px; background:var(--bg-primary, #FAF9F6); border:1px solid var(--border-subtle, #E6E2D8); font-size:14px; color:var(--dark-primary, #14181F); box-sizing:border-box; outline:none;">
                </div>

                <label style="display:inline-flex; align-items:center; gap:8px; font-size:12.5px; color:var(--text-secondary, #5A626E); cursor:pointer;">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="accent-color:var(--dark-primary, #14181F);">
                    <span>Keep me signed in on this device</span>
                </label>

                <button type="submit"
                        style="width:100%; height:48px; background:var(--dark-primary, #14181F); color:#FAF9F6; border:1px solid var(--dark-primary, #14181F); font-size:13px; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; cursor:pointer;">
                    Continue to Admin &rarr;
                </button>
            </form>

            <div style="margin-top:22px; text-align:center;">
                <a href="{{ route('home') }}" style="font-size:12px; font-weight:700; color:var(--text-secondary, #5A626E); text-decoration:underline;">
                    &larr; Back to Website
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
