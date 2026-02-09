@extends('layouts.siswa')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-10">
        <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 hover:text-blue-700 transition-colors mb-4 group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Sampaikan Aspirasi Sarana</h2>
        <p class="text-slate-500 font-medium">Laporanmu membantu kami memperbaiki fasilitas sekolah dengan lebih cepat.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="p-8 md:p-12">
            <form action="{{ route('siswa.aspirasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="aspirationForm">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">Subjek Laporan</label>
                        <input type="text" name="subject" 
                               class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all placeholder:text-slate-400" 
                               placeholder="Contoh: Kursi Kelas XI-A Rusak" required>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">Kategori Sarana</label>
                        <div class="relative">
                            <select name="category" 
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all appearance-none cursor-pointer" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option value="Ruang Kelas">Ruang Kelas</option>
                                <option value="Fasilitas Umum">Fasilitas Umum</option>
                                <option value="Alat Pembelajaran">Alat Pembelajaran</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 ml-1">Deskripsi Lengkap</label>
                    <textarea name="description" rows="5" 
                              class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all placeholder:text-slate-400" 
                              placeholder="Jelaskan detail kerusakan atau masukan Anda..." required></textarea>
                </div>

                <div class="space-y-4">
                    <label class="block text-sm font-bold text-slate-700 ml-1">Foto Bukti (Opsional)</label>
                    
                    <div class="flex items-center justify-center w-full">
                        <label for="photo-upload" class="flex flex-col items-center justify-center w-full h-64 border-2 border-slate-200 border-dashed rounded-[2rem] cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all overflow-hidden relative group">
                            
                            <div id="preview-container" class="absolute inset-0 hidden">
                                <img id="image-preview" src="#" alt="Preview" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <p class="text-white font-bold text-sm">Ganti Foto</p>
                                </div>
                            </div>

                            <div id="default-upload-ui" class="flex flex-col items-center justify-center pt-5 pb-6">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mb-4 text-blue-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="mb-1 text-sm text-slate-600 font-bold tracking-tight">Klik untuk unggah foto</p>
                                <p class="text-xs text-slate-400">PNG, JPG atau JPEG (Maks. 2MB)</p>
                            </div>

                            <input id="photo-upload" name="photo" type="file" class="hidden" accept="image/*" onchange="previewImage(this)">
                        </label>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="button" onclick="confirmAspiration()" 
                            class="w-full py-5 bg-blue-600 text-white rounded-2xl font-black text-xl shadow-xl shadow-blue-200 hover:bg-blue-700 hover:shadow-blue-300 transition-all active:scale-95 flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Kirim Aspirasi Sekarang
                    </button>
                    <p class="text-center text-xs text-slate-400 mt-4 font-medium italic">Laporan yang masuk tidak dapat diubah kembali setelah dikirim.</p>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
    function previewImage(input) {
        const previewContainer = document.getElementById('preview-container');
        const defaultUI = document.getElementById('default-upload-ui');
        const imagePreview = document.getElementById('image-preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                defaultUI.classList.add('hidden');
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function confirmAspiration() {
        const form = document.getElementById('aspirationForm');
        
        // Validasi simpel sebelum Swal
        if(!form.subject.value || !form.category.value || !form.description.value) {
            Swal.fire({
                title: 'Opps!',
                text: 'Mohon lengkapi semua data wajib ya.',
                icon: 'warning',
                customClass: { popup: 'rounded-[2.5rem]' }
            });
            return;
        }

        Swal.fire({
            title: 'Kirim Aspirasi?',
            text: "Laporanmu akan diteruskan ke tim Sarpras sekolah.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Kirim!',
            cancelButtonText: 'Periksa Lagi',
            customClass: {
                popup: 'rounded-[2.5rem]',
                confirmButton: 'rounded-xl font-bold px-8 py-3',
                cancelButton: 'rounded-xl font-bold px-8 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Sedang Mengirim...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                form.submit();
            }
        });
    }
</script>
@endsection