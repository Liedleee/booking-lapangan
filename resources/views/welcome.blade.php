<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Booking Lapangan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-gray-100 dark:bg-gray-900 selection:bg-indigo-500 selection:text-white">
            
            {{-- Hero Section (Konten Utama) --}}
            <div class="max-w-7xl mx-auto p-6 lg:p-8">
                <div class="flex flex-col items-center">
                    
                    {{-- Ikon Aplikasi --}}
                    <div class="w-24 h-24 bg-indigo-100 dark:bg-indigo-900/50 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-16 h-16 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-extrabold text-center text-gray-800 dark:text-white">
                        Sistem Booking Lapangan Online
                    </h1>

                    <p class="mt-4 text-lg text-center text-gray-600 dark:text-gray-400 max-w-2xl">
                        Pesan lapangan futsal, basket, atau olahraga lainnya dengan mudah dan cepat. Lihat jadwal ketersediaan dan booking tempatmu sekarang juga.
                    </p>

                    {{-- Tombol Aksi (Call to Action) --}}
                    <div class="mt-10 flex flex-col sm:flex-row items-center gap-4">
                        <a href="{{ route('register') }}" 
                           class="w-full sm:w-auto px-8 py-4 bg-indigo-600 text-white font-bold rounded-lg shadow-lg hover:bg-indigo-700 transition-transform transform hover:scale-105">
                           Daftar Akun Baru
                        </a>
                        <a href="{{ route('login') }}" 
                           class="w-full sm:w-auto px-8 py-4 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-bold rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                           Sudah Punya Akun?
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
