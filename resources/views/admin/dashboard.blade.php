@extends('layouts.admin')

@section('content')
<style>
    /* Mengatasi kolom yang terlalu rapat pada tampilan dashboard */
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
    }

    /* Memperbaiki tampilan tabel agar tidak hancur saat data panjang */
    .table-container {
        overflow-x: auto;
    }
    
    table {
        min-width: 1000px; /* Memastikan tabel memiliki ruang yang cukup */
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media print {
        nav, aside, #filterForm, header p, .aksi-column, #paginationLinks, .no-print {
            display: none !important;
        }
        body { background: white !important; padding: 0; margin: 0; }
        .max-w-7xl { max-width: 100% !important; width: 100% !important; margin: 0 !important; }
        #tableContainer { border: none !important; box-shadow: none !important; }
        table { width: 100% !important; border-collapse: collapse; min-width: 100% !important; }
        th, td { border: 1px solid #e2e8f0 !important; padding: 8px !important; color: black !important; font-size: 10pt; }
        h2 { margin-bottom: 20px !important; text-align: center; font-size: 16pt; }
        .animate-pulse, .animate-bounce { display: none !important; }
    }
</style>

<div class="max-w-8xl mx-auto">
    <header class="mb-8">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Aspirasi Sekolah</h2>
        <p class="text-slate-500 font-medium">Pantau, kelola, dan beri tanggapan untuk setiap aspirasi siswa.</p>
    </header>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm mb-8 no-print">
        <form id="filterForm" action="{{ route('admin.dashboard') }}" method="GET" class="space-y-4">
            <div class="filter-grid">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Cari Subjek</label>
                    <input type="text" name="search_subject" id="search_subject" class="filter-input w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all" placeholder="Contoh: Kursi rusak..." value="{{ request('search_subject') }}">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Kategori</label>
                    <select name="category" id="category" class="filter-input w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                        <option value="">Semua Kategori</option>
                        <option value="Ruang Kelas" {{ request('category') == 'Ruang Kelas' ? 'selected' : '' }}>Ruang Kelas</option>
                        <option value="Fasilitas Umum" {{ request('category') == 'Fasilitas Umum' ? 'selected' : '' }}>Fasilitas Umum</option>
                        <option value="Alat Pembelajaran" {{ request('category') == 'Alat Pembelajaran' ? 'selected' : '' }}>Alat Pembelajaran</option>
                        <option value="Lainnya" {{ request('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Tanggal</label>
                    <input type="date" name="date" id="date" class="filter-input w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all" value="{{ request('date') }}">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Bulan</label>
                    <select name="month" id="month" class="filter-input w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Status</label>
                    <select name="status" id="status" class="filter-input w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>Diproses</option>
                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="resetBtn" class="px-6 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition-all border border-slate-200">
                    Reset
                </button>
                <button type="button" id="printPdfBtn" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export
                </button>
            </div>
        </form>
    </div>

    <div id="tableContainer" class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 relative">
        <div id="loadingOverlay" class="absolute inset-0 bg-white/50 backdrop-blur-[2px] z-50 hidden items-center justify-center rounded-[2.5rem]">
            <div class="w-10 h-10 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
        </div>

        <div class="table-container p-2">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-widest">
                        <th class="px-6 py-5" style="width: 15%">Siswa & Waktu</th> 
                        <th class="px-6 py-5" style="width: 12%">Kategori</th>
                        <th class="px-6 py-5" style="width: 25%">Subjek & Laporan</th>
                        <th class="px-6 py-5" style="width: 20%">Umpan Balik</th> 
                        <th class="px-6 py-5 text-center" style="width: 13%">Status</th>
                        <th class="px-6 py-5 text-right aksi-column" style="width: 15%">Aksi</th> 
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50" id="aspirationTableBody">
                    @include('admin.partials._table_body')
                </tbody>
            </table>
        </div>
        
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 no-print" id="paginationLinks">
            {{ $aspirations->links() }}
        </div>
    </div>
</div>

<script>
    // JS tetap sama dengan penyesuaian pengambilan elemen
    const filterForm = document.getElementById('filterForm');
    const tableBody = document.getElementById('aspirationTableBody');
    const paginationLinks = document.getElementById('paginationLinks');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const resetBtn = document.getElementById('resetBtn');
    const printBtn = document.getElementById('printPdfBtn');

    const fetchData = () => {
        loadingOverlay.classList.replace('hidden', 'flex');
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();
        
        fetch(`{{ route('admin.dashboard') }}?${params}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            tableBody.innerHTML = data.html;
            paginationLinks.innerHTML = data.pagination;
            window.history.pushState({}, '', `?${params}`);
            loadingOverlay.classList.replace('flex', 'hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            loadingOverlay.classList.replace('flex', 'hidden');
        });
    };

    document.querySelectorAll('.filter-input').forEach(input => {
        input.addEventListener('input', () => {
            clearTimeout(window.searchTimer);
            window.searchTimer = setTimeout(fetchData, 300);
        });
        if(input.tagName === 'SELECT' || input.type === 'date') {
            input.addEventListener('change', fetchData);
        }
    });

    resetBtn.addEventListener('click', () => {
        filterForm.reset();
        fetchData();
    });

    printBtn.addEventListener('click', () => {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();
        window.open(`{{ route('admin.export_pdf') }}?${params}`, '_blank');
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest('#paginationLinks a')) {
            e.preventDefault();
            const url = e.target.closest('a').href;
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => {
                tableBody.innerHTML = data.html;
                paginationLinks.innerHTML = data.pagination;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    });
</script>
@endsection