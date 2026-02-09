<?php

namespace App\Http\Controllers;

use App\Models\Aspiration; // PENTING: Tambahkan ini agar model Aspiration dikenali
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    /**
     * Menampilkan halaman form input aspirasi
     */
    public function create()
    {
        return view('siswa.aspirasi'); // Pastikan file ini ada di resources/views/siswa/aspirasi.blade.php
    }

    /**
     * Menyimpan data aspirasi ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|max:255',
            'category' => 'required',
            'description' => 'required',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id(); // Ambil ID siswa yang sedang login

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('assets/aspirasi', 'public');
        }

        Aspiration::create($data);

        return redirect()->route('siswa.dashboard')->with('success', 'Aspirasi berhasil dikirim!');
    }
}