<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pilih Lapangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($courts as $court)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900">{{ $court->name }}</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ $court->description }}</p>
                            <p class="mt-4 font-semibold">Rp {{ number_format($court->price_per_hour) }}/jam</p>
                            <div class="mt-6">
                                <a href="{{ route('courts.show.user', $court) }}" class="w-full text-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                    Lihat Jadwal
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>