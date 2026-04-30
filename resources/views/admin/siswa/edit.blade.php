@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        {{-- Header dengan style yang diperbarui --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Edit Data Siswa</h1>

        {{-- Form Container (Card Style) --}}
        <div class="bg-white p-8 rounded-lg shadow-xl">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                    <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Method khusus untuk update --}}

                <div class="mb-6">
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap:</label>
                    <input type="text" name="nama" id="nama" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('nama', $siswa->nama) }}" required>
                </div>
                <div class="mb-6">
                    <label for="nis" class="block text-sm font-medium text-gray-700 mb-1">NIS:</label>
                    <input type="text" name="nis" id="nis" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('nis', $siswa->nis) }}" required>
                </div>
                <div class="mb-6">
                    <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas:</label>
                    <select name="kelas_id" id="kelas_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($allKelas as $kelas)
                            <option value="{{ $kelas->id }}" {{ $siswa->kelas_id == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-8">
                    <label for="jurusan_id" class="block text-sm font-medium text-gray-700 mb-1">Jurusan:</label>
                    <select name="jurusan_id" id="jurusan_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach ($allJurusan as $jurusan)
                            <option value="{{ $jurusan->id }}" {{ $siswa->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                                {{ $jurusan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol biru konsisten (mengganti indigo) --}}
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-lg transition duration-150 ease-in-out">Update Data</button>
            </form>
        </div>
    </div>
@endsection