@extends('layouts.admin')
@section('title', 'Complaint '.$complaint->ticket_number)
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">

@endpush
@section('admin-content')
<div class="min-w-0 max-w-full space-y-5 overflow-x-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.complaints.index') }}" class="text-xs font-bold admin-theme-text">← All complaints</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h2 class="text-2xl font-bold text-slate-900">{{ $complaint->ticket_number }}</h2>
                <span class="rounded-full admin-theme-soft px-3 py-1 text-xs font-bold admin-theme-text">{{ \App\Models\Complaint::STATUSES[$complaint->status] }}</span>
                @if($complaint->assigned_to === auth()->id())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        <i class="fas fa-user-check text-[11px]"></i> Assigned to You
                    </span>
                @elseif($complaint->assignee)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                        <i class="fas fa-user text-[11px] text-slate-400"></i> Assigned to {{ $complaint->assignee->name }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <i class="fas fa-user-clock text-[11px]"></i> Unassigned
                    </span>
                @endif
            </div>
        </div>
        @if(!$complaint->isClosed() && $complaint->assigned_to !== auth()->id())
            <form action="{{ route('admin.complaints.assign', $complaint) }}" method="POST">
                @csrf
                <input type="hidden" name="assigned_to" value="me">
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs transition cursor-pointer">
                    <i class="fas fa-hand"></i> Claim Ticket (Assign to Me)
                </button>
            </form>
        @endif
    </div>
    <div class="admin-complaint-detail-grid">
        <section class="min-w-0 space-y-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-bold uppercase text-slate-400">{{ \App\Models\Complaint::CATEGORIES[$complaint->category] }}</p><h3 class="mt-1 text-xl font-bold">{{ $complaint->subject }}</h3><p class="mt-4 whitespace-pre-wrap text-sm leading-6 text-slate-600">{{ $complaint->description }}</p>@if($complaint->evidence_path)<a href="{{ route('complaints.evidence', $complaint) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold admin-theme-text"><i class="fas fa-paperclip"></i> Download evidence</a>@endif</div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><h3 class="font-bold">Ticket history</h3><div class="mt-4 space-y-3">@forelse($complaint->replies as $reply)<div class="rounded-xl {{ $reply->is_internal ? 'border border-amber-200 bg-amber-50' : ($reply->user->role === 'admin' ? 'admin-theme-soft' : 'bg-slate-50') }} p-4"><div class="flex flex-wrap justify-between gap-2 text-xs"><strong>{{ $reply->user->name }} · {{ ucfirst($reply->user->role) }} @if($reply->is_internal)<span class="text-amber-700">(Internal note)</span>@endif</strong><span class="text-slate-400">{{ $reply->created_at->format('d M Y, h:i A') }}</span></div><p class="mt-2 whitespace-pre-wrap text-sm text-slate-700">{{ $reply->message }}</p>@if($reply->attachment_path)<a href="{{ route('complaints.attachment', [$complaint,$reply]) }}" class="mt-2 inline-block text-xs font-bold admin-theme-text">Download attachment</a>@endif</div>@empty<p class="text-sm text-slate-500">No replies yet.</p>@endforelse</div></div>
            <form action="{{ route('admin.complaints.reply', $complaint) }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-5">@csrf<h3 class="font-bold">Add reply or note</h3><textarea name="message" rows="4" required class="mt-3 w-full rounded-xl" placeholder="Write response or investigation note...">{{ old('message') }}</textarea><div class="mt-3 flex flex-wrap items-center gap-4"><input type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf" class="text-sm"><label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_internal" value="1" @checked(old('is_internal'))> Internal note (hidden from reporter)</label></div><button class="mt-4 rounded-xl admin-theme-bg px-5 py-2.5 text-sm font-bold text-white">Add Message</button></form>
        </section>
        <aside class="min-w-0 space-y-5">
            <form action="{{ route('admin.complaints.update', $complaint) }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5">@csrf @method('PUT')<h3 class="font-bold">Manage ticket</h3><div class="mt-4 space-y-4"><div><label class="mb-1 block text-xs font-bold text-slate-500">Status</label><select name="status" class="w-full rounded-xl">@foreach(\App\Models\Complaint::STATUSES as $key=>$label)<option value="{{ $key }}" @selected(old('status',$complaint->status)===$key)>{{ $label }}</option>@endforeach</select></div><div><label class="mb-1 block text-xs font-bold text-slate-500">Priority</label><select name="priority" class="w-full rounded-xl">@foreach(['low','medium','high','urgent'] as $value)<option value="{{ $value }}" @selected(old('priority',$complaint->priority)===$value)>{{ ucfirst($value) }}</option>@endforeach</select></div><div><label class="mb-1 block text-xs font-bold text-slate-500">SLA due date</label><input type="datetime-local" name="due_at" value="{{ old('due_at',$complaint->due_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-xl"></div><label class="flex items-center gap-2 rounded-xl bg-amber-50 p-3 text-xs font-bold text-amber-800"><input type="checkbox" name="escalated" value="1" @checked(old('escalated',$complaint->escalated_at))> Escalate complaint</label><div><label class="mb-1 block text-xs font-bold text-slate-500">Assign to</label><select name="assigned_to" class="w-full rounded-xl"><option value="">Unassigned</option>@foreach($admins as $admin)<option value="{{ $admin->id }}" @selected((string)old('assigned_to',$complaint->assigned_to)===(string)$admin->id)>{{ $admin->name }} {{ $admin->id === auth()->id() ? '(You)' : '' }}</option>@endforeach</select></div><div><label class="mb-1 block text-xs font-bold text-slate-500">Resolution category</label><select name="resolution_category" class="w-full rounded-xl"><option value="">Select category</option>@foreach(\App\Models\Complaint::RESOLUTION_CATEGORIES as $key=>$label)<option value="{{ $key }}" @selected(old('resolution_category',$complaint->resolution_category)===$key)>{{ $label }}</option>@endforeach</select></div><div><label class="mb-1 block text-xs font-bold text-slate-500">Resolution visible to reporter</label><textarea name="resolution" rows="4" class="w-full rounded-xl">{{ old('resolution',$complaint->resolution) }}</textarea></div><button class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-bold text-white">Save Changes</button></div></form>@if(in_array($complaint->status,['resolved','rejected','closed']))<form method="POST" action="{{ route('admin.complaints.reopen',$complaint) }}">@csrf<button class="w-full rounded-xl border border-slate-200 admin-theme-soft py-2.5 text-sm font-bold admin-theme-text">Reopen complaint</button></form>@endif
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><h3 class="font-bold">People & property</h3><dl class="mt-4 space-y-4 text-sm"><div><dt class="text-xs text-slate-400">Reporter</dt><dd class="font-semibold">{{ $complaint->user->name }}</dd><dd class="text-xs text-slate-500">{{ $complaint->user->email }} · {{ $complaint->user->phone }}</dd></div>@if($complaint->againstUser)<div><dt class="text-xs text-slate-400">Reported account</dt><dd><a class="font-semibold admin-theme-text" href="{{ $complaint->againstUser->role === 'owner' ? route('admin.owners.detail', $complaint->againstUser) : ($complaint->againstUser->role === 'colony_owner' ? route('admin.colony-owners.show', $complaint->againstUser) : ($complaint->againstUser->role === 'broker' ? route('admin.brokers.show', $complaint->againstUser) : route('admin.users.detail', $complaint->againstUser))) }}">{{ $complaint->againstUser->name }}</a></dd><dd class="text-xs text-slate-500">{{ ucfirst(str_replace('_',' ', $complaint->againstUser->role)) }}</dd></div>@endif<div><dt class="text-xs text-slate-400">Property</dt><dd class="font-semibold">@if($complaint->room)<a class="admin-theme-text" href="{{ route('admin.rooms.show',$complaint->room) }}">{{ $complaint->room->title }}</a>@else General complaint @endif</dd></div></dl></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><h3 class="font-bold">Audit trail</h3><ol class="mt-4 space-y-3">@foreach($complaint->activities->sortByDesc('created_at') as $activity)<li class="border-l-2 {{ $activity->is_internal ? 'border-amber-300' : 'border-slate-200' }} pl-3"><p class="text-xs font-semibold">{{ $activity->description }}</p><p class="mt-1 text-[10px] text-slate-400">{{ $activity->actor?->name ?? 'System' }} · {{ $activity->created_at->format('d M Y, h:i A') }}</p></li>@endforeach</ol></div>
        </aside>
    </div>
</div>
@endsection
