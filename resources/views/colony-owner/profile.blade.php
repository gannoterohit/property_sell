@extends('layouts.colony-owner')
@section('title', 'Profile Settings')
@section('colony-owner-content')
<div class="w-full space-y-5 p-4 sm:p-5 lg:p-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900">Profile settings</h2>
        <p class="mt-1 text-sm text-slate-500">Keep your Colony Owner contact details current. Sign-in uses passwordless Email/Mobile OTP.</p>
    </div>
    @if(session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif
    <div class="grid gap-6 md:grid-cols-[minmax(0,1fr)_260px]">
        <form method="POST" action="{{ route('colony-owner.profile.update') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@csrf @method('PATCH')
            <div><label for="name" class="mb-1 block text-sm font-bold text-slate-700">Full name</label><input id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required class="w-full rounded-xl border-slate-200"><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
            <div><label for="email" class="mb-1 block text-sm font-bold text-slate-700">Email</label><input id="email" value="{{ Auth::user()->email }}" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500"><p class="mt-1 text-xs text-slate-400">Email is used for OTP login and cannot be changed here.</p></div>
            <div><label for="phone" class="mb-1 block text-sm font-bold text-slate-700">Phone</label><input id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="w-full rounded-xl border-slate-200"><x-input-error :messages="$errors->get('phone')" class="mt-2" /></div>
            <button class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Save profile</button>
        </form>
        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm text-xs space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900">Account status</h3>
                <p class="flex justify-between"><span class="text-slate-500">Role</span><strong class="text-indigo-700">Colony Owner</strong></p>
                <p class="flex justify-between"><span class="text-slate-500">Status</span><strong class="{{ Auth::user()->is_blocked ? 'text-rose-600' : 'text-emerald-600' }}">{{ Auth::user()->is_blocked ? 'Deactivated' : 'Active' }}</strong></p>
                <p class="flex justify-between"><span class="text-slate-500">Auth</span><strong class="text-slate-800">OTP Login</strong></p>
                <p class="flex justify-between"><span class="text-slate-500">Member since</span><strong class="text-slate-800">{{ Auth::user()->created_at?->format('d M Y') }}</strong></p>
            </div>
        </aside>
    </div>
</div>
@endsection
