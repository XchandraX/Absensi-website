<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User; // <-- Pastikan Model User di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- Pastikan di-import

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar semua siswa.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mulai query HANYA untuk siswa aktif DAN yang rolenya 'siswa'
        $query = Siswa::where('status', 'aktif')
            ->whereHas('user', function ($query) {
                $query->where('role', 'siswa');
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('nis', 'like', '%'.$search.'%');
            });
        }

        $siswas = $query->latest()->paginate(10);

        return view('admin.siswa.index', compact('siswas'));
    }

    /**
     * Menampilkan form untuk menambah siswa baru.
     */
    public function create()
    {
        $allKelas = Kelas::orderBy('nama')->get();
        $allJurusan = Jurusan::orderBy('nama')->get();

        return view('admin.siswa.create', compact('allKelas', 'allJurusan'));
    }

    /**
     * Menyimpan data siswa baru (beserta akun User).
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'nis' => 'nullable|string|max:50|unique:siswas,nis',
            'kelas_id' => 'required|exists:kelas,id', // <-- Wajib ada ID Kelas
            'jurusan_id' => 'required|exists:jurusans,id', // <-- Wajib ada ID Jurusan
        ]);

        // 2. Buat akun User
        $defaultAvatars = [
            'images/avatars/avatar1.png','images/avatars/avatar2.png','images/avatars/avatar3.png',
        ];
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'profile_photo_path' => $defaultAvatars[array_rand($defaultAvatars)],
        ]);

        // 3. Buat data Siswa terkait
        $user->siswa()->create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas_id' => $request->kelas_id,       // <-- Menggunakan ID
            'jurusan_id' => $request->jurusan_id,   // <-- Menggunakan ID
            'status' => 'aktif',
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa baru berhasil ditambahkan!');
    }


    /**
     * Menampilkan form edit data siswa.
     */
    public function edit(Siswa $siswa)
    {
        $allKelas = Kelas::orderBy('nama')->get();
        $allJurusan = Jurusan::orderBy('nama')->get();

        return view('admin.siswa.edit', compact('siswa', 'allKelas', 'allJurusan'));
    }

    /**
     * Memperbarui data siswa.
     */
    public function update(Request $request, Siswa $siswa)
    {
        // 1. Validasi Input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'nullable|string|max:50|unique:siswas,nis,'.$siswa->id,
            'kelas_id' => 'nullable|exists:kelas,id',     
            'jurusan_id' => 'nullable|exists:jurusans,id', 
            'status' => 'required|in:aktif,alumni', // Tambahkan validasi status

        ]);

        // 2. Update nama di User (jika berubah)
        if ($siswa->user && $siswa->user->name !== $request->nama) {
            $siswa->user->update(['name' => $request->nama]);
        }

        // 3. Update data siswa
        $siswa->update($request->all());

        // 4. Redirect
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa)
    {
        // Hapus data user terkait
        if ($siswa->user) {
            $siswa->user->delete();
        }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    public function alumniIndex(Request $request)
    {
        $query = Siswa::where('status', 'alumni');

        $search = $request->input('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('nis', 'like', '%'.$search.'%')
                    ->orWhere('tahun_lulus', 'like', '%'.$search.'%');
            });
        }

        $alumni = $query->orderBy('tahun_lulus', 'desc')->latest()->paginate(25); 

        return view('admin.alumni.index', compact('alumni'));
    }
}