<nav class="apna-breadcrumb mb-3" aria-label="Breadcrumb">
    <ol class="flex items-center gap-1.5 text-xs text-slate-500 min-w-0">
        <li class="shrink-0"><a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-slate-900 whitespace-nowrap"><i class="fas fa-home text-[10px]"></i><span>Home</span></a></li>
        <li class="shrink-0 text-slate-400" aria-hidden="true">›</li>
        <li class="shrink-0"><a href="{{ route('rooms.index') }}" class="hover:text-slate-900 whitespace-nowrap">Rooms</a></li>
        <li class="shrink-0 text-slate-400" aria-hidden="true">›</li>
        <li class="text-slate-900 font-semibold truncate min-w-0 flex-1" aria-current="page">{{ $room->title }}</li>
    </ol>
</nav>
