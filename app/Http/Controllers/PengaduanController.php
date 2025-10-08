<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    /**
     * Tampilkan halaman pengaduan masyarakat + daftar laporan
     */
    public function index()
    {
        // pastikan user sudah login
        $user = Auth::guard('masyarakat')->user();
        if (!$user) {
            return redirect()->route('masyarakat.login')
                             ->with('error', 'Silakan login terlebih dahulu.');
        }

        // ambil laporan berdasarkan nik user
        $pengaduan = Pengaduan::where('nik', $user->nik)
                              ->orderBy('tgl_pengaduan', 'desc')
                              ->get();

        return view('masyarakat', compact('pengaduan'));
    }

    /**
     * Simpan laporan baru
     */
    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'isi_laporan' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        try {
            $foto = null;

            // upload file jika ada
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto')->store('uploads', 'public');
            }

            // simpan ke database
            Pengaduan::create([
                'tgl_pengaduan' => now()->toDateString(),
                'nik' => Auth::guard('masyarakat')->user()->nik,
                'isi_laporan' => $request->isi_laporan,
                'foto' => $foto,
                'status' => '0', // 0 = belum ditanggapi
            ]);

            return redirect()->route('masyarakat')
                             ->with('success', 'Laporan berhasil dikirim!');
        } catch (\Exception $e) {
            // jika gagal simpan
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
