@extends('layouts.app')

@section('content')
<div class="space-y-16 md:space-y-24">
    {{-- Bagian Hero Section --}}
    <div class="text-center py-16 md:py-24">
        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight">
            Sistem Absensi Modern
            <br>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 to-blue-500">
                Untuk Institusi Anda
            </span>
        </h1>
        <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto">
            Kelola kehadiran dengan mudah, akurat, dan efisien. Didukung oleh teknologi foto real-time, lokasi geografis, dan rekapitulasi otomatis.
        </p>
        <div class="mt-10 flex justify-center items-center gap-x-6">
            @guest
                <a href="{{ route('login') }}" class="rounded-md bg-indigo-600 px-5 py-3 text-base font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors duration-200">
                    Mulai Absen
                </a>
            @else
                <a href="/dashboard" class="rounded-md bg-indigo-600 px-5 py-3 text-base font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors duration-200">
                    Masuk ke Dashboard
                </a>
            @endguest
            <a href="#fitur" class="text-base font-semibold leading-6 text-gray-900">
                Lihat Fitur <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    {{-- Bagian Fitur --}}
    <div id="fitur" class="scroll-mt-24">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Fitur Unggulan Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Fitur 1 --}}
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300">
                <div class="bg-indigo-100 text-indigo-600 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Absensi Foto</h3>
                <p class="text-gray-600">Validasi kehadiran dengan foto real-time untuk mencegah kecurangan dan memastikan keaslian data.</p>
            </div>
            {{-- Fitur 2 --}}
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300">
                <div class="bg-indigo-100 text-indigo-600 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Lokasi Akurat</h3>
                <p class="text-gray-600">Setiap absensi dicatat lengkap dengan data geografis untuk memastikan kehadiran di lokasi yang ditentukan.</p>
            </div>
            {{-- Fitur 3 --}}
            <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300">
                <div class="bg-indigo-100 text-indigo-600 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Rekap Otomatis</h3>
                <p class="text-gray-600">Admin dapat dengan mudah melihat, memfilter, dan mengekspor laporan kehadiran per semester.</p>
            </div>
        </div>
    </div>
</div>
@endsection