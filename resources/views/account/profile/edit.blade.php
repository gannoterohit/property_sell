@extends(Auth::user()->role === 'owner' ? 'layouts.owner' : (Auth::user()->role === 'broker' ? 'layouts.agent' : (Auth::user()->role === 'user' ? 'layouts.customer' : 'layouts.public')))
@section('title', 'Profile Settings - ' . \App\Models\Setting::get('website_name', 'RoomRental'))
@push('styles')
<link rel="stylesheet" href="{{ asset('css/account-profile-edit.css') }}?v={{ filemtime(public_path('css/account-profile-edit.css')) }}">
@endpush
@php $contentSection = $user->role === 'owner' ? 'owner-content' : ($user->role === 'broker' ? 'broker-content' : ($user->role === 'user' ? 'customer-content' : 'content')); @endphp
@section($contentSection)
@php $user = Auth::user(); @endphp
<div class="owner-dashboard-content account-container account-body w-full px-4 sm:px-5 lg:px-6 py-5 sm:py-6">
    <!-- Executive Header -->
    <div class="profile-header-card mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border bg-white px-5 py-4 sm:px-6"
         style="border-color: var(--border-subtle, #E4DDD0); border-left: 4px solid var(--accent-gold, #D4AF6A); box-shadow: 0 2px 12px rgba(var(--dark-primary-rgb, 15, 29, 50), 0.04);">
        <div class="flex items-center gap-3.5">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
               class="w-10 h-10 rounded-xl border flex items-center justify-center transition shrink-0"
               style="background: var(--bg-primary, #F6F3EC); border-color: var(--border-subtle, #E4DDD0); color: var(--dark-primary, #0F1D32);">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[.16em] mb-0.5" style="color: var(--accent-gold, #D4AF6A);">
                    <i class="fas fa-user-shield mr-1"></i> Account &amp; Security
                </p>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight" style="color: var(--dark-primary, #0F1D32);">Profile Settings</h1>
                <p class="text-xs sm:text-sm font-medium text-slate-500 mt-0.5">Manage your personal information, password, and account verification status.</p>
            </div>
        </div>
    </div>

    @if(session('status') === 'profile-updated')
        <div class="mb-6 flex items-center gap-3 rounded-2xl border px-4 py-3.5 text-sm font-bold shadow-sm"
             style="background: #edf5f0; border-color: #cfe3d7; color: #215c3e;">
            <i class="fas fa-circle-check text-lg"></i>
            <span>Profile updated successfully.</span>
        </div>
    @endif

    <div class="profile-layout">
        <div class="profile-stack">
            <section class="profile-card space-y-6">
                <div class="flex items-center gap-3 border-b pb-4" style="border-color: var(--border-subtle, #E4DDD0);">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl text-sm font-bold shrink-0"
                          style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                        <i class="fas fa-user"></i>
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold" style="color: var(--dark-primary, #0F1D32);">Personal Information</h2>
                        <p class="text-xs text-slate-500">Update your photo, full name, phone, and email address.</p>
                    </div>
                </div>
                @include('account.profile.partials.update-profile-information-form')
            </section>

            <section class="profile-card space-y-6">
                <div class="flex items-center gap-3 border-b pb-4" style="border-color: var(--border-subtle, #E4DDD0);">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl text-sm font-bold shrink-0"
                          style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                        <i class="fas fa-lock"></i>
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold" style="color: var(--dark-primary, #0F1D32);">Password &amp; Security</h2>
                        <p class="text-xs text-slate-500">Use a strong password to keep your account protected.</p>
                    </div>
                </div>
                @include('account.profile.partials.update-password-form')
            </section>
        </div>

        <aside class="profile-stack">
            <section class="profile-card" style="border-top: 3px solid var(--accent-gold, #D4AF6A);">
                <p class="text-[10px] font-extrabold uppercase tracking-[.14em]" style="color: var(--accent-gold, #D4AF6A);">Account Overview</p>
                <div class="mt-4 flex items-center gap-4">
                    @if($user->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" width="200" height="200" alt="{{ $user->name }} profile"
                             class="h-14 w-14 rounded-2xl object-cover shadow-sm shrink-0"
                             style="border: 2px solid var(--accent-gold, #D4AF6A);">
                    @else
                        <div class="h-14 w-14 rounded-2xl flex items-center justify-center shrink-0 text-lg font-black"
                             style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A); border: 1px solid rgba(var(--accent-gold-rgb, 212, 175, 106), 0.45);">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h2 class="truncate font-extrabold text-base" style="color: var(--dark-primary, #0F1D32);">{{ $user->name }}</h2>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        <span class="mt-1.5 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider"
                              style="background: var(--dark-primary, #0F1D32); color: var(--accent-gold, #D4AF6A);">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
                <div class="mt-5 space-y-3 border-t pt-4 text-xs sm:text-sm" style="border-color: var(--border-subtle, #E4DDD0);">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-500 font-medium">Email Status</span>
                        @if($user->email_verified_at)
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold" style="background: #edf5f0; color: #215c3e; border: 1px solid #cfe3d7;">
                                <i class="fas fa-circle-check text-[10px]"></i> Verified
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold" style="background: #fbf4e6; color: #7c5617; border: 1px solid #ead6ac;">
                                Not verified
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between gap-3 border-t pt-3" style="border-color: var(--border-subtle, #E4DDD0);">
                        <span class="text-slate-500 font-medium">Account Role</span>
                        <span class="font-bold" style="color: var(--dark-primary, #0F1D32);">{{ ucfirst($user->role) }}</span>
                    </div>
                    @if($user->role === 'owner' || $user->role === 'broker')
                        <div class="flex items-center justify-between gap-3 border-t pt-3" style="border-color: var(--border-subtle, #E4DDD0);">
                            <span class="text-slate-500 font-medium">KYC Verification</span>
                            @php
                                $status = $user->role === 'broker' ? ($user->broker_verification_status ?? 'pending') : ($user->verification_status ?? 'pending');
                            @endphp
                            @if($status === 'approved' || $status === 'verified')
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold" style="background: #edf5f0; color: #215c3e; border: 1px solid #cfe3d7;">
                                    <i class="fas fa-circle-check text-[10px]"></i> Verified
                                </span>
                            @elseif($status === 'rejected')
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold" style="background: #fdf2f2; color: #a43838; border: 1px solid #eed1d1;">
                                    <i class="fas fa-circle-xmark text-[10px]"></i> Rejected
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold" style="background: #fbf4e6; color: #7c5617; border: 1px solid #ead6ac;">
                                    <i class="fas fa-clock text-[10px]"></i> Pending Review
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </section>

            <section class="profile-card profile-danger">
                <div class="mb-4 flex items-center gap-3 border-b border-red-100 pb-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl text-sm font-bold shrink-0" style="background: #fdf2f2; color: #a43838; border: 1px solid #eed1d1;">
                        <i class="fas fa-triangle-exclamation"></i>
                    </span>
                    <div>
                        <h2 class="font-extrabold text-base" style="color: var(--dark-primary, #0F1D32);">Danger Zone</h2>
                        <p class="text-xs text-slate-500">Permanent account actions.</p>
                    </div>
                </div>
                @include('account.profile.partials.delete-user-form')
            </section>
        </aside>
    </div>
</div>
@endsection
