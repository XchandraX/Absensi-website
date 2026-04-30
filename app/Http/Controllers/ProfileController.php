<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // <-- Pastikan ini ada
use Illuminate\Support\Str;             // <-- Tambahkan baris ini

class ProfileController extends Controller
{
    public function edit()
    {
        // Siapkan daftar avatar default
        $defaultAvatars = [
            'images/avatars/avatar1.png',
            'images/avatars/avatar2.png',
            'images/avatars/avatar3.png',
            'images/avatars/avatar4.png',
            'images/avatars/avatar5.png',
        ];

        // Kirim data user dan daftar avatar ke view
        return view('profil.edit', [
            'user' => Auth::user(),
            'defaultAvatars' => $defaultAvatars,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'display_name' => 'nullable|string|max:50',
            'default_avatar' => 'nullable|string', // Validasi input baru kita
        ]);

        $dataToUpdate = [
            'display_name' => $request->display_name,
        ];

        // Prioritaskan pilihan avatar default
        if ($request->filled('default_avatar')) {
            // Hapus foto lama jika ada dan bukan bagian dari default avatar
            if ($user->profile_photo_path && ! Str::startsWith($user->profile_photo_path, 'images/avatars')) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $dataToUpdate['profile_photo_path'] = $request->default_avatar;

        } elseif ($request->hasFile('profile_photo')) { // Jika tidak ada pilihan default, baru cek upload-an
            // Hapus foto lama jika ada
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $dataToUpdate['profile_photo_path'] = $path;
        }

        $user->update($dataToUpdate);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
