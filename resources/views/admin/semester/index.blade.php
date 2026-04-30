@extends('layouts.app')
@section('content')
    <div x-data="{
        // State AlpineJS untuk modal dan data yang diedit
        editModalOpen: false,
        editingSemester: { id: '', nama: '', tanggal_mulai: '', tanggal_selesai: '' }
    }" class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-md mb-6" role="alert">
                {{ session('success') }}
            </div>
        @endif
        {{-- Notifikasi Error (jika ada) --}}
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Header dengan style yang diperbarui --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Manajemen Semester</h1>

        {{-- Form Tambah Semester Baru (Card Style) --}}
        <div class="bg-white p-8 rounded-lg shadow-xl mb-8">
            <form action="{{ route('semester.store') }}" method="POST">
                @csrf
                <h3 class="text-xl font-semibold text-gray-700 mb-6">Buat Semester Baru</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Semester</label>
                        <input type="text" name="nama"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Contoh: Ganjil 2025/2026" required>
                    </div>
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                            Mulai</label>
                        <input type="date" name="tanggal_mulai"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                            Selesai</label>
                        <input type="date" name="tanggal_selesai"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>
                    <div class="flex items-center mt-3">
                        <input type="checkbox" id="naik_kelas" name="naik_kelas" value="1"
                            class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="naik_kelas" class="ml-2 block text-sm font-medium text-gray-700">Otomatis Naik Kelas &
                            Lulus (jika semester ini berakhir)</label>
                    </div>
                </div>
                <div class="mt-8 text-right">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-150 ease-in-out">
                        Buat Semester
                    </button>
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Semester --}}
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Daftar Semester</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Semester</th>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Periode</th>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($allSemesters as $semester)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $semester->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($semester->tanggal_mulai)->translatedFormat('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($semester->tanggal_selesai)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($semester->is_active)
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                        @else
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Tidak
                                                Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm flex space-x-4">
                                        {{-- TOMBOL EDIT BARU --}}
                                        <button type="button"
                                            @click="
                                        editingSemester = {{ json_encode([
                                            'id' => $semester->id,
                                            'nama' => $semester->nama,
                                            // Format tanggal agar sesuai dengan input type="date"
                                            'tanggal_mulai' => \Carbon\Carbon::parse($semester->tanggal_mulai)->format('Y-m-d'),
                                            'tanggal_selesai' => \Carbon\Carbon::parse($semester->tanggal_selesai)->format('Y-m-d'),
                                        ]) }}; 
                                        editModalOpen = true"
                                            class="text-blue-600 hover:text-blue-900 font-medium">
                                            Edit
                                        </button>

                                        {{-- Tombol Aktifkan --}}
                                        @if (!$semester->is_active)
                                            <form action="{{ route('semester.activate', $semester->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="text-indigo-600 hover:text-indigo-900 font-medium">Aktifkan</button>
                                            </form>
                                        @endif

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('semester.destroy', $semester->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus semester ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- --- MODAL EDIT (Diperbaiki: Centering dan Style Modern) --- --}}
        <div x-show="editModalOpen" style="display: none;" {{-- Wrapper Luar: Centering penuh dan backdrop yang lebih jelas --}}
            class="fixed inset-0 bg-gray-900 bg-opacity-60 overflow-y-auto h-full w-full z-50 flex items-center justify-center transition-opacity duration-300"
            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.away="editModalOpen = false">

            {{-- Card Modal: Gaya diperbarui --}}
            <div class="mx-auto p-6 border w-full max-w-lg shadow-2xl rounded-xl bg-white transform transition-all"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                <h3 class="text-xl font-bold text-gray-900 mb-6 border-b pb-2">
                    Edit Semester: <span x-text="editingSemester.nama" class="text-indigo-600"></span>
                </h3>

                {{-- FORM MENGGUNAKAN METHOD PUT UNTUK MENGIRIM KE CONTROLLER UPDATE --}}
                <form method="POST" :action="'{{ route('semester.index') }}/' + editingSemester.id">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="edit_nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Semester</label>
                        <input type="text" id="edit_nama" name="nama" x-model="editingSemester.nama" required
                            class="mt-1 block w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="edit_tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                Mulai</label>
                            <input type="date" id="edit_tanggal_mulai" name="tanggal_mulai"
                                x-model="editingSemester.tanggal_mulai" required
                                class="mt-1 block w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        </div>

                        <div class="mb-4">
                            <label for="edit_tanggal_selesai"
                                class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai</label>
                            <input type="date" id="edit_tanggal_selesai" name="tanggal_selesai"
                                x-model="editingSemester.tanggal_selesai" required
                                class="mt-1 block w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-8">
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
