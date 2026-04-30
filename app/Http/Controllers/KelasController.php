<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $allKelas = Kelas::orderBy('nama')->get();
        return view('admin.academic.kelas_index', compact('allKelas'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|unique:kelas,nama']);
        Kelas::create($request->all());
        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kela)
    {
        $request->validate(['nama' => 'required|string|unique:kelas,nama,'.$kela->id]);
        $kela->update($request->all());
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}