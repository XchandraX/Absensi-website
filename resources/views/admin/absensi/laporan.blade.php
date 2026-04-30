@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Laporan Rekap Absensi</h1>

        {{-- FORM FILTER BARU --}}
        <div x-data="{ showAdvancedFilters: {{ request()->has('kelas') || request()->has('jurusan') ? 'true' : 'false' }} }" class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <form action="{{ route('absensi.laporan') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Filter Semester --}}
                    <div>
                        <label for="semester_id" class="block text-sm font-medium text-gray-700">Semester</label>
                        <select name="semester_id" id="semester_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach ($allSemesters as $semester)
                                <option value="{{ $semester->id }}"
                                    {{ $selectedSemesterId == $semester->id ? 'selected' : '' }}>
                                    {{ $semester->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    {{-- Filter Tanggal Mulai --}}
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            value="{{ request('tanggal_mulai', $tanggal_mulai) }}">
                    </div>
                    {{-- Filter Tanggal Selesai --}}
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            value="{{ request('tanggal_selesai', $tanggal_selesai) }}">
                    </div>
                </div>

                {{-- Tombol Filter Lanjutan --}}
                <div class="mt-4">
                    <a href="#" @click.prevent="showAdvancedFilters = !showAdvancedFilters"
                        class="text-sm text-indigo-600 hover:underline">
                        Filter Lanjutan (Kelas & Jurusan) <span x-text="showAdvancedFilters ? '⌃' : '⌄'"></span>
                    </a>
                </div>

                {{-- Filter Lanjutan --}}
                <div x-show="showAdvancedFilters" x-transition class="mt-4 border-t pt-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label>
                            <select name="kelas" id="kelas"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Kelas</option>
                                @foreach ($daftar_kelas as $kelas)
                                    <option value="{{ $kelas->id }}"
                                        {{ request('kelas') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="jurusan" class="block text-sm font-medium text-gray-700">Jurusan</label>
                            <select name="jurusan" id="jurusan"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Jurusan</option>
                                @foreach ($daftar_jurusan as $jurusan)
                                    <option value="{{ $jurusan->id }}"
                                        {{ request('jurusan') == $jurusan->id ? 'selected' : '' }}>
                                        {{ $jurusan->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-6 pt-4 border-t flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="setFilter('today')" class="text-xs bg-gray-200 px-3 py-1.5 rounded-full hover:bg-gray-300 transition-colors">Hari Ini</button>
                        <button type="button" onclick="setFilter('this_month')" class="text-xs bg-gray-200 px-3 py-1.5 rounded-full hover:bg-gray-300 transition-colors">Bulan Ini</button>
                        <button type="button" onclick="setFilter('last_month')" class="text-xs bg-gray-200 px-3 py-1.5 rounded-full hover:bg-gray-300 transition-colors">Bulan Lalu</button>
                    </div>
                    <div class="flex items-center gap-x-4">
                        <button type="submit" class="w-full sm:w-auto flex justify-center items-center gap-x-2 bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zM3 16a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"></path></svg>
                            Terapkan Filter
                        </button>
                        <a href="{{ route('absensi.export', request()->query()) }}" class="w-full sm:w-auto flex justify-center items-center gap-x-2 bg-emerald-600 text-white py-2 px-4 rounded-md hover:bg-emerald-700 transition-colors">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Ekspor
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- TABEL HASIL --}}
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="px-2 py-3 text-center text-xs font-medium text-emerald-600 uppercase">Hadir</th>
                            <th class="px-2 py-3 text-center text-xs font-medium text-orange-600 uppercase">Telat</th>
                            <th class="px-2 py-3 text-center text-xs font-medium text-amber-600 uppercase">Sakit</th>
                            <th class="px-2 py-3 text-center text-xs font-medium text-sky-600 uppercase">Izin</th>
                            <th class="px-2 py-3 text-center text-xs font-medium text-red-600 uppercase">Alpha</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($rekapSiswa as $siswa)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $siswa->nama }}</div>
                                    <div class="text-sm text-gray-500">{{ $siswa->nis }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $siswa->kelas->nama ?? '' }} {{ $siswa->jurusan->nama ?? '' }}</td>
                                <td class="px-2 py-4 text-center font-semibold">{{ $siswa->hadir_count }}</td>
                                <td class="px-2 py-4 text-center font-semibold">{{ $siswa->telat_count }}</td>
                                <td class="px-2 py-4 text-center font-semibold">{{ $siswa->sakit_count }}</td>
                                <td class="px-2 py-4 text-center font-semibold">{{ $siswa->izin_count }}</td>
                                <td class="px-2 py-4 text-center font-semibold">{{ $siswa->alpha_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data untuk ditampilkan dengan filter saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $rekapSiswa->withQueryString()->links() }}
        </div>
    </div>


    <script>
        function setFilter(period) {
            const today = new Date().toISOString().slice(0, 10);
            const startOfMonth = new Date(new Date().setDate(1)).toISOString().slice(0, 10);

            const lastMonth = new Date();
            lastMonth.setMonth(lastMonth.getMonth() - 1);
            const startOfLastMonth = new Date(lastMonth.getFullYear(), lastMonth.getMonth(), 1).toISOString().slice(0, 10);
            const endOfLastMonth = new Date(lastMonth.getFullYear(), lastMonth.getMonth() + 1, 0).toISOString().slice(0,
                10);

            const startInput = document.getElementById('tanggal_mulai');
            const endInput = document.getElementById('tanggal_selesai');

            if (period === 'today') {
                startInput.value = today;
                endInput.value = today;
            } else if (period === 'this_month') {
                startInput.value = startOfMonth;
                endInput.value = today;
            } else if (period === 'last_month') {
                startInput.value = startOfLastMonth;
                endInput.value = endOfLastMonth;
            }

            // Otomatis submit form
            startInput.form.submit();
        }
    </script>
@endsection
