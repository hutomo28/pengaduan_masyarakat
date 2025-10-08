<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanPetugasController extends Controller
{
    // 🔹 Tampilkan semua pengaduan
    public function index()
    {
        $pengaduan = Pengaduan::with('masyarakat', 'tanggapan')->latest()->get();
        return view('petugas.pengaduan', compact('pengaduan'));
    }

    // 🔹 Verifikasi pengaduan
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,proses,selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = $request->status;
        $pengaduan->save();

        return redirect()->back()->with('success', 'Status pengaduan diperbarui');
    }

    // 🔹 Tambah tanggapan
    public function tanggapan(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        Tanggapan::create([
            'id_pengaduan'  => $pengaduan->id_pengaduan,
            'tgl_tanggapan' => now()->toDateString(),
            'tanggapan'     => $request->tanggapan,
            'id_petugas'    => Auth::guard('petugas')->user()->id_petugas,
        ]);

        // otomatis ubah status jadi selesai
        $pengaduan->status = 'selesai';
        $pengaduan->save();

        return redirect()->back()->with('success', 'Tanggapan berhasil ditambahkan');
    }
}
