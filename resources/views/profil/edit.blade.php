@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 flex items-center gap-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Profil Saya</h1>
    <p class="text-gray-600 mb-8">Perbarui foto profil dan nama tampilan Anda di sini.</p>

    @if (session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-400 text-emerald-700 p-4 rounded-md mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white p-8 rounded-xl shadow-lg">
        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Kolom Kiri: Foto Profil & Pilihan Avatar --}}
                <div class="md:col-span-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Profil</h3>
                    
                    {{-- Tampilan Foto Saat Ini --}}
                    <div class="mb-6">
                        @if (Auth::user()->profile_photo_path)
                            @if (\Illuminate\Support\Str::startsWith(Auth::user()->profile_photo_path, 'images/avatars'))
                                <img src="{{ asset(Auth::user()->profile_photo_path) }}" alt="Foto Profil" class="w-40 h-40 rounded-full object-cover mx-auto">
                            @else
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto Profil" class="w-40 h-40 rounded-full object-cover mx-auto">
                            @endif
                        @else
                            <div class="w-40 h-40 rounded-full bg-gray-200 mx-auto flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Pilihan Avatar Bawaan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3 text-center">Atau Pilih Avatar</label>
                        <div class="flex justify-center flex-wrap gap-2">
                            @foreach ($defaultAvatars as $avatar)
                                <div class="relative cursor-pointer avatar-container" data-path="{{ $avatar }}">
                                    <img src="{{ asset($avatar) }}" class="w-14 h-14 rounded-full object-cover border-4 border-transparent">
                                    <div class="absolute inset-0 bg-indigo-600 bg-opacity-60 rounded-full flex items-center justify-center opacity-0 transition-opacity avatar-overlay">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <input type="hidden" name="default_avatar" id="default_avatar_input">
                    </div>
                </div>

                {{-- Kolom Kanan: Detail & Input Upload --}}
                <div class="md:col-span-2 space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap (Sesuai Data Sekolah)</label>
                        <input type="text" id="name" class="mt-1 block w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md shadow-sm" value="{{ $user->name }}" disabled>
                    </div>

                    <div>
                        <label for="display_name" class="block text-sm font-medium text-gray-700">Nama Tampilan (Panggilan)</label>
                        <input type="text" id="display_name" name="display_name" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('display_name', $user->display_name) }}" placeholder="Contoh: Budi">
                    </div>

                    <div>
                        <label for="profile_photo_input" class="block text-sm font-medium text-gray-700">Unggah Foto Baru</small></label>
                        <input type="file" name="profile_photo" id="profile_photo_input" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    
                    <div class="pt-4 border-t">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition-colors duration-200">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Script baru yang lebih ringkas --}}
    <script>
        const avatarContainers = document.querySelectorAll('.avatar-container');
        const defaultAvatarInput = document.getElementById('default_avatar_input');
        const profilePhotoInput = document.getElementById('profile_photo_input');

        avatarContainers.forEach(container => {
            container.addEventListener('click', function() {
                // Hapus tanda centang dari semua avatar
                avatarContainers.forEach(c => c.querySelector('.avatar-overlay').classList.add('opacity-0'));
                
                // Tampilkan tanda centang pada yang diklik
                this.querySelector('.avatar-overlay').classList.remove('opacity-0');
                
                // Simpan path ke input tersembunyi
                defaultAvatarInput.value = this.dataset.path;

                // Kosongkan input file agar tidak bentrok
                profilePhotoInput.value = '';
            });
        });

        profilePhotoInput.addEventListener('change', function() {
            // Jika user memilih file, hapus pilihan avatar
            if(this.value) {
                defaultAvatarInput.value = '';
                avatarContainers.forEach(c => c.querySelector('.avatar-overlay').classList.add('opacity-0'));
            }
        });
    </script>
</div>
@endsection