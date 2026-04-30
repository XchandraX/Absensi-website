<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Semester;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    public function index()
    {
        $allSemesters = Semester::orderBy('tanggal_mulai', 'desc')->get();
        return view('admin.semester.index', compact('allSemesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|unique:semesters,nama',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'naik_kelas' => 'nullable|string', // Ubah boolean menjadi string/nullable
        ]);

        // Gunakan transaction
        DB::transaction(function () use ($request) {
            // 1. Buat semester baru
            Semester::create($request->only(['nama', 'tanggal_mulai', 'tanggal_selesai']));

            // 2. Jika opsi "Naik Kelas" dicentang, jalankan logikanya
            if ($request->naik_kelas == '1') {
                // Ambil daftar ID kelas yang berurutan berdasarkan nama (contoh: X, XI, XII)
                $pemetaanKelas = Kelas::orderBy('nama')->pluck('id', 'id')->toArray(); // Map ID ke ID
                $orderedKelasIds = array_keys($pemetaanKelas); // Urutan ID Kelas

                // Cari siswa aktif, kelompokkan berdasarkan kelas
                $siswaPerKelas = Siswa::where('status', 'aktif')->get()->groupBy('kelas_id');

                foreach ($siswaPerKelas as $kelasId => $siswas) {
                    // Temukan index dari kelas saat ini dalam urutan
                    $currentIndex = array_search($kelasId, $orderedKelasIds);
                    
                    // Jika kelas ditemukan dan ada kelas setelahnya
                    if ($currentIndex !== false && isset($orderedKelasIds[$currentIndex + 1])) {
                        $kelasTujuanId = $orderedKelasIds[$currentIndex + 1];
                        
                        // Update semua siswa di kelas ini untuk naik ke kelas selanjutnya
                        Siswa::whereIn('id', $siswas->pluck('id'))->update(['kelas_id' => $kelasTujuanId]);
                    } elseif ($currentIndex !== false && $currentIndex === count($orderedKelasIds) - 1) {
                         // Jika ini kelas terakhir (tertinggi), luluskan mereka
                        Siswa::whereIn('id', $siswas->pluck('id'))->update([
                            'status' => 'alumni',
                            'tahun_lulus' => now()->year,
                            'kelas_id' => null, // Kosongkan kelas
                            'jurusan_id' => null, // Kosongkan jurusan
                        ]);
                    }
                }
            }
        });

        return back()->with('success', 'Semester baru berhasil dibuat dan proses naik kelas selesai!');
    }
    public function update(Request $request, Semester $semester)
    {
        // Validasi input
        $request->validate([
            // Pastikan nama unik kecuali untuk semester itu sendiri
            'nama' => 'required|string|unique:semesters,nama,' . $semester->id, 
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // Perbarui data semester
        $semester->update($request->only(['nama', 'tanggal_mulai', 'tanggal_selesai']));

        return redirect()->route('semester.index')->with('success', 'Semester berhasil diperbarui.');
    }

    public function activate(Semester $semester)
    {
        // Nonaktifkan semua semester lain terlebih dahulu
        Semester::where('is_active', true)->update(['is_active' => false]);
        
        // Aktifkan semester yang dipilih
        $semester->update(['is_active' => true]);

        return back()->with('success', "Semester '{$semester->nama}' berhasil diaktifkan.");
    }

    public function destroy(Semester $semester)
    {
        // Tambahkan pengecekan agar semester aktif tidak bisa dihapus
        if ($semester->is_active) {
            return back()->with('error', 'Semester yang sedang aktif tidak dapat dihapus.');
        }

        $semester->delete();
        return back()->with('success', 'Semester berhasil dihapus.');
    }
}