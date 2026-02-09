@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700 flex items-center gap-2 mb-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar
            </a>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Detail Aspirasi <span class="text-slate-400">#{{ $aspiration->id }}</span></h2>
        </div>
        <div class="hidden md:block">
            <span class="px-4 py-2 bg-slate-100 text-slate-500 rounded-xl text-xs font-bold uppercase tracking-widest">
                Diterima: {{ $aspiration->created_at->format('d M Y, H:i') }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-8">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
                <div class="p-8 md:p-10">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center font-bold text-xl shadow-inner">
                            {{ substr($aspiration->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900">{{ $aspiration->user->name }}</h4>
                            <p class="text-sm text-slate-400">{{ $aspiration->user->email }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-8 text-sm">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Kategori</p>
                            <p class="font-bold text-slate-700">{{ $aspiration->category }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Subjek</p>
                            <p class="font-bold text-slate-700">{{ $aspiration->subject }}</p>
                        </div>
                    </div>

                    <div class="mb-8">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Laporan</p>
                        <div class="p-6 bg-slate-50 rounded-3xl text-slate-600 leading-relaxed border border-slate-100 shadow-inner">
                            {{ $aspiration->description }}
                        </div>
                    </div>

                    @if($aspiration->photo)
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Foto Bukti Kerusakan</p>
                            <div class="relative group cursor-zoom-in" onclick="openImageModal('{{ asset('storage/' . $aspiration->photo) }}')">
                                <img src="{{ asset('storage/' . $aspiration->photo) }}" 
                                     class="w-full rounded-[2rem] border border-slate-100 shadow-lg transition-transform duration-500 group-hover:scale-[1.01]" 
                                     alt="Bukti">
                                <div class="absolute inset-0 rounded-[2rem] bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-white font-bold text-sm bg-black/40 px-5 py-2 rounded-full backdrop-blur-md">Klik untuk perbesar</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="sticky top-8">
                <div class="bg-slate-900 rounded-[2.5rem] p-8 md:p-10 shadow-2xl shadow-blue-900/20 text-white">
                    <h5 class="text-xl font-black mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Tanggapi Aspirasi
                    </h5>

                    <form id="updateAspirationForm" action="{{ route('admin.aspiration.update', $aspiration->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 ml-1">Status Penyelesaian</label>
                            <select name="status" class="w-full px-5 py-4 bg-white/10 border border-white/10 rounded-2xl focus:ring-4 focus:ring-blue-500/20 outline-none transition-all appearance-none cursor-pointer font-bold">
                                <option value="pending" class="text-slate-900" {{ $aspiration->status == 'pending' ? 'selected' : '' }}>🟡 Menunggu Verifikasi</option>
                                <option value="process" class="text-slate-900" {{ $aspiration->status == 'process' ? 'selected' : '' }}>🔵 Sedang Diproses</option>
                                <option value="done" class="text-slate-900" {{ $aspiration->status == 'done' ? 'selected' : '' }}>🟢 Selesai Dikerjakan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 ml-1">Pesan Umpan Balik</label>
                            <textarea name="feedback_message" 
                                      class="w-full px-5 py-4 bg-white/10 border border-white/10 rounded-2xl focus:ring-4 focus:ring-blue-500/20 outline-none transition-all placeholder:text-slate-500 min-h-[150px]" 
                                      placeholder="Tulis instruksi atau progres perbaikan di sini...">{{ $aspiration->feedback->feedback_message ?? '' }}</textarea>
                        </div>

                        <button type="button" onclick="confirmSave()" class="w-full py-5 bg-blue-600 hover:bg-blue-500 text-white rounded-2xl font-black text-lg shadow-xl shadow-blue-600/20 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan & Kirim Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="imageModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/90 backdrop-blur-md transition-opacity duration-300 opacity-0" onclick="closeImageModal()">
    <button class="absolute top-6 right-6 text-white hover:text-blue-400 transition-colors">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
    <img id="modalImg" src="" class="max-w-full max-h-[90vh] rounded-3xl shadow-2xl transform scale-95 transition-transform duration-300" alt="Full Image">
</div>

<script>
    // FUNGSI KONFIRMASI SIMPAN
    function confirmSave() {
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: "Status dan umpan balik akan diperbarui dan dikirim ke siswa.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2.5rem]',
                confirmButton: 'rounded-xl font-bold px-6 py-3',
                cancelButton: 'rounded-xl font-bold px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan Loading
                Swal.fire({
                    title: 'Memproses Data...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Submit form menggunakan ID yang spesifik
                document.getElementById('updateAspirationForm').submit();
            }
        })
    }

    // FUNGSI MODAL GAMBAR
    function openImageModal(imgSrc) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImg');
        modalImg.src = imgSrc;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.add('opacity-100');
            modalImg.classList.add('scale-100');
            modalImg.classList.remove('scale-95');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImg');
        modal.classList.remove('opacity-100');
        modalImg.classList.add('scale-95');
        modalImg.classList.remove('scale-100');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }, 300);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeImageModal();
    });
</script>

@if(session('success'))
<script>
    Swal.fire({
        title: 'Tersimpan!',
        text: "{{ session('success') }}",
        icon: 'success',
        timer: 2500,
        showConfirmButton: false,
        timerProgressBar: true,
        customClass: {
            popup: 'rounded-[2.5rem]'
        }
    }).then(() => {
        // Otomatis pindah ke dashboard setelah notifikasi selesai
        window.location.href = "{{ route('admin.dashboard') }}";
    });
</script>
@endif

@endsection