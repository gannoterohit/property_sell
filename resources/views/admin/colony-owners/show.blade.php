@extends('layouts.admin')
@section('title', 'Colony Owner: '.$user->name)
@section('admin-content')
<div class="space-y-5 p-5 lg:p-6">
    <a href="{{ route('admin.colony-owners.index') }}" class="text-sm font-bold text-indigo-700">← All Colony Owners</a>
    @if(session('success'))<div class="rounded-xl bg-emerald-50 p-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif
    <section class="rounded-2xl border bg-white p-5"><div class="flex flex-wrap items-start justify-between gap-4"><div><h1 class="text-2xl font-extrabold text-slate-950">{{ $user->name }}</h1><p class="mt-1 text-sm text-slate-500">{{ $user->email }} · {{ $user->phone }}</p><p class="mt-2 text-xs text-slate-500">Account: {{ $user->is_blocked ? 'Deactivated' : 'Active' }}</p></div><form method="POST" action="{{ route('admin.colony-owners.toggle',$user) }}">@csrf<button class="rounded-xl border px-4 py-2 text-sm font-bold">{{ $user->is_blocked ? 'Activate account' : 'Deactivate account' }}</button></form></div></section>
    <section class="overflow-x-auto rounded-2xl border bg-white"><div class="border-b p-4"><h2 class="font-bold">Owned colonies</h2></div><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-4">Colony</th><th class="p-4">City</th><th class="p-4">Status</th><th class="p-4">Leads</th><th class="p-4"></th></tr></thead><tbody>@forelse($colonies as $colony)<tr class="border-t"><td class="p-4 font-bold">{{ $colony->name }}</td><td class="p-4">{{ $colony->city }}</td><td class="p-4">{{ ucfirst(str_replace('_',' ',$colony->status)) }}</td><td class="p-4">{{ $colony->enquiries_count }}</td><td class="p-4"><a class="font-bold text-indigo-700" href="{{ route('admin.colonies.edit',$colony) }}">Manage</a></td></tr>@empty<tr><td colspan="5" class="p-8 text-center text-slate-500">No colony profiles.</td></tr>@endforelse</tbody></table></section>{{ $colonies->links() }}
</div>
@endsection
