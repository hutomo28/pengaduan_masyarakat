<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    // 🔹 Tampil daftar petugas
    public function index()
    {
        $petugas = Petugas::all();
        return view('admin.petugas', compact('petugas'));
    }

    // 🔹 Halaman form create (opsional, kalau gak mau modal)
    

    // 🔹 Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_petugas' => 'required',
            'username'     => 'required|unique:petugas,username',
            'password'     => 'required |min:6',
            'telp'         => 'nullable',
            'level'        => 'required|in:admin,petugas',
        ]);

        Petugas::create([
            'nama_petugas' => $request->nama_petugas,
            'username'     => $request->username,
            'password'     => $request->password, 
            'telp'         => $request->telp,
            'level'        => $request->level,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan');
    }

    // 🔹 Update data
    public function update(Request $request, $id)
    {
        $petugas = Petugas::findOrFail($id);

        $request->validate([
            'nama_petugas' => 'required',
            'username'     => 'required|unique:petugas,username,' . $petugas->id_petugas . ',id_petugas',
            'telp'         => 'nullable',
            'level'        => 'required|in:admin,petugas',
        ]);

        $petugas->nama_petugas = $request->nama_petugas;
        $petugas->username     = $request->username;
        if ($request->filled('password')) {
            $petugas->password = $request->password; // ⚠️ langsung simpan tanpa hash
        }
        $petugas->telp  = $request->telp;
        $petugas->level = $request->level;
        $petugas->save();

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil diupdate');
    }

    // 🔹 Hapus data
    public function destroy($id)
    {
        $petugas = Petugas::findOrFail($id);
        $petugas->delete();

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil dihapus');
    }
}
