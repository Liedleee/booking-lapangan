<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court; // <-- 1. Import model Court
use Illuminate\Http\Request;

class CourtController extends Controller
{
    /**
     * Menampilkan daftar semua lapangan. (READ)
     */
    public function index()
    {
        $courts = Court::latest()->paginate(10); // Ambil data terbaru & paginasi
        return view('admin.courts.index', compact('courts'));
    }

    /**
     * Menampilkan form untuk membuat lapangan baru. (CREATE)
     */
    public function create()
    {
        return view('admin.courts.create');
    }

    /**
     * Menyimpan lapangan baru ke database. (CREATE)
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
        ]);

        // 2. Simpan data ke database
        Court::create($validated);

        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('courts.index')->with('success', 'Lapangan baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit lapangan. (UPDATE)
     */
    public function edit(Court $court) // <-- Route Model Binding
    {
        return view('admin.courts.edit', compact('court'));
    }

    /**
     * Memperbarui data lapangan di database. (UPDATE)
     */
    public function update(Request $request, Court $court)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
        ]);

        // 2. Update data
        $court->update($validated);

        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('courts.index')->with('success', 'Data lapangan berhasil diperbarui!');
    }

    /**
     * Menghapus lapangan dari database. (DELETE)
     */
    public function destroy(Court $court)
    {
        $court->delete();

        return redirect()->route('courts.index')->with('success', 'Data lapangan berhasil dihapus!');
    }
}