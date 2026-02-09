<x-layout>
    <x-slot:title>Beranda | SKIKS ADU</x-slot>

    <header id="hero" class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-slate-900">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('storage/hero-sekolah.jpg') }}" 
                 class="w-full h-full object-cover opacity-40 transition-transform duration-1000" 
                 id="hero-bg"
                 alt="Gedung Sekolah">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/50 via-slate-900/80 to-slate-50"></div>
        </div>

        <div id="cloud-container" class="absolute inset-0 pointer-events-none">
            <div class="cloud absolute top-1/4 left-1/4 w-64 h-32 bg-white/10 blur-3xl rounded-full transition-transform duration-700 ease-out"></div>
            <div class="cloud absolute top-1/2 right-1/3 w-96 h-48 bg-blue-500/10 blur-3xl rounded-full transition-transform duration-500 ease-out"></div>
            <div class="cloud absolute bottom-1/4 right-1/4 w-72 h-36 bg-indigo-500/10 blur-3xl rounded-full transition-transform duration-1000 ease-out"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 text-center">
            <span class="inline-block py-1 px-4 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold tracking-widest uppercase mb-6 backdrop-blur-md border border-white/10">
                Inovasi Sarana Sekolah
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-6">
                Lapor Kerusakan, <br>
                <span class="text-blue-400 drop-shadow-[0_0_15px_rgba(96,165,250,0.5)]">Tanpa Hambatan.</span>
            </h1>
            <p class="max-w-xl mx-auto text-lg text-slate-300 mb-10">
                Platform digital untuk menyampaikan aspirasi sarana sekolah. Transparan, cepat, dan terpercaya untuk masa depan pendidikan.
            </p>
            <div class="flex justify-center gap-4">
                <button onclick="toggleModal()" class="group relative px-8 py-4 bg-blue-600 text-white rounded-2xl font-bold transition-all hover:bg-blue-500 hover:shadow-[0_0_30px_rgba(37,99,235,0.4)] active:scale-95">
                    Mulai Sekarang
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <div id="authModal" class="fixed inset-0 z-[100] hidden items-center justify-center px-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="toggleModal()"></div>
        
        <div class="relative bg-white w-full max-w-md p-8 rounded-[2.5rem] shadow-2xl border border-slate-100 transform transition-all">
            <button onclick="toggleModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="text-center">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h12m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-2">Akses Sistem</h3>
                <p class="text-slate-500 mb-8">Silakan masuk untuk melapor atau buat akun baru jika belum punya akun.</p>
                
                <div class="flex flex-col gap-4">
                    <a href="{{ route('login') }}" class="w-full py-4 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                        Masuk ke Akun
                    </a>
                    <div class="relative py-2">
                        <div class="absolute inset-0 flex items-center"><span class="w-full border-t border-slate-100"></span></div>
                        <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-2 text-slate-400 font-semibold">Atau</span></div>
                    </div>
                    <a href="{{ route('register') }}" class="w-full py-4 bg-white text-slate-900 border-2 border-slate-100 rounded-2xl font-bold hover:bg-slate-50 transition-all">
                        Daftar Akun Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-4 py-24">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="group relative bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 transition-all duration-500 hover:-translate-y-4 hover:shadow-2xl hover:shadow-blue-200/50 overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="text-8xl font-black text-slate-900">01</span>
                </div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-500 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="font-black text-2xl text-slate-800 mb-3">Input Cepat</h3>
                    <p class="text-slate-500 leading-relaxed">Tulis laporan dan unggah foto bukti kerusakan dalam hitungan detik melalui sistem kami.</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-0 bg-blue-600 group-hover:w-full transition-all duration-700"></div>
            </div>

            <div class="group relative bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 transition-all duration-500 hover:-translate-y-4 hover:shadow-2xl hover:shadow-indigo-200/50 overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="text-8xl font-black text-slate-900">02</span>
                </div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-500 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-black text-2xl text-slate-800 mb-3">Tracking Real-time</h3>
                    <p class="text-slate-500 leading-relaxed">Pantau setiap tahapan perbaikan fasilitas secara transparan langsung dari genggaman Anda.</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-0 bg-indigo-600 group-hover:w-full transition-all duration-700"></div>
            </div>

            <div class="group relative bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 transition-all duration-500 hover:-translate-y-4 hover:shadow-2xl hover:shadow-cyan-200/50 overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="text-8xl font-black text-slate-900">03</span>
                </div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-cyan-50 text-cyan-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-cyan-600 group-hover:text-white transition-colors duration-500 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </div>
                    <h3 class="font-black text-2xl text-slate-800 mb-3">Umpan Balik</h3>
                    <p class="text-slate-500 leading-relaxed">Terima tanggapan resmi dan solusi nyata dari pihak sekolah mengenai aspirasi Anda.</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-0 bg-cyan-600 group-hover:w-full transition-all duration-700"></div>
            </div>
        </div>
    </section>

    <script>
        // Fungsi untuk buka/tutup modal
        function toggleModal() {
            const modal = document.getElementById('authModal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden'; // Kunci scroll layar saat modal buka
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = 'auto'; // Aktifkan kembali scroll
            }
        }

        // Tutup modal jika user menekan tombol Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleModal();
        });

        // Script Parallax bawaanmu
        document.addEventListener('mousemove', (e) => {
            const clouds = document.querySelectorAll('.cloud');
            const mouseX = e.clientX;
            const mouseY = e.clientY;

            clouds.forEach((cloud, index) => {
                const speed = (index + 1) * 0.05;
                const x = (window.innerWidth - mouseX * speed) / 100;
                const y = (window.innerHeight - mouseY * speed) / 100;
                cloud.style.transform = `translateX(${x}px) translateY(${y}px)`;
            });
        });
    </script>
</x-layout>