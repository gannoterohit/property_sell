@extends('layouts.colony-owner')

@section('title', 'Colony Owner Dashboard')

@section('colony-owner-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div><h2 class="text-2xl font-extrabold text-slate-900">Welcome, {{ Auth::user()->name }}</h2><p class="mt-1 text-sm text-slate-500">Manage your colony profiles and buyer enquiries.</p></div>
        <a href="{{ route('colony-owner.colonies.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700"><i class="fas fa-plus mr-2"></i>Add colony</a>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach([['My Colonies', $stats['total'], 'fa-map-location-dot'], ['Active', $stats['active'], 'fa-circle-check'], ['Pending review', $stats['pending'], 'fa-clock'], ['Needs correction', $stats['rejected'], 'fa-circle-exclamation'], ['Buyer Leads', $stats['total_leads'], 'fa-user-tag']] as [$label, $value, $icon])
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><div><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $value }}</p></div><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i class="fas {{ $icon }}"></i></span></div></div>
        @endforeach
    </div>
    @if($rejectedColonies->isNotEmpty())
        <section class="mt-6 rounded-2xl border border-rose-200 bg-white p-5 shadow-sm">
            <div class="mb-3"><h3 class="font-extrabold text-rose-800">Colonies that need correction</h3><p class="mt-1 text-xs text-slate-500">Update the requested details and save to send the colony back for review.</p></div>
            <div class="space-y-3">
                @foreach($rejectedColonies as $colony)
                    <article class="rounded-xl border border-rose-100 bg-rose-50/60 p-4 sm:flex sm:items-start sm:justify-between sm:gap-4">
                        <div><h4 class="text-sm font-extrabold text-slate-900">{{ $colony->name }}</h4><p class="mt-1 whitespace-pre-line text-sm text-rose-900">{{ $colony->rejection_reason ?: 'Please review and update your colony details before resubmitting.' }}</p></div>
                        <a href="{{ route('colony-owner.colonies.edit', $colony) }}" class="mt-3 inline-flex shrink-0 items-center gap-2 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-bold text-white hover:bg-indigo-700 sm:mt-0"><i class="fas fa-pen"></i> Correct & resubmit</a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h3 class="font-bold text-slate-900">Colony profile views</h3><p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($stats['total_views']) }}</p><a class="mt-4 inline-flex text-sm font-bold text-indigo-600" href="{{ route('colony-owner.colonies.index') }}">Manage colonies <i class="fas fa-arrow-right ml-2"></i></a></div>
</div>
@endsection
