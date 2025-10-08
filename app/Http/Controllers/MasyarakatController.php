<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MasyarakatController extends Controller
{
    public function index()
    {
        $data = Masyarakat::all();
        return view('masyarakat', compact('data'));
    }

    public function create()
    {
        return view('masyarakat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:tb_masyarakat,nik',
            'nama' => 'required',
            'username' => 'required|unique:tb_masyarakat,username',
            'password' => 'required|min:6',
            'telp' => 'required'
        ]);

        Masyarakat::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password,
            'telp' => $request->telp
        ]);

        return redirect()->route('masyarakat')->with('success', 'Data berhasil ditambahkan');
    }
}
