<x-layout>
    <x-slot:title>Daftar Akun | SKIKS ADU</x-slot>

    <div class="min-h-[80vh] flex flex-col justify-center items-center px-4 py-12">
        
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200 mx-auto mb-4">
                <span class="text-white font-bold text-2xl">S</span>
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Buat Akun Baru</h2>
            <p class="text-slate-500 mt-2">Daftar untuk mulai menyampaikan aspirasimu</p>
        </div>

        <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200 border border-slate-100">
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" 
                           class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none @error('name') border-red-500 @enderror" 
                           value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                    @error('name') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Alamat Email</label>
                    <input type="email" name="email" 
                           class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none @error('email') border-red-500 @enderror" 
                           value="{{ old('email') }}" required placeholder="nama@sekolah.sch.id">
                    @error('email') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Password</label>
                    <input type="password" name="password" 
                           class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none @error('password') border-red-500 @enderror" 
                           required placeholder="Minimal 8 karakter">
                    @error('password') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" 
                           required placeholder="Ulangi password">
                </div>

                <button type="submit" 
                        class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-bold text-lg shadow-xl shadow-blue-100 transition-all active:scale-95 mt-4">
                    Daftar Sekarang
                </button>
                
                <div class="text-center mt-6">
                    <p class="text-sm text-slate-500">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>

        <div class="mt-8">
            <a href="/" class="text-slate-400 hover:text-slate-600 text-sm font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</x-layout>