@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header dengan style yang diperbarui --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Aksi Massal Siswa</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-md">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Naik Kelas --}}
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 mb-8">
        <h2 class="text-xl font-semibold text-gray-700 mb-6">Naik Kelas</h2>
        <form action="{{ route('bulk.naikKelas') }}" method="POST" onsubmit="return confirm('Anda yakin ingin menaikkan kelas siswa? Aksi ini tidak bisa dibatalkan.');">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="from_kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Dari Kelas:</label>
                    <select name="from_kelas_id" id="from_kelas_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Kelas Asal --</option>
                        @foreach ($allKelas as $kelas) <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option> @endforeach
                    </select>
                </div>
                <div>
                    <label for="to_kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Ke Kelas:</label>
                    <select name="to_kelas_id" id="to_kelas_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Kelas Tujuan --</option>
                        @foreach ($allKelas as $kelas) <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option> @endforeach
                    </select>
                </div>
            </div>
            {{-- Mengubah tombol menjadi biru yang konsisten --}}
            <button type="submit" class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-lg transition duration-150 ease-in-out">Proses Naik Kelas</button>
        </form>
    </div>

    {{-- Form Luluskan Alumni --}}
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
        <h2 class="text-xl font-semibold text-gray-700 mb-6">Luluskan Alumni</h2>
        <form action="{{ route('bulk.luluskan') }}" method="POST" onsubmit="return confirm('Anda yakin ingin meluluskan siswa dari kelas ini? Aksi ini tidak bisa dibatalkan.');">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="lulus_kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Luluskan Siswa dari Kelas:</label>
                    <select name="lulus_kelas_id" id="lulus_kelas_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($allKelas as $kelas) <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option> @endforeach
                    </select>
                </div>
                <div>
                    <label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran Lulus:</label>
                    <input type="text" name="tahun_lulus" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 2025/2026" required>
                </div>
            </div>
            {{-- Tombol Luluskan (Tetap Merah untuk aksi sensitif) --}}
            <button type="submit" class="w-full mt-8 bg-red-600 hover:bg-red-700 text-white font-bold p-3 rounded-lg transition duration-150 ease-in-out">Proses Luluskan</button>
        </form>
    </div>
</div>
@endsection