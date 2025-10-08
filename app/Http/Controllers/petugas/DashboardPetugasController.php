<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use App\Models\Pengaduan;

class DashboardPetugasController extends Controller
{
    public function index()
    {
        $totalMasyarakat = Masyarakat::count();
        $totalLaporanMasuk = Pengaduan::count();
        $totalProses = Pengaduan::where('status', 'proses')->count();
        $totalSelesai = Pengaduan::where('status', 'selesai')->count();

        $laporan = Pengaduan::with(['masyarakat', 'tanggapan.petugas'])
        ->orderBy('tgl_pengaduan', 'desc')
        ->take(10)
        ->get();


        return view('petugas.dashboard', compact(
            'totalMasyarakat',
            'totalLaporanMasuk',
            'totalProses',
            'totalSelesai',
            'laporan'
        ));
    }
}
