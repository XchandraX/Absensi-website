@extends('layouts.app')

@section('content')
    <div x-data="{
        // State untuk Modal Edit menggunakan AlpineJS
        editModalOpen: false,
        editingJurusan: { id: '', nama: '', singkatan: '' }
    }" class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

        {{-- Notifikasi Sukses/Error --}}
        @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-md mb-6" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6" role="alert">
                <p class="font-bold">Gagal menyimpan data!</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Manajemen Jurusan</h1>

        {{-- Form Tambah Jurusan --}}
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
            <form action="{{ route('jurusan.store') }}" method="POST">
                @csrf
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Tambah Jurusan Baru</h3>
                <div class="flex flex-col sm:flex-row items-stretch sm:space-x-4 space-y-4 sm:space-y-0">
                    <input type="text" name="nama"
                        class="w-full sm:w-1/2 p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Nama Jurusan (Contoh: Rekayasa Perangkat Lunak)" required value="{{ old('nama') }}">
                    <input type="text" name="singkatan"
                        class="w-full sm:w-1/4 p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Singkatan (Contoh: RPL)" value="{{ old('singkatan') }}">
                    <button type="submit"
                        class="w-full sm:w-1/4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-150 ease-in-out">Simpan</button>
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Jurusan --}}
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Daftar Jurusan</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Jurusan</th>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Singkatan</th>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($allJurusan as $jurusan)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $jurusan->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $jurusan->singkatan ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm flex space-x-2">
                                        {{-- Aksi Edit: Trigger Modal --}}
                                        <button type="button"
                                            @click="editingJurusan = {{ json_encode($jurusan) }}; editModalOpen = true"
                                            class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Edit
                                        </button>

                                        {{-- Aksi Hapus --}}
                                        <form method="POST" action="{{ route('jurusan.destroy', $jurusan) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus jurusan {{ $jurusan->nama }}? Semua data yang terkait mungkin terpengaruh.')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr class="text-center">
                                    <td colspan="3" class="px-6 py-4 text-gray-500">Belum ada data Jurusan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- --- MODAL EDIT (Diperlukan agar Edit berfungsi) --- --}}
        <div x-show="editModalOpen" style="display: none;" {{-- Perubahan 1: Mengubah wrapper luar untuk centering penuh dan backdrop yang lebih jelas --}}
            class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full z-50 flex items-center justify-center transition-opacity duration-300"
            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.away="editModalOpen = false">

            {{-- Perubahan 2: Card modal diubah gayanya --}}
            <div class="mx-auto p-6 border w-full max-w-md shadow-2xl rounded-xl bg-white transform transition-all sm:my-8 sm:align-middle"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                <h3 class="text-xl font-bold text-gray-900 mb-6 border-b pb-2">
                    Edit Jurusan: <span x-text="editingJurusan.nama" class="text-indigo-600"></span>
                </h3>

                {{-- FORM INI MENGGUNAKAN METHOD PUT SESUAI DENGAN CONTROLLER --}}
                <form method="POST" :action="'{{ route('jurusan.index') }}/' + editingJurusan.id">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="edit_nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Jurusan</label>
                        <input type="text" id="edit_nama" name="nama" x-model="editingJurusan.nama" required
                            class="mt-1 block w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    </div>

                    <div class="mb-6">
                        <label for="edit_singkatan" class="block text-sm font-semibold text-gray-700 mb-2">Singkatan</label>
                        <input type="text" id="edit_singkatan" name="singkatan" x-model="editingJurusan.singkatan"
                            class="mt-1 block w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    </div>

                    <div class="flex justify-end space-x-3 gap-3 mt-8">
                        <button type="button" @click="editModalOpen = false"
                            class="px-5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition duration-150">Batal</button>
                        <button type="submit"
                            class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-md transition duration-150">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        {{-- --- END MODAL EDIT --- --}}

    </div>
@endsection
