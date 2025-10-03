<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Menampilkan halaman daftar semua lapangan
    public function index()
    {
        $courts = Court::all();
        return view('user.courts.index', compact('courts'));
    }

    // Menampilkan halaman detail dan jadwal satu lapangan
    public function show(Request $request, Court $court)
    {
        // Ambil tanggal dari query string, jika tidak ada, gunakan tanggal hari ini
        $selectedDate = $request->query('date', today()->toDateString());

        // Ambil semua booking untuk lapangan ini pada tanggal yang dipilih
        $bookings = $court->bookings()
            ->whereDate('start_time', $selectedDate)
            ->get();

        // Buat daftar slot waktu dari jam 8 pagi sampai 10 malam
        $timeSlots = [];
        for ($i = 8; $i <= 22; $i++) {
            $timeSlots[] = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
        }

        return view('user.courts.show', compact('court', 'bookings', 'timeSlots', 'selectedDate'));
    }

    // Menyimpan data booking baru
    public function store(Request $request)
    {
        // 1. Validasi input dasar
        $request->validate([
            'court_id' => 'required|exists:courts,id',
            'date' => 'required|date|after_or_equal:today',
            'start_hour' => 'required',
        ]);

        $court = Court::findOrFail($request->court_id);
        $startTime = Carbon::parse($request->date . ' ' . $request->start_hour);
        $endTime = $startTime->copy()->addHour(); // Asumsi durasi 1 jam

        // 2. LOGIKA KUNCI: Cek ketersediaan (mencegah double booking)
        $isBooked = Booking::where('court_id', $request->court_id)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        if ($isBooked) {
            return back()->with('error', 'Jadwal pada jam yang Anda pilih sudah terisi.');
        }

        // 3. Jika tersedia, buat booking
        Booking::create([
            'user_id' => auth()->id(),
            'court_id' => $court->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'total_price' => $court->price_per_hour,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.my')->with('success', 'Lapangan berhasil di-booking!');
    }

    // Menampilkan halaman riwayat booking pengguna
    public function myBookings()
    {
        $myBookings = auth()->user()->bookings()
            ->with('court') // Eager loading untuk mengambil data lapangan
            ->latest()
            ->paginate(10);
            
        return view('user.bookings.my', compact('myBookings'));
    }
}