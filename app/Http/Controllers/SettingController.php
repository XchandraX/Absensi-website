<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil semua pengaturan dan ubah menjadi array yang mudah diakses
        $pengaturan = Setting::pluck('value', 'key');

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'batas_jam_telat' => 'required',
            'total_hari_efektif' => 'required|integer|min:1',
            'batas_izin' => 'required|integer|min:0',
            'batas_sakit' => 'required|integer|min:0',
        ]);

        Setting::updateOrCreate(['key' => 'batas_jam_telat'], ['value' => $request->batas_jam_telat]);
        Setting::updateOrCreate(['key' => 'total_hari_efektif'], ['value' => $request->total_hari_efektif]);
        Setting::updateOrCreate(['key' => 'batas_izin'], ['value' => $request->batas_izin]);
        Setting::updateOrCreate(['key' => 'batas_sakit'], ['value' => $request->batas_sakit]);

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
