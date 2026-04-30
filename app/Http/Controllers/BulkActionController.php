<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class BulkActionController extends Controller
{
    public function index()
    {
        $allKelas = Kelas::orderBy('nama')->get();
        return view('admin.actions.index', compact('allKelas'));
    }

    public function naikKelas(Request $request)
    {
        $request->validate([
            'from_kelas_id' => 'required|exists:kelas,id',
            'to_kelas_id' => 'required|exists:kelas,id|different:from_kelas_id',
        ]);

        $affectedRows = Siswa::where('status', 'aktif')
                               ->where('kelas_id', $request->from_kelas_id)
                               ->update(['kelas_id' => $request->to_kelas_id]);

        return back()->with('success', "Berhasil! Sebanyak {$affectedRows} siswa telah dinaikkan kelasnya.");
    }

    public function luluskan(Request $request)
    {
        $request->validate([
            'lulus_kelas_id' => 'required|exists:kelas,id',
            'tahun_lulus' => 'required|string|max:20',
        ]);

        $affectedRows = Siswa::where('status', 'aktif')
                               ->where('kelas_id', $request->lulus_kelas_id)
                               ->update([
                                   'status' => 'alumni',
                                   'tahun_lulus' => $request->tahun_lulus,
                                   'kelas_id' => null,
                                   'jurusan_id' => null,
                               ]);

        return back()->with('success', "Berhasil! Sebanyak {$affectedRows} siswa telah diluluskan menjadi alumni.");
    }
}