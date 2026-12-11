<?php

namespace App\Http\Controllers;

use App\Models\ProgramBantuan;
use Illuminate\Http\Request;

class ProgramBantuanController extends Controller
{
    public function index()
    {
        $title = "Manajemen Program Bantuan | Admin SIDKES";
        // Menggunakan orderBy agar aman dan terbaca sempurna oleh Eloquent
        $programs = ProgramBantuan::orderBy('id_bantuan', 'desc')->paginate(10);
        return view('dashboards.admin.program-bantuan', compact('title', 'programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|string|max:255',
            'sumber_dana' => 'required|string|max:255',
            'periode_tahun' => 'required|digits:4|integer',
            'kuota' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Selesai',
        ]);

        ProgramBantuan::create([
            'nama_program' => $request->nama_program,
            'sumber_dana' => $request->sumber_dana,
            'periode_tahun' => $request->periode_tahun,
            'kuota' => $request->kuota,
            'terisi' => 0,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.program')->with('success', 'Program bantuan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $program = ProgramBantuan::findOrFail($id);

        $request->validate([
            'nama_program' => 'required|string|max:255',
            'sumber_dana' => 'required|string|max:255',
            'periode_tahun' => 'required|digits:4|integer',
            'kuota' => 'required|integer|min:1',
            'terisi' => 'required|integer|min:0',
            'status' => 'required|in:Aktif,Selesai',
        ]);

        $program->update($request->all());

        return redirect()->route('admin.program')->with('success', 'Program bantuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $program = ProgramBantuan::findOrFail($id);
        $program->delete();

        return redirect()->route('admin.program')->with('success', 'Program bantuan berhasil dihapus.');
    }
}
