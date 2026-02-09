<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspiration::with('user', 'feedback')->latest();

        // Filter berdasarkan Subjek Laporan
        if ($request->filled('search_subject')) {
            $query->where('subject', 'like', '%' . $request->search_subject . '%');
        }

        // Filter berdasarkan Kategori
        if ($request->filled('category')) { 
            $query->where('category', $request->category); 
        }

        // Filter berdasarkan Status (Tambahkan ini agar filter status bekerja)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan Tanggal Spesifik
        if ($request->filled('date')) { 
            $query->whereDate('created_at', $request->date); 
        }

        // Filter berdasarkan Bulan
        if ($request->filled('month')) { 
            $query->whereMonth('created_at', $request->month); 
        }

        $aspirations = $query->paginate(10)->withQueryString();

        // Respon AJAX untuk Filter Real-time
        if ($request->ajax()) {
            return response()->json([
                // Merender partial yang menggunakan @forelse agar baris lama terhapus saat data kosong
                'html' => view('admin.partials._table_body', compact('aspirations'))->render(),
                'pagination' => $aspirations->hasPages() ? $aspirations->links()->render() : ''
            ]);
        }

        return view('admin.dashboard', compact('aspirations'));
    }

    public function show($id)
    {
        $aspiration = Aspiration::with(['user', 'feedback'])->findOrFail($id);
        return view('admin.show', compact('aspiration'));
    }

    public function update(Request $request, $id)
    {
        $aspiration = Aspiration::findOrFail($id);
        
        $aspiration->update([
            'status' => $request->status
        ]);

        Feedback::updateOrCreate(
            ['aspiration_id' => $id],
            ['feedback_message' => $request->feedback_message]
        );

        return redirect()->route('admin.aspiration.show', $id)->with('success', 'Data Aspirasi Berhasil Tersimpan!');
    }

    public function exportPDF(Request $request)
    {
        $query = Aspiration::with('user', 'feedback')->latest();

        if ($request->filled('search_subject')) {
            $query->where('subject', 'like', '%' . $request->search_subject . '%');
        }
        
        if ($request->filled('category')) { 
            $query->where('category', $request->category); 
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date')) { 
            $query->whereDate('created_at', $request->date); 
        }
        
        if ($request->filled('month')) { 
            $query->whereMonth('created_at', $request->month); 
        }

        $aspirations = $query->get();

        $pdf = Pdf::loadView('admin.export_pdf', compact('aspirations'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Rekapitulasi_SKIKS_' . now()->format('d_M_Y') . '.pdf');
    }
}