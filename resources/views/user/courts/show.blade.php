<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Jadwal Lapangan: {{ $court->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Form untuk memilih tanggal -->
                    <form action="{{ route('courts.show.user', $court) }}" method="GET" class="mb-6">
                        <label for="date" class="block text-sm font-medium text-gray-700">Pilih Tanggal</label>
                        <div class="flex items-center mt-1">
                            <input type="date" name="date" id="date" value="{{ $selectedDate }}" class="rounded-md border-gray-300 shadow-sm">
                            <button type="submit" class="ml-4 px-4 py-2 bg-gray-800 text-white rounded-md">Cek Jadwal</button>
                        </div>
                    </form>

                    <!-- Pesan Error/Success -->
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <!-- Tampilan Jadwal -->
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                        @foreach ($timeSlots as $slot)
                            @php
                                $isBooked = false;
                                $startTime = \Carbon\Carbon::parse($selectedDate . ' ' . $slot);
                                foreach ($bookings as $booking) {
                                    if ($startTime >= \Carbon\Carbon::parse($booking->start_time) && $startTime < \Carbon\Carbon::parse($booking->end_time)) {
                                        $isBooked = true;
                                        break;
                                    }
                                }
                            @endphp

                            @if ($isBooked)
                                <div class="p-4 bg-red-200 text-red-800 rounded-lg text-center">
                                    <p class="font-bold">{{ $slot }}</p>
                                    <p class="text-sm">Booked</p>
                                </div>
                            @else
                                <form action="{{ route('bookings.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="court_id" value="{{ $court->id }}">
                                    <input type="hidden" name="date" value="{{ $selectedDate }}">
                                    <input type="hidden" name="start_hour" value="{{ $slot }}">
                                    <button type="submit" class="w-full p-4 bg-green-200 text-green-800 rounded-lg text-center hover:bg-green-300">
                                        <p class="font-bold">{{ $slot }}</p>
                                        <p class="text-sm">Available</p>
                                    </button>
                                </form>
                            @endif
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>