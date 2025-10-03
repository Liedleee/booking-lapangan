<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Tampilan untuk ADMIN --}}
            @can('is-admin')
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4">Ringkasan Sistem</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Stat Card: Total Lapangan -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 flex items-center">
                            <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full mr-4">
                                <!-- Ikon SVG -->
                                <svg class="w-8 h-8 text-blue-500 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <p class="text-3xl font-extrabold text-gray-800 dark:text-white">{{ $stats['total_courts'] }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Total Lapangan</p>
                            </div>
                        </div>
                        <!-- Stat Card: Total Pengguna -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 flex items-center">
                             <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full mr-4">
                                <svg class="w-8 h-8 text-green-500 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-3xl font-extrabold text-gray-800 dark:text-white">{{ $stats['total_users'] }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Total Pengguna</p>
                            </div>
                        </div>
                         <!-- Stat Card: Booking Pending -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 flex items-center">
                             <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full mr-4">
                                <svg class="w-8 h-8 text-yellow-500 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-3xl font-extrabold text-gray-800 dark:text-white">{{ $stats['pending_bookings'] }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Booking Pending</p>
                            </div>
                        </div>
                        <!-- Stat Card: Dikonfirmasi Hari Ini -->
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 flex items-center">
                             <div class="bg-indigo-100 dark:bg-indigo-900 p-3 rounded-full mr-4">
                                <svg class="w-8 h-8 text-indigo-500 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-3xl font-extrabold text-gray-800 dark:text-white">{{ $stats['confirmed_today'] }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Dikonfirmasi Hari Ini</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4">5 Booking Pending Terbaru</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pemesan</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Lapangan</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Waktu Booking</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($latestPendingBookings as $booking)
                                        <tr>
                                            <td class="px-4 py-3 text-gray-800 dark:text-gray-100">{{ $booking->user->name }}</td>
                                            <td class="px-4 py-3 text-gray-800 dark:text-gray-100">{{ $booking->court->name }}</td>
                                            <td class="px-4 py-3 text-gray-800 dark:text-gray-100">{{ \Carbon\Carbon::parse($booking->start_time)->format('d M Y, H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">Tidak ada booking yang pending saat ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('admin.bookings.index') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-300 hover:text-indigo-800 dark:hover:text-indigo-400">Lihat Semua Booking &rarr;</a>
                        </div>
                    </div>
                </div>

            {{-- Tampilan untuk USER BIASA --}}
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-8">
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                            Selamat Datang, {{ Auth::user()->name }}!
                        </h3>
                        <p class="mt-2 text-gray-600 dark:text-gray-300">Siap untuk berolahraga? Pesan lapangan favoritmu sekarang juga.</p>

                        <div class="mt-8 flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('courts.index.user') }}" 
                               class="px-6 sm:px-8 py-3 sm:py-4 bg-indigo-600 text-white font-bold text-lg rounded-lg shadow-lg hover:bg-indigo-700 transition-transform transform hover:scale-105 text-center w-full sm:w-auto">
                                Booking Lapangan Sekarang
                            </a>
                             <a href="{{ route('bookings.my') }}" 
                               class="px-6 sm:px-8 py-3 sm:py-4 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100 font-bold text-lg rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition w-full sm:w-auto text-center">
                                Lihat Riwayat Booking
                            </a>
                        </div>
                    </div>
                </div>

                @if ($nextBooking)
                <div class="mt-8">
                     <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4">Jadwal Terdekatmu</h3>
                     <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-green-300 dark:border-green-700 flex items-center">
                        <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full mr-4">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-lg text-gray-800 dark:text-gray-100">{{ $nextBooking->court->name }}</p>
                            <p class="text-gray-600 dark:text-gray-300">{{ \Carbon\Carbon::parse($nextBooking->start_time)->isoFormat('dddd, D MMMM YYYY • HH:mm') }}</p>
                        </div>
                     </div>
                </div>
                @endif
                
            @endcan

        </div>
    </div>
</x-app-layout>
