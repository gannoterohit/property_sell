@extends('layouts.base')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner-sidebar.css') }}">
<link rel="stylesheet" href="{{ asset('css/owner-theme.css') }}">
@endpush

@section('layout-top-banner')@endsection
@section('layout-navigation')@endsection
@section('layout-footer')@endsection
@section('layout-bottom-navigation')@endsection
@section('layout-popup')@endsection

@section('content')
<div class="owner-workspace">
    @include('colony-owner.partials.sidebar')
    <main class="owner-main">
        <header class="owner-topbar">
            <div><p class="text-[10px] uppercase tracking-[.16em] font-bold text-slate-400">Colony Owner Workspace</p><h1 class="text-sm font-bold text-slate-800">@yield('title', 'Colony Dashboard')</h1></div>
            <div class="flex items-center gap-3"><a href="{{ route('home') }}" class="hidden sm:inline text-xs font-semibold text-slate-600">View website</a><div class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</div></div>
        </header>
        <nav class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-3 py-2 lg:hidden" aria-label="Colony Owner quick navigation">
            <a href="{{ route('colony-owner.dashboard') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-bold {{ request()->routeIs('colony-owner.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('colony-owner.colonies.index') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-bold {{ request()->routeIs('colony-owner.colonies.index', 'colony-owner.colonies.edit') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">My Colonies</a>
            <a href="{{ route('colony-owner.colonies.create') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-bold text-slate-600">Add Colony</a>
            <a href="{{ route('colony-owner.colonies.leads') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-bold text-slate-600">Leads</a>
            <a href="{{ route('colony-owner.profile') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-bold text-slate-600">Profile</a>
        </nav>
        <div class="owner-content bg-slate-50">@yield('colony-owner-content')</div>
    </main>
</div>
@endsection
