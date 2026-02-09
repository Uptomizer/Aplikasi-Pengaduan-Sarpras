<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        // Mengambil aspirasi milik siswa yang sedang login, diurutkan dari yang terbaru
        $aspirations = Aspiration::where('user_id', auth()->id())
                                    ->latest()
                                    ->get();

        // Menghitung ringkasan untuk dashboard
        $stats = [
            'total' => $aspirations->count(),
            'pending' => $aspirations->where('status', 'pending')->count(),
            'process' => $aspirations->where('status', 'process')->count(),
            'done' => $aspirations->where('status', 'done')->count(),
        ];

        return view('siswa.dashboard', compact('aspirations', 'stats'));
    }
    public function show($id)
{
    // Pastikan siswa hanya bisa melihat miliknya sendiri
    $aspiration = Aspiration::with('feedback')
        ->where('user_id', auth()->id())
        ->findOrFail($id);

    return view('siswa.show', compact('aspiration'));
}
}
