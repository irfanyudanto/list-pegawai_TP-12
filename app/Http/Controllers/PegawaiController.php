<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    // Menampilkan seluruh data pegawai
    public function index()
    {
        $pegawais = Pegawai::all();

        return view('welcome', compact('pegawais'));
    }

    // Menampilkan halaman tambah pegawai
    public function create()
    {
        return view('pegawai.create');
    }

    // Menyimpan data pegawai
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'posisi' => 'required',
            'gaji' => 'required|numeric'
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji
        ]);

        return redirect('/pegawai');
    }

    // Menampilkan halaman edit
    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    // Memperbarui data pegawai
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama' => 'required',
            'posisi' => 'required',
            'gaji' => 'required|numeric'
        ]);

        $pegawai->update([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji
        ]);

        return redirect('/pegawai');
    }

    // Menghapus data pegawai
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $pegawai->delete();

        return redirect('/pegawai');
    }
}
