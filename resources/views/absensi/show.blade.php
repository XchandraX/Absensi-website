@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('absensi.index') }}"
                class="text-sm font-medium text-gray-500 hover:text-gray-700 flex items-center gap-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Detail Absensi</h1>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    {{-- Kolom Kiri: Foto --}}
                    <div class="w-full">
                        @if ($absensi->foto)
                            @if (\Illuminate\Support\Str::startsWith($absensi->foto, 'images/avatars'))
                                <img src="{{ asset($absensi->foto) }}" alt="Foto Profil"
                                    class="w-full rounded-lg object-cover aspect-square">
                            @else
                                <img src="{{ asset('storage/' . $absensi->foto) }}" alt="Foto Absen"
                                    class="w-full rounded-lg object-cover aspect-square">
                            @endif
                        @else
                            <div class="w-full rounded-lg bg-gray-200 flex items-center justify-center aspect-square">
                                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Kolom Kanan: Detail & Peta --}}
                    <div class="flex flex-col">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $absensi->nama }}</h3>
                            <p class="text-gray-500 mb-4">{{ $absensi->kelas }} {{ $absensi->jurusan }}</p>

                            <dl class="space-y-3">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Tanggal</dt>
                                    <dd class="font-semibold text-gray-800">{{ $absensi->created_at->format('d F Y') }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Jam</dt>
                                    <dd class="font-semibold text-gray-800">{{ $absensi->created_at->format('H:i:s') }} WIB
                                    </dd>
                                </div>
                                <div class="flex justify-between items-center">
                                    <dt class="text-gray-500">Status</dt>
                                    <dd>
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
                                    </dd>
                                </div>
                                @if ($absensi->keterangan)
                                    <div class="pt-2">
                                        <dt class="text-gray-500">Keterangan</dt>
                                        <dd class="mt-1 p-3 bg-gray-50 rounded-md text-gray-700 italic">
                                            "{{ $absensi->keterangan }}"</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                        @if (($absensi->status == 'hadir' || $absensi->status == 'telat') && $absensi->lokasi)
                            <div class="mt-auto pt-6">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Peta Lokasi</h4>
                                <div class="h-48 md:h-64 rounded-lg overflow-hidden border">
                                    @php
                                        // Pisahkan string koordinat. Pastikan ada nilai default jika gagal.
                                        $coords = explode(',', $absensi->lokasi);
                                        $lat = trim($coords[0] ?? '0'); // Menggunakan 0 sebagai default
                                        $lon = trim($coords[1] ?? '0'); // Menggunakan 0 sebagai default

                                        // Format URL Embed Google Maps yang paling stabil (q=latitude,longitude)
                                        $googleMapsUrl = "https://maps.google.com/maps?q={$lat},{$lon}&z=16&output=embed";
                                    @endphp
                                    <iframe width="100%" height="100%" frameborder="0" style="border:0"
                                        src="{{ $googleMapsUrl }}" allowfullscreen>
                                    </iframe>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">{{ $absensi->nama_lokasi }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
