@extends('layouts.admin')

@section('title', 'Contact Messages - Admin')

@section('admin-content')
<div class="space-y-4 p-5 lg:p-6">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="admin-theme-text text-[10px] font-extrabold uppercase tracking-[.2em]">Support &amp; Enquiries</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-950">Contact Messages</h1>
            <p class="text-sm text-slate-500">Total: {{ number_format($messages->total()) }} user enquiries received from the contact form.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin.data-actions dataset="contact-messages" />
        </div>
    </header>

    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[820px]">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Sender</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Subject</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Message</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Received</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-slate-50/70 transition-colors {{ !$msg->is_read ? 'bg-blue-50/40' : '' }}">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 admin-theme-soft rounded-xl flex items-center justify-center text-xs font-extrabold uppercase shrink-0">
                                        {{ strtoupper(substr($msg->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 truncate">{{ $msg->name }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $msg->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-xs font-bold text-slate-800">{{ $msg->subject ?? 'No Subject' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-xs text-slate-600 line-clamp-2 max-w-xs">{{ $msg->message }}</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <p class="text-xs font-bold text-slate-700">{{ $msg->created_at->format('d M Y') }}</p>
                                <p class="text-[11px] text-slate-400">{{ $msg->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if(!$msg->is_read)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-100 text-blue-700 text-[10px] font-extrabold uppercase rounded-full">New</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-extrabold uppercase rounded-full">Read</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    @if(!$msg->is_read)
                                        <form action="{{ route('admin.contact-messages.read', $msg->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-600 hover:text-white transition-all flex items-center justify-center" title="Mark as Read">
                                                <i class="fas fa-check text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <x-admin.action-icon variant="view" type="button" onclick="showMessage('{{ addslashes($msg->name) }}', '{{ addslashes($msg->email) }}', '{{ addslashes($msg->subject ?? 'No Subject') }}', '{{ addslashes($msg->message) }}')" title="View Full Message" />
                                    <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" class="admin-confirm" data-confirm-title="Delete contact message?" data-confirm-text="This message will be permanently removed." data-confirm-button="Yes, delete message">
                                        @csrf @method('DELETE')
                                        <x-admin.action-icon variant="delete" type="submit" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400 mb-3">
                                        <i class="fas fa-envelope-open text-2xl"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">No Messages Yet</h3>
                                    <p class="text-slate-400 text-xs mt-1">When users contact you, their messages will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="px-5 py-4 bg-slate-50/70 border-t border-slate-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Message Modal --}}
<div id="msgModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[3000] hidden flex items-center justify-center p-4" onclick="if(event.target === this) closeModal()">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900" id="modalSender">Message</h3>
                <p class="text-xs text-slate-500" id="modalMeta"></p>
            </div>
            <button onclick="closeModal()" class="w-8 h-8 bg-slate-100 text-slate-500 rounded-lg flex items-center justify-center hover:bg-slate-200 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>
        <div class="p-6 max-h-[60vh] overflow-y-auto">
            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1" id="modalSubject"></p>
            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap" id="modalBody"></p>
        </div>
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button onclick="closeModal()" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2 rounded-xl transition">Close</button>
        </div>
    </div>
</div>

<script>
    function showMessage(sender, email, subject, body) {
        document.getElementById('modalSender').innerText = sender;
        document.getElementById('modalMeta').innerText = email;
        document.getElementById('modalSubject').innerText = subject;
        document.getElementById('modalBody').innerText = body;
        document.getElementById('msgModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('msgModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
</script>
@endsection
