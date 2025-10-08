<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMasyarakat = Masyarakat::count();
        $totalLaporanMasuk = Pengaduan::count();
        $totalProses = Pengaduan::where('status', 'proses')->count();
        $totalSelesai = Pengaduan::where('status', 'selesai')->count();

        // Ambil daftar pengaduan dengan relasi masyarakat
        $laporan = Pengaduan::with(['masyarakat', 'tanggapan.petugas'])
        ->orderBy('tgl_pengaduan', 'desc')
        ->take(10)
        ->get();


        return view('admin.dashboard', compact(
            'totalMasyarakat',
            'totalLaporanMasuk',
            'totalProses',
            'totalSelesai',
            'laporan'
        ));
    }
}
