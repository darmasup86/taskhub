<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kinerja PPPK') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 flex min-h-screen">

        <!-- MEMANGGIL SIDEBAR YANG SUDAH KITA BUAT -->
        @include('layouts.navigation')

        <!-- KONTEN UTAMA SEBELAH KANAN -->
        <div class="flex-1 flex flex-col">
            <!-- Header Atas -->
            @if (isset($header))
                <header class="bg-white shadow border-b border-gray-200">
                    <div class="max-w-7xl mx-auto py-4 px-6 flex justify-between items-center">
                        <h2 class="font-bold text-xl text-gray-800 leading-tight">
                            {{ $header }}
                        </h2>

                        <!-- Nama Pegawai di Kanan Atas -->
                        <div class="text-sm font-medium text-gray-600 flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            {{ auth()->user()->name }}
                        </div>
                    </div>
                </header>
            @endif

            <!-- Area Konten Dasbor -->
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>

    </body>
</html>
