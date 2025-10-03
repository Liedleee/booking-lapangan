<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Pesan Jadwalmu Sekarang
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Grid untuk layout dua kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-3 lg:gap-8">

                <!-- KOLOM KIRI: Informasi Lapangan -->
                <div class="lg:col-span-1 mb-6 lg:mb-0">
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        {{-- Placeholder untuk gambar lapangan --}}
                        <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l-1-1m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $court->name }}</h1>
                        <p class="mt-4 text-2xl font-semibold text-indigo-600">
                            Rp {{ number_format($court->price_per_hour, 0, ',', '.') }}<span class="text-base font-normal text-gray-500">/jam</span>
                        </p>
                        <p class="mt-4 text-gray-600">
                            {{ $court->description }}
                        </p>

                        <div class="mt-6 border-t pt-4">
                            <h4 class="font-semibold text-gray-700 mb-2">Legenda:</h4>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-emerald-500 mr-2"></div>
                                    <span class="text-sm text-gray-600">Tersedia</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-rose-500 mr-2"></div>
                                    <span class="text-sm text-gray-600">Sudah Dipesan</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 rounded-full bg-gray-400 mr-2"></div>
                                    <span class="text-sm text-gray-600">Waktu Lewat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: Jadwal Interaktif -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <!-- Form untuk memilih tanggal -->
                        <form action="{{ route('courts.show.user', $court) }}" method="GET" class="mb-6">
                            <label for="date" class="block text-lg font-semibold text-gray-800">Pilih Tanggal Booking</label>
                            <div class="flex items-center mt-2">
                                <input type="date" name="date" id="date" value="{{ $selectedDate }}" min="{{ today()->toDateString() }}" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <button type="submit" class="ml-4 px-5 py-2.5 bg-gray-800 text-white font-semibold rounded-lg hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-400 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Cek Jadwal
                                </button>
                            </div>
                        </form>

                        @if (session('success'))
                            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-4" role="alert">
                                <p>{{ session('success') }}</p>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 mb-4" role="alert">
                                <p>{{ session('error') }}</p>
                            </div>
                        @endif

                        <!-- Tampilan Jadwal -->
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-4">
                            @foreach ($timeSlots as $slot)
                                @php
                                    $now = \Carbon\Carbon::now();
                                    $slotTime = \Carbon\Carbon::parse($selectedDate . ' ' . $slot);
                                    $isBooked = $bookings->first(function ($booking) use ($slotTime) {
                                        $startTime = \Carbon\Carbon::parse($booking->start_time);
                                        $endTime = \Carbon\Carbon::parse($booking->end_time);
                                        return $slotTime >= $startTime && $slotTime < $endTime;
                                    });
                                @endphp

                                @if ($slotTime < $now)
                                    {{-- Status 1: Waktu sudah lewat --}}
                                    <div class="p-4 bg-gray-200 text-gray-500 rounded-lg text-center cursor-not-allowed">
                                        <p class="font-bold">{{ $slot }}</p>
                                        <p class="text-xs">Lewat</p>
                                    </div>
                                @elseif ($isBooked)
                                    {{-- Status 2: Sudah di-booking --}}
                                    <div class="p-4 bg-rose-100 text-rose-600 rounded-lg text-center flex flex-col items-center justify-center">
                                        <p class="font-bold">{{ $slot }}</p>
                                        <p class="text-xs font-semibold">Dipesan</p>
                                    </div>
                                @else
                                    {{-- Status 3: Tersedia untuk di-booking --}}
                                    <form action="{{ route('bookings.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="court_id" value="{{ $court->id }}">
                                        <input type="hidden" name="date" value="{{ $selectedDate }}">
                                        <input type="hidden" name="start_hour" value="{{ $slot }}">
                                        <button type="submit" class="w-full p-4 bg-emerald-50 border border-emerald-300 text-emerald-800 font-bold rounded-lg text-center transition-colors duration-200 hover:bg-emerald-500 hover:text-white hover:border-emerald-500">
                                            {{ $slot }}
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
