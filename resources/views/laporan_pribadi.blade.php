@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto py-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Laporan Kinerja Absensi</h1>

    <div class="bg-white p-8 rounded-xl shadow-lg">
        {{-- Bagian Performa --}}
        <div class="text-center mb-8 pb-8 border-b border-gray-200
            @if($performa == 'Good') bg-emerald-50 rounded-lg p-6
            @elseif($performa == 'Nice') bg-sky-50 rounded-lg p-6
            @else bg-red-50 rounded-lg p-6 @endif">
            <h2 class="text-lg font-semibold text-gray-700">Status Performa Keseluruhan</h2>
            @if($performa == 'Good')
                <p class="text-5xl font-bold text-emerald-600 mt-2">Sangat Baik 👍</p>
                <p class="text-gray-600 mt-2">Pertahankan kinerjamu yang luar biasa!</p>
            @elseif($performa == 'Nice')
                <p class="text-5xl font-bold text-sky-600 mt-2">Cukup Baik 🙂</p>
                <p class="text-gray-600 mt-2">Tingkatkan lagi kehadiranmu untuk hasil yang lebih baik.</p>
            @else
                <p class="text-5xl font-bold text-red-600 mt-2">Perlu Perbaikan 👎</p>
                <p class="text-gray-600 mt-2">Jumlah izin, sakit, atau alpha melebihi batas. Segera hubungi wali kelas.</p>
            @endif
        </div>

        {{-- Bagian 1: Detail Rekap TOTAL SEMESTER --}}
        <div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Detail Kehadiran Semester Ini (Total Kumulatif)</h3>
            
            {{-- TAMPILKAN NAMA SEMESTER DI SINI --}}
            <p class="text-lg font-semibold 
                @if($semesterAktif) text-indigo-600 @else text-red-500 @endif mb-6">
                @if($semesterAktif)
                    Semester Aktif: {{ $semesterAktif->nama }}
                @else
                    ⚠️ Tidak ada Semester Aktif yang Ditemukan. Data Kumulatif Tidak Dibatasi.
                @endif
            </p>
            {{-- AKHIR TAMPIL NAMA SEMESTER --}}
            
            {{-- Progres Bar Kehadiran --}}
            <div class="mb-8">
                <div class="flex justify-between mb-1">
                    <span class="text-base font-medium text-gray-700">Progres Kehadiran</span>
                    <span class="text-sm font-medium text-gray-700">{{ $rekap->total_hadir ?? 0 }} dari {{ $targetHadir }} Hari</span>
                </div>
                @php
                    $progressPercentage = ($targetHadir > 0) ? (($rekap->total_hadir ?? 0) / $targetHadir) * 100 : 0;
                @endphp
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-indigo-600 h-4 rounded-full" style="width: {{ $progressPercentage }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center mb-10 pb-8 border-b border-gray-200">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-600">Total Sakit</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $rekap->total_sakit ?? 0 }} / <span class="text-lg">{{ $batasSakit }}</span></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-600">Total Izin</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $rekap->total_izin ?? 0 }} / <span class="text-lg">{{ $batasIzin }}</span></p>
                </div>
                <div class="bg-red-50 p-4 rounded-lg">
                    <p class="text-red-700">Total Alpha</p>
                    <p class="text-3xl font-bold text-red-600">{{ $rekap->total_alpha ?? 0 }}</p>
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: PROGRESS BULAN INI --}}
        <div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Rekap Absensi Bulan Ini ({{ \Carbon\Carbon::now()->translatedFormat('F Y') }})</h3>
            <p class="text-gray-600 mb-6">Data ini menunjukkan progress absensi Anda di bulan berjalan.</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                {{-- Hadir Bulan Ini --}}
                <div class="bg-green-100 p-4 rounded-lg">
                    <p class="text-green-800">Hadir</p>
                    <p class="text-3xl font-bold text-green-700">{{ $hadirCount ?? 0 }}</p>
                </div>
                {{-- Sakit Bulan Ini --}}
                <div class="bg-yellow-100 p-4 rounded-lg">
                    <p class="text-yellow-800">Sakit (Disetujui)</p>
                    <p class="text-3xl font-bold text-yellow-700">{{ $sakitCount ?? 0 }}</p>
                </div>
                {{-- Izin Bulan Ini --}}
                <div class="bg-sky-100 p-4 rounded-lg">
                    <p class="text-sky-800">Izin (Disetujui)</p>
                    <p class="text-3xl font-bold text-sky-700">{{ $izinCount ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection