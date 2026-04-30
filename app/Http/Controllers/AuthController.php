<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan form registrasi
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Memproses data registrasi
    public function register(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat user baru
        // Siapkan daftar avatar default
        $defaultAvatars = [
            'images/avatars/avatar1.png',
            'images/avatars/avatar2.png',
            'images/avatars/avatar3.png',
            'images/avatars/avatar4.png',
            'images/avatars/avatar5.png',
        ];

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            // Pilih satu avatar secara acak
            'profile_photo_path' => $defaultAvatars[array_rand($defaultAvatars)],
        ]);
        // Otomatis buatkan profil siswa yang terhubung dengan user baru
        $user->siswa()->create([
            'nama' => $user->name, // Ambil nama dari user
            // NIS dan kelas_jurusan bisa diisi nanti oleh admin
        ]);
        // 3. Login-kan user secara otomatis
        Auth::login($user);

        // 4. Arahkan ke halaman daftar absensi
        return redirect()->route('dashboard');
    }

    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses data login
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba lakukan otentikasi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Regenerasi session untuk keamanan

            return redirect()->intended(route('dashboard')); // Arahkan ke tujuan atau ke daftar absensi
        }

        // 3. Jika gagal, kembalikan ke form login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang diberikan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Arahkan ke halaman utama
    }
}
