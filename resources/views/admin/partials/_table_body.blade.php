@forelse($aspirations as $index => $item)
<tr class="hover:bg-slate-50/50 transition-colors group">
    <td class="px-8 py-5">
        <div class="font-bold text-slate-800">{{ $item->user->name }}</div>
        <div class="text-xs text-slate-400">{{ $item->created_at->format('d M Y') }}</div>
    </td>
    <td class="px-6 py-5 text-sm font-medium text-slate-600 uppercase">
        {{ $item->category }}
    </td>
    <td class="px-6 py-5">
        <div class="text-sm font-bold text-slate-700 line-clamp-1">{{ $item->subject }}</div>
        <div class="text-xs text-slate-400 line-clamp-1">{{ $item->description }}</div>
    </td>
    <td class="px-6 py-5">
        @if($item->feedback)
            <div class="text-sm text-blue-600 font-medium italic line-clamp-2">
                "{{ $item->feedback->feedback_message }}"
            </div>
        @else
            <span class="text-xs text-slate-300 italic font-medium tracking-wide">Belum ada tanggapan</span>
        @endif
    </td>
    <td class="px-6 py-5 text-center">
        @if($item->status == 'pending')
            <span class="inline-flex items-center gap-2 text-amber-600 font-bold text-xs uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
            </span>
        @elseif($item->status == 'process')
            <span class="inline-flex items-center gap-2 text-blue-600 font-bold text-xs uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-bounce"></span> Proses
            </span>
        @else
            <span class="inline-flex items-center gap-2 text-emerald-600 font-bold text-xs uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Selesai
            </span>
        @endif
    </td>
    <td class="px-8 py-5 text-right aksi-column">
        <a href="{{ route('admin.aspiration.show', $item->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-blue-600 transition-all shadow-md active:scale-95">
            Kelola
        </a>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="px-8 py-20 text-center">
        <div class="flex flex-col items-center justify-center opacity-40">
            <svg class="w-16 h-16 mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-slate-500 font-bold italic text-lg">Maaf, data tidak ditemukan untuk filter ini.</p>
        </div>
    </td>
</tr>
@endforelse