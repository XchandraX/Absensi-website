@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

        {{-- Bagian Selamat Datang --}}
        <div class="flex items-center gap-x-4 mb-8">
            @if (Auth::user()->profile_photo_path)
                @if (\Illuminate\Support\Str::startsWith(Auth::user()->profile_photo_path, 'images/avatars'))
                    <img src="{{ asset(Auth::user()->profile_photo_path) }}" alt="Foto Profil"
                        class="w-20 h-20 rounded-full object-cover">
                @else
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto Profil"
                        class="w-20 h-20 rounded-full object-cover">
                @endif
            @endif
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Selamat Datang,
                </h1>
                <p class="text-xl text-gray-600">{{ Auth::user()->display_name ?? Auth::user()->name }}!</p>
            </div>
        </div>

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if (Auth::user()->role == 'admin')
            {{-- KONTEN UNTUK ADMIN --}}
            <p class="text-gray-600 mb-6">Anda login sebagai **Admin**. Berikut adalah ringkasan data dari sistem.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-gray-500 font-medium">Total Siswa Aktif</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $jumlahSiswa }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-gray-500 font-medium">Total Absensi Hari Ini</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $absensiHariIni }}</p>
                </div>
                <a href="{{ route('absensi.persetujuan') }}"
                    class="block bg-amber-100 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200">
                    <h3 class="text-amber-800 font-medium">Menunggu Persetujuan</h3>
                    <div class="flex justify-between items-center">
                        <p class="text-3xl font-bold text-amber-600 mt-2">{{ $menungguPersetujuan }}</p>
                        @if ($menungguPersetujuan > 0)
                            <span
                                class="text-sm font-semibold text-white bg-red-500 px-3 py-1 rounded-full animate-pulse">Baru</span>
                        @endif
                    </div>
                </a>
            </div>

            <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Grafik Absensi Bulan Ini</h3>
                <div class="max-w-md mx-auto">
                    <canvas id="myAttendanceChart"></canvas>
                </div>
            </div>
            {{-- Panggil library Chart.js dari CDN --}}
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            {{-- resources/views/dashboard.blade.php --}}
            {{-- Script untuk menggambar grafik kita --}}
            <script>
                const ctx = document.getElementById('myAttendanceChart');
                const chartData = @json($chartData); // Ambil data dari controller

                new Chart(ctx, {
                    type: 'doughnut', // Tipe grafik: doughnut, pie, bar, line, dll.
                    data: {
                        labels: ['Hadir', 'Telat', 'Sakit', 'Izin', 'Alpha'],
                        datasets: [{
                            label: 'Jumlah Absensi',
                            data: chartData,
                            backgroundColor: [
                                'rgba(22, 163, 74, 0.7)', // Green
                                'rgba(249, 115, 22, 0.7)', // Orange
                                'rgba(234, 179, 8, 0.7)', // Yellow
                                'rgba(59, 130, 246, 0.7)', // Blue
                                'rgba(239, 68, 68, 0.7)', // Red
                            ],
                            borderColor: [
                                'rgba(22, 163, 74, 1)',
                                'rgba(249, 115, 22, 1)',
                                'rgba(234, 179, 8, 1)',
                                'rgba(59, 130, 246, 1)',
                                'rgba(239, 68, 68, 1)',
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'Ringkasan Kehadiran'
                            }
                        }
                    }
                });
            </script>
        @else
            {{-- KONTEN UNTUK SISWA --}}
            <div class="bg-white p-8 rounded-xl shadow-md text-center mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Siap untuk Absen Hari Ini?</h2>
                <p class="text-gray-600 mb-6">Lakukan absensi sesuai jadwal atau lihat kembali laporan kinerjamu.</p>
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="{{ route('absensi.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-6 rounded-lg text-lg shadow-lg transition-colors duration-200 w-full sm:w-auto">Lakukan
                        Absensi</a>
                    <a href="{{ route('laporan.pribadi') }}"
                        class="bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg text-lg shadow-lg transition-colors duration-200 w-full sm:w-auto">Lihat
                        Laporan Kinerja</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-emerald-50 p-4 rounded-lg">
                    <p class="text-sm text-emerald-700">Total Hadir (Bulan Ini)</p>
                    <p class="text-2xl font-bold text-emerald-800">{{ $hadirCount }}</p>
                </div>
                <div class="bg-sky-50 p-4 rounded-lg">
                    <p class="text-sm text-sky-700">Total Izin Disetujui</p>
                    <p class="text-2xl font-bold text-sky-800">{{ $izinCount }}</p>
                </div>
                <div class="bg-amber-50 p-4 rounded-lg">
                    <p class="text-sm text-amber-700">Total Sakit Disetujui</p>
                    <p class="text-2xl font-bold text-amber-800">{{ $sakitCount }}</p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-4">5 Riwayat Absensi Terakhir Anda</h3>
                <div class="bg-white rounded-lg shadow-md">
                    <ul class="divide-y divide-gray-200">
                        @forelse ($riwayatAbsensi as $absensi)
                            <li class="p-4 flex justify-between items-center">
                                <div class="flex items-center gap-x-3">
                                    <div
                                        class="w-10 h-10 rounded-full flex items-center justify-center 
                                    @if ($absensi->status == 'hadir' || $absensi->status == 'telat') bg-emerald-100 text-emerald-600 
                                    @elseif($absensi->status == 'sakit') bg-amber-100 text-amber-600
                                    @elseif($absensi->status == 'izin') bg-sky-100 text-sky-600
                                    @else bg-red-100 text-red-600 @endif">
                                        {{-- Ikon --}}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $absensi->created_at->format('l, d F Y') }}</p>
                                        <p class="text-sm text-gray-600">Jam: {{ $absensi->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                                <div>
                                    @if ($absensi->status == 'hadir')
                                        <span
                                            class="px-3 py-1 text-sm font-semibold rounded-full bg-emerald-100 text-emerald-800">Hadir</span>
                                    @elseif($absensi->status == 'telat')
                                        <span
                                            class="px-3 py-1 text-sm font-semibold rounded-full bg-orange-100 text-orange-800">Telat</span>
                                    @elseif($absensi->status == 'sakit')
                                        <span
                                            class="px-3 py-1 text-sm font-semibold rounded-full bg-amber-100 text-amber-800">Sakit
                                            {{ $absensi->is_approved ? '' : '(Pending)' }}</span>
                                    @elseif($absensi->status == 'izin')
                                        <span
                                            class="px-3 py-1 text-sm font-semibold rounded-full bg-sky-100 text-sky-800">Izin
                                            {{ $absensi->is_approved ? '' : '(Pending)' }}</span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Alpha</span>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-gray-500">Anda belum memiliki riwayat absensi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
