@extends('layouts.siswa')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 hover:text-blue-700 mb-2 transition-colors group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Detail Progres Aspirasi</h2>
        </div>
        <div class="px-5 py-2 bg-white rounded-2xl border border-slate-100 shadow-sm text-xs font-bold text-slate-400 uppercase tracking-widest">
            ID Laporan: #{{ $aspiration->id }}
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 p-8 md:p-12 mb-8">
        <div class="relative flex flex-col md:flex-row justify-between items-start md:items-center gap-8 md:gap-0">
            <div class="absolute top-5 left-5 md:left-0 w-[2px] md:w-full h-[80%] md:h-[2px] bg-slate-100 z-0"></div>
            
            <div class="relative z-10 flex md:flex-col items-center gap-4 md:gap-3 text-center w-full">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold {{ $aspiration->status == 'pending' || $aspiration->status == 'process' || $aspiration->status == 'done' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400' }}">
                    1
                </div>
                <div class="text-left md:text-center">
                    <p class="font-black text-sm uppercase tracking-wider {{ $aspiration->status == 'pending' ? 'text-blue-600' : 'text-slate-400' }}">Terkirim</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase">Menunggu Verifikasi</p>
                </div>
            </div>

            <div class="relative z-10 flex md:flex-col items-center gap-4 md:gap-3 text-center w-full">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold {{ $aspiration->status == 'process' || $aspiration->status == 'done' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400' }}">
                    2
                </div>
                <div class="text-left md:text-center">
                    <p class="font-black text-sm uppercase tracking-wider {{ $aspiration->status == 'process' ? 'text-blue-600' : 'text-slate-400' }}">Diproses</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase">Sedang Diperbaiki</p>
                </div>
            </div>

            <div class="relative z-10 flex md:flex-col items-center gap-4 md:gap-3 text-center w-full">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold {{ $aspiration->status == 'done' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-200' : 'bg-slate-100 text-slate-400' }}">
                    3
                </div>
                <div class="text-left md:text-center">
                    <p class="font-black text-sm uppercase tracking-wider {{ $aspiration->status == 'done' ? 'text-emerald-600' : 'text-slate-400' }}">Selesai</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase">Fasilitas Diperbaiki</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 p-8 md:p-10">
            <h5 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                Laporan Anda
            </h5>
            
            <div class="space-y-6">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Subjek</p>
                    <p class="font-bold text-slate-800 text-lg leading-tight">{{ $aspiration->subject }}</p>
                </div>
                
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Deskripsi</p>
                    <p class="text-slate-600 leading-relaxed bg-slate-50 p-5 rounded-2xl border border-slate-100">{{ $aspiration->description }}</p>
                </div>

                @if($aspiration->photo)
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Foto Bukti</p>
                        <img src="{{ asset('storage/' . $aspiration->photo) }}" class="w-full rounded-[2rem] border border-slate-100 shadow-md hover:scale-[1.01] transition-transform cursor-pointer" onclick="openImageModal(this.src)">
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-slate-900 rounded-[2.5rem] p-8 md:p-10 shadow-2xl shadow-blue-900/20 text-white">
            <h5 class="text-lg font-black mb-6 flex items-center gap-3 text-blue-400">
                <div class="w-8 h-8 bg-blue-600/20 text-blue-400 rounded-lg flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                Tanggapan Sekolah
            </h5>

            @if($aspiration->feedback)
                <div class="space-y-6">
                    <div class="bg-white/5 border border-white/10 p-6 rounded-3xl backdrop-blur-sm">
                        <p class="text-blue-100 leading-relaxed mb-4 italic">"{{ $aspiration->feedback->feedback_message }}"</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-white/5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Dibalas pada {{ $aspiration->feedback->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12 text-center opacity-40">
                    <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-bold italic">Laporan Anda sedang menunggu antrean verifikasi dari tim Sarpras sekolah.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<div id="imageModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/90 backdrop-blur-md transition-opacity duration-300 opacity-0" onclick="closeImageModal()">
    <img id="modalImg" src="" class="max-w-full max-h-[90vh] rounded-3xl shadow-2xl transform scale-95 transition-transform duration-300">
</div>

<script>
    function openImageModal(src) {
        const modal = document.getElementById('imageModal');
        const img = document.getElementById('modalImg');
        img.src = src;
        modal.classList.replace('hidden', 'flex');
        setTimeout(() => { modal.classList.add('opacity-100'); img.classList.replace('scale-95', 'scale-100'); }, 10);
    }
    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.remove('opacity-100');
        setTimeout(() => { modal.classList.replace('flex', 'hidden'); }, 300);
    }
</script>
@endsection