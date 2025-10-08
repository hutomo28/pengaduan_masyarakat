<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PengaduanExport;
use PDF;


class LaporanAdminController extends Controller
{
    public function index()
    {
        $laporan = Pengaduan::with(['masyarakat', 'tanggapan.petugas'])
            ->orderBy('tgl_pengaduan', 'desc')
            ->get();

        return view('admin.laporan', compact('laporan'));
    }

    // Export Excel
    public function exportExcel()
    {
        return Excel::download(new PengaduanExport, 'laporan_pengaduan.xlsx');
    }

    // Export PDF
    public function exportPDF()
    {
        $laporan = Pengaduan::with(['masyarakat', 'tanggapan.petugas'])->get();
        $pdf = PDF::loadView('admin.laporan_pdf', compact('laporan'));
        return $pdf->download('laporan_pengaduan.pdf');
    }
}
