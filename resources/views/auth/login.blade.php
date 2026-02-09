<x-layout>
    <x-slot:title>Masuk | SKIKS ADU</x-slot>

    <div class="relative min-h-[90vh] flex items-center justify-center px-4 py-12 overflow-hidden">
        
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-5%] w-96 h-96 bg-blue-500/10 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-10%] right-[-5%] w-96 h-96 bg-indigo-500/10 blur-[120px] rounded-full"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl shadow-xl shadow-blue-200 mb-6">
                    <span class="text-white font-black text-2xl">S</span>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Selamat Datang Kembali</h2>
                <p class="text-slate-500 mt-2">Akses dashboard aspirasi sekolah Anda</p>
            </div>

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-xl flex items-center gap-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white/70 backdrop-blur-xl border border-white p-8 rounded-[2.5rem] shadow-2xl shadow-slate-200/60">
                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Alamat Email</label>
                        <div class="relative">
                            <input type="email" name="email" 
                                class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none placeholder:text-slate-400 @error('email') border-red-500 @enderror" 
                                value="{{ old('email') }}" 
                                required 
                                placeholder="nama@sekolah.sch.id" 
                                autofocus>
                            @error('email') 
                                <span class="text-xs text-red-500 mt-1 ml-1 font-medium">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="text-sm font-bold text-slate-700">Password</label>
                            <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lupa Password?</a>
                        </div>
                        <input type="password" name="password" 
                            class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none placeholder:text-slate-400" 
                            required 
                            placeholder="••••••••">
                    </div>

                    <button type="submit" 
                        class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-lg shadow-lg shadow-blue-200 transition-all hover:-translate-y-1 active:scale-95">
                        Masuk Sekarang
                    </button>
                    
                    <div class="text-center pt-2">
                        <p class="text-sm text-slate-500 font-medium">
                            Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar Akun Siswa</a>
                        </p>
                    </div>
                </form>
            </div>

            <p class="text-center text-slate-400 mt-10 text-xs font-medium tracking-wide">
                &copy; 2026 SKIKS ADU &bull; Sistem Inventaris & Aspirasi Sekolah
            </p>
        </div>
    </div>
</x-layout>