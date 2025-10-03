<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika yang login adalah admin
        if ($user->role === 'admin') {
            $stats = [
                'total_courts' => Court::count(),
                'total_users' => User::where('role', 'user')->count(),
                'pending_bookings' => Booking::where('status', 'pending')->count(),
                'confirmed_today' => Booking::where('status', 'confirmed')
                                            ->whereDate('updated_at', today())
                                            ->count(),
            ];

            $latestPendingBookings = Booking::with(['user', 'court'])
                ->where('status', 'pending')
                ->latest()
                ->take(5) // Ambil 5 terbaru
                ->get();

            return view('dashboard', compact('stats', 'latestPendingBookings'));
        }

        // Jika yang login adalah user biasa
        $userStats = [
            'upcoming_bookings' => $user->bookings()->where('start_time', '>=', now())->count(),
            'pending_bookings' => $user->bookings()->where('status', 'pending')->count(),
        ];

        $nextBooking = $user->bookings()->with('court')
            ->where('start_time', '>=', now())
            ->orderBy('start_time', 'asc')
            ->first();

        return view('dashboard', compact('userStats', 'nextBooking'));
    }
}