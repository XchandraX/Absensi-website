@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Daftar Riwayat Absensi</h1>

        @if (Auth::user()->role == 'admin')
            <div class="mb-6">
                <form action="{{ route('absensi.index') }}" method="GET" class="relative">
                    <input type="text" name="search"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Cari berdasarkan Nama Siswa..." value="{{ request('search') }}">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </form>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-400 text-emerald-700 p-4 rounded-md mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="space-y-6">
            @forelse ($semua_absensi as $item)
                <a href="{{ route('absensi.show', $item->id) }}"
                    class="block bg-white p-4 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200">
                    <div class="flex justify-between items-start gap-x-4">
                        {{-- KELOMPOK KIRI --}}
                        <div class="flex items-center gap-x-4">
                            <div class="flex-shrink-0">
                                @if ($item->foto)
                                    @if (\Illuminate\Support\Str::startsWith($item->foto, 'images/avatars'))
                                        <img src="{{ asset($item->foto) }}" alt="Foto Profil"
                                            class="w-16 h-16 rounded-full object-cover">
                                    @else
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Absen"
                                            class="w-16 h-16 rounded-full object-cover">
                                    @endif
                                @else
                                    {{-- Fallback: Gunakan foto profil user yang absen --}}
                                    @if ($item->user && $item->user->profile_photo_path)
                                        @if (\Illuminate\Support\Str::startsWith($item->user->profile_photo_path, 'images/avatars'))
                                            <img src="{{ asset($item->user->profile_photo_path) }}" alt="Foto Profil"
                                                class="w-16 h-16 rounded-full object-cover opacity-60">
                                        @else
                                            <img src="{{ asset('storage/' . $item->user->profile_photo_path) }}"
                                                alt="Foto Profil" class="w-16 h-16 rounded-full object-cover opacity-60">
                                        @endif
                                    @else
                                        {{-- Fallback terakhir jika tidak ada foto sama sekali --}}
                                        <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900">{{ $item->nama }}</p>

                                {{-- PERBAIKAN: Akses kelas & jurusan melalui user->siswa --}}
                                @if ($item->user && $item->user->siswa)
                                    <p class="text-sm text-gray-500">{{ $item->user->siswa->kelas->nama ?? '' }}
                                        {{ $item->user->siswa->jurusan->nama ?? '' }}</p>
                                @endif

                                @if ($item->keterangan)
                                    <p class="text-sm text-gray-600 mt-2 bg-gray-50 p-2 rounded-md max-w-xs italic">
                                        "{{ $item->keterangan }}"</p>
                                @endif
                            </div>
                        </div>

                        {{-- KELOMPOK KANAN --}}
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm text-gray-600">{{ $item->created_at->format('d M Y') }}</p>
                            <p class="font-semibold text-gray-800">{{ $item->created_at->format('H:i:s') }}</p>
                            <div class="mt-2">
                                @if ($item->status == 'hadir')
                                    <span
                                        class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Hadir</span>
                                @elseif($item->status == 'telat')
                                    <span
                                        class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">Telat</span>
                                @elseif($item->status == 'sakit')
                                    <span
                                        class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Sakit
                                        {{ $item->is_approved ? '' : '(Pending)' }}</span>
                                @elseif($item->status == 'izin')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-sky-100 text-sky-800">Izin
                                        {{ $item->is_approved ? '' : '(Pending)' }}</span>
                                @else
                                    <span
                                        class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Alpha</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="bg-white p-8 rounded-lg text-center shadow-md">
                    <p class="text-gray-500">Belum ada data absensi untuk ditampilkan.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $semua_absensi->withQueryString()->links() }}
        </div>
    </div>
@endsection
