@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        {{-- Header dengan style yang diperbarui --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Pengaturan Aplikasi</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- Form Container (Card Style) --}}
        <div class="bg-white p-8 rounded-lg shadow-xl">
            <form action="{{ route('pengaturan.update') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="batas_jam_telat" class="block text-sm font-medium text-gray-700 mb-1">Batas Jam Dianggap Telat:</label>
                    <input type="time" name="batas_jam_telat" id="batas_jam_telat"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('batas_jam_telat', $pengaturan['batas_jam_telat'] ?? '07:00:00') }}" required>
                </div>
                <div class="mb-6">
                    <label for="total_hari_efektif" class="block text-sm font-medium text-gray-700 mb-1">Total Hari Efektif (Target Hadir):</label>
                    <input type="number" name="total_hari_efektif" id="total_hari_efektif"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ $pengaturan['total_hari_efektif'] ?? '40' }}">
                </div>
                <div class="mb-6">
                    <label for="batas_izin" class="block text-sm font-medium text-gray-700 mb-1">Batas Maksimal Izin:</label>
                    <input type="number" name="batas_izin" id="batas_izin"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ $pengaturan['batas_izin'] ?? '3' }}">
                </div>
                <div class="mb-8">
                    <label for="batas_sakit" class="block text-sm font-medium text-gray-700 mb-1">Batas Maksimal Sakit:</label>
                    <input type="number" name="batas_sakit" id="batas_sakit"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ $pengaturan['batas_sakit'] ?? '5' }}">
                </div>
                {{-- Tombol biru yang konsisten --}}
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-lg transition duration-150 ease-in-out">Simpan Pengaturan</button>
            </form>
        </div>
    </div>
@endsection