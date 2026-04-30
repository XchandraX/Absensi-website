<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $allJurusan = Jurusan::orderBy('nama')->get();

        return view('admin.academic.jurusan_index', compact('allJurusan'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|unique:jurusans,nama', 'singkatan' => 'nullable|string']);
        Jurusan::create($request->all());

        return back()->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate(['nama' => 'required|string|unique:jurusans,nama,'.$jurusan->id, 'singkatan' => 'nullable|string']);
        $jurusan->update($request->all());

        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return back()->with('success', 'Jurusan berhasil dihapus.');
    }
}
