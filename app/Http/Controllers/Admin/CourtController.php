<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    /**
     * Menampilkan daftar semua lapangan. (READ)
     */
    public function index()
    {
        $courts = Court::latest()->paginate(10);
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
        ]);

        Court::create($validated);

        return redirect()->route('admin.courts.index')->with('success', 'Lapangan baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit lapangan. (UPDATE)
     */
    public function edit(Court $court)
    {
        return view('admin.courts.edit', compact('court'));
    }

    /**
     * Memperbarui data lapangan di database. (UPDATE)
     */
    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
        ]);

        $court->update($validated);
        
        return redirect()->route('admin.courts.index')->with('success', 'Data lapangan berhasil diperbarui!');
    }

    /**
     * Menghapus lapangan dari database. (DELETE)
     */
    public function destroy(Court $court)
    {
        $court->delete();

        return redirect()->route('admin.courts.index')->with('success', 'Data lapangan berhasil dihapus!');
    }
}

