<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function index()
    {
        return view('anggota.index');
    }

    public function daftar()
    {
        $anggota = Anggota::all();
        return view('anggota.daftar', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.tambah');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_kartu'  => 'required|max:50',
            'nama'         => 'required|max:100',
            'tipe'         => 'required|in:Mahasiswa,Dosen,Umum',
            'status_kartu' => 'required|in:Aktif,Segera berakhir,Menunggu cetak',
        ]);

        Anggota::create($validatedData);

        return redirect()->route('anggota.daftar')->with('success', 'Data anggota berhasil ditambahkan!');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $validatedData = $request->validate([
            'nomor_kartu'  => 'required|max:50',
            'nama'         => 'required|max:100',
            'tipe'         => 'required|in:Mahasiswa,Dosen,Umum',
            'status_kartu' => 'required|in:Aktif,Segera berakhir,Menunggu cetak',
        ]);

        $anggota->update($validatedData);

        return redirect()->route('anggota.daftar')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()->route('anggota.daftar')->with('success', 'Data anggota berhasil dihapus.');
    }
}