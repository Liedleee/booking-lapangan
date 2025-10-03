<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar semua booking dari semua pengguna.
     */
    public function index()
    {
        // Ambil semua data booking, beserta data relasi user dan court
        // Eager Loading (with) digunakan agar query lebih efisien
        $bookings = Booking::with(['user', 'court'])
            ->latest() // Urutkan dari yang terbaru
            ->paginate(15); // Batasi 15 data per halaman

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Memperbarui status booking.
     */
    public function update(Request $request, Booking $booking)
    {
        // Validasi input status, harus 'confirmed' atau 'cancelled'
        $request->validate([
            'status' => 'required|in:confirmed,cancelled',
        ]);

        // Update status booking
        $booking->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Status booking berhasil diperbarui.');
    }
}