<?php
// app/Http/Controllers/MahasiswaController.php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // READ ALL: Menampilkan daftar data
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get(); 
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // CREATE: Menampilkan form tambah
    public function create()
    {
        return view('mahasiswa.create');
    }

    // STORE: Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas|max:15',
            'nama' => 'required|max:100',
            'prodi' => 'required|max:50',
        ]);

        Mahasiswa::create($request->all());
        
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data Mahasiswa berhasil ditambahkan!');
    }

    // EDIT: Menampilkan form edit
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // UPDATE: Menyimpan perubahan
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|max:15|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|max:100',
            'prodi' => 'required|max:50',
        ]);

        $mahasiswa->update($request->all()); 
        
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data Mahasiswa berhasil diperbarui!');
    }

    // DELETE: Menghapus data
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete(); 
        
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data Mahasiswa berhasil dihapus!');
    }
}